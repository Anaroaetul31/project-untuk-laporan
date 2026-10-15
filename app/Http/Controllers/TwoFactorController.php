<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Setting;
use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;

class TwoFactorController extends Controller
{
    /**
     * Start 2FA setup or reset: generate secret and QR code.
     */
    public function setup(Request $request)
    {
        $user = auth()->user();
        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $setting = Setting::first();
        $issuer = $setting && ! empty($setting->nama_kantor) ? $setting->nama_kantor : 'CV Akses Digital';

        // Generate a new fresh secret for setup/reset
        $secret = TwoFactorService::generateSecretKey();
        $request->session()->put('2fa_setup_secret', $secret);

        $otpauthUrl = TwoFactorService::getOtpAuthUrl($issuer, $user->email, $secret);
        $qrCodeDataUri = TwoFactorService::generateQrCodeSvg($otpauthUrl);

        return response()->json([
            'success' => true,
            'secret' => $secret,
            'qr_code' => $qrCodeDataUri,
            'otpauth_url' => $otpauthUrl,
            'account' => $user->email,
            'issuer' => $issuer,
        ]);
    }

    /**
     * Confirm 2FA setup with a 6-digit TOTP code.
     */
    public function confirm(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string'],
            'secret' => ['nullable', 'string'],
        ]);

        $user = auth()->user();
        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $secret = $request->input('secret') ?: $request->session()->get('2fa_setup_secret');

        if (empty($secret)) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi konfigurasi 2FA telah kadaluarsa. Silakan muat ulang.',
            ], 422);
        }

        $code = preg_replace('/\s+/', '', $request->input('code'));

        if (! TwoFactorService::verifyCode($secret, $code)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode verifikasi 6 digit tidak sesuai atau sudah kadaluarsa. Pastikan jam pada perangkat Anda akurat.',
            ], 422);
        }

        // Generate 8 fresh recovery codes
        $recoveryCodes = TwoFactorService::generateRecoveryCodes();

        $user->two_factor_secret = $secret;
        $user->two_factor_recovery_codes = json_encode($recoveryCodes);
        $user->two_factor_confirmed_at = now();
        $user->save();

        $request->session()->forget('2fa_setup_secret');

        return response()->json([
            'success' => true,
            'message' => 'Autentikasi Dua Faktor (2FA) berhasil diaktifkan!',
            'recovery_codes' => $recoveryCodes,
        ]);
    }

    /**
     * Get list of recovery codes.
     */
    public function recoveryCodes()
    {
        $user = auth()->user();
        if (! $user || ! $user->hasTwoFactorEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Autentikasi 2FA belum aktif pada akun ini.',
            ], 400);
        }

        $codes = $user->getRecoveryCodes();

        // If user has 2FA enabled but no recovery codes yet, generate them now
        if (empty($codes)) {
            $codes = TwoFactorService::generateRecoveryCodes();
            $user->two_factor_recovery_codes = json_encode($codes);
            $user->save();
        }

        return response()->json([
            'success' => true,
            'recovery_codes' => $codes,
        ]);
    }

    /**
     * Regenerate new recovery codes.
     */
    public function regenerateRecoveryCodes(Request $request)
    {
        $user = auth()->user();
        if (! $user || ! $user->hasTwoFactorEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Autentikasi 2FA belum aktif pada akun ini.',
            ], 400);
        }

        $codes = TwoFactorService::generateRecoveryCodes();
        $user->two_factor_recovery_codes = json_encode($codes);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => '10 Kode Cadangan baru berhasil dibuat!',
            'recovery_codes' => $codes,
        ]);
    }

    /**
     * Download recovery codes as a .txt file.
     */
    public function downloadRecoveryCodes()
    {
        $user = auth()->user();
        if (! $user || ! $user->hasTwoFactorEnabled()) {
            return redirect()->back()->with('error', '2FA belum aktif.');
        }

        $codes = $user->getRecoveryCodes();
        if (empty($codes)) {
            $codes = TwoFactorService::generateRecoveryCodes();
            $user->two_factor_recovery_codes = json_encode($codes);
            $user->save();
        }

        $setting = Setting::first();
        $appName = $setting && ! empty($setting->nama_kantor) ? $setting->nama_kantor : 'CV Akses Digital';

        $content = "========================================================\n";
        $content .= "  KODE CADANGAN AUTENTIKASI DUA FAKTOR (2FA)\n";
        $content .= "  {$appName}\n";
        $content .= "========================================================\n\n";
        $content .= "Akun        : {$user->email}\n";
        $content .= 'Dibuat pada : ' . now()->format('d M Y H:i:s') . "\n\n";
        $content .= "PERINGATAN:\n";
        $content .= "- Simpan kode-kode ini di tempat yang aman dan rahasia.\n";
        $content .= "- Setiap kode hanya dapat digunakan SATU KALI untuk masuk\n";
        $content .= "  jika Anda kehilangan akses ke aplikasi authenticator.\n\n";
        $content .= "DAFTAR KODE CADANGAN:\n";
        $content .= "--------------------------------------------------------\n";
        foreach ($codes as $index => $code) {
            $num = str_pad($index + 1, 2, ' ', STR_PAD_LEFT);
            $content .= " [{$num}]  {$code}\n";
        }
        $content .= "--------------------------------------------------------\n";

        $filename = 'kode-cadangan-2fa-' . preg_replace('/[^a-zA-Z0-9]/', '-', strtolower($user->email)) . '.txt';

        return Response::make($content, 200, [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Update emergency WhatsApp number.
     */
    public function updateWaNumber(Request $request)
    {
        $request->validate([
            'phone_number' => ['required', 'string', 'min:8', 'max:25'],
        ]);

        $user = auth()->user();
        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $inputPhone = trim($request->input('phone_number'));

        // Normalize format
        $cleaned = preg_replace('/[^\d+]/', '', $inputPhone);
        if (str_starts_with($cleaned, '0')) {
            $cleaned = '+62 ' . substr($cleaned, 1);
        } elseif (str_starts_with($cleaned, '62') && ! str_starts_with($cleaned, '+62')) {
            $cleaned = '+' . $cleaned;
        } elseif (! str_starts_with($cleaned, '+')) {
            $cleaned = '+62 ' . $cleaned;
        }

        $user->two_factor_wa_phone = $cleaned;
        $user->save();

        // Also update employee profile if exists
        $employee = Employee::where('email', $user->email)->first();
        if ($employee) {
            $employee->phone_number = $cleaned;
            $employee->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Nomor WhatsApp darurat berhasil diperbarui.',
            'phone' => $cleaned,
            'masked' => $user->getMaskedWaNumber(),
        ]);
    }

    /**
     * Disable 2FA.
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = auth()->user();
        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        if (! Hash::check($request->password, $user->kata_sandi)) {
            return response()->json([
                'success' => false,
                'message' => 'Kata sandi saat ini tidak cocok.',
            ], 422);
        }

        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Autentikasi Dua Faktor (2FA) berhasil dinonaktifkan.',
        ]);
    }
}
