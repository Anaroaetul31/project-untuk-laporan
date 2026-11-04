<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class KategoriBarang extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'kategori_barangs';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'deskripsi',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['kode_kategori', 'nama_kategori', 'deskripsi'])
            ->logOnlyDirty()
            ->useLogName('kategori_barang')
            ->setDescriptionForEvent(fn(string $eventName) => "Kategori barang {$eventName}");
    }

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class, 'kategori_barang_id');
    }
}
