<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $now = Carbon::createFromDate($year, $month, 1);

        // 1. Info Cards (Atas)
        $cutiTahunanCount = LeaveRequest::where('status', 'disetujui')
            ->where('jenis_cuti', 'tahunan')
            ->whereDate('tanggal_mulai', '<=', now())
            ->whereDate('tanggal_selesai', '>=', now())
            ->count();

        $izinSakitCount = LeaveRequest::where('status', 'disetujui')
            ->where('jenis_cuti', 'sakit')
            ->whereDate('tanggal_mulai', '<=', now())
            ->whereDate('tanggal_selesai', '>=', now())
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
        $rekapStatus = $request->input('status');
        $rekapSearch = $request->input('search');

        $rekapPengajuanQuery = LeaveRequest::with('employee')
            ->whereYear('tanggal_mulai', $now->year)
            ->whereMonth('tanggal_mulai', $now->month);

        if (! empty($rekapStatus) && $rekapStatus !== 'semua') {
            $rekapPengajuanQuery->where('status', $rekapStatus);
        }

        if (! empty($rekapSearch)) {
            $rekapPengajuanQuery->where(function ($q) use ($rekapSearch) {
                $q->where('alasan', 'like', "%{$rekapSearch}%")
                    ->orWhere('delegation', 'like', "%{$rekapSearch}%")
                    ->orWhereHas('employee', function ($empQ) use ($rekapSearch) {
                        $empQ->where('full_name', 'like', "%{$rekapSearch}%")
                            ->orWhere('nip', 'like', "%{$rekapSearch}%")
                            ->orWhere('department', 'like', "%{$rekapSearch}%");
                    });
            });
        }

        $rekapPengajuan = $rekapPengajuanQuery
            ->orderBy('created_at', 'desc')
            ->paginate(5)
            ->appends($request->query());

        // 6. Hitung Data Riil untuk Tombol Filter Kategori di Kalender
        $filterCutiTahunan = $leaves->where('jenis_cuti', 'tahunan')->count();
        $filterIzinSakit = $leaves->where('jenis_cuti', 'sakit')->count();
        $filterCutiLainnya = $leaves->whereNotIn('jenis_cuti', ['tahunan', 'sakit'])->count();
        $filterLibur = $holidays->count();
        $filterSemua = $filterCutiTahunan + $filterIzinSakit + $filterCutiLainnya + $filterLibur;

        return view('kalender.index', compact(
            'totalCutiIzin', 'cutiTahunanCount', 'izinSakitCount',
            'liburCount', 'shiftCount', 'sisaCuti', 'totalCuti', 'persenCuti',
            'calendar', 'cutiHariIni', 'upcomingHolidays', 'upcomingAgendas', 'now', 'rekapPengajuan',
            'filterSemua', 'filterCutiTahunan', 'filterIzinSakit', 'filterCutiLainnya', 'filterLibur',
            'rekapStatus', 'rekapSearch'
        ));
    }

    /**
     * Sinkronisasi Jadwal Kerja & Hari Libur ke Database
     */
    public function sync(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // Ambil pegawai pertama sebagai representasi jadwal kantor / atau semua pegawai
        $employees = Employee::where('status', 'aktif')->get();
        if ($employees->isEmpty()) {
            $employees = Employee::take(1)->get();
        }

        if ($employees->isEmpty()) {
            return back()->with('error', 'Tidak ada data pegawai untuk disinkronisasi jadwalnya.');
        }

        $targetEmployeeId = $employees->first()->id;

        // Daftar Hari Libur Nasional & Cuti Bersama Indonesia (Contoh Data Referensi)
        $nationalHolidays = [
            "{$year}-01-01" => 'Tahun Baru Masehi',
            "{$year}-01-29" => 'Tahun Baru Imlek',
            "{$year}-03-29" => 'Hari Suci Nyepi',
            "{$year}-03-31" => 'Hari Raya Idul Fitri',
            "{$year}-04-01" => 'Cuti Bersama Idul Fitri',
            "{$year}-05-01" => 'Hari Buruh Internasional',
            "{$year}-05-12" => 'Hari Raya Waisak',
            "{$year}-05-29" => 'Kenaikan Isa Almasih',
            "{$year}-06-01" => 'Hari Lahir Pancasila',
            "{$year}-06-07" => 'Hari Raya Idul Adha',
            "{$year}-06-27" => 'Tahun Baru Islam 1447 H',
            "{$year}-08-17" => 'Hari Kemerdekaan RI',
            "{$year}-09-05" => 'Maulid Nabi Muhammad SAW',
            "{$year}-12-25" => 'Hari Raya Natal',
        ];

        $current = $startDate->copy();
        $syncedCount = 0;

        while ($current <= $endDate) {
            $dateStr = $current->toDateString();
            $isWeekend = $current->isWeekend();
            $isHoliday = isset($nationalHolidays[$dateStr]) || $isWeekend;
            $holidayName = $nationalHolidays[$dateStr] ?? ($isWeekend ? 'Akhir Pekan' : null);

            Schedule::updateOrCreate(
                [
                    'employee_id' => $targetEmployeeId,
                    'date' => $dateStr,
                ],
                [
                    'shift_name' => $isHoliday ? $holidayName : 'Reguler (08:00 - 17:00)',
                    'start_time' => $isHoliday ? null : '08:00:00',
                    'end_time' => $isHoliday ? null : '17:00:00',
                    'is_holiday' => $isHoliday,
                ]
            );
            $syncedCount++;
            $current->addDay();
        }

        $monthName = $startDate->locale('id')->translatedFormat('F Y');

        return back()->with('success', "Sinkronisasi kalender dan jadwal kerja periode {$monthName} berhasil ({$syncedCount} hari diperbarui).");
    }
}
