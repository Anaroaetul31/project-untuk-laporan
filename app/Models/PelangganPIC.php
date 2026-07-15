<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelangganPIC extends Model
{
    protected $table = 'pelanggan_corporate_pics';

    protected $fillable = [
        'pelanggan_corporate_id',
        'nama',
        'jenis_pic',
        'bagian',
        'jabatan',
        'email',
        'kontak',
    ];

    public function pelangganCorporate()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_corporate_id');
    }
}
