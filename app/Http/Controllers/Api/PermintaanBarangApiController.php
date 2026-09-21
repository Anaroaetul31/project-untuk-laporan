<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\PermintaanBarang;
use App\Models\TransaksiGudang;
use App\Models\DetailTransaksiGudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermintaanBarangApiController extends Controller
{
    /**
     * Buat permintaan barang baru (dipakai corp-fbt untuk auto-push).
     * Idempoten berdasarkan kode_permintaan unik.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_permintaan' => 'required|string|max:50',
            'nama_teknisi' => 'nullable|string|max:255',
            'referensi_pemasangan_id' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'tanggal_permintaan' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.kode_barang' => 'required|string',
            'items.*.qty_diminta' => 'required|integer|min:1',
        ]);

        // Idempoten: kode sudah ada → kembalikan data existing (409)
        $existing = PermintaanBarang::where('kode_permintaan', $data['kode_permintaan'])->first();
        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Permintaan dengan kode tersebut sudah ada.',
                'data' => ['id' => $existing->id, 'kode_permintaan' => $existing->kode_permintaan, 'status' => $existing->status],
            ], 409);
        }

        // Resolve kode_barang → id (hanya kolom yang ada di tabel yang dipakai)
        $resolved = [];
        $takDikenal = [];
        foreach ($data['items'] as $item) {
            $barang = Barang::where('kode_barang', $item['kode_barang'])->first();
            if (! $barang) {
                $takDikenal[] = $item['kode_barang'];
                continue;
            }
            $resolved[] = ['barang_id' => $barang->id, 'qty_diminta' => (int) $item['qty_diminta']];
        }

        if (! empty($takDikenal)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode barang tidak dikenal: ' . implode(', ', $takDikenal),
            ], 422);
        }

        $p = DB::transaction(function () use ($data, $resolved) {
            $p = PermintaanBarang::create([
                'kode_permintaan' => $data['kode_permintaan'],
                'nama_teknisi' => $data['nama_teknisi'] ?? null,
                'referensi_pemasangan_id' => $data['referensi_pemasangan_id'] ?? null,
                'keterangan' => $data['keterangan'] ?? null,
                'tanggal_permintaan' => $data['tanggal_permintaan'] ?? now()->toDateString(),
                'status' => 'Menunggu',
            ]);
            foreach ($resolved as $row) {
                $p->details()->create($row);
            }
            return $p;
        });

        return response()->json([
            'success' => true,
            'message' => 'Permintaan berhasil dibuat.',
            'data' => ['id' => $p->id, 'kode_permintaan' => $p->kode_permintaan, 'status' => $p->status],
        ], 201);
    }

    /**
     * Batalkan permintaan (hanya saat Menunggu) → status Ditolak.
     * Dipakai corp-fbt saat kebutuhan barang dihapus.
     */
    public function batal($id)
    {
        $p = PermintaanBarang::find($id);
        if (! $p) {
            return response()->json(['success' => false, 'message' => 'Tidak ditemukan.'], 404);
        }
        if ($p->status !== 'Menunggu') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya permintaan Menunggu yang dapat dibatalkan.',
                'data' => ['id' => $p->id, 'status' => $p->status],
            ], 409);
        }
        $p->update(['status' => 'Ditolak']);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan dibatalkan.',
            'data' => ['id' => $p->id, 'status' => 'Ditolak'],
        ]);
    }

    /**
     * Ringkasan stok seluruh barang (dipakai corp-fbt sebagai sumber stok kebutuhan).
     * GET /api/stok -> {success, data:[{kode_barang, nama_barang, total_stok}]}
     */
    public function stok()
    {
        $data = Barang::query()
            ->orderBy('kode_barang')
            ->get()
            ->map(fn ($b) => [
                'kode_barang' => $b->kode_barang,
                'nama_barang' => $b->nama_barang,
                'total_stok' => $b->total_stok,
            ])
            ->values();

        return response()->json(['success' => true, 'total' => $data->count(), 'data' => $data]);
    }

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
                
                // Gudang asal: gudang pertama yang menyimpan barang pertama
                $gudangId = $p->details->first()?->barang?->gudangs()->first()?->id;
                if (! $gudangId) {
                    throw new \Exception('Gudang asal tidak ditemukan.');
                }

                // Buat Transaksi Gudang
                $t = TransaksiGudang::create([
                    'kode_transaksi' => 'OUT-' . now()->format('YmdHis') . '-' . $p->id,
                    'gudang_id' => $gudangId,
                    'tanggal_transaksi' => now(),
                    'jenis_transaksi' => 'KELUAR',
                    'keterangan' => 'Pengiriman untuk permintaan pemasangan: ' . $p->kode_permintaan . ' (' . $p->referensi_pemasangan_id . ')',
                    'user_id' => 1, // Atau ambil dari input API, asumsikan 1 untuk API system
                ]);
                
                foreach ($p->details as $d) {
                    DetailTransaksiGudang::create([
                        'transaksi_gudang_id' => $t->id,
                        'barang_id' => $d->barang_id,
                        'jumlah' => $d->qty_diminta,
                    ]);
                    $d->update(['qty_dikirim' => $d->qty_diminta]);

                    // Potong stok fisik pada gudang asal (race-safe: kunci baris pivot).
                    $pivot = DB::table('gudang_barang')
                        ->where('gudang_id', $gudangId)
                        ->where('barang_id', $d->barang_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $pivot || (int) $pivot->stok < $d->qty_diminta) {
                        throw new \Exception('Stok ' . $d->barang->nama_barang . ' tidak mencukupi di gudang asal.');
                    }

                    DB::table('gudang_barang')
                        ->where('gudang_id', $gudangId)
                        ->where('barang_id', $d->barang_id)
                        ->decrement('stok', $d->qty_diminta);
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
