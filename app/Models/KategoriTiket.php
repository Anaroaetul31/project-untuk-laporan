<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriTiket extends Model
{
    use HasFactory;

    protected $table = 'master_kategori_tikets';

    protected $guarded = [];

    public function sub_kategori_tikets()
    {
        return $this->hasMany(SubKategoriTiket::class);
    }
}
