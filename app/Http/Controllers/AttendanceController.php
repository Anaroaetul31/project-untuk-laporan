<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    /**
     * Halaman Utama Presensi Pegawai
     */
    public function index()
    {
        $setting = Setting::first();
        $pengaturan_absensi = [
            'nama_kantor' => $setting ? $setting->nama_kantor : 'Menara Astra Lt. 24',
            'kantor_lat' => $setting ? (float) $setting->kantor_lat : -6.7103751,
            'kantor_lng' => $setting ? (float) $setting->kantor_lng : 108.5429418,
            'radius_toleransi' => $setting ? (int) $setting->radius_toleransi : 500,
            'jam_masuk' => $setting ? $setting->jam_masuk : '08:00:00',
            'jam_pulang' => $setting ? $setting->jam_pulang : '16:00:00',
        ];

        $user = Auth::user();
        $employee = $user ? Employee::where('email', $user->email)->first() : null;
        $attendances = collect();
        $todayAttendance = null;
        $metrics = [
            'tingkat_kehadiran' => 0,
            'tepat_waktu' => true,
            'terlambat_count' => 0,
            'kepatuhan_biometrik' => 100,
            'jam_kerja' => 0,
        ];

        if ($employee) {
            $todayAttendance = Attendance::where('employee_id', $employee->id)
                ->where('date', Carbon::today()->toDateString())
                ->first();

            $attendances = Attendance::where('employee_id', $employee->id)
                ->orderBy('date', 'desc')
                ->take(3)
                ->get();

            // Hitung total akumulasi jam kerja minggu ini
            $startOfWeek = Carbon::now()->startOfWeek()->format('Y-m-d');
            $endOfWeek = Carbon::now()->endOfWeek()->format('Y-m-d');

            $weeklyAttendances = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startOfWeek, $endOfWeek])
                ->whereNotNull('clock_in_time')
                ->whereNotNull('clock_out_time')
                ->get();

            $totalHours = 0;
            foreach ($weeklyAttendances as $att) {
                $in = Carbon::parse($att->clock_in_time);
                $out = Carbon::parse($att->clock_out_time);
                $totalHours += $out->diffInMinutes($in) / 60;
            }
            $metrics['jam_kerja'] = round($totalHours, 1);

            // Hitung tingkat kehadiran bulan berjalan
            $startOfMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endOfMonth = Carbon::now()->endOfMonth()->format('Y-m-d');

            $monthlyAttendances = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->get();

            // Hari kerja bulan ini sampai hari ini
            $totalWorkDays = Carbon::now()->startOfMonth()->diffInDaysFiltered(function (Carbon $date) {
                return ! $date->isWeekend();
            }, Carbon::now());
            if ($totalWorkDays == 0) {
                $totalWorkDays = 1;
            }

            $daysPresent = $monthlyAttendances->count();
            $metrics['tingkat_kehadiran'] = min(100, (int) round(($daysPresent / $totalWorkDays) * 100));

            $lateCount = $monthlyAttendances->where('status', 'terlambat')->count();
            $metrics['tepat_waktu'] = $lateCount === 0;
            $metrics['terlambat_count'] = $lateCount;

            // Kepatuhan Biometrik / Geofence
            $radius = $setting ? (int) $setting->radius_toleransi : 500;
            $outOfRadiusCount = $monthlyAttendances->filter(function ($att) use ($radius) {
                return $att->clock_in_distance > $radius;
            })->count();

            if ($daysPresent > 0) {
                $metrics['kepatuhan_biometrik'] = round((($daysPresent - $outOfRadiusCount) / $daysPresent) * 100, 1);
            }

            // Deteksi Shift Kerja Hari Ini
            $todayStr = Carbon::today()->toDateString();
            $yesterdayStr = Carbon::yesterday()->toDateString();

            $scheduleToday = Schedule::with('shift')
                ->where('employee_id', $employee->id)
                ->where('date', $todayStr)
                ->first();

            $isHoliday = false;
            $holidayName = null;
            $activeShift = null;

            if ($scheduleToday) {
                if ($scheduleToday->is_holiday) {
                    $isHoliday = true;
                    $holidayName = $scheduleToday->shift_name ?: 'Libur (Off)';
                } elseif ($scheduleToday->shift) {
                    $activeShift = $scheduleToday->shift;
                }
            }

            if (! $isHoliday && ! $activeShift && $employee->default_shift_id) {
                $activeShift = Shift::find($employee->default_shift_id);
            }

            // Cek apakah ada shift malam kemarin yang belum absen pulang
            $openOvernightAttendance = Attendance::with('shift')
                ->where('employee_id', $employee->id)
                ->where('date', $yesterdayStr)
                ->whereNotNull('clock_in_time')
                ->whereNull('clock_out_time')
                ->first();

            if ($openOvernightAttendance) {
                $yesterdaySchedule = Schedule::with('shift')
                    ->where('employee_id', $employee->id)
                    ->where('date', $yesterdayStr)
                    ->first();

                if ($yesterdaySchedule && ($yesterdaySchedule->lintas_hari || ($yesterdaySchedule->shift && $yesterdaySchedule->shift->lintas_hari))) {
                    $todayAttendance = $openOvernightAttendance;
                    $activeShift = $yesterdaySchedule->shift ?? ($openOvernightAttendance->shift ?? $activeShift);
                }
            }

            if ($activeShift) {
                $pengaturan_absensi['nama_shift'] = $activeShift->nama_shift;
                $pengaturan_absensi['kode_shift'] = $activeShift->kode_shift;
                $pengaturan_absensi['jam_masuk'] = $activeShift->jam_masuk;
                $pengaturan_absensi['jam_pulang'] = $activeShift->jam_pulang;
                $pengaturan_absensi['toleransi_menit'] = ($scheduleToday && $scheduleToday->toleransi_menit !== null) ? (int) $scheduleToday->toleransi_menit : (int) $activeShift->toleransi_menit;
                $pengaturan_absensi['lintas_hari'] = (bool) $activeShift->lintas_hari;
                $pengaturan_absensi['warna_shift'] = $activeShift->warna;
            } else {
                $pengaturan_absensi['nama_shift'] = $isHoliday ? $holidayName : 'Reguler / Non-Shift';
                $pengaturan_absensi['kode_shift'] = $isHoliday ? 'OFF' : 'REG';
                $pengaturan_absensi['jam_masuk'] = $setting ? $setting->jam_masuk : '08:00:00';
                $pengaturan_absensi['jam_pulang'] = $setting ? $setting->jam_pulang : '16:00:00';
                $pengaturan_absensi['toleransi_menit'] = ($scheduleToday && $scheduleToday->toleransi_menit !== null) ? (int) $scheduleToday->toleransi_menit : 15;
                $pengaturan_absensi['lintas_hari'] = false;
                $pengaturan_absensi['warna_shift'] = $isHoliday ? '#ef4444' : '#0284c7';
            }

            // Batas waktu buka presensi masuk (60 menit sebelum jam masuk shift)
            $jamMasukSetting = $pengaturan_absensi['jam_masuk'];
            $jamMasukClean = strlen($jamMasukSetting) === 5 ? $jamMasukSetting.':00' : $jamMasukSetting;
            $pengaturan_absensi['jam_buka_masuk'] = Carbon::createFromFormat('H:i:s', $jamMasukClean)->subMinutes(60)->format('H:i:s');
            $pengaturan_absensi['is_holiday'] = $isHoliday;
            $pengaturan_absensi['holiday_name'] = $holidayName;
        }

        $preferences = $user ? $user->getNotificationPreferences() : [];

        return view('absensi.index', compact('pengaturan_absensi', 'employee', 'attendances', 'metrics', 'preferences', 'todayAttendance', 'isHoliday', 'holidayName'));
    }

    /**
     * Pendaftaran Titik Biometrik Wajah
     */
    public function registerFace(Request $request)
    {
        $employee = Employee::where('email', Auth::user()?->email)->first();
        if (! $employee) {
            return response()->json(['success' => false, 'message' => 'Data pegawai tidak ditemukan.'], 404);
        }

        $descriptor = $request->descriptor;
        if (empty($descriptor) || ! is_array($descriptor) || count($descriptor) !== 128) {
            return response()->json([
                'success' => false,
                'message' => 'Data biometrik wajah tidak valid (harus 128 titik landmark biometrik).',
            ], 422);
        }

        // Jika biometrik sudah ada sebelumnya (perbarui wajah), wajibkan konfirmasi password akun demi keamanan
        if (! empty($employee->face_descriptor)) {
            if (! $request->filled('password') || ! Hash::check($request->password, Auth::user()->password)) {
                return response()->json([
                    'success' => false,
                    'need_password' => true,
                    'message' => 'Password salah! Konfirmasi password diperlukan untuk memperbarui biometrik wajah.',
                ], 401);
            }
        }

        $employee->face_descriptor = json_encode($descriptor);

        // Simpan foto referensi biometrik wajah ke folder biometrics
        if ($request->filled('face_photo')) {
            $photoData = $request->face_photo;
            if (preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
                $data = substr($photoData, strpos($photoData, ',') + 1);
                $type = strtolower($type[1]);
                $decoded = base64_decode($data);
                if ($decoded !== false) {
                    if ($employee->face_photo && Storage::disk('public')->exists($employee->face_photo)) {
                        Storage::disk('public')->delete($employee->face_photo);
                    }
                    $filename = 'biometrics/face_'.$employee->id.'_'.time().'.'.$type;
                    Storage::disk('public')->put($filename, $decoded);
                    $employee->face_photo = $filename;
                }
            }
        }

        $employee->save();

        return response()->json([
            'success' => true,
            'message' => 'Wajah biometrik berhasil didaftarkan untuk akun '.$employee->full_name.'!',
            'face_photo_url' => $employee->face_photo ? Storage::url($employee->face_photo) : null,
            'photo_url' => $employee->photo ? Storage::url($employee->photo) : null,
        ]);
    }

    /**
     * Simpan Presensi Masuk & Pulang
     */
    public function store(Request $request)
    {
        $request->validate([
            'mode' => 'required|in:masuk,pulang',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'face_verified' => 'required',
        ]);

        $employee = Employee::where('email', Auth::user()?->email)->first();
        if (! $employee) {
            return response()->json(['success' => false, 'message' => 'Karyawan tidak ditemukan.'], 404);
        }

        // Validasi Wajah Terdaftar
        if (empty($employee->face_descriptor) && empty($employee->face_photo)) {
            return response()->json([
                'success' => false,
                'not_registered' => true,
                'message' => 'Akun Anda belum memiliki data biometrik wajah. Harap daftarkan wajah terlebih dahulu.',
            ], 422);
        }

        // Validasi Kesesuaian Wajah dengan Akun
        if (! $request->boolean('face_verified')) {
            return response()->json([
                'success' => false,
                'unrecognized' => true,
                'message' => 'Presensi ditolak! Wajah tidak cocok atau tidak sesuai dengan akun Anda ('.$employee->full_name.'). Harap gunakan akun masing-masing.',
            ], 403);
        }

        $setting = Setting::first();
        $kantorLat = $setting ? (float) $setting->kantor_lat : -6.7103751;
        $kantorLng = $setting ? (float) $setting->kantor_lng : 108.5429418;
        $maxRadius = $setting ? (int) $setting->radius_toleransi : 500;

        $lat = (float) $request->lat;
        $lng = (float) $request->lng;

        // Hitung jarak sebenarnya di server menggunakan rumus Haversine (Anti-Bypass Geofence)
        $dLat = deg2rad($lat - $kantorLat);
        $dLng = deg2rad($lng - $kantorLng);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($kantorLat)) * cos(deg2rad($lat)) *
             sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = (int) round(6371000 * $c);

        // Validasi Geofencing ketat di Server
        if ($distance > $maxRadius) {
            return response()->json([
                'success' => false,
                'out_of_radius' => true,
                'distance' => $distance,
                'max_radius' => $maxRadius,
                'message' => "Presensi ditolak! Anda berada di luar radius kantor ({$distance} meter dari kantor, batas maksimal {$maxRadius} meter).",
            ], 422);
        }

        $today = date('Y-m-d');
        $mode = $request->mode;
        $time = date('H:i:s');

        // Simpan snapshot saat absen jika ada
        $attendancePhotoUrl = null;
        if ($request->filled('snapshot')) {
            $snapshot = $request->snapshot;
            if (preg_match('/^data:image\/(\w+);base64,/', $snapshot, $type)) {
                $data = substr($snapshot, strpos($snapshot, ',') + 1);
                $type = strtolower($type[1]);
                $decoded = base64_decode($data);
                if ($decoded !== false) {
                    $filename = 'attendances/'.$employee->id.'_'.$mode.'_'.date('Ymd_His').'.'.$type;
                    Storage::disk('public')->put($filename, $decoded);
                    $attendancePhotoUrl = $filename;
                }
            }
        }

        // Deteksi Jadwal Shift Kerja Hari Ini
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $scheduleToday = Schedule::with('shift')
            ->where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        $isHoliday = false;
        $holidayName = null;
        $activeShift = null;

        if ($scheduleToday) {
            if ($scheduleToday->is_holiday) {
                $isHoliday = true;
                $holidayName = $scheduleToday->shift_name ?: 'Libur (Off)';
            } elseif ($scheduleToday->shift) {
                $activeShift = $scheduleToday->shift;
            }
        }

        if (! $isHoliday && ! $activeShift && $employee->default_shift_id) {
            $activeShift = Shift::find($employee->default_shift_id);
        }

        if ($mode === 'masuk') {
            if ($isHoliday) {
                return response()->json([
                    'success' => false,
                    'is_holiday' => true,
                    'message' => "Presensi ditolak! Hari ini adalah jadwal {$holidayName} Anda sesuai Manajemen Shift. Anda tidak perlu melakukan presensi masuk.",
                ], 422);
            }

            $jamMasuk = $activeShift ? $activeShift->jam_masuk : ($setting ? $setting->jam_masuk : '08:00:00');
            $jamPulang = $activeShift ? $activeShift->jam_pulang : ($setting ? $setting->jam_pulang : '16:00:00');
            $toleransiMenit = ($scheduleToday && $scheduleToday->toleransi_menit !== null) ? (int) $scheduleToday->toleransi_menit : ($activeShift ? (int) $activeShift->toleransi_menit : 15);
            $isLintasHari = $activeShift ? (bool) $activeShift->lintas_hari : false;
            $shiftName = $activeShift ? $activeShift->nama_shift : 'Reguler';
            $shiftId = $activeShift ? $activeShift->id : null;

            $jamMasukClean = strlen($jamMasuk) === 5 ? $jamMasuk.':00' : $jamMasuk;
            $jamPulangClean = strlen($jamPulang) === 5 ? $jamPulang.':00' : $jamPulang;
            $jamMasukFmt = substr($jamMasukClean, 0, 5);
            $jamPulangFmt = substr($jamPulangClean, 0, 5);

            $jamMasukCarbon = Carbon::createFromFormat('H:i:s', $jamMasukClean);
            $jamBukaMasukCarbon = $jamMasukCarbon->copy()->subMinutes(60);
            $jamBukaMasukStr = $jamBukaMasukCarbon->format('H:i:s');
            $jamBukaMasukFmt = $jamBukaMasukCarbon->format('H:i');

            $attendance = Attendance::where('employee_id', $employee->id)
                ->where('date', $today)
                ->first();

            if ($attendance) {
                $clockInFormatted = date('H:i', strtotime($attendance->clock_in_time));

                return response()->json([
                    'success' => false,
                    'already_clocked_in' => true,
                    'message' => "Anda sudah melakukan presensi masuk hari ini pada pukul {$clockInFormatted} WIB.",
                ]);
            }

            // Validasi: Belum waktunya masuk kerja atau jam operasional shift telah berakhir
            if (! $isLintasHari) {
                if ($time < $jamBukaMasukStr) {
                    return response()->json([
                        'success' => false,
                        'too_early' => true,
                        'message' => "Belum waktunya masuk kerja! Presensi masuk untuk {$shiftName} ({$jamMasukFmt} - {$jamPulangFmt} WIB) baru dibuka mulai pukul {$jamBukaMasukFmt} WIB (1 jam sebelum jam masuk).",
                    ], 422);
                }

                if ($time > $jamPulangClean) {
                    return response()->json([
                        'success' => false,
                        'shift_ended' => true,
                        'message' => "Presensi ditolak! Jam operasional untuk {$shiftName} ({$jamMasukFmt} - {$jamPulangFmt} WIB) hari ini telah berakhir pada pukul {$jamPulangFmt} WIB.",
                    ], 422);
                }
            } else {
                // Shift malam lintas hari (misal 23:00 - 07:00, jam buka 22:00)
                // Jam dilarang absen: dari jam pulang pagi (07:00) sampai jam buka malam (22:00)
                if ($time >= $jamPulangClean && $time < $jamBukaMasukStr) {
                    return response()->json([
                        'success' => false,
                        'too_early' => true,
                        'message' => "Belum waktunya masuk kerja! Presensi masuk untuk {$shiftName} ({$jamMasukFmt} - {$jamPulangFmt} WIB) baru dibuka mulai pukul {$jamBukaMasukFmt} WIB.",
                    ], 422);
                }
            }

            // Karyawan hadir tepat waktu jika datang sebelum atau tepat batas toleransi masuk
            $batasToleransi = $jamMasukCarbon->copy()->addMinutes($toleransiMenit)->format('H:i:s');
            if ($isLintasHari) {
                $status = ($time >= $jamBukaMasukStr && $time <= $batasToleransi) ? 'hadir' : 'terlambat';
            } else {
                $status = ($time > $batasToleransi) ? 'terlambat' : 'hadir';
            }

            Attendance::create([
                'employee_id' => $employee->id,
                'shift_id' => $shiftId,
                'shift_name' => $shiftName,
                'date' => $today,
                'clock_in_time' => $time,
                'clock_in_lat' => $lat,
                'clock_in_long' => $lng,
                'clock_in_distance' => $distance,
                'clock_in_photo_url' => $attendancePhotoUrl,
                'status' => $status,
            ]);

            $infoShift = " ({$shiftName})";
            if ($status === 'terlambat') {
                $menitTelat = Carbon::parse($time)->diffInMinutes($jamMasukCarbon);
                $msg = "Presensi masuk{$infoShift} tercatat (Terlambat {$menitTelat} menit).";
            } else {
                $msg = "Presensi masuk{$infoShift} berhasil dicatat tepat waktu.";
            }

            return response()->json([
                'success' => true,
                'message' => $msg,
                'status' => $status,
                'shift_name' => $shiftName,
                'clock_in_time' => substr($time, 0, 5),
            ]);
        } else {
            // Cek apakah ada shift malam kemarin yang belum absen pulang
            $openOvernightAttendance = Attendance::where('employee_id', $employee->id)
                ->where('date', $yesterday)
                ->whereNotNull('clock_in_time')
                ->whereNull('clock_out_time')
                ->first();

            if ($openOvernightAttendance) {
                $yesterdaySchedule = Schedule::with('shift')
                    ->where('employee_id', $employee->id)
                    ->where('date', $yesterday)
                    ->first();

                if ($yesterdaySchedule && ($yesterdaySchedule->lintas_hari || ($yesterdaySchedule->shift && $yesterdaySchedule->shift->lintas_hari))) {
                    $nightShiftJamPulang = $yesterdaySchedule->shift ? $yesterdaySchedule->shift->jam_pulang : '07:00:00';
                    $nightJamPulangClean = strlen($nightShiftJamPulang) === 5 ? $nightShiftJamPulang.':00' : $nightShiftJamPulang;
                    $nightPulangFmt = substr($nightJamPulangClean, 0, 5);

                    if ($time < $nightJamPulangClean) {
                        return response()->json([
                            'success' => false,
                            'message' => "Belum waktunya pulang! Presensi pulang untuk Shift Malam baru bisa dilakukan mulai pukul {$nightPulangFmt} WIB.",
                        ], 422);
                    }

                    $nightPulangCarbon = Carbon::createFromFormat('H:i:s', $nightJamPulangClean);
                    $clockOutCarbon = Carbon::createFromFormat('H:i:s', $time);
                    $overtimeHours = 0;
                    if ($clockOutCarbon->gt($nightPulangCarbon)) {
                        $diffMinutes = abs($clockOutCarbon->diffInMinutes($nightPulangCarbon));
                        if ($diffMinutes >= 60) {
                            $overtimeHours = (int) floor($diffMinutes / 60);
                        }
                    }

                    $openOvernightAttendance->update([
                        'clock_out_time' => $time,
                        'overtime_hours' => $overtimeHours,
                        'clock_out_lat' => $lat,
                        'clock_out_long' => $lng,
                        'clock_out_distance' => $distance,
                        'clock_out_photo_url' => $attendancePhotoUrl ?: $openOvernightAttendance->clock_out_photo_url,
                    ]);

                    $msg = $overtimeHours >= 1
                        ? 'Presensi pulang Shift Malam (lintas hari) berhasil dicatat pukul '.substr($time, 0, 5)." WIB. Melebihi batas jam kerja, otomatis terhitung lembur {$overtimeHours} jam."
                        : 'Presensi pulang Shift Malam (lintas hari) berhasil dicatat. Selamat beristirahat!';

                    return response()->json([
                        'success' => true,
                        'message' => $msg,
                        'clock_out_time' => substr($time, 0, 5),
                        'status' => $openOvernightAttendance->status,
                        'overtime_hours' => $overtimeHours,
                        'is_overtime' => $overtimeHours >= 1,
                    ]);
                }
            }

            $attendance = Attendance::where('employee_id', $employee->id)
                ->where('date', $today)
                ->first();

            if (! $attendance) {
                return response()->json(['success' => false, 'message' => 'Anda belum presensi masuk hari ini.']);
            }
            if ($attendance->clock_out_time) {
                $clockOutFormatted = date('H:i', strtotime($attendance->clock_out_time));

                return response()->json([
                    'success' => false,
                    'already_clocked_out' => true,
                    'message' => "Anda sudah melakukan presensi pulang hari ini pada pukul {$clockOutFormatted} WIB.",
                ]);
            }

            $jamPulang = $activeShift ? $activeShift->jam_pulang : ($setting ? $setting->jam_pulang : '16:00:00');
            $jamPulangClean = strlen($jamPulang) === 5 ? $jamPulang.':00' : $jamPulang;
            $jamPulangFormatted = substr($jamPulangClean, 0, 5);
            $isLintasHari = $activeShift ? (bool) $activeShift->lintas_hari : false;
            $shiftName = $activeShift ? $activeShift->nama_shift : 'Reguler';

            // Jika shift lintas hari (misal 23:00 - 07:00), presensi pulang baru bisa dilakukan keesokan paginya
            if ($isLintasHari) {
                return response()->json([
                    'success' => false,
                    'message' => "Belum waktunya pulang! Presensi pulang untuk {$shiftName} (lintas hari) baru bisa dilakukan besok pagi mulai jam {$jamPulangFormatted} WIB.",
                ], 422);
            }

            if ($time < $jamPulangClean) {
                return response()->json([
                    'success' => false,
                    'message' => "Belum waktunya pulang! Presensi pulang untuk {$shiftName} baru bisa dilakukan mulai jam {$jamPulangFormatted} WIB.",
                ], 422);
            }

            // Hitung Lembur Otomatis jika melebihi batas jam pulang minimal 1 jam
            $overtimeHours = 0;
            $jamPulangCarbon = Carbon::createFromFormat('H:i:s', $jamPulangClean);
            $clockOutCarbon = Carbon::createFromFormat('H:i:s', $time);

            if ($clockOutCarbon->gt($jamPulangCarbon)) {
                $diffMinutes = abs($clockOutCarbon->diffInMinutes($jamPulangCarbon));
                if ($diffMinutes >= 60) {
                    $overtimeHours = (int) floor($diffMinutes / 60);
                }
            }

            $attendance->update([
                'clock_out_time' => $time,
                'overtime_hours' => $overtimeHours,
                'clock_out_lat' => $lat,
                'clock_out_long' => $lng,
                'clock_out_distance' => $distance,
                'clock_out_photo_url' => $attendancePhotoUrl ?: $attendance->clock_out_photo_url,
            ]);

            if ($overtimeHours >= 1) {
                $msg = "Presensi pulang ({$shiftName}) berhasil dicatat pukul ".substr($time, 0, 5)." WIB. Melebihi jam operasional, otomatis terhitung lembur {$overtimeHours} jam.";
            } else {
                $msg = "Presensi pulang ({$shiftName}) berhasil dicatat pukul ".substr($time, 0, 5).' WIB. Selamat beristirahat!';
            }

            return response()->json([
                'success' => true,
                'message' => $msg,
                'clock_out_time' => substr($time, 0, 5),
                'status' => $attendance->status,
                'overtime_hours' => $overtimeHours,
                'is_overtime' => $overtimeHours >= 1,
            ]);
        }
    }

    /**
     * Endpoint pengujian reset presensi pulang
     */
    public function resetPulangTest()
    {
        $employee = Employee::where('email', Auth::user()?->email)->first();
        if ($employee) {
            $todayAttendance = Attendance::where('employee_id', $employee->id)
                ->where('date', date('Y-m-d'))
                ->first();
            if ($todayAttendance) {
                $todayAttendance->update([
                    'clock_out_time' => null,
                    'overtime_hours' => 0.00,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Presensi pulang berhasil di-reset. Anda dapat menguji coba presensi pulang kembali.',
        ]);
    }
}
