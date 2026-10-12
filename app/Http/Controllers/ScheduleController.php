<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Schedule;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function index()
    {
        $now = now();

        // 1. Info Cards (Atas)
        $cutiTahunanCount = LeaveRequest::where('status', 'disetujui')
            ->where('jenis_cuti', 'tahunan')
            ->whereDate('tanggal_mulai', '<=', $now)
            ->whereDate('tanggal_selesai', '>=', $now)
            ->count();

        $izinSakitCount = LeaveRequest::where('status', 'disetujui')
            ->where('jenis_cuti', 'sakit')
            ->whereDate('tanggal_mulai', '<=', $now)
            ->whereDate('tanggal_selesai', '>=', $now)
            ->count();

        $totalCutiIzin = $cutiTahunanCount + $izinSakitCount;

        $liburCount = Schedule::where('is_holiday', true)
            ->whereMonth('date', $now->month)
            ->whereYear('date', $now->year)
            ->distinct('date')
            ->count('date');

        $shiftCount = Schedule::whereDate('date', $now->toDateString())
            ->where('is_holiday', false)
            ->whereNotNull('shift_name')
            ->where('shift_name', '!=', 'Normal')
            ->count();

        $user = auth()->user();
        $sisaCuti = 0;
        $totalCuti = 12;

        if ($user && method_exists($user, 'remainingAnnualLeave')) {
            $sisaCuti = $user->remainingAnnualLeave();
            $totalCuti = $user->annual_leave_quota ?? 12;
        } elseif ($user && $user->employee_id) {
            $employee = Employee::find($user->employee_id);
            if ($employee) {
                $sisaCuti = $employee->remainingAnnualLeave();
                $totalCuti = $employee->annual_leave_quota ?? 12;
            }
        }

        $persenCuti = $totalCuti > 0 ? round(($sisaCuti / $totalCuti) * 100) : 0;

        // 2. Data Kalender Grid (Bulanan)
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        $startCalendar = $startOfMonth->copy()->startOfWeek(Carbon::SUNDAY);
        $endCalendar = $endOfMonth->copy()->endOfWeek(Carbon::SATURDAY);

        // Ambil data cuti, libur, & agenda perusahaan di rentang kalender ini
        $leaves = LeaveRequest::with('employee')
            ->where('status', 'disetujui')
            ->where(function ($q) use ($startCalendar, $endCalendar) {
                $q->whereBetween('tanggal_mulai', [$startCalendar, $endCalendar])
                    ->orWhereBetween('tanggal_selesai', [$startCalendar, $endCalendar])
                    ->orWhere(function ($q) use ($startCalendar, $endCalendar) {
                        $q->where('tanggal_mulai', '<=', $startCalendar)
                            ->where('tanggal_selesai', '>=', $endCalendar);
                    });
            })->get();

        $holidays = Schedule::where('is_holiday', true)
            ->whereBetween('date', [$startCalendar, $endCalendar])
            ->get();

        $companyAgendas = Agenda::whereBetween('tanggal', [$startCalendar->toDateString(), $endCalendar->toDateString()])
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        $calendar = [];
        $currentDate = $startCalendar->copy();

        while ($currentDate <= $endCalendar) {
            $dateString = $currentDate->toDateString();

            // Filter libur di hari ini
            $dayHolidays = $holidays->filter(function ($h) use ($dateString) {
                return $h->date === $dateString || Carbon::parse($h->date)->toDateString() === $dateString;
            });

            // Filter cuti di hari ini
            $dayLeaves = $leaves->filter(function ($l) use ($currentDate) {
                return $currentDate->betweenIncluded($l->tanggal_mulai, $l->tanggal_selesai);
            });

            // Filter agenda manajer di hari ini
            $dayAgendas = $companyAgendas->filter(function ($a) use ($dateString) {
                return $a->tanggal && $a->tanggal->format('Y-m-d') === $dateString;
            });

            $calendar[] = [
                'date' => $currentDate->copy(),
                'is_current_month' => $currentDate->month === $now->month,
                'is_today' => $currentDate->isToday(),
                'holidays' => $dayHolidays,
                'leaves' => $dayLeaves,
                'agendas' => $dayAgendas,
            ];

            $currentDate->addDay();
        }

        // 3. Sidebars: Karyawan Cuti Hari Ini
        $cutiHariIni = LeaveRequest::with('employee')
            ->where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '<=', $now)
            ->whereDate('tanggal_selesai', '>=', $now)
            ->get();

        // 4. Sidebars: Libur & Agenda Mendatang
        $upcomingHolidays = Schedule::where('is_holiday', true)
            ->whereDate('date', '>=', $now)
            ->orderBy('date', 'asc')
            ->take(3)
            ->get();

        $upcomingAgendas = Agenda::whereDate('tanggal', '>=', $now->toDateString())
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->take(5)
            ->get();

        // 5. Rekapitulasi Pengajuan Cuti/Izin bulan ini
        $rekapPengajuan = LeaveRequest::with('employee')
            ->whereYear('tanggal_mulai', $now->year)
            ->whereMonth('tanggal_mulai', $now->month)
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('kalender.index', compact(
            'totalCutiIzin', 'cutiTahunanCount', 'izinSakitCount',
            'liburCount', 'shiftCount', 'sisaCuti', 'totalCuti', 'persenCuti',
            'calendar', 'cutiHariIni', 'upcomingHolidays', 'upcomingAgendas', 'now', 'rekapPengajuan'
        ));
    }
}
