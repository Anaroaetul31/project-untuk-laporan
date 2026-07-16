<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal_dibuat' => 'date',
        'masa_berlaku' => 'date',
    ];

    public function workOrderSurvei()
    {
        return $this->belongsTo(WorkOrderSurvei::class, 'wo_survei_id');
    }

    public function pelanggan()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_id');
    }

    public function serviceCosts()
    {
        return $this->hasMany(ProposalServiceCost::class, 'proposal_id');
    }

    public function itemCosts()
    {
        return $this->hasMany(ProposalItemCost::class, 'proposal_id');
    }
}
