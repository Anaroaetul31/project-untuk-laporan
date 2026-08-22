<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\GudangBarang;
use App\Models\FakturPemasok;
use App\Models\DetailFakturPemasok;
use App\Models\PurchaseOrder;
use App\Models\TransaksiGudang;
use App\Models\DetailTransaksiGudang;
use App\Services\LayananKodeOtomatis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FakturPemasokController extends Controller
{
    public function index()
    {
        // Sync legacy/existing faktur total_harga with PO calculation (Subtotal - Diskon + Ongkir + PPN)
        $allFakturs = FakturPemasok::with(['purchaseOrder', 'detailItems'])->get();
        foreach ($allFakturs as $f) {
            if ($f->purchaseOrder) {
                $po = $f->purchaseOrder;
                $subtotalFaktur = (float) $f->detailItems->sum('subtotal');
                
                if (abs($subtotalFaktur - (float) $po->subtotal) < 0.01) {
                    $calculatedTotal = (float) $po->total_harga;
                } else {
                    $diskon = (float) ($po->diskon ?? 0);
                    $ongkir = (float) ($po->ongkir ?? 0);
                    $nilaiPpn = 0;

                    if ($po->kena_ppn) {
                        $persenPpn = (float) ($po->persen_ppn ?? 11);
                        $tipePpn = $po->tipe_ppn ?? 'sesudah_diskon';
                        $dasarPpn = ($tipePpn === 'sebelum_diskon') ? $subtotalFaktur : max(0, $subtotalFaktur - $diskon);
                        $nilaiPpn = round(($dasarPpn * $persenPpn) / 100);
                    }

                    $calculatedTotal = max(0, $subtotalFaktur - $diskon) + $ongkir + $nilaiPpn;
                }

                if (abs($f->total_harga - $calculatedTotal) > 0.01) {
                    $f->update(['total_harga' => $calculatedTotal]);
                }
            }
        }

        $fakturPemasok = FakturPemasok::with(['purchaseOrder.pemasok', 'detailItems.barang'])
            ->latest('tanggal_faktur')
            ->paginate(15);

        // Calculate summary metrics
        $totalFakturCount = $fakturPemasok->total();
        $belumDibayarCount = FakturPemasok::where('status_pembayaran', '!=', 'lunas')->count();
        $fakturLunasCount = FakturPemasok::where('status_pembayaran', 'lunas')->count();
        $totalTagihanNilai = FakturPemasok::where('status_pembayaran', '!=', 'lunas')->sum('total_harga');

        $fakturList = $fakturPemasok;

        return view('faktur_pemasok.index', compact(
            'fakturPemasok',
            'fakturList',
            'totalFakturCount',
            'belumDibayarCount',
            'fakturLunasCount',
            'totalTagihanNilai'
        ));
    }

    public function create()
    {
        $purchaseOrders = PurchaseOrder::where('status', '!=', 'selesai')
            ->with(['pemasok', 'detailItems.barang'])
            ->latest('tanggal_po')
            ->get();

        $kodeFaktur = LayananKodeOtomatis::buatKodeFaktur();
        $gudangList = Gudang::orderBy('nama_gudang', 'asc')->get();

        return view('faktur_pemasok.create', compact('purchaseOrders', 'kodeFaktur', 'gudangList'));
    }

    public function show($id)
    {
        $faktur = FakturPemasok::with(['purchaseOrder.pemasok', 'detailItems.barang'])->findOrFail($id);

        if ($faktur->purchaseOrder) {
            $po = $faktur->purchaseOrder;
            $subtotalFaktur = (float) $faktur->detailItems->sum('subtotal');
            
            if (abs($subtotalFaktur - (float) $po->subtotal) < 0.01) {
                $calculatedTotal = (float) $po->total_harga;
            } else {
                $diskon = (float) ($po->diskon ?? 0);
                $ongkir = (float) ($po->ongkir ?? 0);
                $nilaiPpn = 0;

                if ($po->kena_ppn) {
                    $persenPpn = (float) ($po->persen_ppn ?? 11);
                    $tipePpn = $po->tipe_ppn ?? 'sesudah_diskon';
                    $dasarPpn = ($tipePpn === 'sebelum_diskon') ? $subtotalFaktur : max(0, $subtotalFaktur - $diskon);
                    $nilaiPpn = round(($dasarPpn * $persenPpn) / 100);
                }

                $calculatedTotal = max(0, $subtotalFaktur - $diskon) + $ongkir + $nilaiPpn;
            }

            if (abs($faktur->total_harga - $calculatedTotal) > 0.01) {
                $faktur->update(['total_harga' => $calculatedTotal]);
                $faktur->refresh();
            }
        }

        return view('faktur_pemasok.show', compact('faktur'));
    }

    public function getDetailPo($id)
    {
        $po = PurchaseOrder::with(['pemasok', 'detailItems.barang'])->find($id);

        if (!$po) {
            return response()->json(['error' => 'PO tidak ditemukan'], 404);
        }

        return response()->json([
            'id' => $po->id,
            'kode_po' => $po->kode_po,
            'gudang_id' => $po->gudang_id,
            'metode_pembayaran' => $po->metode_pembayaran,
            'subtotal' => $po->subtotal,
            'diskon' => $po->diskon,
            'ongkir' => $po->ongkir,
            'kena_ppn' => $po->kena_ppn,
            'persen_ppn' => $po->persen_ppn,
            'nilai_ppn' => $po->nilai_ppn,
            'tipe_ppn' => $po->tipe_ppn,
            'total_harga' => $po->total_harga,
            'catatan' => $po->catatan,
            'pemasok' => $po->pemasok,
            'detail_items' => $po->detailItems,
        ]);
    }

    public function store(Request $request)
    {
        // Sanitize formatted rupiah prices before validation
        if ($request->has('harga_satuan') && is_array($request->harga_satuan)) {
            $cleanedPrices = array_map(function($val) {
                $clean = preg_replace('/[^\d]/', '', (string)$val);
                return $clean !== '' ? (float)$clean : 0;
            }, $request->harga_satuan);
            $request->merge(['harga_satuan' => $cleanedPrices]);
        }

        $request->validate([
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'nomor_faktur_toko' => 'nullable|string|max:255',
            'tanggal_faktur' => 'required|date',
            'file_faktur' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:10240',
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:barang,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'harga_satuan' => 'required|array|min:1',
            'harga_satuan.*' => 'required|numeric|min:0',
        ], [
            'purchase_order_id.required' => 'Silakan pilih Purchase Order (PO) terlebih dahulu.',
            'file_faktur.mimes' => 'File faktur harus berformat JPG, PNG, atau PDF.',
            'file_faktur.file' => 'File faktur yang diunggah tidak valid.',
        ]);

        try {
            DB::beginTransaction();

            $kodeFaktur = LayananKodeOtomatis::buatKodeFaktur();
            
            // Get PO to retrieve its gudang_id
            $po = PurchaseOrder::find($request->purchase_order_id);
            $gudangId = $po ? $po->gudang_id : null;

            // Handle file upload
            $filePathFaktur = null;
            if ($request->hasFile('file_faktur')) {
                $filePathFaktur = $request->file('file_faktur')->store('faktur_pemasok', 'public');
            }

            $statusPembayaran = 'menunggu';

            $subtotalFaktur = 0;
            $itemsData = [];

            foreach ($request->barang_id as $index => $bId) {
                $qty = (int) $request->jumlah[$index];
                $harga = (float) $request->harga_satuan[$index];
                $totalItem = $qty * $harga;
                $subtotalFaktur += $totalItem;

                $barangObj = \App\Models\Barang::find($bId);
                $tipeItem = $barangObj?->tipe_item ?? 'stok';
                if ($po && (!$barangObj || !$barangObj->tipe_item)) {
                    $poDetail = $po->detailItems->where('barang_id', $bId)->first();
                    if ($poDetail && isset($poDetail->tipe_item)) {
                        $tipeItem = $poDetail->tipe_item;
                    }
                }
                if (isset($request->tipe_item[$index])) {
                    $tipeItem = $request->tipe_item[$index] === 'aset' ? 'aset' : 'stok';
                }

                $itemsData[] = [
                    'barang_id' => $bId,
                    'jumlah' => $qty,
                    'harga_satuan' => $harga,
                    'subtotal' => $totalItem,
                    'tipe_item' => $tipeItem,
                ];
            }

            // Calculate total_harga including Diskon, Ongkir, and PPN from PO if available
            $finalTotalHarga = $subtotalFaktur;
            if ($po) {
                if (abs($subtotalFaktur - (float) $po->subtotal) < 0.01) {
                    $finalTotalHarga = (float) $po->total_harga;
                } else {
                    $diskon = (float) ($po->diskon ?? 0);
                    $ongkir = (float) ($po->ongkir ?? 0);
                    $nilaiPpn = 0;

                    if ($po->kena_ppn) {
                        $persenPpn = (float) ($po->persen_ppn ?? 11);
                        $tipePpn = $po->tipe_ppn ?? 'sesudah_diskon';
                        $dasarPpn = ($tipePpn === 'sebelum_diskon') ? $subtotalFaktur : max(0, $subtotalFaktur - $diskon);
                        $nilaiPpn = round(($dasarPpn * $persenPpn) / 100);
                    }

                    $finalTotalHarga = max(0, $subtotalFaktur - $diskon) + $ongkir + $nilaiPpn;
                }
            }

            $faktur = FakturPemasok::create([
                'kode_faktur' => $kodeFaktur,
                'nomor_faktur_toko' => $request->nomor_faktur_toko,
                'purchase_order_id' => $request->purchase_order_id,
                'gudang_id' => $gudangId,
                'tanggal_faktur' => $request->tanggal_faktur,
                'file_faktur' => $filePathFaktur,
                'foto_barang' => null,
                'tipe_pembayaran' => 'nanti',
                'metode_pembayaran' => $request->metode_pembayaran ?? ($po ? $po->metode_pembayaran : 'transfer'),
                'status_pembayaran' => $statusPembayaran,
                'status_penerimaan' => 'belum',
                'total_harga' => $finalTotalHarga,
            ]);

            // Update status PO menjadi menunggu_pembayaran karena faktur sudah dibuat
            if ($po) {
                $po->update([
                    'status' => 'menunggu_pembayaran',
                ]);
            }

            // Save detail faktur
            foreach ($itemsData as $item) {
                DetailFakturPemasok::create([
                    'faktur_pemasok_id' => $faktur->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                    'tipe_item' => $item['tipe_item'],
                ]);

                // Generasi Otomatis Data Aset & QR Code langsung saat Supplier Invoice dibuat
                if ($item['tipe_item'] === 'aset') {
                    $barangObj = \App\Models\Barang::find($item['barang_id']);
                    for ($i = 0; $i < $item['jumlah']; $i++) {
                        $lastAset = \App\Models\Aset::latest('id')->first();
                        $nextSeq = $lastAset ? ($lastAset->id + 1) : 1;
                        $kodeAset = 'AST-' . date('Ym') . '-' . sprintf('%04d', $nextSeq);
                        $qrCode = 'QR-' . $kodeAset;

                        $aset = \App\Models\Aset::create([
                            'kode_aset' => $kodeAset,
                            'qr_code' => $qrCode,
                            'nama_aset' => $barangObj ? $barangObj->nama_barang : 'Aset Perangkat',
                            'barang_id' => $item['barang_id'],
                            'purchase_order_id' => $faktur->purchase_order_id,
                            'faktur_pemasok_id' => $faktur->id,
                            'gudang_id' => $faktur->gudang_id,
                            'status' => 'tersedia',
                            'catatan' => 'Registrasi Otomatis dari Pengisian Supplier Invoice ' . $faktur->kode_faktur,
                        ]);

                        \App\Models\RiwayatAset::create([
                            'aset_id' => $aset->id,
                            'aksi' => 'diterima_po',
                            'keterangan' => 'Registrasi Aset Baru dari Pengisian Supplier Invoice ' . $faktur->kode_faktur,
                            'user_id' => auth()->id(),
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('faktur_pemasok.index')->with('success', 'Faktur Pemasok berhasil dibuat dan Data Aset telah terdaftar otomatis!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan Faktur Pemasok: ' . $e->getMessage())->withInput();
        }
    }

    public function lunasi($id)
    {
        try {
            DB::beginTransaction();

            $faktur = FakturPemasok::findOrFail($id);
            $faktur->update(['status_pembayaran' => 'lunas']);

            if ($faktur->purchaseOrder) {
                $faktur->purchaseOrder->update(['status' => 'menunggu_supplier']);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Status Faktur ' . $faktur->kode_faktur . ' berhasil diubah menjadi LUNAS! Status PO diperbarui menjadi Menunggu Supplier.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui status pembayaran: ' . $e->getMessage());
        }
    }

    public function terimaBarang(Request $request, $id)
    {
        $request->validate([
            'foto_barang' => 'required|array|min:1',
            'foto_barang.*' => 'required|file|mimes:jpeg,png,jpg,webp|max:10240',
            'lokasi_rak' => 'nullable|array',
            'lokasi_rak.*' => 'nullable|string|max:100',
        ], [
            'foto_barang.required' => 'Wajib menyertakan bukti foto fisik barang yang diterima.',
            'foto_barang.*.mimes' => 'Format foto barang harus berupa gambar (JPG, PNG, WEBP).',
        ]);

        try {
            DB::beginTransaction();

            $faktur = FakturPemasok::with(['detailItems.barang', 'purchaseOrder'])->findOrFail($id);

            if ($faktur->status_penerimaan === 'diterima') {
                return redirect()->back()->with('error', 'Barang untuk Faktur ini sudah diterima sebelumnya.');
            }

            if (!$faktur->gudang_id) {
                return redirect()->back()->with('error', 'Gudang penerimaan belum diatur pada faktur ini.');
            }

            // Handle file upload
            $filePathFotoBarang = null;
            if ($request->hasFile('foto_barang')) {
                $fotoFiles = $request->file('foto_barang');
                $paths = [];
                foreach ($fotoFiles as $file) {
                    $paths[] = $file->store('foto_barang_diterima', 'public');
                }
                $filePathFotoBarang = json_encode($paths);
            }

            $kodeWT = LayananKodeOtomatis::buatKodeWT();
            $trxGudang = TransaksiGudang::create([
                'kode_transaksi' => $kodeWT,
                'gudang_id' => $faktur->gudang_id,
                'purchase_order_id' => $faktur->purchase_order_id,
                'faktur_pemasok_id' => $faktur->id,
                'jenis_transaksi' => 'MASUK',
                'tanggal_transaksi' => now(),
                'keterangan' => 'Penerimaan barang dari Faktur ' . $faktur->kode_faktur . ' (PO: ' . ($faktur->purchaseOrder ? $faktur->purchaseOrder->kode_po : '-') . ')',
            ]);

            foreach ($faktur->detailItems as $item) {
                $barangObj = $item->barang;
                $tipeReal = $item->tipe_item ?: ($barangObj?->tipe_item ?: 'stok');
                $isAset = $tipeReal === 'aset';
                
                DetailTransaksiGudang::create([
                    'transaksi_gudang_id' => $trxGudang->id,
                    'barang_id' => $item->barang_id,
                    'jumlah' => $item->jumlah,
                    'keterangan_item' => 'Barang Diterima dari Faktur (' . strtoupper($tipeReal) . ')',
                ]);

                $rakInput = isset($request->lokasi_rak[$item->barang_id]) ? trim($request->lokasi_rak[$item->barang_id]) : null;

                $gb = GudangBarang::firstOrCreate(
                    ['gudang_id' => $faktur->gudang_id, 'barang_id' => $item->barang_id],
                    [
                        'stok_awal' => 0, 
                        'stok' => 0, 
                        'stok_minimum' => 5, 
                        'harga_beli' => $item->harga_satuan,
                        'harga_beli_terakhir' => $item->harga_satuan,
                        'lokasi_rak' => $rakInput ?: 'Utama'
                    ]
                );
                
                $stokLamaGudang = (float) $gb->stok;
                $hargaLamaGudang = (float) ($gb->harga_beli ?? $item->harga_satuan);
                $stokMasuk = (float) $item->jumlah;
                $hargaMasuk = (float) $item->harga_satuan;

                // Hitung WAC (Weighted Average Cost) per gudang
                if ($stokLamaGudang > 0 && ($stokLamaGudang + $stokMasuk) > 0) {
                    $hargaWACGudang = round((($stokLamaGudang * $hargaLamaGudang) + ($stokMasuk * $hargaMasuk)) / ($stokLamaGudang + $stokMasuk));
                } else {
                    $hargaWACGudang = $hargaMasuk;
                }

                $gb->stok = $stokLamaGudang + $stokMasuk;
                $gb->harga_beli = $hargaWACGudang; // Harga Rata-Rata (WAC)
                $gb->harga_beli_terakhir = $hargaMasuk; // Harga Asli Pembelian Terakhir
                if ($rakInput !== null && $rakInput !== '') {
                    $gb->lokasi_rak = $rakInput;
                }
                $gb->save();

                // Update main barang stock & WAC / Harga Terakhir
                $barang = $item->barang;
                if ($barang) {
                    $totalStok = GudangBarang::where('barang_id', $barang->id)->sum('stok');
                    $stokMasterLama = max(0, (float) $barang->stok);
                    $hargaMasterLama = (float) ($barang->harga_beli ?? $item->harga_satuan);

                    if ($stokMasterLama > 0 && ($stokMasterLama + $stokMasuk) > 0) {
                        $hargaWACMaster = round((($stokMasterLama * $hargaMasterLama) + ($stokMasuk * $hargaMasuk)) / ($stokMasterLama + $stokMasuk));
                    } else {
                        $hargaWACMaster = $hargaMasuk;
                    }

                    $barang->update([
                        'stok' => $totalStok,
                        'harga_beli' => $hargaWACMaster,
                        'harga_beli_terakhir' => $hargaMasuk
                    ]);
                }

                // Generasi Otomatis Data Aset & QR Code jika tipe_item adalah 'aset' dan belum pernah digenerate
                if ($isAset) {
                    $existingCount = \App\Models\Aset::where('faktur_pemasok_id', $faktur->id)
                        ->where('barang_id', $item->barang_id)
                        ->count();

                    if ($existingCount < $item->jumlah) {
                        $defisit = $item->jumlah - $existingCount;
                        for ($i = 0; $i < $defisit; $i++) {
                            $lastAset = \App\Models\Aset::latest('id')->first();
                            $nextSeq = $lastAset ? ($lastAset->id + 1) : 1;
                            $kodeAset = 'AST-' . date('Ym') . '-' . sprintf('%04d', $nextSeq);
                            $qrCode = 'QR-' . $kodeAset;

                            $aset = \App\Models\Aset::create([
                                'kode_aset' => $kodeAset,
                                'qr_code' => $qrCode,
                                'nama_aset' => $barang ? $barang->nama_barang : 'Aset Perangkat',
                                'barang_id' => $item->barang_id,
                                'purchase_order_id' => $faktur->purchase_order_id,
                                'faktur_pemasok_id' => $faktur->id,
                                'gudang_id' => $faktur->gudang_id,
                                'status' => 'tersedia',
                                'catatan' => 'Registrasi Otomatis dari Faktur ' . $faktur->kode_faktur,
                            ]);

                            \App\Models\RiwayatAset::create([
                                'aset_id' => $aset->id,
                                'aksi' => 'diterima_po',
                                'keterangan' => 'Penerimaan barang fisik dari Faktur ' . $faktur->kode_faktur,
                                'user_id' => auth()->id(),
                            ]);
                        }
                    }
                }
            }

            $faktur->update([
                'status_penerimaan' => 'diterima',
                'foto_barang' => $filePathFotoBarang
            ]);

            // PO Selesai karena barang sudah diterima
            if ($faktur->purchaseOrder) {
                $faktur->purchaseOrder->update([
                    'status' => 'selesai',
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Barang dari Faktur ' . $faktur->kode_faktur . ' berhasil diterima. Status PO menjadi Selesai dan stok gudang otomatis bertambah!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses penerimaan barang: ' . $e->getMessage());
        }
    }



    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $faktur = FakturPemasok::findOrFail($id);
            
            // Delete the PO associated with the Faktur if it exists
            if ($faktur->purchase_order_id) {
                $po = PurchaseOrder::find($faktur->purchase_order_id);
                if ($po) {
                    $po->delete(); // This will cascade delete the Faktur as well
                } else {
                    $faktur->delete();
                }
            } else {
                $faktur->delete();
            }

            DB::commit();
            return redirect()->route('faktur_pemasok.index')->with('success', 'Faktur Pemasok beserta Purchase Order terkait berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus Faktur Pemasok: ' . $e->getMessage());
        }
    }

    public function exportPdf($id)
    {
        $faktur = FakturPemasok::with([
            'purchaseOrder.pemasok',
            'purchaseOrder.gudang',
            'detailItems.barang',
            'gudang',
            'transaksiGudang'
        ])->findOrFail($id);

        if ($faktur->purchaseOrder) {
            $po = $faktur->purchaseOrder;
            $subtotalFaktur = (float) $faktur->detailItems->sum('subtotal');
            
            if (abs($subtotalFaktur - (float) $po->subtotal) < 0.01) {
                $calculatedTotal = (float) $po->total_harga;
            } else {
                $diskon = (float) ($po->diskon ?? 0);
                $ongkir = (float) ($po->ongkir ?? 0);
                $nilaiPpn = 0;

                if ($po->kena_ppn) {
                    $persenPpn = (float) ($po->persen_ppn ?? 11);
                    $tipePpn = $po->tipe_ppn ?? 'sesudah_diskon';
                    $dasarPpn = ($tipePpn === 'sebelum_diskon') ? $subtotalFaktur : max(0, $subtotalFaktur - $diskon);
                    $nilaiPpn = round(($dasarPpn * $persenPpn) / 100);
                }

                $calculatedTotal = max(0, $subtotalFaktur - $diskon) + $ongkir + $nilaiPpn;
            }

            if (abs($faktur->total_harga - $calculatedTotal) > 0.01) {
                $faktur->update(['total_harga' => $calculatedTotal]);
                $faktur->refresh();
            }
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.faktur_pdf', compact('faktur'))
            ->setPaper('a4', 'portrait');

        $fileName = 'Supplier_Invoice_' . str_replace('/', '_', $faktur->kode_faktur) . '.pdf';

        try {
            $folderPath = storage_path('app/public/faktur_pdf');
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0777, true);
            }
            file_put_contents($folderPath . '/' . $fileName, $pdf->output());
        } catch (\Exception $e) {
            // ignore physical save error if any
        }

        return $pdf->download($fileName);
    }
}
