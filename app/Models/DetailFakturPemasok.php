<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailFakturPemasok extends Model
{

    use HasFactory;

    protected $table = 'detail_faktur_pemasok';

    protected $fillable = [
        'faktur_pemasok_id',
        'barang_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
        'tipe_item',
    ];

    public function fakturPemasok()
    {
        return $this->belongsTo(FakturPemasok::class, 'faktur_pemasok_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

}

