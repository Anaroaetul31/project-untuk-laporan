<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahPelayanan extends Model
{
    protected $fillable = [
        'nama_wilayah',
        'keterangan',
        'provinsi_code',
        'provinsi_nama',
        'kota_kab_code',
        'kota_kab_nama',
        'server_radius',
        'kota_kab_alamat',
    ];

    public function users()
    {
        return $this->hasMany(\App\Models\User::class, 'wilayah_pelayanan_id');
    }
}
