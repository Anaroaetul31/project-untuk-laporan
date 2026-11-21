<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceDetail extends Model
{
    use HasFactory;

    protected $table = 'invoice_details';

    protected $fillable = [
        'invoice_id',
        'pelanggan_corporate_service_id',
        'deskripsi_item',
        'harga',
        'pajak',
        'total',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'pajak' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function pelangganCorporateService()
    {
        return $this->belongsTo(PelangganCorporateService::class, 'pelanggan_corporate_service_id');
    }
}
