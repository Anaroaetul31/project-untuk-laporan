<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GudangBarang extends Model
{

    protected $table = 'gudang_barang';

    protected $fillable = [
        'gudang_id',
        'barang_id',
        'stok_awal',
        'stok',
        'stok_minimum',
        'harga_beli',
        'harga_beli_terakhir',
        'lokasi_rak',
    ];

    public function gudang(): BelongsTo
    {
        return $this->belongsTo(Gudang::class, 'gudang_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

}

