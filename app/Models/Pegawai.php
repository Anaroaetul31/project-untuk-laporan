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
        'wilayah_pelayanan',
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

    public function jabatan()
    {
        return $this->belongsTo(\Spatie\Permission\Models\Role::class, 'jabatan_id');
    }

    public function wilayah()
    {
        return $this->belongsTo(
            WilayahPelayanan::class,
            'wilayah_pelayanan',
            'zone_code'
        );
    }

    public function marketing()
    {
        return $this->hasOne(Marketing::class, 'pegawai_id');
    }
}
