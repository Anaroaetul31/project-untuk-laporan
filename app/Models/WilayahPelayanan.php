<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahPelayanan extends Model
{
    protected $table = 'master_wilayah_pelayanan';

    protected $fillable = [
        'zone_id',
        'zone_reference',
        'zone_code',
        'zone_name',
        'zone_server',
        'zone_alamat'
    ];

    public function wilayahProvinsi()
    {
        return $this->belongsTo(WilayahProvinsi::class, 'zone_reference', 'prov_code');
    }
}
