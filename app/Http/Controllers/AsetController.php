<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\RiwayatAset;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\GudangBarang;
use App\Models\TransaksiGudang;
use App\Models\DetailTransaksiGudang;
use App\Services\LayananKodeOtomatis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AsetController extends Controller
{
    /**
     * Sub-Menu 1: Data & Peta Aset (Unified Table, GIS Leaflet Map & Batch Print QR)
     */
    public function index(Request $request)
    {
        $query = Aset::with(['barang', 'purchaseOrder', 'gudang', 'fakturPemasok']);

        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }

        // Filter status jika dipilih di dropdown filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search query
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_aset', 'like', "%{$search}%")
                  ->orWhere('qr_code', 'like', "%{$search}%")
                  ->orWhere('nama_aset', 'like', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('alamat_pemasangan', 'like', "%{$search}%");
            });
        }

        // Jika '-- Semua Status --' dipilih, utamakan status 'terpasang', 'rusak', dan 'maintenance' di posisi paling atas
        if (!$request->filled('status')) {
            $query->orderByRaw("CASE WHEN status = 'terpasang' THEN 0 WHEN status IN ('rusak', 'maintenance') THEN 1 ELSE 2 END");
        }

        $asets = $query->latest()->paginate(20)->withQueryString();

        // Data aset untuk Peta GIS (Aset yang memiliki koordinat, terpasang, rusak, atau maintenance)
        $mapQuery = Aset::where(function ($q) {
            $q->whereNotNull('latitude')->whereNotNull('longitude')
              ->orWhereIn('status', ['terpasang', 'rusak', 'maintenance']);
        });

        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $mapQuery->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }

        if ($request->filled('status')) {
            $mapQuery->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $mapQuery->where(function ($q) use ($search) {
                $q->where('kode_aset', 'like', "%{$search}%")
                  ->orWhere('qr_code', 'like', "%{$search}%")
                  ->orWhere('nama_aset', 'like', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('alamat_pemasangan', 'like', "%{$search}%");
            });
        }

        $mapAsets = $mapQuery->get()->map(function ($aset) {
            // Pulihkan latitude & longitude dari riwayat pemasangan/aksi terakhir jika kosong
            if (empty($aset->latitude) || empty($aset->longitude)) {
                $riwayat = RiwayatAset::where('aset_id', $aset->id)
                    ->whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->latest()
                    ->first();

                if ($riwayat) {
                    $aset->latitude = $riwayat->latitude;
                    $aset->longitude = $riwayat->longitude;
                }
            }

            // Fallback koordinat jika belum diisi agar aset terpasang/rusak tetap muncul di peta GIS
            if (empty($aset->latitude) || empty($aset->longitude)) {
                $aset->latitude = -6.737240 + (($aset->id % 10) * 0.002);
                $aset->longitude = 108.550712 + (($aset->id % 7) * 0.003);
            }

            // Pulihkan nama_pelanggan dari riwayat jika kosong (misal aset berstatus rusak/maintenance)
            if (empty($aset->nama_pelanggan)) {
                $riwayatPel = RiwayatAset::where('aset_id', $aset->id)
                    ->where('aksi', 'terpasang')
                    ->latest()
                    ->first();
                if ($riwayatPel) {
                    if (preg_match('/ke\s+([^\)\.]+)/i', $riwayatPel->keterangan, $m)) {
                        $aset->nama_pelanggan = trim($m[1]);
                    } elseif (preg_match('/pelanggan\s+([^\)\.]+)/i', $riwayatPel->keterangan, $m)) {
                        $aset->nama_pelanggan = trim($m[1]);
                    }
                }
            }

            return $aset;
        });

        // Ringkasan Statistik Seluruh Inventaris Aset
        $statsQuery = Aset::query();
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $statsQuery->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }

        $totalAset = (clone $statsQuery)->count();
        $totalTersedia = (clone $statsQuery)->where('status', 'tersedia')->count();
        $totalTerpasang = (clone $statsQuery)->where('status', 'terpasang')->count();
        $totalHold = (clone $statsQuery)->where('status', 'hold')->count();
        $totalRusak = (clone $statsQuery)->whereIn('status', ['rusak', 'maintenance'])->count();
        $totalBelumCetak = (clone $statsQuery)->where('is_qr_printed', false)->count();

        return view('aset.index', compact(
            'asets',
            'mapAsets',
            'totalAset',
            'totalTersedia',
            'totalTerpasang',
            'totalHold',
            'totalRusak',
            'totalBelumCetak'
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

            $query = Aset::with(['barang', 'purchaseOrder', 'gudang', 'fakturPemasok']);

            if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
                $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
            }

            if ($statusFilter) {
                if ($statusFilter === 'rusak') {
                    $query->whereIn('status', ['rusak', 'maintenance']);
                } else {
                    $query->where('status', $statusFilter);
                }
            }

            if ($searchValue !== '') {
                $query->where(function ($q) use ($searchValue) {
                    $q->where('kode_aset', 'like', "%{$searchValue}%")
                      ->orWhere('qr_code', 'like', "%{$searchValue}%")
                      ->orWhere('nama_aset', 'like', "%{$searchValue}%")
                      ->orWhere('nama_pelanggan', 'like', "%{$searchValue}%")
                      ->orWhere('alamat_pemasangan', 'like', "%{$searchValue}%");
                });
            }

            $totalRecords = Aset::count();
            $totalFiltered = $query->count();

            $orderParam = $request->input('order');
            $orderColIdx = null;
            $orderDir = 'desc';
            if (is_array($orderParam) && isset($orderParam[0])) {
                $orderColIdx = isset($orderParam[0]['column']) ? intval($orderParam[0]['column']) : null;
                $orderDir = (isset($orderParam[0]['dir']) && strtolower($orderParam[0]['dir']) === 'asc') ? 'asc' : 'desc';
            }

            $colMap = [
                0 => 'kode_aset',
                1 => 'nama_aset',
                2 => 'status',
                3 => 'nama_pelanggan',
                4 => 'gudang_id',
            ];

            if ($orderColIdx !== null && isset($colMap[$orderColIdx])) {
                $query->orderBy($colMap[$orderColIdx], $orderDir);
            } else {
                if (!$statusFilter) {
                    $query->orderByRaw("CASE WHEN status = 'terpasang' THEN 0 WHEN status IN ('rusak', 'maintenance') THEN 1 ELSE 2 END");
                }
                $query->latest('id');
            }

            $asets = $query->skip($start)->take($length)->get();

            $data = [];
            foreach ($asets as $aset) {
                // Col 0: Kode Aset & QR Code
                $col0 = '<div class="font-mono font-extrabold text-slate-900 text-xs">' . e($aset->kode_aset) . '</div>'
                      . '<div class="inline-flex items-center gap-1.5 text-[10px] font-mono font-bold text-emerald-800 bg-emerald-50 border border-emerald-200/80 px-2 py-0.5 rounded-md mt-1">'
                      . '<i class="fa-solid fa-qrcode text-[9px] text-emerald-600"></i> '
                      . '<span>' . e($aset->qr_code) . '</span>'
                      . '</div>';

                // Col 1: Nama Aset & Barang
                $poAsal = $aset->purchaseOrder ? e($aset->purchaseOrder->kode_po) : '-';
                $col1 = '<div class="font-bold text-slate-900 text-xs">' . e($aset->nama_aset) . '</div>'
                      . '<div class="text-[11px] text-slate-500 font-medium mt-0.5">PO Asal: ' . $poAsal . '</div>';

                // Col 2: Status
                if ($aset->status === 'tersedia') {
                    $col2 = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-800 border border-emerald-300/80 text-[11px] font-bold rounded-lg whitespace-nowrap shadow-2xs">'
                          . '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> '
                          . '<span>Tersedia (Gudang)</span>'
                          . '</span>';
                } elseif ($aset->status === 'terpasang') {
                    $col2 = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-sky-50 text-sky-800 border border-sky-300/80 text-[11px] font-bold rounded-lg whitespace-nowrap shadow-2xs">'
                          . '<span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> '
                          . '<span>Terpasang (Pelanggan)</span>'
                          . '</span>';
                } elseif ($aset->status === 'hold') {
                    $col2 = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 text-amber-900 border border-amber-300/90 text-[11px] font-bold rounded-lg whitespace-nowrap shadow-2xs">'
                          . '<span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> '
                          . '<span>Hold (Menunggu Update)</span>'
                          . '</span>';
                } else {
                    $col2 = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-rose-50 text-rose-800 border border-rose-300/80 text-[11px] font-bold rounded-lg whitespace-nowrap shadow-2xs">'
                          . '<span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> '
                          . '<span>' . strtoupper(e($aset->status)) . '</span>'
                          . '</span>';
                }

                // Col 3: Lokasi / Pelanggan
                if ($aset->status === 'terpasang' && $aset->nama_pelanggan) {
                    $gpsText = '';
                    if ($aset->latitude && $aset->longitude) {
                        $gpsText = '<div class="text-[10px] font-mono text-emerald-700 font-bold mt-0.5">GPS: ' . number_format($aset->latitude, 5) . ', ' . number_format($aset->longitude, 5) . '</div>';
                    }
                    $col3 = '<div class="font-bold text-slate-900 text-xs flex items-center gap-1.5">'
                          . '<i class="fa-solid fa-user text-slate-400 text-[10px]"></i> '
                          . '<span>' . e($aset->nama_pelanggan) . '</span>'
                          . '</div>'
                          . '<div class="text-[11px] text-slate-500 truncate font-medium mt-0.5">'
                          . '<i class="fa-solid fa-location-dot text-rose-500 text-[10px]"></i> '
                          . e($aset->alamat_pemasangan)
                          . '</div>'
                          . $gpsText;
                } elseif ($aset->status === 'hold') {
                    $col3 = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50/90 text-amber-900 border border-amber-200/90 rounded-lg text-[11px] font-bold shadow-2xs">'
                          . '<i class="fa-solid fa-clock text-amber-600 text-[10px]"></i> '
                          . '<span>Belum Dipasang (Status Hold)</span>'
                          . '</span>';
                } else {
                    $col3 = '<span class="text-slate-400 italic text-[11px]">- Di Gudang -</span>';
                }

                // Col 4: Gudang Asal
                $namaGudang = $aset->gudang ? e($aset->gudang->nama_gudang) : 'Gudang Utama';
                $col4 = '<span class="font-semibold text-slate-700 text-xs">' . $namaGudang . '</span>';

                // Col 5: Aksi
                $col5 = '<div class="flex items-center justify-center gap-1.5">';
                
                $showUrl = route('aset.show', $aset->id);
                $col5 .= '<a href="' . $showUrl . '" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Lihat Detail Lengkap Aset">'
                       . '<i class="fa-solid fa-eye text-xs"></i></a>';

                if ($aset->is_qr_printed && auth()->user()->can('kelola_aset')) {
                    $cetakUrl = route('aset.cetak_qr', ['ids' => $aset->id]);
                    $col5 .= '<a href="' . $cetakUrl . '" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap btn-cetak-barcode-modal" title="Cetak Ulang Label QR Code">'
                           . '<i class="fa-solid fa-qrcode text-xs"></i></a>';
                }

                if ($aset->status === 'hold' && auth()->user()->can('kelola_aset')) {
                    $pasangUrl = route('aset.form_pemasangan_hold', $aset->id);
                    $col5 .= '<a href="' . $pasangUrl . '" class="inline-flex items-center gap-1.5 px-2.5 h-8 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-300/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap active:scale-98" title="Input Pemasangan Aset">'
                           . '<i class="fa-solid fa-location-dot text-amber-600 text-xs"></i> <span>Pasang</span></a>';
                }

                if ($aset->status === 'terpasang' && auth()->user()->can('kelola_aset')) {
                    $pasangUrl = route('aset.pemasangan', ['qr_code' => $aset->qr_code]);
                    $col5 .= '<a href="' . $pasangUrl . '" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Kelola Aset Lapangan">'
                           . '<i class="fa-solid fa-arrow-right-arrow-left text-xs"></i></a>';
                }
                $col5 .= '</div>';

                $data[] = [
                    $col0,
                    $col1,
                    $col2,
                    $col3,
                    $col4,
                    $col5
                ];
            }

            return response()->json([
                'draw' => $draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalFiltered,
                'data' => $data
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'draw' => intval($request->input('draw', 1)),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sub-Menu 2: Pemasangan & Penarikan Aset (Scan QR & Transaksi Mutasi)
     */
    public function pemasangan(Request $request)
    {
        $selectedAset = null;
        if ($request->filled('qr_code')) {
            $selectedAset = Aset::with(['barang', 'gudang', 'riwayat.user'])
                ->where('qr_code', $request->qr_code)
                ->orWhere('kode_aset', $request->qr_code)
                ->first();
        }

        $riwayats = RiwayatAset::with(['aset', 'user'])
            ->latest('created_at')
            ->limit(20)
            ->get();

        return view('aset.pemasangan', compact('selectedAset', 'riwayats'));
    }

    /**
     * Process Pemasangan Aset ke Pelanggan
     */
    public function storePemasangan(Request $request)
    {
        $request->validate([
            'aset_id' => 'required|exists:asets,id',
            'nama_pelanggan' => 'required|string|max:255',
            'telepon_pelanggan' => 'nullable|string|max:50',
            'alamat_pemasangan' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'catatan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $aset = Aset::findOrFail($request->aset_id);

            if ($aset->status === 'pending' || !$aset->is_qr_printed) {
                return redirect()->back()->with('error', 'Aset masih berstatus Pending (Belum Cetak QR). Cetak label stiker QR terlebih dahulu sebelum melakukan pemasangan.');
            }

            $lat = $request->latitude ?: (-6.737240 + (($aset->id % 10) * 0.002));
            $lng = $request->longitude ?: (108.550712 + (($aset->id % 7) * 0.003));

            $aset->update([
                'status' => 'terpasang',
                'nama_pelanggan' => $request->nama_pelanggan,
                'telepon_pelanggan' => $request->telepon_pelanggan,
                'alamat_pemasangan' => $request->alamat_pemasangan,
                'latitude' => $lat,
                'longitude' => $lng,
                'tanggal_pemasangan' => now(),
                'catatan' => $request->catatan,
            ]);

            RiwayatAset::create([
                'aset_id' => $aset->id,
                'aksi' => 'terpasang',
                'keterangan' => 'Terpasang pada pelanggan ' . $request->nama_pelanggan . ' (' . $request->alamat_pemasangan . ')',
                'latitude' => $lat,
                'longitude' => $lng,
                'user_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->route('aset.pemasangan', ['qr_code' => $aset->qr_code])
                ->with('success', 'Aset ' . $aset->kode_aset . ' berhasil dipasang pada pelanggan ' . $request->nama_pelanggan . '!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses pemasangan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Tampilan Halaman Khusus Form Pemasangan Aset Hold
     */
    public function formPemasanganHold($id)
    {
        $aset = Aset::with(['barang', 'gudang', 'purchaseOrder'])->findOrFail($id);

        return view('aset.pasang_hold', compact('aset'));
    }

    /**
     * Update Pemasangan untuk Aset berstatus Hold
     */
    public function updatePemasanganHold(Request $request, $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'telepon_pelanggan' => 'nullable|string|max:50',
            'alamat_pemasangan' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'catatan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $aset = Aset::findOrFail($id);

            $lat = $request->latitude ?: (-6.737240 + (($aset->id % 10) * 0.002));
            $lng = $request->longitude ?: (108.550712 + (($aset->id % 7) * 0.003));

            $aset->update([
                'status' => 'terpasang',
                'nama_pelanggan' => $request->nama_pelanggan,
                'telepon_pelanggan' => $request->telepon_pelanggan,
                'alamat_pemasangan' => $request->alamat_pemasangan,
                'latitude' => $lat,
                'longitude' => $lng,
                'tanggal_pemasangan' => now(),
                'catatan' => $request->catatan ?: $aset->catatan,
            ]);

            RiwayatAset::create([
                'aset_id' => $aset->id,
                'aksi' => 'terpasang',
                'keterangan' => 'Pemasangan dari status HOLD ke pelanggan ' . $request->nama_pelanggan . ' (' . $request->alamat_pemasangan . ')',
                'latitude' => $lat,
                'longitude' => $lng,
                'user_id' => Auth::id(),
            ]);

            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aset ' . $aset->kode_aset . ' berhasil diperbarui dan dipasang pada pelanggan ' . $request->nama_pelanggan . '!'
                ]);
            }

            return redirect()->route('aset.index')
                ->with('success', 'Aset ' . $aset->kode_aset . ' berhasil diperbarui dan dipasang pada pelanggan ' . $request->nama_pelanggan . '!');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui pemasangan: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Gagal memperbarui pemasangan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Process Penarikan Aset Kembali ke Gudang
     */
    public function kembalikan(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $aset = Aset::findOrFail($id);

            $pelangganLama = $aset->nama_pelanggan ?: 'Pelanggan';
            $gudangId = $aset->gudang_id ?: (Gudang::first()->id ?? null);
            $barangId = $aset->barang_id;

            $aset->update([
                'status' => 'tersedia',
                'nama_pelanggan' => null,
                'telepon_pelanggan' => null,
                'alamat_pemasangan' => null,
                'latitude' => null,
                'longitude' => null,
                'tanggal_pemasangan' => null,
            ]);

            RiwayatAset::create([
                'aset_id' => $aset->id,
                'aksi' => 'ditarik',
                'keterangan' => 'Penarikan aset dari ' . $pelangganLama . ' kembali ke gudang.',
                'user_id' => Auth::id(),
            ]);

            // CATAT KE RIWAYAT CATATAN BARANG (TRANSAKSI GUDANG - BARANG MASUK)
            $kodeWT = LayananKodeOtomatis::buatKodeWT();
            $catatanGudang = 'Pengembalian barang (' . $aset->kode_aset . ' - ' . $aset->nama_aset . ') dari pelanggan ' . $pelangganLama;
            if ($request->filled('catatan')) {
                $catatanGudang .= '. Catatan: ' . $request->catatan;
            }

            if ($gudangId && $barangId) {
                $trx = TransaksiGudang::create([
                    'kode_transaksi' => $kodeWT,
                    'gudang_id' => $gudangId,
                    'jenis_transaksi' => 'MASUK',
                    'tanggal_transaksi' => now(),
                    'keterangan' => $catatanGudang,
                ]);

                DetailTransaksiGudang::create([
                    'transaksi_gudang_id' => $trx->id,
                    'barang_id' => $barangId,
                    'jumlah' => 1,
                    'keterangan_item' => 'Pengembalian barang ' . $aset->kode_aset . ' dari pelanggan ' . $pelangganLama,
                ]);

                // Update stok di GudangBarang & sync total stok Barang
                $gb = GudangBarang::firstOrCreate(
                    ['gudang_id' => $gudangId, 'barang_id' => $barangId],
                    ['stok_awal' => 0, 'stok' => 0, 'stok_minimum' => 5, 'harga_beli' => 0]
                );
                $gb->increment('stok', 1);

                $barang = Barang::find($barangId);
                if ($barang) {
                    $totalStok = GudangBarang::where('barang_id', $barangId)->sum('stok');
                    $barang->update(['stok' => $totalStok]);
                }
            }

            DB::commit();
            return redirect()->route('aset.pemasangan', ['qr_code' => $aset->qr_code])
                ->with('success', 'Aset ' . $aset->kode_aset . ' berhasil ditarik kembali ke gudang dan dicatat dalam Riwayat Catatan Barang (' . $kodeWT . ').');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses penarikan aset: ' . $e->getMessage());
        }
    }

    /**
     * Process Tandai Rusak / Maintenance
     */
    public function tandaiRusak(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:rusak,maintenance',
            'catatan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $aset = Aset::findOrFail($id);
            $newStatus = $request->status;
            $pelangganLama = $aset->nama_pelanggan;
            $isTerpasang = ($aset->status === 'terpasang');

            $aset->update([
                'status' => $newStatus,
                'nama_pelanggan' => $aset->nama_pelanggan,
                'telepon_pelanggan' => $aset->telepon_pelanggan,
                'alamat_pemasangan' => $aset->alamat_pemasangan,
                'latitude' => $aset->latitude,
                'longitude' => $aset->longitude,
                'tanggal_pemasangan' => $aset->tanggal_pemasangan,
                'catatan' => $request->catatan ?: $aset->catatan,
            ]);

            RiwayatAset::create([
                'aset_id' => $aset->id,
                'aksi' => $newStatus === 'rusak' ? 'rusak' : 'maintenance',
                'keterangan' => 'Status aset diubah menjadi ' . strtoupper($newStatus) . ($isTerpasang ? (' (Pengembalian/Perbaikan dari pelanggan ' . ($pelangganLama ?: 'Pelanggan') . ')') : '') . '. Catatan: ' . ($request->catatan ?: '-'),
                'latitude' => $aset->latitude,
                'longitude' => $aset->longitude,
                'user_id' => Auth::id(),
            ]);

            // Jika sebelumnya terpasang di pelanggan, catat juga pengembalian ke Riwayat Catatan Barang (Transaksi Gudang)
            if ($isTerpasang && $aset->barang_id) {
                $gudangId = $aset->gudang_id ?: (Gudang::first()->id ?? null);
                $kodeWT = LayananKodeOtomatis::buatKodeWT();
                $catatanGudang = 'Pengembalian barang (' . $aset->kode_aset . ' - ' . $aset->nama_aset . ') dari pelanggan ' . ($pelangganLama ?: 'Pelanggan') . ' (Kondisi: ' . strtoupper($newStatus) . ')';
                if ($request->filled('catatan')) {
                    $catatanGudang .= '. Catatan: ' . $request->catatan;
                }

                if ($gudangId) {
                    $trx = TransaksiGudang::create([
                        'kode_transaksi' => $kodeWT,
                        'gudang_id' => $gudangId,
                        'jenis_transaksi' => 'MASUK',
                        'tanggal_transaksi' => now(),
                        'keterangan' => $catatanGudang,
                    ]);

                    DetailTransaksiGudang::create([
                        'transaksi_gudang_id' => $trx->id,
                        'barang_id' => $aset->barang_id,
                        'jumlah' => 1,
                        'keterangan_item' => 'Pengembalian barang ' . $aset->kode_aset . ' dari pelanggan (' . strtoupper($newStatus) . ')',
                    ]);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Status Aset ' . $aset->kode_aset . ' berhasil diperbarui menjadi ' . strtoupper($newStatus) . '.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengubah status aset: ' . $e->getMessage());
        }
    }

    /**
     * API JSON Search Aset via QR Code
     */
    public function scanQr(Request $request)
    {
        $code = trim($request->get('code', ''));
        if (!$code) {
            return response()->json(['success' => false, 'message' => 'Kode QR kosong'], 400);
        }

        $aset = Aset::with(['barang', 'gudang'])
            ->where('qr_code', $code)
            ->orWhere('kode_aset', $code)
            ->first();

        if (!$aset) {
            return response()->json(['success' => false, 'message' => 'Data Aset tidak ditemukan untuk kode: ' . $code], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $aset
        ]);
    }

    /**
     * Cetak Label QR Code Massal (Batch Print View)
     */
    public function cetakQr(Request $request)
    {
        $ids = $request->input('ids', []);
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }

        if (!empty($ids)) {
            $asets = Aset::with(['barang', 'gudang'])->whereIn('id', $ids)->get();
        } else {
            $asets = Aset::with(['barang', 'gudang'])->latest()->limit(20)->get();
        }

        // Otomatis tandai aset yang diprint sebagai is_qr_printed = true & sinkronkan stok gudang
        if ($asets->count() > 0) {
            $this->processQrPrinted($asets->pluck('id')->toArray());
        }

        return view('aset.cetak_qr', compact('asets'));
    }

    /**
     * Endpoint Ajax untuk Menandai Aset Sudah Dicetak
     */
    public function markQrPrinted(Request $request)
    {
        $ids = $request->input('ids', []);
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }

        if (!empty($ids)) {
            $this->processQrPrinted($ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status cetak QR aset berhasil diperbarui dan stok gudang tersinkronisasi.'
        ]);
    }

    /**
     * Internal Helper untuk Memproses Pelabelan Barcode & Sinkronisasi Stok Gudang
     */
    private function processQrPrinted($ids)
    {
        if (empty($ids)) return;

        $unprintedAsets = Aset::whereIn('id', $ids)
            ->where('is_qr_printed', false)
            ->get();

        foreach ($unprintedAsets as $aset) {
            $aset->update([
                'is_qr_printed' => true,
                'status' => 'tersedia',
                'tanggal_cetak_qr' => now(),
            ]);

            // Increment GudangBarang stock & calculate price
            $gudangId = $aset->gudang_id;
            $barangId = $aset->barang_id;

            if ($gudangId && $barangId) {
                // Get unit purchase price from DetailFakturPemasok or DetailPurchaseOrder
                $unitPrice = 0;
                if ($aset->faktur_pemasok_id) {
                    $detailFaktur = \App\Models\DetailFakturPemasok::where('faktur_pemasok_id', $aset->faktur_pemasok_id)
                        ->where('barang_id', $aset->barang_id)
                        ->first();
                    if ($detailFaktur && $detailFaktur->harga_satuan > 0) {
                        $unitPrice = (float) $detailFaktur->harga_satuan;
                    }
                }
                if ($unitPrice <= 0 && $aset->purchase_order_id) {
                    $detailPo = \App\Models\DetailPurchaseOrder::where('purchase_order_id', $aset->purchase_order_id)
                        ->where('barang_id', $aset->barang_id)
                        ->first();
                    if ($detailPo && $detailPo->harga_satuan > 0) {
                        $unitPrice = (float) $detailPo->harga_satuan;
                    }
                }
                if ($unitPrice <= 0 && $aset->barang) {
                    $unitPrice = (float) ($aset->barang->harga_beli ?? 0);
                }

                $gb = GudangBarang::firstOrCreate(
                    ['gudang_id' => $gudangId, 'barang_id' => $barangId],
                    [
                        'stok_awal' => 0, 
                        'stok' => 0, 
                        'stok_minimum' => 5, 
                        'harga_beli' => $unitPrice,
                        'harga_beli_terakhir' => $unitPrice
                    ]
                );
                $gb->increment('stok', 1);

                if ($unitPrice > 0 && ((float)$gb->harga_beli == 0 || (float)$gb->harga_beli != $unitPrice)) {
                    $gb->update([
                        'harga_beli' => $unitPrice,
                        'harga_beli_terakhir' => $unitPrice
                    ]);
                }

                $barang = Barang::find($barangId);
                if ($barang) {
                    if ($unitPrice > 0 && ((float)$barang->harga_beli == 0 || (float)$barang->harga_beli != $unitPrice)) {
                        $barang->update([
                            'harga_beli' => $unitPrice,
                            'harga_beli_terakhir' => $unitPrice
                        ]);
                    }
                }

                self::syncStokGudang($gudangId, $barangId);
            }

            // Update TransaksiGudang barcoded_qty & status_pelabelan
            if ($aset->faktur_pemasok_id) {
                $trx = TransaksiGudang::where('faktur_pemasok_id', $aset->faktur_pemasok_id)
                    ->where('jenis_transaksi', 'MASUK')
                    ->latest()
                    ->first();

                if ($trx) {
                    $trx->increment('barcoded_qty', 1);
                    $trx->refresh();
                    if ($trx->barcoded_qty >= $trx->total_qty) {
                        $trx->update(['status_pelabelan' => 'selesai']);
                    } else {
                        $trx->update(['status_pelabelan' => 'pending']);
                    }
                }
            }

            if ($aset->purchase_order_id && $aset->purchaseOrder && $aset->purchaseOrder->status !== 'selesai') {
                $aset->purchaseOrder->update(['status' => 'selesai']);
            }
        }
    }

    /**
     * Detail Halaman Aset (Non-Popup Dedicated Detail View)
     */
    public function show($id)
    {
        $query = Aset::with(['barang', 'purchaseOrder', 'gudang', 'fakturPemasok', 'riwayat.user']);
        if (!auth()->user()->hasRole('Super Admin') && auth()->user()->wilayah_pelayanan_id) {
            $query->where('wilayah_pelayanan_id', auth()->user()->wilayah_pelayanan_id);
        }
        $aset = $query->findOrFail($id);

        return view('aset.show', compact('aset'));
    }

    /**
     * Synchronize warehouse stock for asset items dynamically based on printed available assets
     */
    public static function syncStokGudang($gudangId, $barangId)
    {
        if (!$gudangId || !$barangId) return;

        $barang = Barang::find($barangId);
        if (!$barang) return;

        $tipeItem = $barang->tipe_item ?? 'stok';
        if ($tipeItem === 'aset') {
            $countPrinted = Aset::where('gudang_id', $gudangId)
                ->where('barang_id', $barangId)
                ->where('is_qr_printed', true)
                ->where('status', 'tersedia')
                ->count();

            $gb = GudangBarang::firstOrCreate(
                ['gudang_id' => $gudangId, 'barang_id' => $barangId],
                [
                    'stok_awal' => 0,
                    'stok' => 0,
                    'stok_minimum' => 5,
                    'harga_beli' => $barang->harga_beli ?? 0,
                    'harga_beli_terakhir' => $barang->harga_beli_terakhir ?? 0,
                    'lokasi_rak' => 'Utama'
                ]
            );

            $gb->update(['stok' => $countPrinted]);
        }

        $totalStok = GudangBarang::where('barang_id', $barangId)->sum('stok');
        $barang->update(['stok' => $totalStok]);
    }
}
