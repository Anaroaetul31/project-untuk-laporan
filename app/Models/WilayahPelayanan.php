<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahPelayanan extends Model
{
    protected $fillable = [
        'nama_wilayah',
        'keterangan',
    ];

    public function users()
    {
        return $this->hasMany(\App\Models\User::class, 'wilayah_pelayanan_id');
    }
}
