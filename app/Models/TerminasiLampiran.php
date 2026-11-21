<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TerminasiLampiran extends Model
{
    protected $table = 'terminasi_lampirans';

    protected $guarded = [];

    public function terminasi()
    {
        return $this->belongsTo(TerminasiPelanggan::class, 'terminasi_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
