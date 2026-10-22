<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OvertimeRequest extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_lembur';

    protected $fillable = [
        'employee_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'durasi_jam',
        'durasi_aktual',
        'jam_pulang_aktual',
        'keterangan_pekerjaan',
        'status',
        'catatan_hrd',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'durasi_jam' => 'decimal:2',
            'durasi_aktual' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    public function calculateDurasiAktual(bool $force = false): ?float
    {
        if (! $force && $this->durasi_aktual !== null) {
            return (float) $this->durasi_aktual;
        }

        // Cari data absensi pada tanggal lembur
        $attendance = Attendance::where('employee_id', $this->employee_id)
            ->whereDate('date', $this->tanggal)
            ->first();

        if (! $attendance || ! $attendance->clock_out_time) {
            return null;
        }

        $jamMulai = $this->jam_mulai ?: '16:00:00';
        $clockOut = $attendance->clock_out_time;

        if ($clockOut > $jamMulai) {
            $start = Carbon::parse($jamMulai);
            $out = Carbon::parse($clockOut);
            $diffMinutes = abs($out->diffInMinutes($start));
            $hours = round($diffMinutes / 60, 2);
            $finalHours = min((float) $this->durasi_jam, $hours);
        } else {
            $finalHours = 0.0;
        }

        $this->durasi_aktual = $finalHours;
        $this->jam_pulang_aktual = $clockOut;
        $this->saveQuietly();

        return (float) $finalHours;
    }

    public function getDurasiDibayarAttribute(): float
    {
        if ($this->durasi_aktual !== null) {
            return (float) $this->durasi_aktual;
        }

        $calculated = $this->calculateDurasiAktual();
        if ($calculated !== null) {
            return $calculated;
        }

        // Jika belum presensi pulang atau absensi belum ada, lembur belum terealisasi
        return 0.0;
    }

    public static function syncDurasiAktual(?int $employeeId = null, ?string $startDate = null, ?string $endDate = null): void
    {
        $query = static::where('status', 'disetujui');
        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }
        if ($startDate && $endDate) {
            $query->whereBetween('tanggal', [$startDate, $endDate]);
        }

        $items = $query->get();
        foreach ($items as $item) {
            $item->calculateDurasiAktual(true);
        }
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
