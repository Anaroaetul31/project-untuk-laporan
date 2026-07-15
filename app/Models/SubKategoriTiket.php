<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKategoriTiket extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function kategori_tiket()
    {
        return $this->belongsTo(KategoriTiket::class);
    }
}
