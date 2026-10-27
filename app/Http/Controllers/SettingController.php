<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Tampilkan halaman formulir konfigurasi kantor & skema penggajian
     */
    public function index()
    {
        $setting = Setting::first();
        $pengaturan_absensi = [
            'nama_kantor' => $setting ? $setting->nama_kantor : 'Menara Astra Lt. 24',
            'kantor_lat' => $setting ? $setting->kantor_lat : -6.7103751,
            'kantor_lng' => $setting ? $setting->kantor_lng : 108.5429418,
            'radius_toleransi' => $setting ? $setting->radius_toleransi : 500,
            'jam_masuk' => $setting ? $setting->jam_masuk : '08:00',
            'jam_pulang' => $setting ? $setting->jam_pulang : '17:00',
            'gaji_harian_default' => $setting ? ($setting->gaji_harian_default ?? 150000) : 150000,
            'bonus_kehadiran_penuh' => $setting ? ($setting->bonus_kehadiran_penuh ?? 300000) : 300000,
            'max_terlambat_bonus' => $setting ? ($setting->max_terlambat_bonus ?? 0) : 0,
            'upah_lembur_per_jam' => $setting ? ($setting->upah_lembur_per_jam ?? 20000) : 20000,
        ];

        return view('pengaturan.index', compact('pengaturan_absensi'));
    }

    /**
     * Simpan pembaruan pengaturan kantor & skema penggajian
     */
    public function store(Request $request)
    {
        $setting = Setting::first();
        if (! $setting) {
            $setting = new Setting;
        }

        $setting->nama_kantor = $request->nama_kantor;
        $setting->kantor_lat = $request->kantor_lat;
        $setting->kantor_lng = $request->kantor_lng;
        $setting->radius_toleransi = $request->radius_toleransi;

        if ($request->has('jam_masuk')) {
            $setting->jam_masuk = $request->jam_masuk;
        }
        if ($request->has('jam_pulang')) {
            $setting->jam_pulang = $request->jam_pulang;
        }

        if ($request->has('gaji_harian_default')) {
            $cleanedDaily = preg_replace('/[^0-9]/', '', (string) $request->gaji_harian_default);
            $setting->gaji_harian_default = $cleanedDaily !== '' ? (float) $cleanedDaily : 150000;
        }
        if ($request->has('bonus_kehadiran_penuh')) {
            $cleanedBonus = preg_replace('/[^0-9]/', '', (string) $request->bonus_kehadiran_penuh);
            $setting->bonus_kehadiran_penuh = $cleanedBonus !== '' ? (float) $cleanedBonus : 300000;
        }
        if ($request->has('max_terlambat_bonus')) {
            $setting->max_terlambat_bonus = (int) $request->max_terlambat_bonus;
        }
        if ($request->has('upah_lembur_per_jam')) {
            $cleanedLembur = preg_replace('/[^0-9]/', '', (string) $request->upah_lembur_per_jam);
            $setting->upah_lembur_per_jam = $cleanedLembur !== '' ? (float) $cleanedLembur : 20000;
        }

        $setting->save();

        return redirect()->back()->with('success', 'Pengaturan kantor dan skema penggajian berhasil diperbarui!');
    }
}
