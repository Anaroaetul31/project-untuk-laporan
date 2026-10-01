<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTransaksiGudang extends Model
{

    protected $table = 'detail_transaksi_gudang';

    protected $fillable = [
        'transaksi_gudang_id',
        'barang_id',
        'jumlah',
        'keterangan_item',
    ];

    public function transaksiGudang(): BelongsTo
    {
        return $this->belongsTo(TransaksiGudang::class, 'transaksi_gudang_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    /**
     * Kondisi perangkat per baris (BAIK/RUSAK/HILANG) untuk transaksi barang
     * masuk via API, diekstrak dari keterangan_item yang ditulis dengan
     * format baku "Pengembalian perangkat (kondisi: X)". Baris dari alur
     * lain (teks bebas) mengembalikan null.
     */
    public function getKondisiLabelAttribute(): ?string
    {
        if (preg_match('/\(kondisi:\s*(BAIK|RUSAK|HILANG)\)/i', (string) $this->keterangan_item, $m)) {
            return strtoupper($m[1]);
        }

        return null;
    }

}

