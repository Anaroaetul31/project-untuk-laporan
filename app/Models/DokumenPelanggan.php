<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenPelanggan extends Model
{
    protected $table = 'dokumen_pelanggans';

    protected $guarded = [];

    public function pelanggan()
    {
        return $this->belongsTo(PelangganCorporate::class, 'pelanggan_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function proposal()
    {
        return $this->belongsTo(ProposalTeknis::class, 'proposal_id');
    }
}
