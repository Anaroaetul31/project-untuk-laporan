<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCorporate extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'harga',
        'ppn',
        'unit',
        'colo',
    ];

    public function pelangganCorporates()
    {
        return $this->hasMany(PelangganCorporate::class);
    }
}
