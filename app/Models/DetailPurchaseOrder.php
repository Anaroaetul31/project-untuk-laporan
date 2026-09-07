<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPurchaseOrder extends Model
{

    use HasFactory;

    protected $table = 'detail_purchase_orders';

    protected $fillable = [
        'purchase_order_id',
        'barang_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
        'tipe_item',
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

}

