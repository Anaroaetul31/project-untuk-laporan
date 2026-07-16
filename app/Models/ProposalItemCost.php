<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProposalItemCost extends Model
{
    protected $guarded = [];

    protected $casts = [
        'harga' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function proposal()
    {
        return $this->belongsTo(Proposal::class, 'proposal_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
