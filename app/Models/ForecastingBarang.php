<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForecastingBarang extends Model
{
    protected $fillable = [
        'forecasting_id',
        'barang_id',
        'jumlah',
        'harga',
        'satuan',
        'keterangan',
    ];

    public function forecasting()
    {
        return $this->belongsTo(Forecasting::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}