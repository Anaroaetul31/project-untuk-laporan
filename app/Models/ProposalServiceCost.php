<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalServiceCost extends Model
{
    use HasFactory;

    protected $table = 'proposal_service_costs';
    
    protected $guarded = ['id'];

    public function proposalTeknis()
    {
        return $this->belongsTo(ProposalTeknis::class, 'proposal_teknis_id');
    }
}
