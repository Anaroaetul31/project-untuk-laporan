<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\GudangBarang;
use App\Models\TransaksiGudang;
use App\Models\DetailTransaksiGudang;
use App\Services\LayananKodeOtomatis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AsetController;

class TransaksiGudangController extends Controller
{
    public function index(Request $request)
    {
        $query = TransaksiGudang::with(['gudang', 'gudangTujuan', 'detailItems.barang', 'purchaseOrder', 'fakturPemasok', 'userPenerima']);

        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $wilayahId = auth()->user()->wilayah_pelayanan_id;
            $query->where(function($q) use ($wilayahId) {
                $q->whereHas('gudang', function ($qG) use ($wilayahId) {
                    $qG->where('wilayah_pelayanan_id', $wilayahId);
                })->orWhereHas('gudangTujuan', function ($qGT) use ($wilayahId) {
                    $qGT->where('wilayah_pelayanan_id', $wilayahId);
                });
            });
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhere('kode_referensi', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhereHas('gudang', function($qG) use ($search) {
                      $qG->where('nama_gudang', 'like', "%{$search}%");
                  })
                  ->orWhereHas('detailItems.barang', function($qB) use ($search) {
                      $qB->where('nama_barang', 'like', "%{$search}%")
                         ->orWhere('kode_barang', 'like', "%{$search}%");
                  })
                  ->orWhereHas('userPenerima', function($qU) use ($search) {
                      $qU->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('jenis_transaksi', $request->status);
        }

        $transaksiGudang = $query->latest('tanggal_transaksi')
            ->paginate(15)
            ->withQueryString();

        $gudangQuery = Gudang::with('barangs')->orderBy('nama_gudang', 'asc');
        $wilayahId = auth()->user()->hasRole('Super Admin') ? null : auth()->user()->wilayah_pelayanan_id;
        
        if ($wilayahId) {
            $gudangQuery->where('wilayah_pelayanan_id', $wilayahId);
        }
        $gudangList = $gudangQuery->get();
        
        $barangList = Barang::orderBy('nama_barang', 'asc')->get();

        // Calculate summary metrics across gudangs in region
        $gbQuery = GudangBarang::query();
        if ($wilayahId) {
            $gbQuery->whereHas('gudang', function ($q) use ($wilayahId) {
                $q->where('wilayah_pelayanan_id', $wilayahId);
            });
        }
        $totalStok = (clone $gbQuery)->sum('stok');
        $stokMenipisCount = (clone $gbQuery)->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum')->count();

        $mutasiMasukHariIni = DetailTransaksiGudang::whereHas('transaksiGudang', function($q) use ($wilayahId) {
            $q->whereDate('tanggal_transaksi', now()->today())
              ->where('jenis_transaksi', 'MASUK');
            if ($wilayahId) {
                $q->whereHas('gudang', function($qGudang) use ($wilayahId) {
                    $qGudang->where('wilayah_pelayanan_id', $wilayahId);
                });
            }
        })->sum('jumlah');

        $mutasiKeluarHariIni = DetailTransaksiGudang::whereHas('transaksiGudang', function($q) use ($wilayahId) {
            $q->whereDate('tanggal_transaksi', now()->today())
              ->where('jenis_transaksi', 'KELUAR');
            if ($wilayahId) {
                $q->whereHas('gudang', function($qGudang) use ($wilayahId) {
                    $qGudang->where('wilayah_pelayanan_id', $wilayahId);
                });
            }
        })->sum('jumlah');

        $mutasiPindahHariIni = DetailTransaksiGudang::whereHas('transaksiGudang', function($q) use ($wilayahId) {
            $q->whereDate('tanggal_transaksi', now()->today())
              ->where('jenis_transaksi', 'PINDAH');
            if ($wilayahId) {
                $q->where(function($qP) use ($wilayahId) {
                    $qP->whereHas('gudang', function($qG) use ($wilayahId) {
                        $qG->where('wilayah_pelayanan_id', $wilayahId);
                    })->orWhereHas('gudangTujuan', function($qGT) use ($wilayahId) {
                        $qGT->where('wilayah_pelayanan_id', $wilayahId);
                    });
                });
            }
        })->sum('jumlah');

        $asetQuery = \App\Models\Aset::query();
        if ($wilayahId) {
            $asetQuery->where('wilayah_pelayanan_id', $wilayahId);
        }
        $belmCetakBarcodeCount = (clone $asetQuery)->where('is_qr_printed', false)->count();
        $belmTerpasangCount = (clone $asetQuery)->where('status', '!=', 'terpasang')->count();

        $unprintedQuery = \App\Models\Aset::with(['barang', 'gudang', 'purchaseOrder', 'fakturPemasok'])
            ->where('is_qr_printed', false);
        if ($wilayahId) {
            $unprintedQuery->where('wilayah_pelayanan_id', $wilayahId);
        }

        if ($request->filled('search_qr')) {
            $sQr = trim($request->search_qr);
            $unprintedQuery->where(function($q) use ($sQr) {
                $q->where('kode_aset', 'like', "%{$sQr}%")
                  ->orWhere('qr_code', 'like', "%{$sQr}%")
                  ->orWhere('nama_aset', 'like', "%{$sQr}%")
                  ->orWhereHas('gudang', function($qG) use ($sQr) {
                      $qG->where('nama_gudang', 'like', "%{$sQr}%");
                  })
                  ->orWhereHas('purchaseOrder', function($qP) use ($sQr) {
                      $qP->where('kode_po', 'like', "%{$sQr}%");
                  });
            });
        }

        if ($request->filled('gudang_qr')) {
            $unprintedQuery->where('gudang_id', $request->gudang_qr);
        }

        $unprintedAsets = $unprintedQuery->latest()->get();

        $nextKodeWT = LayananKodeOtomatis::buatKodeWT();

        return view('transaksi_gudang.index', compact(
            'transaksiGudang',
            'unprintedAsets',
            'gudangList',
            'barangList',
            'totalStok',
            'stokMenipisCount',
            'mutasiMasukHariIni',
            'mutasiKeluarHariIni',
            'mutasiPindahHariIni',
            'belmCetakBarcodeCount',
            'belmTerpasangCount',
            'nextKodeWT'
        ));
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

            $statusFilter = $request->input('status');

            $query = TransaksiGudang::with(['gudang', 'gudangTujuan', 'detailItems.barang', 'userPenerima']);

            if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
                $wilayahId = auth()->user()->wilayah_pelayanan_id;
                $query->where(function($q) use ($wilayahId) {
                    $q->whereHas('gudang', function ($qG) use ($wilayahId) {
                        $qG->where('wilayah_pelayanan_id', $wilayahId);
                    })->orWhereHas('gudangTujuan', function ($qGT) use ($wilayahId) {
                        $qGT->where('wilayah_pelayanan_id', $wilayahId);
                    });
                });
            }

            if ($statusFilter) {
                $query->where('jenis_transaksi', $statusFilter);
            }

            if ($searchValue !== '') {
                $query->where(function($q) use ($searchValue) {
                    $q->where('kode_transaksi', 'like', "%{$searchValue}%")
                      ->orWhere('kode_referensi', 'like', "%{$searchValue}%")
                      ->orWhere('keterangan', 'like', "%{$searchValue}%")
                      ->orWhereHas('gudang', function($qG) use ($searchValue) {
                          $qG->where('nama_gudang', 'like', "%{$searchValue}%");
                      })
                      ->orWhereHas('gudangTujuan', function($qGT) use ($searchValue) {
                          $qGT->where('nama_gudang', 'like', "%{$searchValue}%");
                      })
                      ->orWhereHas('detailItems.barang', function($qB) use ($searchValue) {
                          $qB->where('nama_barang', 'like', "%{$searchValue}%")
                             ->orWhere('kode_barang', 'like', "%{$searchValue}%");
                      })
                      ->orWhereHas('userPenerima', function($qU) use ($searchValue) {
                          $qU->where('name', 'like', "%{$searchValue}%");
                      });
                });
            }

            $totalRecords = TransaksiGudang::count();
            $totalFiltered = $query->count();

            $orderParam = $request->input('order');
            $orderColIdx = null;
            $orderDir = 'desc';
            if (is_array($orderParam) && isset($orderParam[0])) {
                $orderColIdx = isset($orderParam[0]['column']) ? intval($orderParam[0]['column']) : null;
                $orderDir = (isset($orderParam[0]['dir']) && strtolower($orderParam[0]['dir']) === 'asc') ? 'asc' : 'desc';
            }

            $columnsMap = [
                0 => 'kode_transaksi',
                1 => 'gudang_id',
                2 => 'tanggal_transaksi',
                3 => 'jenis_transaksi',
                4 => 'id',
                5 => 'keterangan',
            ];
            $orderColumn = $columnsMap[$orderColIdx] ?? 'tanggal_transaksi';
            $query->orderBy($orderColumn, $orderDir);

            $items = $query->offset($start)->limit($length)->get();

            $data = [];
            foreach ($items as $t) {
                $colKode = '<span class="px-2.5 py-1 rounded-md bg-slate-100/90 text-slate-700 font-mono text-xs font-bold border border-slate-200/80 shadow-2xs whitespace-nowrap">' . e($t->kode_transaksi) . '</span>';

                if ($t->jenis_transaksi === 'PINDAH') {
                    $colGudang = '<div class="flex items-center gap-1.5 text-xs whitespace-nowrap">
                        <span class="font-bold text-slate-800">' . e(ucwords(strtolower($t->gudang->nama_gudang ?? 'Gudang Asal'))) . '</span>
                        <span class="text-xs text-sky-600 font-bold">➔</span>
                        <span class="font-bold text-sky-700">' . e(ucwords(strtolower($t->gudangTujuan->nama_gudang ?? 'Gudang Tujuan'))) . '</span>
                    </div>';
                } else {
                    $colGudang = '<span class="font-bold text-slate-900 whitespace-nowrap">' . e(ucwords(strtolower($t->gudang->nama_gudang ?? 'Gudang Utama'))) . '</span>';
                }

                $colTanggal = '<span class="text-xs font-medium text-slate-600 whitespace-nowrap">' . e(\Carbon\Carbon::parse($t->tanggal_transaksi)->locale('id')->translatedFormat('d F Y H:i')) . '</span>';

                $ketLower = strtolower($t->keterangan ?? '');
                $isRusak = str_contains($ketLower, 'rusak');
                $isMaintenance = str_contains($ketLower, 'maintenance');
                $isKembali = str_contains($ketLower, 'pengembalian') || str_contains($ketLower, 'retur') || str_contains($ketLower, 'kembali');
                $isPasang = str_contains($ketLower, 'pemasangan') || str_contains($ketLower, 'pelanggan') || str_contains($ketLower, 'pasang');

                if ($t->jenis_transaksi === 'PINDAH' || str_contains($t->keterangan ?? '', 'Pindah Stok')) {
                    $colJenis = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200/80 text-xs font-bold shadow-2xs whitespace-nowrap">
                        <i class="fa-solid fa-right-left text-[11px] text-sky-600"></i>
                        <span>Pindah Gudang</span>
                    </span>';
                } elseif ($t->jenis_transaksi === 'MASUK') {
                    if ($isRusak) {
                        $colJenis = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-800 border border-rose-300/80 text-xs font-bold shadow-2xs whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span><span>Barang Masuk (Rusak)</span></span>';
                    } elseif ($isMaintenance) {
                        $colJenis = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-300/80 text-xs font-bold shadow-2xs whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span><span>Barang Masuk (Maintenance)</span></span>';
                    } elseif ($isKembali) {
                        $colJenis = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-sky-50 text-sky-800 border border-sky-300/80 text-xs font-bold shadow-2xs whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span><span>Barang Masuk (Pengembalian)</span></span>';
                    } else {
                        $colJenis = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-300/80 text-xs font-bold shadow-2xs whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span><span>Barang Masuk</span></span>';
                    }
                } else {
                    if ($isPasang) {
                        $colJenis = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-800 border border-rose-300/80 text-xs font-bold shadow-2xs whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span><span>Barang Keluar (Pemasangan)</span></span>';
                    } else {
                        $colJenis = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50/70 text-rose-700 border border-rose-200/80 text-xs font-bold shadow-2xs whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span><span>Barang Keluar</span></span>';
                    }
                }

                $totalJumlahItem = $t->detailItems->sum('jumlah');
                $colJumlah = '<span class="font-heading font-extrabold text-slate-900 text-xs px-2.5 py-1 bg-slate-100 rounded-lg border border-slate-200 whitespace-nowrap">
                    ' . $t->detailItems->count() . ' Jenis Item (' . $totalJumlahItem . ' Unit)
                </span>';

                // Baris dari API Barang Masuk (retur corp-fbt): tampilkan teks
                // pengirim apa adanya, tanpa badge kategori otomatis.
                $isApiMasuk = $t->jenis_transaksi === 'MASUK' && ! empty($t->kode_referensi);

                $badgeCatatan = '';
                if ($t->status_transaksi === 'Hold') {
                    $badgeCatatan = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap" title="Tujuan belum jelas"><i class="fa-solid fa-pause text-[9px] text-amber-600"></i> HOLD</span>';
                } elseif ($isApiMasuk) {
                    $badgeCatatan = '';
                } elseif ($isRusak) {
                    $badgeCatatan = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-rose-50 text-rose-800 border border-rose-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap"><i class="fa-solid fa-triangle-exclamation text-[9px] text-rose-600"></i> RUSAK</span>';
                } elseif ($isMaintenance) {
                    $badgeCatatan = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap"><i class="fa-solid fa-screwdriver-wrench text-[9px] text-amber-600"></i> MAINTENANCE</span>';
                } elseif ($isKembali) {
                    $badgeCatatan = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-sky-50 text-sky-800 border border-sky-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap"><i class="fa-solid fa-arrow-rotate-left text-[9px] text-sky-600"></i> RETUR</span>';
                } elseif ($t->jenis_transaksi === 'KELUAR') {
                    if ($isPasang) {
                        $badgeCatatan = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-rose-50 text-rose-800 border border-rose-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap"><i class="fa-solid fa-tower-cell text-[9px] text-rose-600"></i> PEMASANGAN</span>';
                    } else {
                        $badgeCatatan = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap"><i class="fa-solid fa-arrow-up text-[9px] text-slate-500"></i> KELUAR</span>';
                    }
                } elseif ($t->jenis_transaksi === 'PINDAH') {
                    $badgeCatatan = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-sky-50 text-sky-800 border border-sky-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap"><i class="fa-solid fa-right-left text-[9px] text-sky-600"></i> MUTASI</span>';
                } else {
                    $badgeCatatan = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap"><i class="fa-solid fa-arrow-down text-[9px] text-emerald-600"></i> MASUK</span>';
                }
                
                $penerimaInfo = '';
                if ($t->userPenerima) {
                    $penerimaInfo = '<div class="mt-1 text-[10px] font-semibold text-slate-500"><i class="fa-solid fa-user-check me-1"></i>Penerima: <span class="text-slate-700">' . e($t->userPenerima->name) . '</span></div>';
                }
                
                // Teks tampil via accessor model (aturan terpusat, dipakai juga
                // halaman detail). Data asli tetap di DB untuk audit & search.
                $ketTampil = $t->keterangan_tampil;
                $colCatatan = '<div class="text-xs font-medium text-slate-700 max-w-xs sm:max-w-sm whitespace-normal break-words">' . $badgeCatatan . ($ketTampil !== '-' ? '<span>' . e($ketTampil) . '</span>' : '') . $penerimaInfo . '</div>';

                $showUrl = route('transaksi_gudang.show', $t->id);
                $barcodeUrl = route('transaksi_gudang.cetak_barcode', $t->id);
                $deleteUrl = route('transaksi_gudang.destroy', $t->id);
                $editUrl = route('transaksi_gudang.edit', $t->id);
                $csrfToken = csrf_token();

                $btnEdit = '';
                if ($t->status_transaksi === 'Hold' && auth()->user()->can('kelola_transaksi_gudang')) {
                    $btnEdit = '<a href="' . $editUrl . '" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Update Status Transaksi (Hold)">
                        <i class="fa-solid fa-pen text-xs"></i>
                    </a>';
                }

                $colAksi = '<div class="flex items-center gap-1.5 whitespace-nowrap">
                    ' . $btnEdit . '
                    <a href="' . $showUrl . '" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Detail Mutasi & Transaksi">
                        <i class="fa-solid fa-eye text-xs"></i>
                    </a>
                    <a href="' . $barcodeUrl . '" target="_blank" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Cetak Bukti Mutasi & Barcode">
                        <i class="fa-solid fa-barcode text-xs"></i>
                    </a>';

                if (auth()->user()->can('kelola_transaksi_gudang')) {
                    $colAksi .= '<form action="' . $deleteUrl . '" method="POST" class="inline-block" onsubmit="return confirm(\'Apakah Anda yakin ingin membatalkan/menghapus catatan transaksi gudang ' . e($t->kode_transaksi) . '? Stok fisik akan disesuaikan kembali secara otomatis.\');">
                        <input type="hidden" name="_token" value="' . $csrfToken . '">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Hapus Catatan">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                    </form>';
                }
                
                $colAksi .= '</div>';

                $data[] = [
                    'kode_transaksi'   => $colKode,
                    'gudang'           => $colGudang,
                    'tanggal'          => $colTanggal,
                    'jenis_pergerakan' => $colJenis,
                    'jumlah_item'      => $colJumlah,
                    'catatan'          => $colCatatan,
                    'aksi'             => $colAksi,
                ];
            }

            return response()->json([
                'draw'            => $draw,
                'recordsTotal'    => $totalRecords,
                'recordsFiltered' => $totalFiltered,
                'data'            => $data,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('DataTables Transaksi Gudang Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'draw'            => intval($request->input('draw', 1)),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => 'Terjadi kesalahan saat memproses data transaksi gudang: ' . $e->getMessage(),
            ], 200);
        }
    }

    public function create()
    {
        $gudangQuery = Gudang::with(['barangs.asets' => function($q) {
            $q->where('status', 'tersedia')->where('is_qr_printed', true)->orderBy('id', 'asc');
        }])->orderBy('nama_gudang', 'asc');

        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $gudangQuery->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }
        $gudangList = $gudangQuery->get();

        $barangList = Barang::with(['asets' => function($q) {
            $q->where('status', 'tersedia')->where('is_qr_printed', true)->orderBy('id', 'asc');
        }])->orderBy('nama_barang', 'asc')->get();
        
        $userQuery = \App\Models\User::with('wilayahPelayanan')
            ->where('status', 1)
            ->orderBy('name', 'asc');
            
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $userQuery->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }
        $userList = $userQuery->get();

        $nextKodeWT = LayananKodeOtomatis::buatKodeWT();

        return view('transaksi_gudang.create', compact('gudangList', 'barangList', 'userList', 'nextKodeWT'));
    }

    public function show($id)
    {
        $query = TransaksiGudang::with(['gudang', 'gudangTujuan', 'detailItems.barang']);
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $wilayahId = auth()->user()->wilayah_pelayanan_id;
            $query->where(function($q) use ($wilayahId) {
                $q->whereHas('gudang', function ($qG) use ($wilayahId) {
                    $qG->where('wilayah_pelayanan_id', $wilayahId);
                })->orWhereHas('gudangTujuan', function ($qGT) use ($wilayahId) {
                    $qGT->where('wilayah_pelayanan_id', $wilayahId);
                });
            });
        }
        $transaksi = $query->findOrFail($id);

        // 1. Cari aset yang spesifik tercatat untuk transaksi ini atau surat pengajuan referensinya
        $asets = \App\Models\Aset::with(['barang', 'gudang'])
            ->where(function($q) use ($transaksi) {
                if ($transaksi->faktur_pemasok_id) {
                    $q->orWhere('faktur_pemasok_id', $transaksi->faktur_pemasok_id);
                }
                if ($transaksi->purchase_order_id) {
                    $q->orWhere('purchase_order_id', $transaksi->purchase_order_id);
                }
                $q->orWhere('catatan', 'like', '%' . $transaksi->kode_transaksi . '%');
                if ($transaksi->kode_referensi) {
                    $q->orWhere('catatan', 'like', '%' . $transaksi->kode_referensi . '%');
                }
            })
            ->get();

        // 2. Jika transaksi adalah PINDAH (transfer antar-gudang), pastikan unit aset presisi per barang sesuai jumlah mutasi
        if ($transaksi->jenis_transaksi === 'PINDAH') {
            $matchedAsets = collect();

            foreach ($transaksi->detailItems as $dItem) {
                $itemQty = (int) $dItem->jumlah;

                // Ambil aset yang sudah terhubung lewat catatan transaksi/referensi untuk barang ini
                $linkedAsets = $asets->where('barang_id', $dItem->barang_id)->take($itemQty);

                if ($linkedAsets->count() < $itemQty) {
                    // Cari tambahan aset yang sudah tiba di gudang tujuan (atau di gudang asal jika baru diproses)
                    $needed = $itemQty - $linkedAsets->count();
                    $fallbackAsets = \App\Models\Aset::with(['barang', 'gudang'])
                        ->where('barang_id', $dItem->barang_id)
                        ->where(function($qG) use ($transaksi) {
                            if ($transaksi->gudang_tujuan_id) {
                                $qG->where('gudang_id', $transaksi->gudang_tujuan_id)
                                   ->orWhere('gudang_id', $transaksi->gudang_id);
                            } else {
                                $qG->where('gudang_id', $transaksi->gudang_id);
                            }
                        })
                        ->whereNotIn('id', $linkedAsets->pluck('id'))
                        ->orderBy('updated_at', 'desc')
                        ->take($needed)
                        ->get();

                    $linkedAsets = $linkedAsets->merge($fallbackAsets);
                }

                $matchedAsets = $matchedAsets->merge($linkedAsets);
            }

            $asets = $matchedAsets;
        } elseif ($asets->isEmpty()) {
            // Transaksi non-pindah fallback
            $barangIds = $transaksi->detailItems->pluck('barang_id')->toArray();
            $asets = \App\Models\Aset::with(['barang', 'gudang'])
                ->whereIn('barang_id', $barangIds)
                ->where('gudang_id', $transaksi->gudang_id)
                ->latest()
                ->get();
        }

        return view('transaksi_gudang.show', compact('transaksi', 'asets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gudang_id' => 'required|exists:gudangs,id',
            'gudang_tujuan_id' => 'required_if:jenis_transaksi,PINDAH|nullable|different:gudang_id|exists:gudangs,id',
            'jenis_transaksi' => 'required|in:MASUK,KELUAR,PINDAH',
            'tanggal_transaksi' => 'required|date',
            'keterangan' => 'nullable|string',
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:barang,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'keterangan_item' => 'nullable|array',
        ]);

        try {
            DB::beginTransaction();

            $gudangId = $request->gudang_id;
            $gudangTujuanId = $request->gudang_tujuan_id;
            $jenisTrx = $request->jenis_transaksi;
            $kodeWT = LayananKodeOtomatis::buatKodeWT();

            $gudangAsal = Gudang::find($gudangId);
            $gudangTujuan = $gudangTujuanId ? Gudang::find($gudangTujuanId) : null;

            if ($jenisTrx === 'PINDAH') {
                $userKet = $request->keterangan ?: ("Pindah Stok: " . ($gudangAsal->nama_gudang ?? 'Gudang Asal') . " -> " . ($gudangTujuan->nama_gudang ?? 'Gudang Tujuan'));

                // Single clean transaction record for transfer
                $trxPindah = TransaksiGudang::create([
                    'kode_transaksi' => $kodeWT,
                    'gudang_id' => $gudangId,
                    'gudang_tujuan_id' => $gudangTujuanId,
                    'jenis_transaksi' => 'PINDAH',
                    'tanggal_transaksi' => $request->tanggal_transaksi,
                    'keterangan' => $userKet,
                ]);

                $errorResponse = null;
                \Illuminate\Database\Eloquent\Model::withoutEvents(function () use ($request, $trxPindah, $gudangId, $gudangTujuanId, &$errorResponse, $gudangAsal, $gudangTujuan, $kodeWT) {
                    foreach ($request->barang_id as $index => $bId) {
                        $qty = (int) $request->jumlah[$index];
                        $itemKet = $request->keterangan_item[$index] ?? null;

                        // Source warehouse stock check
                        $gbAsal = GudangBarang::firstOrCreate(
                            ['gudang_id' => $gudangId, 'barang_id' => $bId],
                            ['stok_awal' => 0, 'stok' => 0, 'stok_minimum' => 5, 'harga_beli' => 0]
                        );

                        if ($gbAsal->stok < $qty) {
                            $bName = Barang::find($bId)->nama_barang ?? 'Barang';
                            DB::rollBack();
                            $errorResponse = redirect()->back()->with('error', "Gagal Pindah! Stok {$bName} di " . ($gudangAsal->nama_gudang ?? 'Gudang Asal') . " ({$gbAsal->stok}) tidak mencukupi untuk dipindahkan sebanyak ({$qty}).")->withInput();
                            return;
                        }

                        // Destination warehouse stock check
                        $gbTujuan = GudangBarang::firstOrCreate(
                            ['gudang_id' => $gudangTujuanId, 'barang_id' => $bId],
                            ['stok_awal' => 0, 'stok' => 0, 'stok_minimum' => 5, 'harga_beli' => $gbAsal->harga_beli]
                        );

                        // Create 1 detail item for this transfer transaction
                        DetailTransaksiGudang::create([
                            'transaksi_gudang_id' => $trxPindah->id,
                            'barang_id' => $bId,
                            'jumlah' => $qty,
                            'keterangan_item' => $itemKet,
                        ]);

                        // Deduct from Source, Add to Destination
                        $oldStokAsal = $gbAsal->stok;
                        $gbAsal->decrement('stok', $qty);
                        activity()->performedOn($gbAsal)->event('updated')->withProperties([
                            'attributes' => ['stok' => $gbAsal->stok], 'old' => ['stok' => $oldStokAsal],
                            'deskripsi_khusus' => "Stok berkurang dari Transaksi PINDAH ({$kodeWT})"
                        ])->log('updated');

                        $oldStokTujuan = $gbTujuan->stok;
                        $gbTujuan->increment('stok', $qty);
                        activity()->performedOn($gbTujuan)->event('updated')->withProperties([
                            'attributes' => ['stok' => $gbTujuan->stok], 'old' => ['stok' => $oldStokTujuan],
                            'deskripsi_khusus' => "Stok bertambah dari Transaksi PINDAH ({$kodeWT})"
                        ])->log('updated');

                        // Sync main barang total stock across all warehouses
                        $barang = Barang::find($bId);
                        if ($barang) {
                            $totalStok = GudangBarang::where('barang_id', $bId)->sum('stok');
                            $barang->update(['stok' => $totalStok]);
                        }

                        // Mutasi Unit Aset jika barang bertipe 'aset'
                        $bObj = Barang::find($bId);
                        if ($bObj && $bObj->tipe_item === 'aset') {
                            $selectedAsetIds = [];
                            if ($request->has('aset_ids') && is_array($request->aset_ids)) {
                                if (isset($request->aset_ids[$index])) {
                                    $selectedAsetIds = array_filter((array) $request->aset_ids[$index]);
                                }
                            }

                            if (!empty($selectedAsetIds)) {
                                $assetsToMove = \App\Models\Aset::whereIn('id', $selectedAsetIds)->get();
                            } else {
                                $assetsToMove = \App\Models\Aset::where('barang_id', $bId)
                                    ->where('gudang_id', $gudangId)
                                    ->where('status', 'tersedia')
                                    ->limit($qty)
                                    ->get();
                            }

                            foreach ($assetsToMove as $astItem) {
                                $astItem->update([
                                    'gudang_id' => $gudangTujuanId,
                                ]);

                                \App\Models\RiwayatAset::create([
                                    'aset_id' => $astItem->id,
                                    'aksi' => 'ditarik',
                                    'keterangan' => 'Mutasi pindah gudang dari ' . ($gudangAsal->nama_gudang ?? 'Gudang Asal') . ' ke ' . ($gudangTujuan->nama_gudang ?? 'Gudang Tujuan') . ' via Transaksi Pindah ' . $kodeWT,
                                    'user_id' => auth()->id(),
                                ]);
                            }
                        }
                    }
                });

                if ($errorResponse) return $errorResponse;

                DB::commit();
                return redirect()->route('transaksi_gudang.index')->with('success', "Berhasil memindahkan barang dari " . ($gudangAsal->nama_gudang ?? 'Gudang Asal') . " ke " . ($gudangTujuan->nama_gudang ?? 'Gudang Tujuan') . " dengan Kode: {$kodeWT}");
            } else {
                // Standard MASUK or KELUAR transaction
                $trx = TransaksiGudang::create([
                    'kode_transaksi' => $kodeWT,
                    'gudang_id' => $gudangId,
                    'jenis_transaksi' => $jenisTrx,
                    'tanggal_transaksi' => $request->tanggal_transaksi,
                    'keterangan' => $request->keterangan ?? ('Transaksi Gudang ' . $jenisTrx),
                    'user_penerima_id' => $jenisTrx === 'KELUAR' ? $request->user_penerima_id : null,
                    'status_transaksi' => $jenisTrx === 'KELUAR' ? ($request->status_transaksi ?? 'Selesai') : 'Selesai',
                ]);

                $generatedQrIds = [];
                $errorResponse = null;

                \Illuminate\Database\Eloquent\Model::withoutEvents(function () use ($request, $trx, $gudangId, $jenisTrx, $kodeWT, &$generatedQrIds, &$errorResponse) {
                    foreach ($request->barang_id as $index => $bId) {
                        $qty = (int) $request->jumlah[$index];
                        $itemKet = $request->keterangan_item[$index] ?? null;

                        $gb = GudangBarang::firstOrCreate(
                            ['gudang_id' => $gudangId, 'barang_id' => $bId],
                            ['stok_awal' => 0, 'stok' => 0, 'stok_minimum' => 5, 'harga_beli' => 0]
                        );

                        if ($jenisTrx === 'KELUAR' && $gb->stok < $qty) {
                            $bName = Barang::find($bId)->nama_barang ?? 'Barang';
                            DB::rollBack();
                            $errorResponse = redirect()->back()->with('error', "Gagal! Stok {$bName} di gudang ini ({$gb->stok}) tidak mencukupi untuk dikeluarkan sebanyak ({$qty}).")->withInput();
                            return;
                        }

                        DetailTransaksiGudang::create([
                            'transaksi_gudang_id' => $trx->id,
                            'barang_id' => $bId,
                            'jumlah' => $qty,
                            'keterangan_item' => $itemKet,
                        ]);

                        if ($jenisTrx === 'MASUK') {
                            $oldStok = $gb->stok;
                            $gb->increment('stok', $qty);
                            activity()->performedOn($gb)->event('updated')->withProperties([
                                'attributes' => ['stok' => $gb->stok], 'old' => ['stok' => $oldStok],
                                'deskripsi_khusus' => "Stok bertambah dari Transaksi MASUK ({$kodeWT})"
                            ])->log('updated');

                            // Generasi / Pembaharuan Unit Aset saat Barang Masuk (Tipe Item: Aset)
                            $bObj = Barang::find($bId);
                            if ($bObj && $bObj->tipe_item === 'aset') {
                                $userKet = strtolower($request->keterangan ?? '');
                                $itemKetStr = strtolower($request->keterangan_item[$index] ?? '');
                                $isReturn = str_contains($userKet, 'kembali') || str_contains($userKet, 'retur') || str_contains($userKet, 'pelanggan') ||
                                            str_contains($itemKetStr, 'kembali') || str_contains($itemKetStr, 'retur') || str_contains($itemKetStr, 'pelanggan');

                                $revertedCount = 0;
                                if ($isReturn) {
                                    $installedAssets = \App\Models\Aset::where('barang_id', $bId)
                                        ->where('status', 'terpasang')
                                        ->limit($qty)
                                        ->get();

                                    foreach ($installedAssets as $installedAset) {
                                        $pelangganLama = $installedAset->nama_pelanggan ?: 'Pelanggan';
                                        $installedAset->update([
                                            'status' => 'tersedia',
                                            'nama_pelanggan' => null,
                                            'telepon_pelanggan' => null,
                                            'alamat_pemasangan' => null,
                                            'latitude' => null,
                                            'longitude' => null,
                                            'tanggal_pemasangan' => null,
                                        ]);

                                        \App\Models\RiwayatAset::create([
                                            'aset_id' => $installedAset->id,
                                            'aksi' => 'ditarik',
                                            'keterangan' => 'Pengembalian barang dari pelanggan ' . $pelangganLama . ' via Transaksi Gudang Masuk ' . $kodeWT,
                                            'user_id' => auth()->id(),
                                        ]);
                                        $revertedCount++;
                                    }
                                }

                                // Generate new asset records for remaining quantity
                                for ($i = 0; $i < ($qty - $revertedCount); $i++) {
                                    $lastAset = \App\Models\Aset::latest('id')->first();
                                    $nextSeq = $lastAset ? ($lastAset->id + 1) : 1;
                                    $kodeAset = 'AST-' . date('Ym') . '-' . sprintf('%04d', $nextSeq);
                                    $qrCode = 'QR-' . $kodeAset;

                                    $gudangTx = \App\Models\Gudang::find($gudangId);

                                    $aset = \App\Models\Aset::create([
                                        'kode_aset' => $kodeAset,
                                        'qr_code' => $qrCode,
                                        'nama_aset' => $bObj->nama_barang,
                                        'barang_id' => $bId,
                                        'gudang_id' => $gudangId,
                                        'wilayah_pelayanan_id' => $gudangTx ? $gudangTx->wilayah_pelayanan_id : null,
                                        'status' => 'tersedia',
                                        'catatan' => 'Registrasi Otomatis dari Transaksi Gudang Masuk ' . $kodeWT,
                                    ]);

                                    \App\Models\RiwayatAset::create([
                                        'aset_id' => $aset->id,
                                        'aksi' => 'diterima_po',
                                        'keterangan' => 'Registrasi unit Aset via Transaksi Gudang Masuk ' . $kodeWT,
                                        'user_id' => auth()->id(),
                                    ]);

                                    $generatedQrIds[] = $aset->id;
                                }
                            }
                        } else {
                            $oldStok = $gb->stok;
                            $gb->decrement('stok', $qty);
                            activity()->performedOn($gb)->event('updated')->withProperties([
                                'attributes' => ['stok' => $gb->stok], 'old' => ['stok' => $oldStok],
                                'deskripsi_khusus' => "Stok berkurang dari Transaksi KELUAR ({$kodeWT})"
                            ])->log('updated');

                            // Integrasi Pemasangan Aset jika tipe_item adalah 'aset'
                            $bObj = Barang::find($bId);
                            if ($bObj && $bObj->tipe_item === 'aset') {
                                $selectedAsetIds = [];
                                if ($request->has('aset_ids') && is_array($request->aset_ids)) {
                                    if (isset($request->aset_ids[$index])) {
                                        $selectedAsetIds = array_filter((array) $request->aset_ids[$index]);
                                    }
                                }

                                if (!empty($selectedAsetIds)) {
                                    $availableAssets = \App\Models\Aset::whereIn('id', $selectedAsetIds)
                                        ->where('status', 'tersedia')
                                        ->get();
                                } else {
                                    $printedCount = \App\Models\Aset::where('barang_id', $bId)
                                        ->where('status', 'tersedia')
                                        ->where('is_qr_printed', true)
                                        ->where('gudang_id', $gudangId)
                                        ->count();

                                    if ($printedCount < $qty) {
                                        $printedCountTotal = \App\Models\Aset::where('barang_id', $bId)
                                            ->where('status', 'tersedia')
                                            ->where('is_qr_printed', true)
                                            ->count();

                                        if ($printedCountTotal < $qty) {
                                            DB::rollBack();
                                            $errorResponse = redirect()->back()->with('error', "Gagal Transaksi Keluar! Barang Aset {$bObj->nama_barang} belum dicetak label QR-nya di Manajemen Aset. Silakan cetak label QR terlebih dahulu sebelum mengeluarkan barang.")->withInput();
                                            return;
                                        }
                                    }

                                    $availableAssets = \App\Models\Aset::where('barang_id', $bId)
                                        ->where('status', 'tersedia')
                                        ->where('is_qr_printed', true)
                                        ->where('gudang_id', $gudangId)
                                        ->limit($qty)
                                        ->get();

                                    if ($availableAssets->count() < $qty) {
                                        $availableAssets = \App\Models\Aset::where('barang_id', $bId)
                                            ->where('status', 'tersedia')
                                            ->where('is_qr_printed', true)
                                            ->limit($qty)
                                            ->get();
                                    }
                                }

                                foreach ($availableAssets as $asetItem) {
                                    if ($trx->status_transaksi === 'Hold') {
                                        $asetItem->update([
                                            'status' => 'hold',
                                            'nama_pelanggan' => null,
                                            'telepon_pelanggan' => null,
                                            'alamat_pemasangan' => null,
                                            'latitude' => null,
                                            'longitude' => null,
                                            'tanggal_pemasangan' => null,
                                            'catatan' => $itemKet ?: ($request->keterangan ?? ('Dikeluarkan dari gudang (Status HOLD / Menunggu Update di Manajemen Aset) via ' . $kodeWT)),
                                        ]);

                                        \App\Models\RiwayatAset::create([
                                            'aset_id' => $asetItem->id,
                                            'aksi' => 'ditarik',
                                            'keterangan' => 'Dikeluarkan dari gudang dengan status HOLD (Menunggu Update di Manajemen Aset) via ' . $kodeWT,
                                            'user_id' => auth()->id(),
                                        ]);
                                    } else {
                                        $latInput = is_array($request->latitude) ? ($request->latitude[$index] ?? null) : $request->latitude;
                                        $lngInput = is_array($request->longitude) ? ($request->longitude[$index] ?? null) : $request->longitude;
                                        $namaPel = is_array($request->nama_pelanggan) ? ($request->nama_pelanggan[$index] ?? null) : $request->nama_pelanggan;
                                        $telpPel = is_array($request->telepon_pelanggan) ? ($request->telepon_pelanggan[$index] ?? null) : $request->telepon_pelanggan;
                                        $alamatPel = is_array($request->alamat_pemasangan) ? ($request->alamat_pemasangan[$index] ?? null) : $request->alamat_pemasangan;

                                        $lat = $latInput ?: (-6.737240 + (($asetItem->id % 10) * 0.002));
                                        $lng = $lngInput ?: (108.550712 + (($asetItem->id % 7) * 0.003));

                                        $asetItem->update([
                                            'status' => 'terpasang',
                                            'nama_pelanggan' => $namaPel ?: 'Pelanggan Lapangan',
                                            'telepon_pelanggan' => $telpPel,
                                            'alamat_pemasangan' => $alamatPel ?: 'Lokasi Pemasangan Lapangan',
                                            'latitude' => $lat,
                                            'longitude' => $lng,
                                            'tanggal_pemasangan' => now(),
                                            'catatan' => $itemKet ?: ($request->keterangan ?? ('Pemasangan melalui Transaksi Gudang Keluar ' . $kodeWT)),
                                        ]);

                                        \App\Models\RiwayatAset::create([
                                            'aset_id' => $asetItem->id,
                                            'aksi' => 'terpasang',
                                            'keterangan' => 'Pemasangan aset via Transaksi Gudang Keluar (' . $kodeWT . ') ke ' . ($namaPel ?: 'Pelanggan Lapangan'),
                                            'latitude' => $lat,
                                            'longitude' => $lng,
                                            'user_id' => auth()->id(),
                                        ]);
                                    }
                                }
                            }
                        }

                        $barang = Barang::find($bId);
                        if ($barang) {
                            $totalStok = GudangBarang::where('barang_id', $bId)->sum('stok');
                            $barang->update(['stok' => $totalStok]);
                        }
                    }
                });

                if ($errorResponse) return $errorResponse;

                if (count($generatedQrIds) > 0) {
                    session()->flash('new_qr_ids', $generatedQrIds);
                }

                if ($request->filled('req_id') && $jenisTrx === 'KELUAR') {
                    $permintaan = \App\Models\PermintaanBarang::find($request->req_id);
                    if ($permintaan && in_array($permintaan->status, ['Menunggu', 'Diproses PO'])) {
                        $permintaan->update([
                            'status' => 'Dikirim',
                            'gudang_id' => $gudangId
                        ]);
                    }
                }

                DB::commit();
                return redirect()->route('transaksi_gudang.index')->with('success', "Catatan barang ({$jenisTrx}) berhasil disimpan dengan Kode: {$kodeWT}");
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses transaksi gudang: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $transaksi = TransaksiGudang::with(['gudang', 'detailItems.barang'])->findOrFail($id);

        if ($transaksi->status_transaksi !== 'Hold') {
            return redirect()->route('transaksi_gudang.index')->with('error', 'Transaksi ini tidak dapat di-edit karena statusnya bukan Hold.');
        }

        $userList = \App\Models\User::with('wilayahPelayanan')
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();

        return view('transaksi_gudang.edit', compact('transaksi', 'userList'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = TransaksiGudang::findOrFail($id);

        if ($transaksi->status_transaksi !== 'Hold') {
            return redirect()->route('transaksi_gudang.index')->with('error', 'Transaksi ini tidak dapat di-edit.');
        }

        $request->validate([
            'keterangan' => 'required|string',
            'status_transaksi' => 'required|in:Hold,Selesai',
        ]);

        $transaksi->update([
            'keterangan' => $request->keterangan,
            'status_transaksi' => $request->status_transaksi,
        ]);

        return redirect()->route('transaksi_gudang.index')->with('success', 'Transaksi ' . $transaksi->kode_transaksi . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $transaksi = TransaksiGudang::with('detailItems')->findOrFail($id);
            $gudangId = $transaksi->gudang_id;
            $gudangTujuanId = $transaksi->gudang_tujuan_id;
            $jenisTrx = $transaksi->jenis_transaksi;
            $kodeWT = $transaksi->kode_transaksi;

            // Rollback stock changes for each detail item
            \Illuminate\Database\Eloquent\Model::withoutEvents(function () use ($transaksi, $jenisTrx, $gudangId, $gudangTujuanId) {
                foreach ($transaksi->detailItems as $detail) {
                    if ($jenisTrx === 'PINDAH') {
                        // Restore stock to source warehouse
                        $gbAsal = GudangBarang::where('gudang_id', $gudangId)
                            ->where('barang_id', $detail->barang_id)
                            ->first();
                        if ($gbAsal) {
                            $oldStokAsal = $gbAsal->stok;
                            $gbAsal->increment('stok', $detail->jumlah);
                            activity()->performedOn($gbAsal)->event('updated')->withProperties([
                                'attributes' => ['stok' => $gbAsal->stok], 'old' => ['stok' => $oldStokAsal],
                                'deskripsi_khusus' => "Stok dikembalikan akibat penghapusan Transaksi PINDAH ({$transaksi->kode_transaksi})"
                            ])->log('updated');
                        }

                        // Deduct stock from destination warehouse
                        if ($gudangTujuanId) {
                            $gbTujuan = GudangBarang::where('gudang_id', $gudangTujuanId)
                                ->where('barang_id', $detail->barang_id)
                                ->first();
                            if ($gbTujuan) {
                                $oldStokTujuan = $gbTujuan->stok;
                                $stokKurang = min($gbTujuan->stok, $detail->jumlah);
                                $gbTujuan->decrement('stok', $stokKurang);
                                activity()->performedOn($gbTujuan)->event('updated')->withProperties([
                                    'attributes' => ['stok' => $gbTujuan->stok], 'old' => ['stok' => $oldStokTujuan],
                                    'deskripsi_khusus' => "Stok dibatalkan akibat penghapusan Transaksi PINDAH ({$transaksi->kode_transaksi})"
                                ])->log('updated');
                            }
                        }
                    } else {
                        $gb = GudangBarang::where('gudang_id', $gudangId)
                            ->where('barang_id', $detail->barang_id)
                            ->first();

                        if ($gb) {
                            if ($jenisTrx === 'MASUK') {
                                // Revert incoming stock by subtracting
                                $oldStok = $gb->stok;
                                $stokKurang = min($gb->stok, $detail->jumlah);
                                $gb->decrement('stok', $stokKurang);
                                activity()->performedOn($gb)->event('updated')->withProperties([
                                    'attributes' => ['stok' => $gb->stok], 'old' => ['stok' => $oldStok],
                                    'deskripsi_khusus' => "Stok dibatalkan akibat penghapusan Transaksi MASUK ({$transaksi->kode_transaksi})"
                                ])->log('updated');
                            } else {
                                // Revert outgoing stock by adding back
                                $oldStok = $gb->stok;
                                $gb->increment('stok', $detail->jumlah);
                                activity()->performedOn($gb)->event('updated')->withProperties([
                                    'attributes' => ['stok' => $gb->stok], 'old' => ['stok' => $oldStok],
                                    'deskripsi_khusus' => "Stok dikembalikan akibat penghapusan Transaksi KELUAR ({$transaksi->kode_transaksi})"
                                ])->log('updated');
                            }
                        }
                    }

                    // Sync main Barang total stock
                    $barang = Barang::find($detail->barang_id);
                    if ($barang) {
                        $totalStok = GudangBarang::where('barang_id', $detail->barang_id)->sum('stok');
                        $barang->update(['stok' => $totalStok]);
                    }
                }

                // Delete detail items
                $transaksi->detailItems()->delete();
            });

            // Main transaction delete is logged
            $transaksi->delete();

            DB::commit();
            return redirect()->route('transaksi_gudang.index')->with('success', "Transaksi gudang ({$kodeWT}) berhasil dihapus dan stok barang telah disesuaikan!");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus transaksi gudang: ' . $e->getMessage());
        }
    }

    /**
     * Cetak Barcode / Label QR khusus untuk item dalam Transaksi Gudang
     */
    public function cetakBarcode($id)
    {
        $transaksi = TransaksiGudang::with(['detailItems.barang', 'gudang'])->findOrFail($id);

        $selectedAsets = collect();

        foreach ($transaksi->detailItems as $detail) {
            $qtyNeeded = (int) $detail->jumlah;
            if ($qtyNeeded <= 0) continue;

            // 1. Ambil aset yang BELUM dicetak terlebih dahulu (max sesuai Qty transaksi ini)
            $unprinted = \App\Models\Aset::with(['barang', 'gudang'])
                ->where('barang_id', $detail->barang_id)
                ->where('is_qr_printed', false)
                ->where(function($q) use ($transaksi) {
                    if ($transaksi->faktur_pemasok_id) {
                        $q->orWhere('faktur_pemasok_id', $transaksi->faktur_pemasok_id);
                    }
                    if ($transaksi->purchase_order_id) {
                        $q->orWhere('purchase_order_id', $transaksi->purchase_order_id);
                    }
                    $q->orWhere('catatan', 'like', '%' . $transaksi->kode_transaksi . '%');
                    $q->orWhere('gudang_id', $transaksi->gudang_id);
                })
                ->take($qtyNeeded)
                ->get();

            $selectedAsets = $selectedAsets->merge($unprinted);
            $stillNeeded = $qtyNeeded - $unprinted->count();

            // 2. Jika aset belum dicetak kurang, ambil aset terasosiasi lainnya hingga mencukupi Qty transaksi ini
            if ($stillNeeded > 0) {
                $alreadyPickedIds = $selectedAsets->pluck('id')->toArray();
                $printed = \App\Models\Aset::with(['barang', 'gudang'])
                    ->where('barang_id', $detail->barang_id)
                    ->whereNotIn('id', $alreadyPickedIds)
                    ->where(function($q) use ($transaksi) {
                        if ($transaksi->faktur_pemasok_id) {
                            $q->orWhere('faktur_pemasok_id', $transaksi->faktur_pemasok_id);
                        }
                        if ($transaksi->purchase_order_id) {
                            $q->orWhere('purchase_order_id', $transaksi->purchase_order_id);
                        }
                        $q->orWhere('catatan', 'like', '%' . $transaksi->kode_transaksi . '%');
                        $q->orWhere('gudang_id', $transaksi->gudang_id);
                    })
                    ->latest()
                    ->take($stillNeeded)
                    ->get();

                $selectedAsets = $selectedAsets->merge($printed);
            }
        }

        $asets = $selectedAsets;

        // Tandai aset yang dicetak sebagai is_qr_printed = true & perbarui status pelabelan transaksi gudang
        if ($asets->count() > 0) {
            foreach ($asets as $aset) {
                if (!$aset->is_qr_printed) {
                    $aset->update([
                        'is_qr_printed' => true,
                        'status' => 'tersedia',
                        'tanggal_cetak_qr' => now(),
                    ]);
                    AsetController::syncStokGudang($aset->gudang_id, $aset->barang_id);
                }
            }

            $totalQty = $transaksi->detailItems->sum('jumlah');
            $printedCount = \App\Models\Aset::where(function($q) use ($transaksi) {
                    if ($transaksi->faktur_pemasok_id) {
                        $q->orWhere('faktur_pemasok_id', $transaksi->faktur_pemasok_id);
                    }
                    if ($transaksi->purchase_order_id) {
                        $q->orWhere('purchase_order_id', $transaksi->purchase_order_id);
                    }
                    $q->orWhere('catatan', 'like', '%' . $transaksi->kode_transaksi . '%');
                })
                ->where('is_qr_printed', true)
                ->count();

            $statusLabel = 'pending';
            if ($printedCount >= $totalQty && $totalQty > 0) {
                $statusLabel = 'selesai';
            } else if ($printedCount > 0) {
                $statusLabel = 'sebagian';
            }

            $transaksi->update([
                'status_pelabelan' => $statusLabel,
                'barcoded_qty' => min($printedCount, $totalQty),
                'total_qty' => $totalQty
            ]);
        }

        return view('aset.cetak_qr', compact('asets', 'transaksi'));
    }
}
