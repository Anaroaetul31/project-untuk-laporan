<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShiftSwap extends Model
{
    use HasFactory;

    protected $table = 'tukar_shift';

    protected $fillable = [
        'kode_pengajuan',
        'pengaju_id',
        'pengaju_jadwal_id',
        'pengaju_tanggal',
        'pengaju_shift_id',
        'rekan_id',
        'rekan_jadwal_id',
        'rekan_tanggal',
        'rekan_shift_id',
        'alasan',
        'status_rekan',
        'catatan_rekan',
        'respon_rekan_pada',
        'status_hrd',
        'catatan_hrd',
        'respon_hrd_pada',
        'status_akhir',
        'disetujui_pada',
    ];

    protected $casts = [
        'pengaju_tanggal' => 'date',
        'rekan_tanggal' => 'date',
        'respon_rekan_pada' => 'datetime',
        'respon_hrd_pada' => 'datetime',
        'disetujui_pada' => 'datetime',
    ];

    public function pengaju()
    {
        return $this->belongsTo(Employee::class, 'pengaju_id');
    }

    public function rekan()
    {
        return $this->belongsTo(Employee::class, 'rekan_id');
    }

    public function pengajuJadwal()
    {
        return $this->belongsTo(Schedule::class, 'pengaju_jadwal_id');
    }

    public function rekanJadwal()
    {
        return $this->belongsTo(Schedule::class, 'rekan_jadwal_id');
    }

    public function pengajuShift()
    {
        return $this->belongsTo(Shift::class, 'pengaju_shift_id');
    }

    public function rekanShift()
    {
        return $this->belongsTo(Shift::class, 'rekan_shift_id');
    }
}
