<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman pengaturan akun & preferensi
     */
    public function index()
    {
        $user = auth()->user();
        $employee = Employee::where('email', $user->email)->first();
        $preferences = $user->getNotificationPreferences();

        return view('pengaturan_akun.index', compact('user', 'employee', 'preferences'));
    }

    /**
     * Update preferensi notifikasi & presensi
     */
    public function updatePreferences(Request $request)
    {
        $user = auth()->user();
        $currentPrefs = $user->getNotificationPreferences();

        $updatedPrefs = [
            'jam_masuk' => $request->has('jam_masuk') ? filter_var($request->input('jam_masuk'), FILTER_VALIDATE_BOOLEAN) : ($currentPrefs['jam_masuk'] ?? true),
            'cuti_izin' => $request->has('cuti_izin') ? filter_var($request->input('cuti_izin'), FILTER_VALIDATE_BOOLEAN) : ($currentPrefs['cuti_izin'] ?? true),
            'slip_gaji' => $request->has('slip_gaji') ? filter_var($request->input('slip_gaji'), FILTER_VALIDATE_BOOLEAN) : ($currentPrefs['slip_gaji'] ?? true),
            'presensi_otomatis' => $request->has('presensi_otomatis') ? filter_var($request->input('presensi_otomatis'), FILTER_VALIDATE_BOOLEAN) : ($currentPrefs['presensi_otomatis'] ?? true),
            'anti_spoofing' => $request->has('anti_spoofing') ? filter_var($request->input('anti_spoofing'), FILTER_VALIDATE_BOOLEAN) : ($currentPrefs['anti_spoofing'] ?? true),
        ];

        $user->notification_preferences = json_encode($updatedPrefs);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Preferensi notifikasi & presensi berhasil disimpan.',
            'preferences' => $updatedPrefs,
        ]);
    }

    /**
     * Update profil pegawai (nama & no telp)
     */
    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|min:3|max:100',
            'phone_number' => 'nullable|string|max:20',
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'full_name.min' => 'Nama lengkap minimal 3 karakter.',
            'full_name.max' => 'Nama lengkap maksimal 100 karakter.',
            'phone_number.max' => 'Nomor handphone maksimal 20 karakter.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 422);
            }

            return back()->withErrors($validator)->with('error', $validator->errors()->first());
        }

        $user = auth()->user();
        $user->nama = $request->full_name;
        if ($request->filled('phone_number') && empty($user->two_factor_wa_phone)) {
            $user->two_factor_wa_phone = $request->phone_number;
        }
        $user->save();

        $employee = Employee::where('email', $user->email)->first();
        if ($employee) {
            $employee->full_name = $request->full_name;
            $employee->phone_number = $request->phone_number;
            $employee->save();
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Profil pegawai berhasil diperbarui.',
                'data' => [
                    'full_name' => $user->nama,
                    'phone_number' => $employee?->phone_number ?? $request->phone_number,
                ],
            ]);
        }

        return back()->with('success', 'Profil pegawai berhasil diperbarui.');
    }

    /**
     * Update kata sandi pengguna
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|min:6',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 6 karakter.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 422);
            }

            return back()->withErrors($validator)->with('error', $validator->errors()->first());
        }

        $user = auth()->user();

        if (! Hash::check($request->current_password, $user->kata_sandi)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kata sandi saat ini tidak cocok.',
                ], 422);
            }

            return back()->with('error', 'Kata sandi saat ini tidak cocok.');
        }

        if (Hash::check($request->new_password, $user->kata_sandi)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kata sandi baru tidak boleh sama dengan kata sandi saat ini.',
                ], 422);
            }

            return back()->with('error', 'Kata sandi baru tidak boleh sama dengan kata sandi saat ini.');
        }

        $newHashed = Hash::make($request->new_password);
        $user->kata_sandi = $newHashed;
        $user->save();

        // Sinkronisasi juga ke employee jika ada
        $employee = Employee::where('email', $user->email)->first();
        if ($employee) {
            $employee->password = $newHashed;
            $employee->save();
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Kata sandi berhasil diperbarui.',
            ]);
        }

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
