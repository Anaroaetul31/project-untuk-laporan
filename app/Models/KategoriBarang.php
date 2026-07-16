<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBarang extends Model
{
    use HasFactory;

    protected $table = 'master_kategori_barangs';

    protected $guarded = [];

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'kategori_barang_id');
    }
}
