<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Hitung jarak antara 2 titik koordinat menggunakan Haversine Formula
     * Hasil dalam satuan meter
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Radius bumi dalam meter

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * API Absen Masuk (Clock In)
     */
    public function clockIn(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:pegawai,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo' => 'required|image|max:2048', // Maksimal 2MB
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $setting = Setting::first();
        $kantorLat = $setting && $setting->kantor_lat ? (float) $setting->kantor_lat : -6.2088;
        $kantorLng = $setting && $setting->kantor_lng ? (float) $setting->kantor_lng : 106.8456;
        $maxRadius = $setting && $setting->radius_toleransi ? (int) $setting->radius_toleransi : 500;

        // 1. Hitung Jarak
        $distance = $this->calculateDistance(
            $kantorLat, $kantorLng,
            (float) $request->latitude, (float) $request->longitude
        );

        // 2. Validasi Radius
        if ($distance > $maxRadius) {
            return response()->json([
                'message' => 'Anda berada di luar jangkauan kantor.',
                'distance' => round($distance).' meter',
                'max_radius' => $maxRadius.' meter',
            ], 403);
        }

        // 3. Cek apakah sudah absen hari ini
        $today = Carbon::today()->toDateString();
        $existingAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if ($existingAttendance) {
            return response()->json(['message' => 'Anda sudah melakukan absen masuk hari ini.'], 400);
        }

        // 4. Upload Foto Selfie
        $photoPath = $request->file('photo')->store('attendances', 'public');

        $setting = Setting::first();
        $jamMasuk = $setting ? $setting->jam_masuk : '08:00:00';
        $nowTime = Carbon::now()->toTimeString();
        $status = $nowTime > $jamMasuk ? 'terlambat' : 'hadir';

        // 5. Simpan Data Absen
        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'date' => $today,
            'clock_in_time' => $nowTime,
            'clock_in_lat' => $request->latitude,
            'clock_in_long' => $request->longitude,
            'clock_in_distance' => round($distance),
            'clock_in_photo_url' => $photoPath,
            'status' => $status,
        ]);

        return response()->json([
            'message' => 'Berhasil absen masuk.',
            'data' => $attendance,
        ], 200);
    }
}
