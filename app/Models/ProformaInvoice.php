<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProformaInvoice extends Model
{
    use HasFactory;

    protected $table = 'proforma_invoices';

    protected $fillable = [
        'nomor_proforma',
        'pelanggan_corporate_id',
        'kode_corporate',
        'tgl',
        'proforma_tgl',
        'syarat_bayar',
        'tempo',
        'subtotal',
        'pajak',
        'potongan',
        'total',
        'kolom_pembayaran',
        'kolom_tagihan',
        'status',
        'file',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tgl' => 'date',
        'proforma_tgl' => 'date',
        'tempo' => 'date',
        'subtotal' => 'decimal:2',
        'pajak' => 'decimal:2',
        'potongan' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function pelangganCorporate()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_corporate_id');
    }

    public function details()
    {
        return $this->hasMany(ProformaInvoiceDetail::class, 'proforma_id');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'proforma_id');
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
