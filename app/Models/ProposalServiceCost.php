<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProposalServiceCost extends Model
{
    protected $guarded = [];

    protected $casts = [
        'harga' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'ppn' => 'boolean',
    ];

    public function proposal()
    {
        return $this->belongsTo(Proposal::class, 'proposal_id');
    }

    public function pelangganService()
    {
        return $this->belongsTo(PelangganCorporateService::class, 'pelanggan_service_id');
    }
}
