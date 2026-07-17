<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalTeknis extends Model
{
    use HasFactory;

    protected $table = 'proposal_teknis';
    
    protected $guarded = ['id'];

    public function pelangganCorporate()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_corporate_id');
    }

    public function serviceCosts()
    {
        return $this->hasMany(ProposalServiceCost::class, 'proposal_teknis_id');
    }

    public function itemCosts()
    {
        return $this->hasMany(ProposalItemCost::class, 'proposal_teknis_id');
    }
}
