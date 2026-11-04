<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Gudang;
use App\Models\GudangBarang;
use App\Models\DetailTransaksiGudang;
use App\Services\LayananKodeOtomatis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $wilayahId = auth()->user()->hasRole('Super Admin') ? null : auth()->user()->wilayah_pelayanan_id;

        $query = Barang::with(['gudangs' => function($q) use ($wilayahId) {
            if ($wilayahId) $q->where('wilayah_pelayanan_id', $wilayahId);
        }]);

        if ($request->filled('tipe_item') && in_array($request->tipe_item, ['stok', 'aset'])) {
            $query->where('tipe_item', $request->tipe_item);
        }

        $search = $request->input('search', $request->input('q'));
        if (!empty($search)) {
            $q = trim($search);
            $query->where(function($builder) use ($q) {
                $builder->where('nama_barang', 'like', "%{$q}%")
                       ->orWhere('kode_barang', 'like', "%{$q}%");
            });
        }

        $barang = $query->latest()->paginate(10)->withQueryString();
        $kodeOtomatis = LayananKodeOtomatis::buatKodeBarang();
        $gudangQuery = Gudang::orderBy('nama_gudang', 'asc');
        if ($wilayahId) {
            $gudangQuery->where('wilayah_pelayanan_id', $wilayahId);
        }
        $gudangList = $gudangQuery->get();

        $countAsetTetap = Barang::where('tipe_item', 'aset')->count();
        $countAsetTidakTetap = Barang::where(function($q) {
            $q->where('tipe_item', 'stok')->orWhereNull('tipe_item');
        })->count();

        $kategoriList = KategoriBarang::orderBy('nama_kategori', 'asc')->get();

        return view('barang.index', compact('barang', 'kodeOtomatis', 'gudangList', 'countAsetTetap', 'countAsetTidakTetap', 'kategoriList'));
    }

    public function getDataJson(Request $request)
    {
        try {
            $draw = intval($request->input('draw', 1));
            $start = max(0, intval($request->input('start', 0)));
            $length = intval($request->input('length', 10));
            if ($length <= 0) {
                $length = 10;
            }

            $searchParam = $request->input('search');
            $searchValue = '';
            if (is_array($searchParam) && isset($searchParam['value'])) {
                $searchValue = trim((string)$searchParam['value']);
            } elseif (is_string($searchParam)) {
                $searchValue = trim($searchParam);
            }

            if (!$searchValue && $request->filled('q') && is_string($request->input('q'))) {
                $searchValue = trim($request->input('q'));
            }

            $tipeItemFilter = $request->input('tipe_item');
            $kategoriFilter = $request->input('kategori_id');
            $wilayahId = auth()->user()->hasRole('Super Admin') ? null : auth()->user()->wilayah_pelayanan_id;

            $query = Barang::with(['kategori', 'gudangs' => function($q) use ($wilayahId) {
                if ($wilayahId) $q->where('wilayah_pelayanan_id', $wilayahId);
            }]);

            if ($tipeItemFilter && in_array($tipeItemFilter, ['stok', 'aset'])) {
                $query->where('tipe_item', $tipeItemFilter);
            }

            if ($kategoriFilter) {
                $query->where('kategori_barang_id', $kategoriFilter);
            }

            if ($searchValue !== '') {
                $query->where(function($q) use ($searchValue) {
                    $q->where('nama_barang', 'like', "%{$searchValue}%")
                      ->orWhere('kode_barang', 'like', "%{$searchValue}%")
                      ->orWhere('satuan', 'like', "%{$searchValue}%");
                });
            }

            $totalRecords = Barang::count();
            $totalFiltered = $query->count();

            $orderParam = $request->input('order');
            $orderColIdx = null;
            $orderDir = 'desc';
            if (is_array($orderParam) && isset($orderParam[0])) {
                $orderColIdx = isset($orderParam[0]['column']) ? intval($orderParam[0]['column']) : null;
                $orderDir = (isset($orderParam[0]['dir']) && strtolower($orderParam[0]['dir']) === 'asc') ? 'asc' : 'desc';
            }

            $columnsMap = [
                0 => 'kode_barang',
                1 => 'nama_barang',
                2 => 'satuan',
                3 => 'harga_beli_terakhir',
                4 => 'harga_beli',
                5 => 'id',
                6 => 'stok',
            ];
            $orderColumn = $columnsMap[$orderColIdx] ?? 'id';
            $query->orderBy($orderColumn, $orderDir);

            $items = $query->offset($start)->limit($length)->get();

            $data = [];
            foreach ($items as $b) {
                $totalFakturDiterima = \App\Models\DetailFakturPemasok::where('barang_id', $b->id)->sum('jumlah');
                
                $gbQuery = \App\Models\GudangBarang::where('barang_id', $b->id);
                if ($wilayahId) {
                    $gbQuery->whereHas('gudang', function ($q) use ($wilayahId) {
                        $q->where('wilayah_pelayanan_id', $wilayahId);
                    });
                }
                $totalStokDiGudang = (clone $gbQuery)->sum('stok');
                
                $asetQuery = \App\Models\Aset::where('barang_id', $b->id)->where('status', 'terpasang');
                if ($wilayahId) {
                    $asetQuery->where('wilayah_pelayanan_id', $wilayahId);
                }
                $stokTerpasang = (clone $asetQuery)->count();
                
                $dtgQuery = \App\Models\DetailTransaksiGudang::whereHas('transaksiGudang', function($q) use ($wilayahId) {
                    $q->where('jenis_transaksi', 'KELUAR');
                    if ($wilayahId) {
                        $q->whereHas('gudang', function($qGudang) use ($wilayahId) {
                            $qGudang->where('wilayah_pelayanan_id', $wilayahId);
                        });
                    }
                })->where('barang_id', $b->id);
                $stokKeluar = (clone $dtgQuery)->sum('jumlah');

                if ($totalFakturDiterima > 0) {
                    $stokBelumMasuk = max(0, $totalFakturDiterima - ($totalStokDiGudang + $stokTerpasang + $stokKeluar));
                } else {
                    $stokBelumMasuk = ($b->gudangs->count() == 0 && $stokTerpasang == 0) ? $b->stok : 0;
                }

                $hargaTerakhir = $b->harga_beli_terakhir ?? $b->harga_beli;
                $hargaRataRata = $b->harga_beli;

                $colKode = '<span class="px-2.5 py-1 rounded-md bg-slate-100/90 text-slate-700 font-mono text-xs font-bold border border-slate-200/80 shadow-2xs whitespace-nowrap">' . e($b->kode_barang) . '</span>';

                $tipeBadge = (($b->tipe_item ?? 'stok') === 'aset')
                    ? '<span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 font-extrabold text-[10px] border border-purple-200/80 inline-flex items-center gap-1.5 shadow-2xs"><i class="fa-solid fa-qrcode text-[10px] text-purple-600"></i> Aset Tetap</span>'
                    : '<span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-extrabold text-[10px] border border-emerald-200/80 inline-flex items-center gap-1.5 shadow-2xs"><i class="fa-solid fa-boxes-stacked text-[10px] text-emerald-600"></i> Aset Tidak Tetap</span>';
                
                $kategoriBadge = $b->kategori 
                    ? '<span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-bold text-[10px] border border-blue-200/80 inline-flex items-center gap-1"><i class="fa-solid fa-tag text-[9px] text-blue-500"></i> ' . e($b->kategori->nama_kategori) . '</span>'
                    : '';

                $colNama = '<div class="font-bold text-slate-900">' . e($b->nama_barang) . '<div class="mt-1 flex flex-wrap gap-1.5 items-center">' . $tipeBadge . $kategoriBadge . '</div></div>';

                $colSatuan = '<span class="px-2.5 py-1 rounded-md bg-slate-100/90 text-slate-700 font-semibold text-xs border border-slate-200/80 whitespace-nowrap">' . e($b->satuan) . '</span>';

                $colHargaTerakhir = '<div class="font-mono font-bold text-slate-800 text-xs whitespace-nowrap">Rp ' . number_format($hargaTerakhir, 0, ',', '.') . '</div>';

                $colHargaRataRata = '<div class="font-mono font-extrabold text-emerald-700 text-xs whitespace-nowrap">Rp ' . number_format($hargaRataRata, 0, ',', '.') . '</div>';

                $sebaranHtml = '<div class="flex flex-col space-y-1.5">';
                if ($b->gudangs->count() > 0) {
                    foreach ($b->gudangs as $g) {
                        $sebaranHtml .= '<div class="text-[11px] font-semibold text-slate-700 bg-slate-100/90 px-2.5 py-1 rounded-md border border-slate-200/80 w-fit inline-flex items-center gap-1.5 shadow-2xs whitespace-nowrap">
                            <i class="fa-solid fa-warehouse text-[10px] text-slate-500"></i>
                            <span>' . e(ucwords(strtolower($g->nama_gudang))) . '</span>
                            <span class="font-bold text-slate-900">(' . e($g->pivot->stok) . ' ' . e($b->satuan) . ')</span>
                        </div>';
                    }
                }
                if ($stokTerpasang > 0) {
                    $sebaranHtml .= '<div class="text-[11px] font-semibold text-sky-800 bg-sky-50 px-2.5 py-1 rounded-md border border-sky-200/80 w-fit inline-flex items-center gap-1.5 shadow-2xs whitespace-nowrap">
                        <i class="fa-solid fa-location-dot text-[10px] text-sky-600"></i>
                        <span>' . $stokTerpasang . ' ' . e($b->satuan) . ' Terpasang di Pelanggan</span>
                    </div>';
                }
                if ($stokBelumMasuk > 0 || ($b->gudangs->count() == 0 && $stokTerpasang == 0)) {
                    $unallocatedQty = $stokBelumMasuk > 0 ? $stokBelumMasuk : $b->stok;
                    $sebaranHtml .= '<div class="text-[11px] font-semibold text-amber-800 bg-amber-50/80 px-2.5 py-1 rounded-md border border-amber-200/60 w-fit inline-flex items-center gap-1.5 shadow-2xs whitespace-nowrap">
                        <i class="fa-solid fa-triangle-exclamation text-[10px] text-amber-600"></i>
                        <span>' . number_format($unallocatedQty, 0, ',', '.') . ' ' . e($b->satuan) . ' Belum Masuk Gudang</span>
                    </div>';
                }
                $sebaranHtml .= '</div>';

                if ($stokBelumMasuk > 0 && $b->gudangs->count() > 0) {
                    $colStatus = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50/80 text-amber-800 font-semibold text-xs border border-amber-200/60 whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Sebagian Belum Masuk Gudang</span>';
                } elseif ($b->gudangs->count() == 0 && $stokTerpasang == 0) {
                    $colStatus = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50/80 text-amber-800 font-semibold text-xs border border-amber-200/60 whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Belum Masuk Ke Gudang</span>';
                } elseif ($b->stok <= 0 && $stokTerpasang > 0) {
                    $colStatus = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-sky-50/80 text-sky-800 font-semibold text-xs border border-sky-200/60 whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>Terpasang di Pelanggan</span>';
                } elseif ($b->stok <= 0) {
                    $colStatus = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-rose-50/80 text-rose-700 font-semibold text-xs border border-rose-200/60 whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Stok Habis</span>';
                } elseif ($b->stok <= 5) {
                    $colStatus = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50/80 text-amber-800 font-semibold text-xs border border-amber-200/60 whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Stok Menipis</span>';
                } else {
                    $colStatus = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50/80 text-emerald-800 font-semibold text-xs border border-emerald-200/60 whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Tersedia di Gudang</span>';
                }

                $itemPayload = [
                    'id'                  => $b->id,
                    'kode_barang'         => $b->kode_barang,
                    'nama_barang'         => $b->nama_barang,
                    'kategori_barang_id'  => $b->kategori_barang_id,
                    'kategori_nama'       => $b->kategori?->nama_kategori ?? '-',
                    'satuan'              => $b->satuan,
                    'tipe_item'           => $b->tipe_item ?? 'stok',
                    'harga_beli'          => (float)$b->harga_beli,
                    'harga_beli_terakhir' => (float)$hargaTerakhir,
                    'harga_rata_rata'     => (float)$hargaRataRata,
                    'stok'                => (int)$b->stok,
                    'stok_terpasang'      => (int)$stokTerpasang,
                    'stok_belum_masuk'    => (int)$stokBelumMasuk,
                    'gudangs'             => $b->gudangs->map(function($g) {
                        return [
                            'nama_gudang' => $g->nama_gudang,
                            'lokasi_rak' => $g->pivot->lokasi_rak ?: 'Utama',
                            'stok' => $g->pivot->stok,
                            'stok_minimum' => $g->pivot->stok_minimum,
                        ];
                    }),
                    'detail_url'          => route('barang.show', $b->id),
                    'update_url'          => route('barang.update', $b->id),
                ];
                $jsonPayloadEscaped = htmlspecialchars(json_encode($itemPayload), ENT_QUOTES, 'UTF-8');

                $deleteUrl = route('barang.destroy', $b->id);
                $csrfToken = csrf_token();
                $colAksi = '<div class="flex items-center gap-1.5">
                    <button type="button" onclick=\'openModalPreviewBarang(' . $jsonPayloadEscaped . ')\' class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Preview Detail Barang">
                        <i class="fa-solid fa-eye text-xs"></i>
                    </button>';
                
                if (auth()->user()->can('kelola_barang')) {
                    $colAksi .= '
                    <button type="button" onclick=\'openModalEditBarang(' . $jsonPayloadEscaped . ')\' class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Edit Master Barang">
                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                    </button>
                    <form action="' . $deleteUrl . '" method="POST" class="inline-block" onsubmit="return confirm(\'Apakah Anda yakin ingin menghapus barang ' . e($b->nama_barang) . '?\');">
                        <input type="hidden" name="_token" value="' . $csrfToken . '">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Hapus Barang">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                    </form>';
                }
                
                $colAksi .= '</div>';

                $data[] = [
                    'kode_barang'   => $colKode,
                    'nama_barang'   => $colNama,
                    'satuan'        => $colSatuan,
                    'harga_terakhir'=> $colHargaTerakhir,
                    'harga_rata_rata'=>$colHargaRataRata,
                    'lokasi_gudang' => $sebaranHtml,
                    'status_stok'   => $colStatus,
                    'aksi'          => $colAksi,
                ];
            }

            return response()->json([
                'draw'            => $draw,
                'recordsTotal'    => $totalRecords,
                'recordsFiltered' => $totalFiltered,
                'data'            => $data,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('DataTables Barang Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'draw'            => intval($request->input('draw', 1)),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => 'Terjadi kesalahan saat memproses data barang: ' . $e->getMessage(),
            ], 200);
        }
    }

    public function stok(Request $request)
    {
        $wilayahId = auth()->user()->hasRole('Super Admin') ? null : auth()->user()->wilayah_pelayanan_id;
        $query = Barang::with(['gudangs' => function($q) use ($wilayahId) {
            if ($wilayahId) $q->where('wilayah_pelayanan_id', $wilayahId);
        }])->orderBy('nama_barang', 'asc');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'kritis') {
                $query->where('stok', 0);
            } elseif ($request->status === 'menipis') {
                $query->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum');
            } elseif ($request->status === 'optimal') {
                $query->whereColumn('stok', '>', 'stok_minimum');
            }
        }

        $barang = $query->paginate(15)->withQueryString();
        return view('barang.stok', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'nullable|string|max:50|unique:barang,kode_barang',
            'kategori_barang_id' => 'required|exists:kategori_barangs,id',
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'tipe_item' => 'nullable|in:stok,aset',
            'gudang_id' => 'nullable|exists:gudangs,id',
            'stok_awal' => 'nullable|integer|min:0',
            'stok_minimum' => 'nullable|integer|min:0',
            'harga_beli' => 'nullable|numeric|min:0',
            'lokasi_rak' => 'nullable|string|max:100',
        ], [
            'kategori_barang_id.required' => 'Kategori barang wajib dipilih.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
        ]);

        try {
            DB::beginTransaction();

            $kodeBarang = trim((string) $request->input('kode_barang', ''));
            if ($kodeBarang === '') {
                $kodeBarang = LayananKodeOtomatis::buatKodeBarang();
            }

            $b = Barang::create([
                'kode_barang' => $kodeBarang,
                'nama_barang' => $request->nama_barang,
                'kategori_barang_id' => $request->kategori_barang_id,
                'satuan' => $request->satuan,
                'tipe_item' => $request->tipe_item ?? 'stok',
                'harga_beli' => $request->harga_beli ?? 0,
                'stok' => $request->stok_awal ?? 0,
                'stok_minimum' => $request->stok_minimum ?? 5,
            ]);

            // If a warehouse was selected during creation, allocate to that gudang_barang immediately
            if ($request->filled('gudang_id')) {
                $stokAwal = (int) ($request->stok_awal ?? 0);
                GudangBarang::create([
                    'gudang_id' => $request->gudang_id,
                    'barang_id' => $b->id,
                    'stok_awal' => $stokAwal,
                    'stok' => $stokAwal,
                    'stok_minimum' => (int) ($request->stok_minimum ?? 5),
                    'harga_beli' => (float) ($request->harga_beli ?? 0),
                    'lokasi_rak' => $request->lokasi_rak,
                ]);
            }

            DB::commit();
            return redirect()->route('barang.index')->with('success', 'Master Barang berhasil disimpan dengan kode: ' . $kodeBarang);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan barang: ' . $e->getMessage())->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_barang_id' => 'required|exists:kategori_barangs,id',
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'tipe_item' => 'nullable|in:stok,aset',
        ], [
            'kategori_barang_id.required' => 'Kategori barang wajib dipilih.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
        ]);

        try {
            DB::beginTransaction();

            $barang = Barang::findOrFail($id);
            $barang->update([
                'nama_barang' => $request->nama_barang,
                'kategori_barang_id' => $request->kategori_barang_id,
                'satuan' => $request->satuan,
                'tipe_item' => $request->tipe_item ?? $barang->tipe_item ?? 'stok',
            ]);

            // Sync nama_aset across existing records
            \App\Models\Aset::where('barang_id', $barang->id)->update([
                'nama_aset' => $barang->nama_barang
            ]);

            DB::commit();
            return redirect()->route('barang.index')->with('success', 'Master Barang berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui barang: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $wilayahId = auth()->user()->hasRole('Super Admin') ? null : auth()->user()->wilayah_pelayanan_id;
        $barang = Barang::with(['gudangs' => function($q) use ($wilayahId) {
            if ($wilayahId) $q->where('wilayah_pelayanan_id', $wilayahId);
        }])->findOrFail($id);
        
        $riwayatQuery = DetailTransaksiGudang::with(['transaksiGudang.gudang', 'transaksiGudang.purchaseOrder', 'transaksiGudang.fakturPemasok'])
            ->where('barang_id', $id);
            
        if ($wilayahId) {
            $riwayatQuery->whereHas('transaksiGudang.gudang', function($q) use ($wilayahId) {
                $q->where('wilayah_pelayanan_id', $wilayahId);
            });
        }
            
        $riwayat = $riwayatQuery->get()
            ->map(function ($detail) {
                $tg = $detail->transaksiGudang;
                return (object) [
                    'tanggal_transaksi' => $tg?->tanggal_transaksi ?? now(),
                    'jenis_transaksi' => $tg?->jenis_transaksi ?? 'MASUK',
                    'gudang' => $tg?->gudang,
                    'purchaseOrder' => $tg?->purchaseOrder,
                    'fakturPemasok' => $tg?->fakturPemasok,
                    'purchase_order_id' => $tg?->purchase_order_id,
                    'jumlah' => $detail->jumlah,
                    'keterangan' => $detail->keterangan_item ?: ($tg?->keterangan ?? '-'),
                ];
            });

        return view('barang.show', compact('barang', 'riwayat'));
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $barang = Barang::findOrFail($id);

            // Cek apakah barang memiliki unit aset yang sedang TERPASANG di pelanggan
            $terpasangCount = \App\Models\Aset::where(function($q) use ($barang) {
                $q->where('barang_id', $barang->id)
                  ->orWhere('nama_aset', $barang->nama_barang);
            })->where('status', 'terpasang')->count();

            if ($terpasangCount > 0) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Barang "' . $barang->nama_barang . '" tidak dapat dihapus karena masih ada ' . $terpasangCount . ' unit aset yang sedang TERPASANG di pelanggan.');
            }

            // Hapus unit aset non-terpasang (tersedia/rusak/maintenance) agar Data Aset tetap bersih & sinkron
            \App\Models\Aset::where(function($q) use ($barang) {
                $q->where('barang_id', $barang->id)
                  ->orWhere('nama_aset', $barang->nama_barang);
            })->delete();

            $barang->delete();

            DB::commit();
            return redirect()->route('barang.index')->with('success', 'Barang "' . $barang->nama_barang . '" berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus barang: ' . $e->getMessage());
        }
    }
}
