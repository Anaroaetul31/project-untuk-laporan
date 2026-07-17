<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalItemCost extends Model
{
    use HasFactory;

    protected $table = 'proposal_item_costs';
    
    protected $guarded = ['id'];

    public function proposalTeknis()
    {
        return $this->belongsTo(ProposalTeknis::class, 'proposal_teknis_id');
    }
}
