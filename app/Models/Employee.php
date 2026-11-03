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
        'address',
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
     * Get the user account associated with the employee.
     */
    public function user()
    {
        return $this->hasOne(User::class, 'email', 'email');
    }

    /**
     * Check if employee has specific role or one of multiple roles.
     */
    public function hasRole(string|array $roles): bool
    {
        $currentRole = strtolower($this->role ?? 'pegawai');

        if (in_array($currentRole, ['admin', 'super_admin'], true)) {
            return true;
        }

        if (is_array($roles)) {
            $allowed = array_map('strtolower', $roles);

            return in_array($currentRole, $allowed, true);
        }

        return $currentRole === strtolower($roles);
    }

    /**
     * Check if employee is Admin.
     */
    public function isAdmin(): bool
    {
        return in_array(strtolower($this->role ?? 'pegawai'), ['admin', 'super_admin'], true);
    }

    /**
     * Check if employee is HRD or Admin.
     */
    public function isHrd(): bool
    {
        return in_array(strtolower($this->role ?? 'pegawai'), ['admin', 'super_admin', 'hrd'], true);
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

    /**
     * Relasi ke pengaturan gaji khusus pegawai (gaji pokok, rate harian, tipe gaji)
     */
    public function salarySetting()
    {
        return $this->hasOne(EmployeeSalarySetting::class, 'employee_id');
    }

    /**
     * Relasi ke riwayat penggajian (payrolls) pegawai
     */
    public function payrolls()
    {
        return $this->hasMany(Payroll::class, 'employee_id');
    }

    /**
     * Relasi ke daftar tunjangan & potongan aktif pegawai
     */
    public function allowanceItems()
    {
        return $this->hasMany(EmployeeAllowanceItem::class, 'employee_id');
    }
}
