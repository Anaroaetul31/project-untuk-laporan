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
        // Query seluruh inventaris aset (Termasuk yang tersedia di gudang)
        $query = Aset::with(['barang', 'purchaseOrder', 'gudang', 'fakturPemasok']);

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
        $totalAset = Aset::count();
        $totalTersedia = Aset::where('status', 'tersedia')->count();
        $totalTerpasang = Aset::where('status', 'terpasang')->count();
        $totalRusak = Aset::whereIn('status', ['rusak', 'maintenance'])->count();
        $totalBelumCetak = Aset::where('is_qr_printed', false)->count();

        return view('aset.index', compact(
            'asets',
            'mapAsets',
            'totalAset',
            'totalTersedia',
            'totalTerpasang',
            'totalRusak',
            'totalBelumCetak'
        ));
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
        $aset = Aset::with(['barang', 'purchaseOrder', 'gudang', 'fakturPemasok', 'riwayat.user'])
            ->findOrFail($id);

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
