<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemasok extends Model
{
    use HasFactory;

    protected $table = 'supplier';

    protected $fillable = [
        'kode_pemasok',
        'nama_pemasok',
        'nama_bank',
        'nomor_rekening',
        'nama_penerima',
        'nama_ewallet',
        'nomor_ewallet',
        'nama_akun_ewallet',
        'alamat',
        'telepon',
    ];

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class, 'pemasok_id');
    }
}
