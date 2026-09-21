<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PermintaanBarang;
use App\Models\TransaksiGudang;
use App\Models\DetailTransaksiGudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermintaanBarangApiController extends Controller
{
    public function index(Request $request)
    {
        $p = PermintaanBarang::with(['details.barang.gudangs'])->latest()->paginate(15);
        return response()->json([
            'success' => true,
            'current_page' => $p->currentPage(),
            'total' => $p->total(),
            'data' => $p->items(),
        ]);
    }

    public function show($id)
    {
        $p = PermintaanBarang::with(['details.barang.gudangs'])->find($id);
        if (!$p) {
            return response()->json(['success' => false, 'message' => 'Tidak ditemukan.'], 404);
        }
        return response()->json(['success' => true, 'data' => $p]);
    }

    public function acc($id)
    {
        $p = PermintaanBarang::with(['details.barang'])->find($id);
        if (!$p) {
            return response()->json(['success' => false, 'message' => 'Tidak ditemukan.'], 404);
        }

        if ($p->status === 'Dikirim') {
            // idempoten: ACC ganda tidak potong stok 2x
            return response()->json([
                'success' => false,
                'message' => 'Sudah di-ACC sebelumnya.',
                'data' => ['id' => $p->id, 'status' => $p->status]
            ], 409);
        }

        if (!in_array($p->status, ['Menunggu', 'Diproses PO'])) {
            return response()->json(['success' => false, 'message' => 'Status tidak dapat di-ACC.'], 422);
        }

        try {
            DB::transaction(function () use ($p) {
                foreach ($p->details as $d) {
                    if (($d->barang->total_stok ?? 0) < $d->qty_diminta) {
                        throw new \Exception('Stok ' . $d->barang->nama_barang . ' tidak mencukupi.');
                    }
                }
                
                // Buat Transaksi Gudang
                $t = TransaksiGudang::create([
                    'tanggal_transaksi' => now(),
                    'jenis_transaksi' => 'KELUAR',
                    'keterangan' => 'Pengiriman untuk permintaan pemasangan: ' . $p->kode_permintaan . ' (' . $p->referensi_pemasangan_id . ')',
                    'user_id' => 1, // Atau ambil dari input API, asumsikan 1 untuk API system
                ]);
                
                foreach ($p->details as $d) {
                    DetailTransaksiGudang::create([
                        'transaksi_gudang_id' => $t->id,
                        'barang_id' => $d->barang_id,
                        'qty' => $d->qty_diminta,
                        'gudang_id' => null
                    ]);
                    $d->update(['qty_dikirim' => $d->qty_diminta]);
                }
                
                $p->update(['status' => 'Dikirim']);
            });

            return response()->json([
                'success' => true,
                'message' => 'Berhasil di-ACC',
                'data' => [
                    'id' => $p->id,
                    'status' => 'Dikirim',
                    'approved_at' => now()->format('Y-m-d H:i:s')
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
