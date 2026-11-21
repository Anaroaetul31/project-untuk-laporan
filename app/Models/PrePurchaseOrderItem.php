<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrePurchaseOrderItem extends Model
{
    protected $table = 'pre_purchase_order_items';

    protected $guarded = [];

    public function prePurchaseOrder()
    {
        return $this->belongsTo(PrePurchaseOrder::class, 'pre_purchase_order_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
