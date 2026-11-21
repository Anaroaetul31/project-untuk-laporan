<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TiketLampiran extends Model
{
    use HasFactory;

    protected $table = 'tiket_lampirans';
    protected $fillable = ['tiket_id', 'jenis_lampiran', 'file_path', 'file_name', 'keterangan'];

    public function tiket()
    {
        return $this->belongsTo(Tiket::class);
    }
}
