<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\PermintaanBarang;
use App\Models\PermintaanBarangDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PermintaanBarangApiController extends Controller
{
    /**
     * Menerima permintaan barang dari sistem eksternal.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'referensi_pemasangan_id' => 'required|string',
            'nama_teknisi' => 'required|string',
            'keterangan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.kode_barang' => 'required|string',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Create unique kode permintaan (REQ-YYYYMMDD-XXXX)
            $date = date('Ymd');
            $lastReq = PermintaanBarang::where('kode_permintaan', 'like', "REQ-{$date}-%")->orderBy('id', 'desc')->first();
            $nextNum = $lastReq ? (intval(substr($lastReq->kode_permintaan, -4)) + 1) : 1;
            $kodePermintaan = "REQ-{$date}-" . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

            $permintaan = PermintaanBarang::create([
                'kode_permintaan' => $kodePermintaan,
                'tanggal_permintaan' => date('Y-m-d'),
                'referensi_pemasangan_id' => $request->referensi_pemasangan_id,
                'nama_teknisi' => $request->nama_teknisi,
                'keterangan' => $request->keterangan,
                'status' => 'Menunggu',
            ]);

            $itemsSuccess = [];
            $itemsFailed = [];

            foreach ($request->items as $item) {
                // Find barang by kode_barang
                $barang = Barang::where('kode_barang', $item['kode_barang'])->first();
                
                if ($barang) {
                    PermintaanBarangDetail::create([
                        'permintaan_barang_id' => $permintaan->id,
                        'barang_id' => $barang->id,
                        'qty_diminta' => $item['qty'],
                        'qty_dikirim' => 0,
                    ]);
                    $itemsSuccess[] = $item['kode_barang'];
                } else {
                    $itemsFailed[] = $item['kode_barang'];
                }
            }

            if (count($itemsSuccess) == 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Semua kode barang tidak ditemukan di sistem. Permintaan dibatalkan.',
                    'failed_items' => $itemsFailed
                ], 404);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permintaan berhasil diterima dan menunggu proses.',
                'data' => [
                    'kode_permintaan' => $permintaan->kode_permintaan,
                    'status' => $permintaan->status,
                    'items_success' => $itemsSuccess,
                    'items_not_found' => $itemsFailed,
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }
}
