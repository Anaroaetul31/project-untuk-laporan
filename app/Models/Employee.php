<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pegawai';

    protected $fillable = [
        'employee_code',
        'full_name',
        'email',
        'photo',
        'face_photo',
        'face_descriptor',
        'password',
        'phone_number',
        'position',
        'department',
        'base_salary',
        'office_id',
        'role',
        'status',
        'join_date',
        'annual_leave_quota',
        'default_shift_id',
    ];

    protected function casts(): array
    {
        return [
            'join_date' => 'date',
            'base_salary' => 'decimal:2',
        ];
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the office location associated with the employee.
     */
    public function office()
    {
        return $this->belongsTo(OfficeLocation::class, 'office_id');
    }

    /**
     * Get the default shift for the employee.
     */
    public function defaultShift()
    {
        return $this->belongsTo(Shift::class, 'default_shift_id');
    }

    /**
     * Get the schedules for the employee.
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'employee_id');
    }

    /**
     * Get the attendances for the employee.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the leave requests for the employee.
     */
    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Remaining annual leave days for the current year.
     */
    public function remainingAnnualLeave(): int
    {
        $used = $this->leaveRequests()
            ->where('jenis_cuti', 'tahunan')
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->whereYear('tanggal_mulai', now()->year)
            ->sum('jumlah_hari');

        return max(0, (int) $this->annual_leave_quota - (int) $used);
    }

    /**
     * Get the overtime requests for the employee.
     */
    public function overtimeRequests()
    {
        return $this->hasMany(OvertimeRequest::class, 'employee_id');
    }

    /**
     * Accessor: Pastikan nomor telepon selalu berawalan '0' saat ditampilkan
     */
    public function getPhoneNumberAttribute($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        $cleaned = preg_replace('/[^0-9]/', '', (string) $value);
        if (str_starts_with($cleaned, '62')) {
            return '0' . substr($cleaned, 2);
        }
        if (! str_starts_with($cleaned, '0')) {
            return '0' . $cleaned;
        }

        return $cleaned;
    }
}
