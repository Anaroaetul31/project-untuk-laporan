<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'satuan',
        'tipe_item',
        'harga_beli',
        'harga_beli_terakhir',
        'stok',
        'stok_minimum',
    ];

    /**
     * Relationship with Gudang via pivot table gudang_barang
     */
    public function gudangs(): BelongsToMany
    {
        return $this->belongsToMany(Gudang::class, 'gudang_barang')
                    ->withPivot(['id', 'stok_awal', 'stok', 'stok_minimum', 'harga_beli', 'harga_beli_terakhir', 'lokasi_rak'])
                    ->withTimestamps();
    }

    public function detailPurchaseOrders(): HasMany
    {
        return $this->hasMany(DetailPurchaseOrder::class, 'barang_id');
    }

    public function detailTransaksiGudangs(): HasMany
    {
        return $this->hasMany(DetailTransaksiGudang::class, 'barang_id');
    }

    public function asets(): HasMany
    {
        return $this->hasMany(Aset::class, 'barang_id');
    }

    /**
     * Accessor for total stok across all gudangs
     */
    public function getTotalStokAttribute(): int
    {
        if ($this->relationLoaded('gudangs')) {
            return $this->gudangs->sum('pivot.stok');
        }
        return \DB::table('gudang_barang')->where('barang_id', $this->id)->sum('stok') ?: ($this->attributes['stok'] ?? 0);
    }
}
