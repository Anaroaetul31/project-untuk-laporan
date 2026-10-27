<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilan Utama Dashboard Karyawan & Ringkasan Metrik
     */
    public function index()
    {
        $user = Auth::user();
        $employee = $user ? Employee::where('email', $user->email)->first() : null;
        $todayAttendance = null;
        $monthlyAttendances = collect();
        $daysPresent = 0;
        $lateCount = 0;
        $ontimeCount = 0;
        $totalHoursWorked = 0;
        $totalWorkDaysInMonth = 22;
        $workDaysElapsed = 1;
        $attendanceRate = 0;
        $currentPayroll = null;
        $scheduleToday = null;
        $activeShift = null;

        if ($employee) {
            $todayAttendance = Attendance::where('employee_id', $employee->id)
                ->where('date', date('Y-m-d'))
                ->first();

            $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
            $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

            $monthlyAttendances = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->get();

            $daysPresent = $monthlyAttendances->count();
            $lateCount = $monthlyAttendances->where('status', 'terlambat')->count();
            $ontimeCount = $monthlyAttendances->where('status', 'hadir')->count();

            // Hari kerja bulan ini
            $totalWorkDaysInMonth = Carbon::now()->startOfMonth()->diffInDaysFiltered(function (Carbon $date) {
                return ! $date->isWeekend();
            }, Carbon::now()->endOfMonth());
            if ($totalWorkDaysInMonth == 0) {
                $totalWorkDaysInMonth = 22;
            }

            $workDaysElapsed = Carbon::now()->startOfMonth()->diffInDaysFiltered(function (Carbon $date) {
                return ! $date->isWeekend();
            }, Carbon::now());
            if ($workDaysElapsed == 0) {
                $workDaysElapsed = 1;
            }

            $attendanceRate = $totalWorkDaysInMonth > 0 ? round(($daysPresent / $totalWorkDaysInMonth) * 100) : 0;

            // Hitung akumulasi jam kerja murni dari database attendance
            $totalMinutesWorked = 0;
            foreach ($monthlyAttendances as $att) {
                if ($att->clock_in_time && $att->clock_out_time) {
                    $in = Carbon::parse($att->clock_in_time);
                    $out = Carbon::parse($att->clock_out_time);
                    $totalMinutesWorked += max(0, $out->diffInMinutes($in));
                } elseif ($att->clock_in_time && $att->date == Carbon::today()->toDateString()) {
                    $in = Carbon::parse($att->clock_in_time);
                    $now = Carbon::now();
                    if ($now->greaterThan($in)) {
                        $totalMinutesWorked += $in->diffInMinutes($now);
                    }
                }
            }
            $totalHoursWorked = round($totalMinutesWorked / 60, 1);

            $currentPayroll = Payroll::where('employee_id', $employee->id)
                ->orderBy('period_end', 'desc')
                ->first();

            // Deteksi Shift Kerja Terjadwal Hari Ini
            $scheduleToday = Schedule::with('shift')
                ->where('employee_id', $employee->id)
                ->where('date', Carbon::today()->toDateString())
                ->first();

            $isHoliday = false;
            $holidayName = '';
            if ($scheduleToday && $scheduleToday->is_holiday) {
                $isHoliday = true;
                $holidayName = $scheduleToday->holiday_name ?: 'Libur';
            }

            if ($scheduleToday && $scheduleToday->shift) {
                $activeShift = $scheduleToday->shift;
            } elseif ($employee->default_shift_id) {
                $activeShift = Shift::find($employee->default_shift_id);
            }
        }

        $setting = Setting::first();
        $currentTime = Carbon::now()->format('H:i:s');
        $todayAgendas = Agenda::whereDate('tanggal', Carbon::today())
            ->where(function ($q) use ($currentTime) {
                $q->whereNull('waktu_selesai')
                    ->orWhere('waktu_selesai', '>=', $currentTime);
            })
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        return view('dashboard.index', compact(
            'employee',
            'todayAttendance',
            'setting',
            'activeShift',
            'scheduleToday',
            'isHoliday',
            'holidayName',
            'todayAgendas',
            'monthlyAttendances',
            'daysPresent',
            'lateCount',
            'ontimeCount',
            'totalWorkDaysInMonth',
            'workDaysElapsed',
            'attendanceRate',
            'totalHoursWorked',
            'currentPayroll'
        ));
    }
}
