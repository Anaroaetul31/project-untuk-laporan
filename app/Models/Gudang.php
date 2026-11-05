<?php

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gudang extends Model
{
    use LogsActivity;

    protected $table = 'gudangs';

    protected $fillable = [
        'kode_gudang',
        'nama_gudang',
        'is_utama',
        'alamat_lokasi',
        'keterangan',
        'wilayah_pelayanan_id',
    ];

    protected $casts = [
        'is_utama' => 'boolean',
    ];

    /**
     * Get the primary / main warehouse
     */
    public static function getGudangUtama(): ?self
    {
        return static::where('is_utama', true)->first()
            ?? static::where('nama_gudang', 'like', '%Utama%')->first()
            ?? static::first();
    }

    public function wilayahPelayanan()
    {
        return $this->belongsTo(WilayahPelayanan::class, 'wilayah_pelayanan_id');
    }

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

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
