<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\PermintaanBarang;
use App\Models\TransaksiGudang;
use App\Models\DetailTransaksiGudang;
use App\Models\WilayahPelayanan;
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
            'zone_code' => 'nullable|string|max:50|exists:wilayah_pelayanans,kota_kab_code',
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
                'data' => ['id' => $existing->id, 'kode_permintaan' => $existing->kode_permintaan, 'status' => $existing->status, 'zone_code' => $existing->zone_code, 'wilayah_pelayanan_id' => $existing->wilayah_pelayanan_id, 'gudang_id' => $existing->gudang_id],
            ], 409);
        }

        // Resolve kode_barang → id, gabungkan kode yang sama (satu baris per barang).
        $resolvedMap = [];
        $takDikenal = [];
        foreach ($data['items'] as $item) {
            $barang = Barang::where('kode_barang', $item['kode_barang'])->first();
            if (! $barang) {
                $takDikenal[] = $item['kode_barang'];
                continue;
            }
            $bid = (int) $barang->id;
            $resolvedMap[$bid] = ($resolvedMap[$bid] ?? 0) + (int) $item['qty_diminta'];
        }
        $resolved = [];
        foreach ($resolvedMap as $bid => $qty) {
            $resolved[] = ['barang_id' => $bid, 'qty_diminta' => $qty];
        }

        if (! empty($takDikenal)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode barang tidak dikenal: ' . implode(', ', $takDikenal),
            ], 422);
        }

        $p = DB::transaction(function () use ($data, $resolved) {
            $wilayah = null;
            if (! empty($data['zone_code'])) {
                $wilayah = WilayahPelayanan::where('kota_kab_code', $data['zone_code'])->first();
            }
            $p = PermintaanBarang::create([
                'kode_permintaan' => $data['kode_permintaan'],
                'nama_teknisi' => $data['nama_teknisi'] ?? null,
                'referensi_pemasangan_id' => $data['referensi_pemasangan_id'] ?? null,
                'zone_code' => $data['zone_code'] ?? null,
                'wilayah_pelayanan_id' => $wilayah?->id,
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
            'data' => ['id' => $p->id, 'kode_permintaan' => $p->kode_permintaan, 'status' => $p->status, 'zone_code' => $p->zone_code, 'wilayah_pelayanan_id' => $p->wilayah_pelayanan_id],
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
     * Ringkasan stok barang (dipakai corp-fbt sebagai sumber stok kebutuhan).
     * GET /api/stok -> {success, data:[{kode_barang, nama_barang, total_stok}]}
     * GET /api/stok?zone_code=XXX -> total hanya dari gudang se-wilayah.
     */
    public function stok(Request $request)
    {
        $request->validate(['zone_code' => 'nullable|string|max:50']);

        $wilayah = null;
        $gudangIds = null;
        if ($request->filled('zone_code')) {
            $wilayah = WilayahPelayanan::where('kota_kab_code', $request->zone_code)->first();
            if (! $wilayah) {
                return response()->json(['success' => false, 'message' => 'Wilayah tidak dikenal: ' . $request->zone_code], 422);
            }
            $gudangIds = Gudang::where('wilayah_pelayanan_id', $wilayah->id)->pluck('id');
        }

        $data = Barang::query()
            ->orderBy('kode_barang')
            ->get()
            ->map(function ($b) use ($gudangIds) {
                $total = $gudangIds === null
                    ? $b->total_stok
                    : (int) DB::table('gudang_barang')->where('barang_id', $b->id)->whereIn('gudang_id', $gudangIds)->sum('stok');

                return [
                    'kode_barang' => $b->kode_barang,
                    'nama_barang' => $b->nama_barang,
                    'total_stok' => $total,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'total' => $data->count(),
            'zone_code' => $wilayah?->kota_kab_code,
            'wilayah_pelayanan_id' => $wilayah?->id,
            'data' => $data,
        ]);
    }

    public function index(Request $request)
    {
        $p = PermintaanBarang::with(['wilayahPelayanan', 'gudang', 'details.barang.gudangs'])->latest()->paginate(15);
        return response()->json([
            'success' => true,
            'current_page' => $p->currentPage(),
            'total' => $p->total(),
            'data' => $p->items(),
        ]);
    }

    public function show($id)
    {
        $p = PermintaanBarang::with(['wilayahPelayanan', 'gudang', 'details.barang.gudangs'])->find($id);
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
            $gudangId = null;
            DB::transaction(function () use ($p, &$gudangId) {
                $wilayahId = $p->wilayah_pelayanan_id;
                if (! $wilayahId && $p->zone_code) {
                    $wilayahId = WilayahPelayanan::where('kota_kab_code', $p->zone_code)->value('id');
                }

                // Total kebutuhan per barang (gabungkan baris duplikat).
                $kebutuhan = [];
                $namaBarang = [];
                foreach ($p->details as $d) {
                    $bid = (int) $d->barang_id;
                    $kebutuhan[$bid] = ($kebutuhan[$bid] ?? 0) + (int) $d->qty_diminta;
                    $namaBarang[$bid] = $d->barang->nama_barang ?? ('Barang #' . $bid);
                }

                if ($wilayahId) {
                    foreach ($kebutuhan as $bid => $qtyTotal) {
                        $stokWilayah = (int) DB::table('gudang_barang')
                            ->join('gudangs', 'gudangs.id', '=', 'gudang_barang.gudang_id')
                            ->where('gudang_barang.barang_id', $bid)
                            ->where('gudangs.wilayah_pelayanan_id', $wilayahId)
                            ->sum('gudang_barang.stok');
                        if ($stokWilayah < $qtyTotal) {
                            throw new \Exception('Stok ' . $namaBarang[$bid] . ' tidak mencukupi di gudang wilayah ' . ($p->zone_code ?? '-') . " (butuh {$qtyTotal}, tersedia {$stokWilayah}).");
                        }
                    }
                } else {
                    foreach ($kebutuhan as $bid => $qtyTotal) {
                        $total = (int) DB::table('gudang_barang')->where('barang_id', $bid)->sum('stok');
                        if ($total < $qtyTotal) {
                            throw new \Exception('Stok ' . $namaBarang[$bid] . " tidak mencukupi (butuh {$qtyTotal}, tersedia {$total}).");
                        }
                    }
                }

                // Gudang asal: se-wilayah bila permintaan punya wilayah,
                // legacy tanpa wilayah tetap pakai perilaku lama.
                $gudangId = $this->resolveGudangId($p, $wilayahId);
                if (! $gudangId) {
                    throw new \Exception($wilayahId ? 'Gudang asal tidak ditemukan di wilayah ' . ($p->zone_code ?? '-') . '.' : 'Gudang asal tidak ditemukan.');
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
                }

                // Potong stok sekali per barang sebesar total gabungan (race-safe).
                foreach ($kebutuhan as $bid => $qtyTotal) {
                    $pivot = DB::table('gudang_barang')
                        ->where('gudang_id', $gudangId)
                        ->where('barang_id', $bid)
                        ->lockForUpdate()
                        ->first();

                    if (! $pivot || (int) $pivot->stok < $qtyTotal) {
                        throw new \Exception('Stok ' . ($namaBarang[$bid] ?? ('Barang #' . $bid)) . ' tidak mencukupi di gudang asal.');
                    }

                    DB::table('gudang_barang')
                        ->where('gudang_id', $gudangId)
                        ->where('barang_id', $bid)
                        ->decrement('stok', $qtyTotal);
                }
                
                $p->update(['status' => 'Dikirim', 'gudang_id' => $gudangId]);
            });

            $p->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil di-ACC',
                'data' => [
                    'id' => $p->id,
                    'status' => 'Dikirim',
                    'zone_code' => $p->zone_code,
                    'wilayah_pelayanan_id' => $p->wilayah_pelayanan_id,
                    'gudang_id' => $p->gudang_id,
                    'approved_at' => now()->format('Y-m-d H:i:s')
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Gudang asal otomatis 1:1 per wilayah (tanpa pilihan manual, tanpa
     * fallback diam-diam ke wilayah lain). Legacy tanpa wilayah: perilaku lama.
     */
    private function resolveGudangId(PermintaanBarang $p, $wilayahId = null): ?int
    {
        if (! $wilayahId) {
            return $p->details->first()?->barang?->gudangs()->first()?->id;
        }

        $gudang = Gudang::where('wilayah_pelayanan_id', $wilayahId)->first();
        if (! $gudang) {
            return null;
        }

        $kebutuhan = [];
        foreach ($p->details as $d) {
            $bid = (int) $d->barang_id;
            $kebutuhan[$bid] = ($kebutuhan[$bid] ?? 0) + (int) $d->qty_diminta;
        }

        foreach ($kebutuhan as $bid => $qtyTotal) {
            $stok = (int) DB::table('gudang_barang')
                ->where('gudang_id', $gudang->id)
                ->where('barang_id', $bid)
                ->value('stok');
            if ($stok < $qtyTotal) {
                return null;
            }
        }

        return $gudang->id;

        return null;
    }
}
