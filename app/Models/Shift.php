<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $table = 'shifts';

    protected $fillable = [
        'nama_shift',
        'kode_shift',
        'jam_masuk',
        'jam_pulang',
        'toleransi_menit',
        'lintas_hari',
        'warna',
        'keterangan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'lintas_hari' => 'boolean',
            'is_active' => 'boolean',
            'toleransi_menit' => 'integer',
        ];
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'shift_id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'default_shift_id');
    }

    public function getFormattedJamAttribute(): string
    {
        $masuk = substr($this->jam_masuk, 0, 5);
        $pulang = substr($this->jam_pulang, 0, 5);
        $overnight = $this->lintas_hari ? ' (+1 hari)' : '';

        return "{$masuk} - {$pulang} WIB{$overnight}";
    }

    public function getBatasMasukAttribute(): string
    {
        $toleransi = (int) ($this->toleransi_menit ?? 15);
        return Carbon::createFromFormat('H:i:s', $this->jam_masuk)
            ->addMinutes($toleransi)
            ->format('H:i');
    }
}
