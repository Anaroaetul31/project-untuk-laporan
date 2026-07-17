<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelangganCorporateService extends Model
{
    protected $table = 'pelanggan_corporate_services';

    protected $fillable = [
        'pelanggan_id',
        'corporate_service_id',
        'deskripsi',
        'vendor',
        'harga',
        'unit',
        'ppn',
        'total_harga',
        'pembayaran',
        'spk',
        'status'
    ];

    public function pelangganCorporate()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'corporate_service_id');
    }
}
