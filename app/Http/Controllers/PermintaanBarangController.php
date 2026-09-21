<?php

namespace App\Http\Controllers;

use App\Models\PermintaanBarang;
use App\Models\TransaksiGudang;
use App\Models\DetailTransaksiGudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PermintaanBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('view_gudang'), 403, 'Akses ditolak.');

        $query = PermintaanBarang::with('details');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('kode_permintaan', 'like', "%{$search}%")
                  ->orWhere('referensi_pemasangan_id', 'like', "%{$search}%")
                  ->orWhere('nama_teknisi', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $permintaanBarangs = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('permintaan_barang.index', compact('permintaanBarangs'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('view_gudang'), 403, 'Akses ditolak.');

        $permintaan = PermintaanBarang::with(['details.barang'])->findOrFail($id);
        
        // Check if all items are in stock
        $canSend = true;
        foreach ($permintaan->details as $detail) {
            $stokTersedia = $detail->barang->total_stok ?? 0;
            if ($stokTersedia < $detail->qty_diminta) {
                $canSend = false;
                break;
            }
        }

        return view('permintaan_barang.show', compact('permintaan', 'canSend'));
    }

    /**
     * Confirm / ACC the request.
     */
    public function confirm(Request $request, string $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('edit_gudang'), 403, 'Akses ditolak.');

        $permintaan = PermintaanBarang::with(['details.barang'])->findOrFail($id);

        if ($permintaan->status !== 'Menunggu' && $permintaan->status !== 'Diproses PO') {
            return redirect()->back()->with('error', 'Status permintaan ini tidak dapat diubah lagi.');
        }

        try {
            DB::beginTransaction();

            // 1. Validasi Stok Ulang
            foreach ($permintaan->details as $detail) {
                $stokTersedia = $detail->barang->total_stok ?? 0;
                if ($stokTersedia < $detail->qty_diminta) {
                    throw new \Exception("Stok untuk barang " . $detail->barang->nama_barang . " tidak mencukupi.");
                }
            }

            // 2. Buat Transaksi Gudang (Barang Keluar)
            $gudangId = $permintaan->details->first()?->barang?->gudangs()->first()?->id;
            if (! $gudangId) {
                throw new \Exception('Gudang asal tidak ditemukan.');
            }

            $transaksi = TransaksiGudang::create([
                'kode_transaksi' => 'OUT-' . now()->format('YmdHis') . '-' . $permintaan->id,
                'gudang_id' => $gudangId,
                'tanggal_transaksi' => now(),
                'jenis_transaksi' => 'KELUAR',
                'keterangan' => 'Pengiriman untuk permintaan pemasangan: ' . $permintaan->kode_permintaan . ' (' . $permintaan->referensi_pemasangan_id . ')',
                'user_id' => Auth::id(),
            ]);

            // 3. Masukkan Detail Transaksi & Update qty_dikirim
            foreach ($permintaan->details as $detail) {
                DetailTransaksiGudang::create([
                    'transaksi_gudang_id' => $transaksi->id,
                    'barang_id' => $detail->barang_id,
                    'jumlah' => $detail->qty_diminta,
                ]);

                // Update detail
                $detail->update(['qty_dikirim' => $detail->qty_diminta]);
            }

            // 4. Update status permintaan
            $permintaan->update(['status' => 'Dikirim']);

            DB::commit();

            return redirect()->route('permintaan_barang.show', $permintaan->id)->with('success', 'Barang berhasil dikonfirmasi dan dikirim. Stok telah terpotong.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses: ' . $e->getMessage());
        }
    }

    /**
     * Reject the request.
     */
    public function reject(Request $request, string $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('edit_gudang'), 403, 'Akses ditolak.');

        $permintaan = PermintaanBarang::findOrFail($id);

        if ($permintaan->status !== 'Menunggu') {
            return redirect()->back()->with('error', 'Hanya status Menunggu yang dapat ditolak.');
        }

        $permintaan->update(['status' => 'Ditolak']);

        return redirect()->route('permintaan_barang.show', $permintaan->id)->with('success', 'Permintaan barang berhasil ditolak.');
    }
}
