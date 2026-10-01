<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aset;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\GudangBarang;
use App\Models\RiwayatAset;
use App\Models\TransaksiGudang;
use App\Models\DetailTransaksiGudang;
use App\Models\WilayahPelayanan;
use App\Services\LayananKodeOtomatis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * API Inbound "Barang Masuk" (pengembalian perangkat dari projek lain / corp-fbt).
 *
 * Dipakai corp-fbt saat WO Upgrade/Downgrade selesai: mengirim perangkat yang
 * dikembalikan ke gudang beserta kondisinya. Aturan stok ditegakkan DI SINI
 * (Sistem B sebagai sumber kebenaran stok):
 *   - barang tipe_item = 'stok' (non-aset, mis. kabel)  -> DILEWATI (tidak menambah stok)
 *   - barang tipe_item = 'aset' + kondisi 'baik'        -> unit dikembalikan
 *                                                          (terpasang -> tersedia)
 *                                                          & stok gudang bertambah
 *   - barang tipe_item = 'aset' + kondisi 'rusak'       -> status unit menjadi 'rusak',
 *                                                          stok TIDAK bertambah
 *   - barang tipe_item = 'aset' + kondisi 'hilang'      -> status unit menjadi 'rusak'
 *                                                          dengan catatan HILANG,
 *                                                          stok TIDAK bertambah
 *
 * Penomoran baru: kode_transaksi = 'BM/YYYY/MM/NNN' (sekuens sendiri via
 * LayananKodeOtomatis::buatKodeBM, reset bulanan). Referensi asal pengirim
 * (mis. WO-UD-...) disimpan di kolom kode_referensi (unique) dan dipakai
 * untuk idempoten. Format lama 'RETUR-{ref}' tetap dibaca (dual-read) agar
 * data lama tidak rusak.
 * Pengiriman ulang dengan kode sama mengembalikan 409 (data existing), sehingga
 * pemanggil dapat memperlakukannya sebagai sukses.
 */
class BarangMasukApiController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_referensi' => 'required|string|max:100',
            'zone_code' => 'nullable|string|max:50|exists:wilayah_pelayanans,kota_kab_code',
            'referensi_pemasangan_id' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.kode_barang' => 'required|string',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.kondisi' => 'nullable|string|in:baik,rusak,hilang',
        ]);

        $kodeReferensi = trim((string) $data['kode_referensi']);
        $kodeReferensiBersih = preg_replace('/[^A-Za-z0-9\-_]/', '-', $kodeReferensi);

        // Idempoten: cari berdasarkan kolom kode_referensi dulu (format baru),
        // lalu fallback ke kode_transaksi legacy 'RETUR-{ref}' (dual-read).
        $existing = TransaksiGudang::where('kode_referensi', $kodeReferensi)->first()
            ?? TransaksiGudang::where('kode_referensi', $kodeReferensiBersih)->first()
            ?? TransaksiGudang::where('kode_transaksi', 'RETUR-' . $kodeReferensiBersih)->first();
        if ($existing) {
            if (str_starts_with((string) $existing->kode_transaksi, 'RETUR-')) {
                Log::warning("BarangMasuk dual-read legacy hit: {$existing->kode_transaksi}");
            }

            return response()->json([
                'success' => false,
                'message' => 'Barang masuk dengan kode referensi tersebut sudah ada.',
                'data' => [
                    'id' => $existing->id,
                    'kode_transaksi' => $existing->kode_transaksi,
                    'kode_referensi' => $existing->kode_referensi,
                    'jenis_transaksi' => $existing->jenis_transaksi,
                    'gudang_id' => $existing->gudang_id,
                ],
            ], 409);
        }

        // Resolve kode_barang -> Barang, dan petakan kondisi per barang.
        $items = [];
        $takDikenal = [];
        foreach ($data['items'] as $row) {
            $barang = Barang::where('kode_barang', $row['kode_barang'])->first();
            if (! $barang) {
                $takDikenal[] = $row['kode_barang'];
                continue;
            }
            $kondisi = $row['kondisi'] ?? 'baik';
            if (! in_array($kondisi, ['baik', 'rusak', 'hilang'], true)) {
                $kondisi = 'baik';
            }
            $items[] = [
                'barang' => $barang,
                'qty' => (int) $row['qty'],
                'kondisi' => $kondisi,
            ];
        }

        if (! empty($takDikenal)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode barang tidak dikenal: ' . implode(', ', $takDikenal),
            ], 422);
        }

        // Resolve gudang tujuan: 1 gudang per wilayah (zone_code).
        $wilayah = null;
        $gudang = null;
        if (! empty($data['zone_code'])) {
            $wilayah = WilayahPelayanan::where('kota_kab_code', $data['zone_code'])->first();
            if (! $wilayah) {
                return response()->json([
                    'success' => false,
                    'message' => 'Wilayah tidak dikenal: ' . $data['zone_code'],
                ], 422);
            }
            $gudang = Gudang::where('wilayah_pelayanan_id', $wilayah->id)->first();
            if (! $gudang) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gudang tidak ditemukan untuk wilayah ' . $data['zone_code'] . '.',
                ], 422);
            }
        }

        if (! $gudang) {
            return response()->json([
                'success' => false,
                'message' => 'zone_code wajib diisi untuk menentukan gudang tujuan.',
            ], 422);
        }

        $diproses = 0;
        $dilewati = 0;
        $asetDikembalikan = 0;

        try {
            $kodeTransaksi = null;
            DB::transaction(function () use ($data, $items, $gudang, &$diproses, &$dilewati, &$asetDikembalikan, $kodeReferensi, &$kodeTransaksi) {
                $kodeTransaksi = LayananKodeOtomatis::buatKodeBM();
                $trx = TransaksiGudang::create([
                    'kode_transaksi' => $kodeTransaksi,
                    'kode_referensi' => $kodeReferensi,
                    'gudang_id' => $gudang->id,
                    'jenis_transaksi' => 'MASUK',
                    'tanggal_transaksi' => now(),
                    'keterangan' => 'Pengembalian perangkat (Barang Masuk) dari ' . ($data['referensi_pemasangan_id'] ?? 'projek lain')
                        . (! empty($data['keterangan']) ? ' - ' . $data['keterangan'] : '')
                        . ' [ref: ' . $kodeReferensi . ']',
                    'status_transaksi' => 'Selesai',
                    'status_pelabelan' => 'selesai',
                ]);

                $butuhSync = [];

                foreach ($items as $item) {
                    /** @var Barang $barang */
                    $barang = $item['barang'];
                    $qty = $item['qty'];
                    $kondisi = $item['kondisi'];

                    // Non-aset (mis. kabel): habis pakai, tidak dikembalikan -> dilewati.
                    if ($barang->tipe_item !== 'aset') {
                        $dilewati++;
                        continue;
                    }

                    DetailTransaksiGudang::create([
                        'transaksi_gudang_id' => $trx->id,
                        'barang_id' => $barang->id,
                        'jumlah' => $qty,
                        'keterangan_item' => 'Pengembalian perangkat (kondisi: ' . strtoupper($kondisi) . ')',
                    ]);

                    $butuhSync[$barang->id] = true;

                    if ($kondisi === 'baik') {
                        // Unit kembali ke gudang & stok bertambah.
                        $this->kembalikanAset($barang, $qty, $gudang, $kodeTransaksi, $asetDikembalikan);

                        $gb = GudangBarang::firstOrCreate(
                            ['gudang_id' => $gudang->id, 'barang_id' => $barang->id],
                            ['stok_awal' => 0, 'stok' => 0, 'stok_minimum' => 5, 'harga_beli' => 0]
                        );
                        $gb->increment('stok', $qty);
                        activity()->performedOn($gb)->event('updated')->withProperties([
                            'attributes' => ['stok' => $gb->stok],
                            'deskripsi_khusus' => "Stok bertambah dari Barang Masuk pengembalian ({$kodeTransaksi})",
                        ])->log('updated');
                    } else {
                        // rusak / hilang: unit rusak, stok TIDAK bertambah.
                        $this->tandaiAsetRusak($barang, $qty, $gudang, $kodeTransaksi, $kondisi);
                    }

                    $diproses++;
                }

                // Sinkronkan total stok master barang.
                foreach (array_keys($butuhSync) as $barangId) {
                    $totalStok = GudangBarang::where('barang_id', $barangId)->sum('stok');
                    Barang::where('id', $barangId)->update(['stok' => $totalStok]);
                }
            });
        } catch (\Throwable $e) {
            // Race duplikat kode_referensi (unique): perlakukan sebagai idempoten.
            if (str_contains($e->getMessage(), 'kode_referensi') || str_contains($e->getMessage(), 'Duplicate entry')) {
                $duplikat = TransaksiGudang::where('kode_referensi', $kodeReferensi)->first();
                if ($duplikat) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Barang masuk dengan kode referensi tersebut sudah ada.',
                        'data' => [
                            'id' => $duplikat->id,
                            'kode_transaksi' => $duplikat->kode_transaksi,
                            'kode_referensi' => $duplikat->kode_referensi,
                            'jenis_transaksi' => $duplikat->jenis_transaksi,
                            'gudang_id' => $duplikat->gudang_id,
                        ],
                    ], 409);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses barang masuk: ' . $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Barang masuk berhasil dicatat.',
            'data' => [
                'kode_transaksi' => $kodeTransaksi,
                'kode_referensi' => $kodeReferensi,
                'gudang_id' => $gudang->id,
                'diproses' => $diproses,
                'dilewati' => $dilewati,
                'aset_dikembalikan' => $asetDikembalikan,
            ],
        ], 201);
    }

    /**
     * Kembalikan unit aset terpasang menjadi tersedia (kondisi baik) lalu
     * tambah stok. Bila jumlah unit terpasang kurang dari qty, sisanya
     * diabaikan (tetap menambah stok sebagai unit baru di gudang).
     */
    private function kembalikanAset(Barang $barang, int $qty, Gudang $gudang, string $kodeTransaksi, int &$asetDikembalikan): void
    {
        $unitTerpasang = Aset::where('barang_id', $barang->id)
            ->where('status', 'terpasang')
            ->limit($qty)
            ->get();

        foreach ($unitTerpasang as $aset) {
            $pelangganLama = $aset->nama_pelanggan ?: 'Pelanggan';
            $aset->update([
                'status' => 'tersedia',
                'gudang_id' => $gudang->id,
                'wilayah_pelayanan_id' => $gudang->wilayah_pelayanan_id,
                'nama_pelanggan' => null,
                'telepon_pelanggan' => null,
                'alamat_pemasangan' => null,
                'latitude' => null,
                'longitude' => null,
                'tanggal_pemasangan' => null,
                'catatan' => 'Pengembalian barang (kondisi BAIK) dari ' . $pelangganLama . ' via ' . $kodeTransaksi,
            ]);

            RiwayatAset::create([
                'aset_id' => $aset->id,
                'aksi' => 'ditarik',
                'keterangan' => 'Pengembalian barang dari ' . $pelangganLama . ' via Barang Masuk ' . $kodeTransaksi,
                'user_id' => auth()->id(),
            ]);

            $asetDikembalikan++;
        }
    }

    /**
     * Tandai unit aset terpasang sebagai rusak (kondisi rusak/hilang).
     * Mengikuti alur AsetController@tandaiRusak: stok TIDAK ditambah.
     * Kondisi 'hilang' dipetakan ke status rusak + catatan HILANG.
     */
    private function tandaiAsetRusak(Barang $barang, int $qty, Gudang $gudang, string $kodeTransaksi, string $kondisi): void
    {
        $unitTerpasang = Aset::where('barang_id', $barang->id)
            ->where('status', 'terpasang')
            ->limit($qty)
            ->get();

        foreach ($unitTerpasang as $aset) {
            $prefix = $kondisi === 'hilang' ? 'HILANG' : 'RUSAK';
            $aset->update([
                'status' => 'rusak',
                'gudang_id' => $aset->gudang_id ?: $gudang->id,
                'catatan' => 'Pengembalian barang kondisi ' . $prefix . ' via ' . $kodeTransaksi
                    . ($aset->catatan ? ' | ' . $aset->catatan : ''),
            ]);

            RiwayatAset::create([
                'aset_id' => $aset->id,
                'aksi' => 'rusak',
                'keterangan' => 'Status aset menjadi RUSAK (' . $prefix . ') via Barang Masuk ' . $kodeTransaksi,
                'user_id' => auth()->id(),
            ]);
        }
    }

    /**
     * @deprecated Format lama 'RETUR-{ref}'. Dipertahankan hanya untuk
     * dual-read data legacy. Kode baru memakai BM/YYYY/MM/NNN.
     */
    private function kodeTransaksiLegacy(string $kodeReferensi): string
    {
        $bersih = preg_replace('/[^A-Za-z0-9\-_]/', '-', $kodeReferensi);

        return 'RETUR-' . $bersih;
    }
}
