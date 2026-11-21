<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrePurchaseOrder extends Model
{
    protected $table = 'pre_purchase_orders';

    protected $guarded = [];

    protected $casts = [
        'ppn' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(PrePurchaseOrderItem::class, 'pre_purchase_order_id');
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
