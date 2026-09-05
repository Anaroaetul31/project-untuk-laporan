<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPurchaseOrder;
use App\Models\Pemasok;
use App\Models\Gudang;
use App\Models\PurchaseOrder;
use App\Services\LayananKodeOtomatis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseOrder::with(['pemasok', 'gudang', 'detailItems.barang', 'fakturPemasok']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_po', 'like', "%{$search}%")
                  ->orWhereHas('pemasok', function($qPemasok) use ($search) {
                      $qPemasok->where('nama_pemasok', 'like', "%{$search}%");
                  })
                  ->orWhereHas('gudang', function($qGudang) use ($search) {
                      $qGudang->where('nama_gudang', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('pemasok_id')) {
            $query->where('pemasok_id', $request->pemasok_id);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_po', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_po', '<=', $request->tanggal_akhir);
        }

        $purchaseOrders = $query->latest()->paginate(10)->withQueryString();

        // Sync status PO: Jika barang pada faktur sudah diterima, pastikan status PO = selesai
        foreach ($purchaseOrders as $po) {
            if ($po->fakturPemasok && $po->fakturPemasok->status_penerimaan === 'diterima' && $po->status !== 'selesai') {
                $po->update(['status' => 'selesai']);
            }
        }

        $pemasokList = Pemasok::all();

        return view('purchase_order.index', compact('purchaseOrders', 'pemasokList'));
    }

    public function create()
    {
        $pemasok = Pemasok::all();
        $gudangs = Gudang::orderBy('nama_gudang', 'asc')->get();
        $barang = Barang::all();
        $kodePo = LayananKodeOtomatis::buatKodePO();
        return view('purchase_order.create', compact('pemasok', 'gudangs', 'barang', 'kodePo'));
    }

    public function store(Request $request)
    {
        // Sanitize formatted rupiah discount before validation
        if ($request->has('diskon')) {
            $cleanDiskon = preg_replace('/[^\d]/', '', (string)$request->diskon);
            $request->merge(['diskon' => $cleanDiskon !== '' ? (float)$cleanDiskon : 0]);
        }

        $request->validate([
            'pemasok_id' => 'required|exists:supplier,id',
            'gudang_id' => 'required|exists:gudangs,id',
            'tanggal_po' => 'required|date',
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:barang,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'harga_satuan' => 'required|array|min:1',
            'harga_satuan.*' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'persen_ppn' => 'nullable|numeric|min:0|max:100',
            'metode_pembayaran' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $kodePo = LayananKodeOtomatis::buatKodePO();
            $kenaPpn = $request->has('kena_ppn') && $request->kena_ppn == '1';
            $diskon = (float) ($request->diskon ?? 0);
            $ongkir = (float) ($request->ongkir ?? 0);
            $persenPpn = (float) ($request->persen_ppn ?? 11);

            $subtotal = 0;
            $itemsData = [];

            foreach ($request->barang_id as $index => $bId) {
                $qty = (int) $request->jumlah[$index];
                $harga = (float) $request->harga_satuan[$index];
                $bObj = \App\Models\Barang::find($bId);
                $tipeItem = isset($request->tipe_item[$index]) && in_array($request->tipe_item[$index], ['stok', 'aset']) ? $request->tipe_item[$index] : ($bObj?->tipe_item ?? 'stok');
                $totalItem = $qty * $harga;
                $subtotal += $totalItem;

                $itemsData[] = [
                    'barang_id' => $bId,
                    'jumlah' => $qty,
                    'harga_satuan' => $harga,
                    'subtotal' => $totalItem,
                    'tipe_item' => $tipeItem,
                ];
            }

            $subtotalSetelahDiskon = max(0, $subtotal - $diskon);
            $tipePpn = $request->tipe_ppn ?? 'sesudah_diskon';

            // Check if user manually entered a PPN value
            $nilaiPpnManual = $request->filled('nilai_ppn_manual') ? (float) preg_replace('/[^\d]/', '', (string) $request->nilai_ppn_manual) : null;
            
            if ($kenaPpn) {
                if ($nilaiPpnManual !== null && $nilaiPpnManual > 0) {
                    $nilaiPpn = $nilaiPpnManual;
                } else {
                    $dasarPpn = ($tipePpn === 'sebelum_diskon') ? $subtotal : $subtotalSetelahDiskon;
                    $nilaiPpn = round($dasarPpn * ($persenPpn / 100));
                }
            } else {
                $nilaiPpn = 0;
            }
            
            $totalHarga = $subtotalSetelahDiskon + $nilaiPpn + $ongkir;

            $filePerjanjianPath = null;
            if ($request->hasFile('file_perjanjian')) {
                $filePerjanjianPath = $request->file('file_perjanjian')->store('perjanjian_po', 'public');
            }

            $po = PurchaseOrder::create([
                'kode_po' => $kodePo,
                'pemasok_id' => $request->pemasok_id,
                'gudang_id' => $request->gudang_id,
                'tanggal_po' => $request->tanggal_po,
                'kena_ppn' => $kenaPpn,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'ongkir' => $ongkir,
                'nilai_ppn' => $nilaiPpn,
                'persen_ppn' => $persenPpn,
                'tipe_ppn' => $tipePpn,
                'total_harga' => $totalHarga,
                'metode_pembayaran' => $request->metode_pembayaran ?? 'transfer',
                'tipe_pembayaran' => $request->tipe_pembayaran ?? 'lunas',
                'jumlah_termin' => ($request->tipe_pembayaran === 'termin') ? max(2, (int) ($request->jumlah_termin ?? 2)) : 1,
                'nominal_dp' => ($request->tipe_pembayaran === 'termin') ? (int) preg_replace('/[^\d]/', '', (string) ($request->nominal_dp ?? 0)) : 0,
                'jadwal_jatuh_tempo_termin' => ($request->tipe_pembayaran === 'termin' && $request->filled('tanggal_jatuh_tempo_termin')) ? array_values(array_filter($request->tanggal_jatuh_tempo_termin ?? [])) : null,
                'file_perjanjian' => $filePerjanjianPath,
                'catatan' => $request->catatan,
                'status' => 'menunggu_supplier',
            ]);

            foreach ($itemsData as $item) {
                DetailPurchaseOrder::create([
                    'purchase_order_id' => $po->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                    'tipe_item' => $item['tipe_item'],
                ]);
            }

            DB::commit();
            return redirect()->route('purchase_order.index')->with('success', 'Purchase Order ' . $po->kode_po . ' berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membuat Purchase Order: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $po = PurchaseOrder::with(['pemasok', 'gudang', 'detailItems.barang'])->findOrFail($id);
        return view('purchase_order.show', compact('po'));
    }

    public function exportPdf(Request $request, $id)
    {
        $po = PurchaseOrder::with(['pemasok', 'gudang', 'detailItems.barang'])->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.po_pdf', compact('po'))
            ->setPaper('a4', 'portrait');

        $fileName = 'Purchase_Order_' . str_replace('/', '_', $po->kode_po) . '.pdf';

        // Simpan salinan PDF secara fisik ke folder storage/app/public/po_pdf/
        try {
            $folderPath = storage_path('app/public/po_pdf');
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0777, true);
            }
            file_put_contents($folderPath . '/' . $fileName, $pdf->output());
        } catch (\Exception $e) {
            // Log::error('Gagal simpan PDF: ' . $e->getMessage());
        }

        if ($request->query('action') === 'download' || $request->has('download')) {
            return $pdf->download($fileName);
        }

        return $pdf->stream($fileName);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu_proses,menunggu_pembayaran,menunggu_supplier,disiapkan_toko,selesai,dibatalkan',
        ]);

        try {
            DB::beginTransaction();

            $po = PurchaseOrder::findOrFail($id);
            $po->update(['status' => $request->status]);

            DB::commit();
            return redirect()->back()->with('success', 'Status Purchase Order berhasil diperbarui menjadi: ' . str_replace('_', ' ', strtoupper($request->status)));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengupdate status PO: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $po = PurchaseOrder::findOrFail($id);
            $po->delete();

            DB::commit();
            return redirect()->route('purchase_order.index')->with('success', 'Purchase Order berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus Purchase Order: ' . $e->getMessage());
        }
    }
}
