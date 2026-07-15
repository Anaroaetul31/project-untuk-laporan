<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahProvinsi extends Model
{
    protected $table = 'master_wilayah_provinsi';

    protected $fillable = [
        'prov_id',
        'prov_code',
        'prov_name',
    ];

    public function wilayahPelayanan()
    {
        return $this->hasMany(WilayahPelayanan::class, 'zone_reference', 'prov_code');
    }
}
