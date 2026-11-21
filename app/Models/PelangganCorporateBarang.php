<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelangganCorporateBarang extends Model
{
    protected $fillable = [
        'pelanggan_corporate_id',
        'barang_id',
        'jumlah',
        'harga',
        'satuan',
        'keterangan',
        'status_alokasi',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_corporate_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}