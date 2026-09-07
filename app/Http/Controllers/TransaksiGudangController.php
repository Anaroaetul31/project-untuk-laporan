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

class TransaksiGudangController extends Controller
{
    public function index()
    {
        $transaksiGudang = TransaksiGudang::with(['gudang', 'gudangTujuan', 'detailItems.barang', 'purchaseOrder', 'fakturPemasok'])
            ->latest('tanggal_transaksi')
            ->paginate(15);

        $gudangList = Gudang::with('barangs')->orderBy('nama_gudang', 'asc')->get();
        $barangList = Barang::orderBy('nama_barang', 'asc')->get();

        // Calculate summary metrics across all gudangs
        $totalStok = GudangBarang::sum('stok');
        // Low stock: count items with stok > 0 AND stok <= stok_minimum
        $stokMenipisCount = GudangBarang::where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum')->count();

        $mutasiMasukHariIni = DetailTransaksiGudang::whereHas('transaksiGudang', function($q) {
            $q->whereDate('tanggal_transaksi', now()->today())
              ->where('jenis_transaksi', 'MASUK');
        })->sum('jumlah');

        $mutasiKeluarHariIni = DetailTransaksiGudang::whereHas('transaksiGudang', function($q) {
            $q->whereDate('tanggal_transaksi', now()->today())
              ->where('jenis_transaksi', 'KELUAR');
        })->sum('jumlah');

        $mutasiPindahHariIni = DetailTransaksiGudang::whereHas('transaksiGudang', function($q) {
            $q->whereDate('tanggal_transaksi', now()->today())
              ->where('jenis_transaksi', 'PINDAH');
        })->sum('jumlah');

        $belmCetakBarcodeCount = \App\Models\Aset::where('is_qr_printed', false)->count();
        $belmTerpasangCount = \App\Models\Aset::where('status', '!=', 'terpasang')->count();

        $unprintedAsets = \App\Models\Aset::with(['barang', 'gudang', 'purchaseOrder', 'fakturPemasok'])
            ->where('is_qr_printed', false)
            ->latest()
            ->get();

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

    public function create()
    {
        $gudangList = Gudang::with(['barangs.asets' => function($q) {
            $q->where('status', 'tersedia')->where('is_qr_printed', true)->orderBy('id', 'asc');
        }])->orderBy('nama_gudang', 'asc')->get();

        $barangList = Barang::with(['asets' => function($q) {
            $q->where('status', 'tersedia')->where('is_qr_printed', true)->orderBy('id', 'asc');
        }])->orderBy('nama_barang', 'asc')->get();

        $nextKodeWT = LayananKodeOtomatis::buatKodeWT();

        return view('transaksi_gudang.create', compact('gudangList', 'barangList', 'nextKodeWT'));
    }

    public function show($id)
    {
        $transaksi = TransaksiGudang::with(['gudang', 'gudangTujuan', 'detailItems.barang'])->findOrFail($id);

        $asets = \App\Models\Aset::with(['barang', 'gudang'])
            ->where(function($q) use ($transaksi) {
                if ($transaksi->faktur_pemasok_id) {
                    $q->orWhere('faktur_pemasok_id', $transaksi->faktur_pemasok_id);
                }
                if ($transaksi->purchase_order_id) {
                    $q->orWhere('purchase_order_id', $transaksi->purchase_order_id);
                }
                $q->orWhere('catatan', 'like', '%' . $transaksi->kode_transaksi . '%');
            })
            ->get();

        if ($asets->isEmpty()) {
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
                \Illuminate\Database\Eloquent\Model::withoutEvents(function () use ($request, $trxPindah, $gudangId, $gudangTujuanId, &$errorResponse, $gudangAsal) {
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
                        $gbAsal->decrement('stok', $qty);
                        $gbTujuan->increment('stok', $qty);

                        // Sync main barang total stock across all warehouses
                        $barang = Barang::find($bId);
                        if ($barang) {
                            $totalStok = GudangBarang::where('barang_id', $bId)->sum('stok');
                            $barang->update(['stok' => $totalStok]);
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
                            $gb->increment('stok', $qty);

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

                                    $aset = \App\Models\Aset::create([
                                        'kode_aset' => $kodeAset,
                                        'qr_code' => $qrCode,
                                        'nama_aset' => $bObj->nama_barang,
                                        'barang_id' => $bId,
                                        'gudang_id' => $gudangId,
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
                            $gb->decrement('stok', $qty);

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

                DB::commit();
                return redirect()->route('transaksi_gudang.index')->with('success', "Catatan barang ({$jenisTrx}) berhasil disimpan dengan Kode: {$kodeWT}");
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses transaksi gudang: ' . $e->getMessage())->withInput();
        }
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
                            $gbAsal->increment('stok', $detail->jumlah);
                        }

                        // Deduct stock from destination warehouse
                        if ($gudangTujuanId) {
                            $gbTujuan = GudangBarang::where('gudang_id', $gudangTujuanId)
                                ->where('barang_id', $detail->barang_id)
                                ->first();
                            if ($gbTujuan) {
                                $stokKurang = min($gbTujuan->stok, $detail->jumlah);
                                $gbTujuan->decrement('stok', $stokKurang);
                            }
                        }
                    } else {
                        $gb = GudangBarang::where('gudang_id', $gudangId)
                            ->where('barang_id', $detail->barang_id)
                            ->first();

                        if ($gb) {
                            if ($jenisTrx === 'MASUK') {
                                // Revert incoming stock by subtracting
                                $stokKurang = min($gb->stok, $detail->jumlah);
                                $gb->decrement('stok', $stokKurang);
                            } else {
                                // Revert outgoing stock by adding back
                                $gb->increment('stok', $detail->jumlah);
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
