<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['nama', 'email', 'kata_sandi', 'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at', 'two_factor_wa_phone', 'notification_preferences'])]
#[Hidden(['kata_sandi', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles {
        hasRole as spatieHasRole;
    }

    protected $table = 'pengguna';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_diverifikasi_pada' => 'datetime',
            'kata_sandi' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }

    public function getAuthPasswordName()
    {
        return 'kata_sandi';
    }

    /**
     * Check if 2FA is confirmed and enabled.
     */
    public function hasTwoFactorEnabled(): bool
    {
        return ! empty($this->two_factor_secret) && ! empty($this->two_factor_confirmed_at);
    }

    /**
     * Get recovery codes as an array.
     */
    public function getRecoveryCodes(): array
    {
        if (empty($this->two_factor_recovery_codes)) {
            return [];
        }

        $decoded = json_decode($this->two_factor_recovery_codes, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Validate and consume a recovery code.
     */
    public function useRecoveryCode(string $code): bool
    {
        $code = strtoupper(trim($code));
        $codes = $this->getRecoveryCodes();

        $index = array_search($code, $codes, true);
        if ($index !== false) {
            unset($codes[$index]);
            $this->two_factor_recovery_codes = json_encode(array_values($codes));
            $this->save();

            return true;
        }

        return false;
    }

    /**
     * Format masked WhatsApp number for UI display.
     */
    public function getMaskedWaNumber(): string
    {
        $phone = $this->two_factor_wa_phone;

        if (empty($phone)) {
            $employee = Employee::where('email', $this->email)->first();
            $phone = $employee ? $employee->phone_number : null;
        }

        if (empty($phone)) {
            return '+62 812-****-8890';
        }

        // Clean non-digits
        $digits = preg_replace('/\D/', '', $phone);
        if (str_starts_with($digits, '62')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        if (strlen($digits) >= 8) {
            $start = substr($digits, 0, 3);
            $end = substr($digits, -4);

            return "+62 {$start}-****-{$end}";
        }

        return '+62 '.$digits;
    }

    /**
     * Get user notification & attendance preferences.
     */
    public function getNotificationPreferences(): array
    {
        $defaults = [
            'jam_masuk' => true,
            'cuti_izin' => true,
            'slip_gaji' => true,
            'presensi_otomatis' => true,
            'anti_spoofing' => true,
        ];

        if (empty($this->notification_preferences)) {
            return $defaults;
        }

        $decoded = json_decode($this->notification_preferences, true);

        return is_array($decoded) ? array_merge($defaults, $decoded) : $defaults;
    }

    /**
     * Relasi ke model Employee berdasarkan email
     */
    public function employee()
    {
        return $this->hasOne(Employee::class, 'email', 'email');
    }

    /**
     * Get the role attribute from the employee profile or Spatie roles.
     */
    public function getRoleAttribute(): string
    {
        $spatieRole = $this->roles->first()?->name;
        if ($spatieRole) {
            return $spatieRole;
        }

        return $this->employee?->role ?? 'pegawai';
    }

    /**
     * Check if user has specific role or one of multiple roles (Spatie + Fallback).
     */
    public function hasRole(string|array|\Illuminate\Support\Collection $roles, ?string $guard = null): bool
    {
        $currentRole = strtolower($this->role);

        // Super admin, admin, and manager have access to everything
        if (in_array($currentRole, ['admin', 'super_admin', 'manager'], true)) {
            return true;
        }

        // 1. Cek Spatie Role
        try {
            if ($this->spatieHasRole($roles, $guard)) {
                return true;
            }
        } catch (\Throwable $e) {
            // Ignore error jika cache/tabel belum sinkron
        }

        // 2. Fallback cek employee role
        if (is_array($roles) || $roles instanceof \Illuminate\Support\Collection) {
            $allowed = collect($roles)->map(fn($r) => strtolower(is_string($r) ? $r : ($r->name ?? '')))->all();

            return in_array($currentRole, $allowed, true);
        }

        return $currentRole === strtolower($roles);
    }

    /**
     * Check if user is Admin / Manager.
     */
    public function isAdmin(): bool
    {
        return in_array(strtolower($this->role), ['admin', 'super_admin', 'manager'], true);
    }

    /**
     * Check if user is HRD, Manager, or Admin.
     */
    public function isHrd(): bool
    {
        return in_array(strtolower($this->role), ['admin', 'super_admin', 'manager', 'hrd'], true);
    }
}
