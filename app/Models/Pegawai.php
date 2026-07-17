<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\WilayahPelayanan;

class Pegawai extends Model
{
    protected $table = 'pegawais';

    protected $fillable = [
        'user_id',
        'nip',
        'nama',
        'jabatan_id',
        'wilayah_pelayanan_id',
        'no_hp',
        'alamat',
        'foto',
        'ttd',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wilayah()
    {
        return $this->belongsTo(
            WilayahPelayanan::class,
            'wilayah_pelayanan',
            'zone_code'
        );
    }
}
