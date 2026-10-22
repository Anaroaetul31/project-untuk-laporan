<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'nama_kantor',
        'kantor_lat',
        'kantor_lng',
        'radius_toleransi',
        'jam_masuk',
        'jam_pulang',
        'gaji_harian_default',
        'bonus_kehadiran_penuh',
        'max_terlambat_bonus',
        'upah_lembur_per_jam',
    ];
}
