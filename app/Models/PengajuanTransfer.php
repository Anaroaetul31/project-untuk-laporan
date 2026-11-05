<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class PengajuanTransfer extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_transfers';

    protected $fillable = [
        'kode_pengajuan',
        'tanggal_pengajuan',
        'gudang_pemohon_id',
        'gudang_penyedia_id',
        'status',
        'keterangan',
        'user_pemohon_id',
        'user_approver_id',
        'transaksi_gudang_id',
        'purchase_order_id',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
    ];

    public function gudangPemohon(): BelongsTo
    {
        return $this->belongsTo(Gudang::class, 'gudang_pemohon_id');
    }

    public function gudangPenyedia(): BelongsTo
    {
        return $this->belongsTo(Gudang::class, 'gudang_penyedia_id');
    }

    public function userPemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_pemohon_id');
    }

    public function userApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_approver_id');
    }

    public function transaksiGudang(): BelongsTo
    {
        return $this->belongsTo(TransaksiGudang::class, 'transaksi_gudang_id');
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(PengajuanTransferDetail::class, 'pengajuan_transfer_id');
    }

    /**
     * Analisis komprehensif ketersediaan stok di seluruh gudang
     * (Gudang Utama vs Seluruh Gudang Cabang Lain vs Kebutuhan PO).
     */
    public function analisisKetersediaanMultiGudang(): array
    {
        $gudangUtama = Gudang::getGudangUtama();
        $semuaGudang = Gudang::where('id', '!=', $this->gudang_pemohon_id)->get();

        $items = $this->details->load('barang');
        $itemKebutuhan = [];
        foreach ($items as $detail) {
            $itemKebutuhan[] = [
                'barang_id' => $detail->barang_id,
                'nama_barang' => $detail->barang?->nama_barang ?? ('Barang #' . $detail->barang_id),
                'kode_barang' => $detail->barang?->kode_barang ?? '-',
                'satuan' => $detail->barang?->satuan ?? 'PCS',
                'qty_diminta' => (int) $detail->qty_diminta,
            ];
        }

        // 1. Cek ketersediaan di Gudang Utama
        $utamaSufficient = true;
        $utamaItems = [];
        if ($gudangUtama) {
            foreach ($itemKebutuhan as $item) {
                $stok = (int) DB::table('gudang_barang')
                    ->where('gudang_id', $gudangUtama->id)
                    ->where('barang_id', $item['barang_id'])
                    ->value('stok');

                $cukup = ($stok >= $item['qty_diminta']);
                if (!$cukup) {
                    $utamaSufficient = false;
                }

                $utamaItems[] = array_merge($item, [
                    'stok_tersedia' => $stok,
                    'is_cukup' => $cukup,
                    'selisih' => $item['qty_diminta'] - $stok,
                ]);
            }
        } else {
            $utamaSufficient = false;
        }

        // 2. Cek ketersediaan di setiap gudang cabang lain
        $cabangAnalisis = [];
        $adaCabangYangCukup = false;
        $gudangCabangLengkap = [];

        foreach ($semuaGudang as $gudang) {
            // Lewati jika ini adalah gudang utama (sudah dicek di atas)
            if ($gudangUtama && $gudang->id === $gudangUtama->id) {
                continue;
            }

            $cabangSufficient = true;
            $cabangItemDetails = [];
            $totalStokGudangIni = 0;

            foreach ($itemKebutuhan as $item) {
                $stok = (int) DB::table('gudang_barang')
                    ->where('gudang_id', $gudang->id)
                    ->where('barang_id', $item['barang_id'])
                    ->value('stok');

                $totalStokGudangIni += $stok;
                $cukup = ($stok >= $item['qty_diminta']);
                if (!$cukup) {
                    $cabangSufficient = false;
                }

                $cabangItemDetails[] = array_merge($item, [
                    'stok_tersedia' => $stok,
                    'is_cukup' => $cukup,
                    'selisih' => $item['qty_diminta'] - $stok,
                ]);
            }

            if ($cabangSufficient) {
                $adaCabangYangCukup = true;
                $gudangCabangLengkap[] = $gudang;
            }

            $cabangAnalisis[] = [
                'gudang' => $gudang,
                'is_cukup_semua' => $cabangSufficient,
                'total_stok' => $totalStokGudangIni,
                'items' => $cabangItemDetails,
            ];
        }

        // Urutkan gudang cabang: yang cukup semua ditaruh paling atas, lalu berdasarkan total stok terbanyak
        usort($cabangAnalisis, function ($a, $b) {
            if ($a['is_cukup_semua'] !== $b['is_cukup_semua']) {
                return $b['is_cukup_semua'] <=> $a['is_cukup_semua'];
            }
            return $b['total_stok'] <=> $a['total_stok'];
        });

        // 3. Kesimpulan & Rekomendasi
        $statusFulfillment = 'BUAT_PO';
        if ($utamaSufficient) {
            $statusFulfillment = 'GUDANG_UTAMA';
        } elseif ($adaCabangYangCukup) {
            $statusFulfillment = 'GUDANG_CABANG';
        }

        // Data barang untuk PO (jika diperlukan)
        $poItems = [];
        foreach ($itemKebutuhan as $item) {
            $poItems[] = [
                'barang_id' => $item['barang_id'],
                'qty' => $item['qty_diminta'],
            ];
        }

        return [
            'gudang_utama' => $gudangUtama,
            'utama_sufficient' => $utamaSufficient,
            'utama_items' => $utamaItems,
            'cabang_analisis' => $cabangAnalisis,
            'ada_cabang_cukup' => $adaCabangYangCukup,
            'gudang_cabang_lengkap' => $gudangCabangLengkap,
            'status_fulfillment' => $statusFulfillment, // 'GUDANG_UTAMA', 'GUDANG_CABANG', 'BUAT_PO'
            'po_items_json' => json_encode($poItems),
        ];
    }

    /**
     * Memeriksa apakah user saat ini memiliki wewenang untuk menyetujui (ACC/Kirim/Alihkan/Tolak) pengajuan transfer.
     * Aturan:
     * 1. Super Admin dan Manager Purchasing selalu memiliki wewenang approval.
     * 2. User pemohon (staff cabang pemohon) TIDAK BOLEH meng-ACC pengajuannya sendiri.
     * 3. Jika user bukan Super Admin / Manager, hanya staf dari gudang penyedia yang boleh meng-ACC pengiriman barang dari gudangnya.
     */
    public function canUserApprove(?User $user = null): bool
    {
        $user = $user ?? auth()->user();
        if (!$user) return false;

        // Super Admin selalu berhak
        if ($user->hasRole('Super Admin')) return true;

        // Manager (Purchasing / Operasional) selalu berhak
        if ($user->hasRole('Manager Purchasing') || $user->hasRole('Manager') || $user->can('approve_po')) return true;

        // Pemohon tidak boleh meng-ACC permintaannya sendiri
        if ((int)$user->id === (int)$this->user_pemohon_id) return false;

        // Jika user memiliki wilayah pelayanan yang sama dengan gudang pemohon, ia adalah pihak pemohon -> tidak boleh ACC
        if ($user->wilayah_pelayanan_id && $this->gudangPemohon && (int)$user->wilayah_pelayanan_id === (int)$this->gudangPemohon->wilayah_pelayanan_id) {
            return false;
        }

        // Staf Gudang Penyedia (gudang yang diminta mengirimkan stok) memiliki wewenang untuk konfirmasi ACC & kirim
        if ($this->gudangPenyedia && $user->wilayah_pelayanan_id && (int)$user->wilayah_pelayanan_id === (int)$this->gudangPenyedia->wilayah_pelayanan_id) {
            return $user->hasAnyPermission(['kelola_transaksi_gudang', 'kelola_pengajuan_transfer', 'kelola_gudang']);
        }

        return false;
    }
}


