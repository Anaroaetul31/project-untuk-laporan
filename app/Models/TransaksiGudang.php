<?php

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransaksiGudang extends Model
{
    use LogsActivity;

    use HasFactory;

    protected $table = 'transaksi_gudang';

    protected $fillable = [
        'kode_transaksi',
        'kode_referensi',
        'gudang_id',
        'gudang_tujuan_id',
        'purchase_order_id',
        'faktur_pemasok_id',
        'jenis_transaksi',
        'tanggal_transaksi',
        'keterangan',
        'user_penerima_id',
        'status_transaksi',
        'status_pelabelan',
        'total_qty',
        'barcoded_qty',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'datetime',
    ];

    /**
     * Keterangan siap tampil: buang bagian teknis agar yang terlihat hanya
     * teks yang bermakna bagi pengguna gudang.
     * - Selalu buang ekor "[ref: ...]" (data asli tetap di DB).
     * - Baris barang masuk via API (punya kode_referensi): kembalikan teks
     *   pengirim ("Pengembalian perangkat WO Upgrade/Downgrade ...") dan
     *   buang awalan generik. Bila teks pengirim kosong, teks generik
     *   dipertahankan.
     */
    public function getKeteranganTampilAttribute(): string
    {
        $teks = preg_replace('/\s*\[ref:[^\]]*\]\s*$/', '', (string) ($this->keterangan ?? ''));

        if ($this->jenis_transaksi === 'MASUK' && ! empty($this->kode_referensi)) {
            $teks = preg_replace('/^Pengembalian perangkat \(Barang Masuk\) dari .+? - /s', '', $teks);
            // Ringkas teks pengirim: "Pengembalian perangkat WO Upgrade/
            // Downgrade WO/DOWN/... (site: X)" -> "Pengembalian perangkat
            // WO/DOWN/...". Varian Upgrade saja / Downgrade saja ikut
            // diringkas. Tidak cocok -> teks dibiarkan apa adanya.
            $teks = preg_replace('/\s*\(site:[^)]*\)\s*$/', '', $teks);
            $teks = preg_replace('/\bWO\s+(?:Upgrade\/Downgrade|Upgrade|Downgrade)\s+/i', '', $teks);
        }

        return $teks !== '' ? $teks : '-';
    }

    public function gudang(): BelongsTo
    {
        return $this->belongsTo(Gudang::class, 'gudang_id');
    }

    public function userPenerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_penerima_id');
    }

    public function gudangTujuan(): BelongsTo
    {
        return $this->belongsTo(Gudang::class, 'gudang_tujuan_id');
    }

    public function detailItems(): HasMany
    {
        return $this->hasMany(DetailTransaksiGudang::class, 'transaksi_gudang_id');
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function fakturPemasok(): BelongsTo
    {
        return $this->belongsTo(FakturPemasok::class, 'faktur_pemasok_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
