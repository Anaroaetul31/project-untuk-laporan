<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelangganCorporateService extends Model
{
    protected $table = 'pelanggan_corporate_services';

    protected $fillable = [
        'pelanggan_corporate_id',
        'service_corporate_id',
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
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_corporate_id');
    }

    public function serviceCorporate()
    {
        return $this->belongsTo(ServiceCorporate::class, 'service_corporate_id');
    }
}
