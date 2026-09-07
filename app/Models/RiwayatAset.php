<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatAset extends Model
{

    use HasFactory;

    protected $table = 'riwayat_asets';

    public $timestamps = false;

    protected $fillable = [
        'aset_id',
        'aksi',
        'keterangan',
        'latitude',
        'longitude',
        'user_id',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'aset_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}

