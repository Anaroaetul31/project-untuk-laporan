<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'invoices';

    protected $fillable = [
        'nomor_invoice',
        'nomor_pajak',
        'proforma_id',
        'tgl_bayar',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status_pembayaran',
        'file_invoice',
        'file_receipt',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tgl_bayar' => 'date',
    ];

    public function proformaInvoice()
    {
        return $this->belongsTo(ProformaInvoice::class, 'proforma_id');
    }

    public function details()
    {
        return $this->hasMany(InvoiceDetail::class, 'invoice_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
