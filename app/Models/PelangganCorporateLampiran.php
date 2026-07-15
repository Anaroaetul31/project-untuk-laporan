<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelangganCorporateLampiran extends Model
{
    protected $table = 'pelanggan_corporate_lampirans';

    protected $fillable = [
        'pelanggan_corporate_id',
        'kategori',
        'nama_file',
        'path_file',
    ];

    public function pelangganCorporate()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_corporate_id');
    }
}
