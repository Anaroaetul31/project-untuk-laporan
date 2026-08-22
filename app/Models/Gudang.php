<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gudang extends Model
{
    protected $table = 'gudangs';

    protected $fillable = [
        'kode_gudang',
        'nama_gudang',
        'alamat_lokasi',
        'keterangan',
    ];

    /**
     * Relationship with Barang via pivot table gudang_barang
     */
    public function barangs(): BelongsToMany
    {
        return $this->belongsToMany(Barang::class, 'gudang_barang')
                    ->withPivot(['id', 'stok_awal', 'stok', 'stok_minimum', 'harga_beli', 'lokasi_rak'])
                    ->withTimestamps();
    }

    /**
     * Relationship with TransaksiGudang
     */
    public function transaksiGudangs(): HasMany
    {
        return $this->hasMany(TransaksiGudang::class, 'gudang_id');
    }
}
