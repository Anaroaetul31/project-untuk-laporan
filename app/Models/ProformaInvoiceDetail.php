<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProformaInvoiceDetail extends Model
{
    use HasFactory;

    protected $table = 'proforma_invoice_details';

    protected $fillable = [
        'proforma_id',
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

    public function proformaInvoice()
    {
        return $this->belongsTo(ProformaInvoice::class, 'proforma_id');
    }

    public function pelangganCorporateService()
    {
        return $this->belongsTo(PelangganCorporateService::class, 'pelanggan_corporate_service_id');
    }
}
