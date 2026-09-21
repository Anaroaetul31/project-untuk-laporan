<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermintaanBarang extends Model
{
    use HasFactory;

    protected $table = 'permintaan_barangs';

    protected $fillable = [
        'kode_permintaan',
        'tanggal_permintaan',
        'referensi_pemasangan_id',
        'nama_teknisi',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'tanggal_permintaan' => 'date',
    ];

    /**
     * Get the details for the permintaan barang.
     */
    public function details(): HasMany
    {
        return $this->hasMany(PermintaanBarangDetail::class, 'permintaan_barang_id');
    }
}
