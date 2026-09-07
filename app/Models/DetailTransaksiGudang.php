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

}

