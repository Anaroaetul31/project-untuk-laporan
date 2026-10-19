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

        $today = now()->startOfDay();

        // 1. Info Cards (Atas) - Staf cuti & izin hari ini
        $cutiHariIniList = LeaveRequest::with('employee')
            ->where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->get();

        $cutiTahunanCount = $cutiHariIniList->where('jenis_cuti', 'tahunan')->count();
        $izinSakitCount = $cutiHariIniList->where('jenis_cuti', 'sakit')->count();
        $totalCutiIzin = $cutiHariIniList->count();

        // Total seluruh pegawai aktif & persentase kesiapan tim hari ini
        $totalEmployeesCount = Employee::count();
        if ($totalEmployeesCount === 0) {
            $totalEmployeesCount = 1;
        }
        $teamReadyCount = max(0, $totalEmployeesCount - $totalCutiIzin);
        $teamReadyPercent = round(($teamReadyCount / $totalEmployeesCount) * 100);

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

        // Selalu sertakan Hari Libur Nasional & Cuti Bersama Resmi Indonesia secara dinamis
        $yearsToFetch = array_unique([$startCalendar->year, $endCalendar->year, $now->year]);
        $allNationalHolidays = [];
        foreach ($yearsToFetch as $y) {
            $allNationalHolidays = array_merge($allNationalHolidays, self::getIndonesianHolidays($y));
        }

        // Tambahkan ke koleksi $holidays jika belum ada di database untuk rentang kalender aktif
        $existingHolidayDates = $holidays->pluck('date')->map(function ($d) {
            return Carbon::parse($d)->toDateString();
        })->toArray();

        foreach ($allNationalHolidays as $hDate => $hName) {
            if ($hDate >= $startCalendar->toDateString() && $hDate <= $endCalendar->toDateString()) {
                if (! in_array($hDate, $existingHolidayDates)) {
                    $virtualHoliday = new Schedule([
                        'date' => $hDate,
                        'shift_name' => $hName,
                        'is_holiday' => true,
                    ]);
                    $holidays->push($virtualHoliday);
                }
            }
        }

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
        $cutiHariIni = $cutiHariIniList;

        // 4. Sidebars: Libur & Agenda Mendatang
        $dbUpcomingHolidays = Schedule::where('is_holiday', true)
            ->whereDate('date', '>=', $now)
            ->where('shift_name', '!=', 'Akhir Pekan')
            ->orderBy('date', 'asc')
            ->get();

        $upcomingList = collect();
        foreach ($dbUpcomingHolidays as $dbh) {
            $upcomingList->push($dbh);
        }

        foreach ($allNationalHolidays as $natDate => $natName) {
            if ($natDate >= $now->toDateString()) {
                $alreadyInUpcoming = $upcomingList->first(function ($item) use ($natDate) {
                    return Carbon::parse($item->date)->toDateString() === $natDate;
                });
                if (! $alreadyInUpcoming) {
                    $upcomingList->push(new Schedule([
                        'date' => $natDate,
                        'shift_name' => $natName,
                        'is_holiday' => true,
                    ]));
                }
            }
        }

        $upcomingHolidays = $upcomingList->sortBy(function ($item) {
            return Carbon::parse($item->date)->timestamp;
        })->take(5);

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

        // 6. Hitung Data Riil untuk Tombol Filter Kategori & Info Card di Kalender
        $filterCutiTahunan = $leaves->where('jenis_cuti', 'tahunan')->count();
        $filterIzinSakit = $leaves->where('jenis_cuti', 'sakit')->count();
        $filterCutiLainnya = $leaves->whereNotIn('jenis_cuti', ['tahunan', 'sakit'])->count();
        $filterLibur = $holidays->filter(function ($h) {
            return $h->shift_name !== 'Akhir Pekan';
        })->count();
        $filterSemua = $filterCutiTahunan + $filterIzinSakit + $filterCutiLainnya + $filterLibur;

        // Hitung total hari libur nasional resmi di bulan yang sedang ditampilkan
        $liburCount = $holidays->filter(function ($h) use ($now) {
            return $h->shift_name !== 'Akhir Pekan' && Carbon::parse($h->date)->month === $now->month && Carbon::parse($h->date)->year === $now->year;
        })->unique(function ($h) {
            return Carbon::parse($h->date)->toDateString();
        })->count();

        return view('kalender.index', compact(
            'totalCutiIzin', 'cutiTahunanCount', 'izinSakitCount',
            'liburCount', 'shiftCount', 'sisaCuti', 'totalCuti', 'persenCuti',
            'totalEmployeesCount', 'teamReadyCount', 'teamReadyPercent',
            'calendar', 'cutiHariIni', 'upcomingHolidays', 'upcomingAgendas', 'now', 'rekapPengajuan',
            'filterSemua', 'filterCutiTahunan', 'filterIzinSakit', 'filterCutiLainnya', 'filterLibur',
            'rekapStatus', 'rekapSearch'
        ));
    }

    /**
     * Daftar Hari Libur Nasional & Cuti Bersama Resmi Indonesia
     *
     * @return array<string, string>
     */
    public static function getIndonesianHolidays(int $year): array
    {
        // Hari libur nasional & cuti bersama resmi Indonesia
        return [
            // Januari
            "{$year}-01-01" => 'Tahun Baru Masehi',
            "{$year}-01-16" => 'Isra Mikraj Nabi Muhammad SAW',
            "{$year}-01-29" => 'Tahun Baru Imlek 2577 Kongzili',
            // Maret
            "{$year}-03-19" => 'Hari Suci Nyepi (Tahun Baru Saka 1948)',
            "{$year}-03-20" => 'Hari Raya Idul Fitri 1447 H (Hari ke-1)',
            "{$year}-03-21" => 'Hari Raya Idul Fitri 1447 H (Hari ke-2)',
            "{$year}-03-23" => 'Cuti Bersama Idul Fitri 1447 H',
            "{$year}-03-24" => 'Cuti Bersama Idul Fitri 1447 H',
            // April
            "{$year}-04-03" => 'Wafat Isa Almasih (Jumat Agung)',
            "{$year}-04-05" => 'Hari Kebangkitan Isa Almasih (Paskah)',
            // Mei
            "{$year}-05-01" => 'Hari Buruh Internasional',
            "{$year}-05-14" => 'Kenaikan Isa Almasih',
            "{$year}-05-27" => 'Hari Raya Idul Adha 1447 H',
            "{$year}-05-31" => 'Hari Raya Waisak 2570 BE',
            // Juni
            "{$year}-06-01" => 'Hari Lahir Pancasila',
            "{$year}-06-16" => 'Tahun Baru Islam 1448 H',
            // Agustus
            "{$year}-08-17" => 'Hari Kemerdekaan Republik Indonesia',
            "{$year}-08-25" => 'Maulid Nabi Muhammad SAW',
            // Desember
            "{$year}-12-25" => 'Hari Raya Natal',
            "{$year}-12-26" => 'Cuti Bersama Hari Raya Natal',
        ];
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

        // Ambil semua pegawai aktif atau default 1 pegawai
        $employees = Employee::where('status', 'Pegawai Tetap')->orWhere('status', 'aktif')->get();
        if ($employees->isEmpty()) {
            $employees = Employee::take(1)->get();
        }

        if ($employees->isEmpty()) {
            return back()->with('error', 'Tidak ada data pegawai untuk disinkronisasi jadwalnya.');
        }

        $targetEmployeeId = $employees->first()->id;

        // Daftar Hari Libur Nasional & Cuti Bersama Resmi Indonesia
        $nationalHolidays = self::getIndonesianHolidays($year);

        $current = $startDate->copy();
        $syncedCount = 0;

        while ($current <= $endDate) {
            $dateStr = $current->toDateString();
            $isWeekend = $current->isWeekend();
            $isNationalHoliday = isset($nationalHolidays[$dateStr]);
            $isHoliday = $isNationalHoliday || $isWeekend;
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

        return back()->with('success', "Sinkronisasi kalender dan jadwal kerja periode {$monthName} berhasil ({$syncedCount} hari diperbarui sesuai Hari Libur Nasional Indonesia).");
    }

    /**
     * Tampilan Khusus Cetak Rekap Kalender & Jadwal Bulanan (A4 Landscape Standar Perusahaan)
     */
    public function cetak(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $now = Carbon::createFromDate($year, $month, 1);

        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        $startCalendar = $startOfMonth->copy()->startOfWeek(Carbon::SUNDAY);
        $endCalendar = $endOfMonth->copy()->endOfWeek(Carbon::SATURDAY);

        // Ambil data cuti, libur, & agenda perusahaan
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

        $yearsToFetch = array_unique([$startCalendar->year, $endCalendar->year, $now->year]);
        $allNationalHolidays = [];
        foreach ($yearsToFetch as $y) {
            $allNationalHolidays = array_merge($allNationalHolidays, self::getIndonesianHolidays($y));
        }

        $existingHolidayDates = $holidays->pluck('date')->map(function ($d) {
            return Carbon::parse($d)->toDateString();
        })->toArray();

        foreach ($allNationalHolidays as $hDate => $hName) {
            if ($hDate >= $startCalendar->toDateString() && $hDate <= $endCalendar->toDateString()) {
                if (! in_array($hDate, $existingHolidayDates)) {
                    $virtualHoliday = new Schedule([
                        'date' => $hDate,
                        'shift_name' => $hName,
                        'is_holiday' => true,
                    ]);
                    $holidays->push($virtualHoliday);
                }
            }
        }

        $companyAgendas = Agenda::whereBetween('tanggal', [$startCalendar->toDateString(), $endCalendar->toDateString()])
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        $calendar = [];
        $currentDate = $startCalendar->copy();

        while ($currentDate <= $endCalendar) {
            $dateString = $currentDate->toDateString();

            $dayHolidays = $holidays->filter(function ($h) use ($dateString) {
                return $h->date === $dateString || Carbon::parse($h->date)->toDateString() === $dateString;
            });

            $dayLeaves = $leaves->filter(function ($l) use ($currentDate) {
                return $currentDate->betweenIncluded($l->tanggal_mulai, $l->tanggal_selesai);
            });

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

        // Ringkasan staf berhalangan di bulan ini
        $rekapBulan = LeaveRequest::with('employee')
            ->where('status', 'disetujui')
            ->whereYear('tanggal_mulai', $year)
            ->whereMonth('tanggal_mulai', $month)
            ->orderBy('tanggal_mulai', 'asc')
            ->get();

        $totalEmployeesCount = Employee::count();

        return view('kalender.cetak', compact(
            'now', 'calendar', 'rekapBulan', 'companyAgendas', 'holidays', 'totalEmployeesCount'
        ));
    }

    /**
     * Tampilan Khusus Cetak Berkas Rekapitulasi Pengajuan Izin & Cuti Karyawan
     */
    public function cetakPengajuan(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $now = Carbon::createFromDate($year, $month, 1);

        $rekapStatus = $request->input('status');
        $rekapSearch = $request->input('search');

        $rekapQuery = LeaveRequest::with(['employee', 'pengaju', 'pemroses'])
            ->whereYear('tanggal_mulai', $year)
            ->whereMonth('tanggal_mulai', $month);

        if (! empty($rekapStatus) && $rekapStatus !== 'semua') {
            $rekapQuery->where('status', $rekapStatus);
        }

        if (! empty($rekapSearch)) {
            $rekapQuery->where(function ($q) use ($rekapSearch) {
                $q->where('alasan', 'like', "%{$rekapSearch}%")
                    ->orWhere('delegation', 'like', "%{$rekapSearch}%")
                    ->orWhereHas('employee', function ($empQ) use ($rekapSearch) {
                        $empQ->where('full_name', 'like', "%{$rekapSearch}%")
                            ->orWhere('nip', 'like', "%{$rekapSearch}%")
                            ->orWhere('department', 'like', "%{$rekapSearch}%");
                    });
            });
        }

        $pengajuanList = $rekapQuery->orderBy('created_at', 'desc')->get();

        return view('kalender.cetak-pengajuan', compact(
            'now', 'pengajuanList', 'rekapStatus', 'rekapSearch'
        ));
    }

    /**
     * Buka link sinkronisasi agenda / jadwal langsung ke Google Calendar
     */
    public function syncGoogleCalendar(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $now = Carbon::createFromDate($year, $month, 1);

        // Jika user mengklik event tertentu (misal agenda / libur spesifik)
        $agendaId = $request->input('agenda_id');
        $leaveId = $request->input('leave_id');

        if ($leaveId) {
            $leave = LeaveRequest::with('employee')->find($leaveId);
            if ($leave) {
                $nama = $leave->employee->full_name ?? ($leave->employee->nama ?? 'Staf');
                $jenis = match ($leave->jenis_cuti) {
                    'sakit' => 'Izin Sakit',
                    'tahunan' => 'Cuti Tahunan',
                    'menikah' => 'Cuti Menikah',
                    default => 'Cuti '.ucfirst($leave->jenis_cuti),
                };
                $start = Carbon::parse($leave->tanggal_mulai)->format('Ymd');
                $end = Carbon::parse($leave->tanggal_selesai)->copy()->addDay()->format('Ymd');
                $title = urlencode("[{$jenis}] {$nama}");
                $details = urlencode("Pegawai: {$nama}\nJenis: {$jenis}\nDurasi: {$leave->jumlah_hari} hari\nKeterangan: ".($leave->alasan ?? '-'));
                $location = urlencode('PT Akses Digital Nusantara');

                return redirect()->away("https://calendar.google.com/calendar/render?action=TEMPLATE&text={$title}&dates={$start}/{$end}&details={$details}&location={$location}");
            }
        }

        if ($agendaId) {
            $agenda = Agenda::find($agendaId);
            if ($agenda) {
                $tgl = Carbon::parse($agenda->tanggal)->format('Ymd');
                if ($agenda->waktu_mulai && $agenda->waktu_selesai) {
                    $start = $tgl.'T'.str_replace(':', '', substr($agenda->waktu_mulai, 0, 5)).'00';
                    $end = $tgl.'T'.str_replace(':', '', substr($agenda->waktu_selesai, 0, 5)).'00';
                } else {
                    $start = $tgl;
                    $end = Carbon::parse($agenda->tanggal)->copy()->addDay()->format('Ymd');
                }
                $title = urlencode('[Agenda] '.$agenda->judul);
                $details = urlencode(($agenda->deskripsi ?? 'Agenda Perusahaan')."\n\nLokasi: ".($agenda->lokasi ?? 'Kantor'));
                $location = urlencode($agenda->lokasi ?? 'PT Akses Digital Nusantara');

                return redirect()->away("https://calendar.google.com/calendar/render?action=TEMPLATE&text={$title}&dates={$start}/{$end}&details={$details}&location={$location}");
            }
        }

        // Jika tombol utama ditekan:
        // Jangan membuat event 1 bulan penuh (31 hari beruntun) yang menutupi kalender.
        // Arahkan langsung ke halaman Impor Google Calendar di mana user mengunggah file .ics
        // agar seluruh izin sakit, cuti, dan libur otomatis terplot di tanggal masing-masing.
        return redirect()->away('https://calendar.google.com/calendar/u/0/r/settings/export');
    }

    /**
     * Export file kalender standar iCalendar (.ics) yang berisi semua agenda, cuti, izin sakit, dan libur resmi
     */
    public function exportIcs(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $now = Carbon::createFromDate($year, $month, 1);

        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        // 1. Data Pengajuan Cuti & Izin Sakit
        $leaves = LeaveRequest::with('employee')
            ->where('status', 'disetujui')
            ->where(function ($q) use ($startOfMonth, $endOfMonth) {
                $q->whereBetween('tanggal_mulai', [$startOfMonth, $endOfMonth])
                    ->orWhereBetween('tanggal_selesai', [$startOfMonth, $endOfMonth])
                    ->orWhere(function ($q) use ($startOfMonth, $endOfMonth) {
                        $q->where('tanggal_mulai', '<=', $startOfMonth)
                            ->where('tanggal_selesai', '>=', $endOfMonth);
                    });
            })
            ->get();

        // 2. Data Agenda Perusahaan
        $agendas = Agenda::whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->get();

        // 3. Libur Resmi Nasional
        $holidays = self::getIndonesianHolidays($year);

        $ics = "BEGIN:VCALENDAR\r\n";
        $ics .= "VERSION:2.0\r\n";
        $ics .= "PRODID:-//PT Akses Digital Nusantara//Sistem Presensi//ID\r\n";
        $ics .= "CALSCALE:GREGORIAN\r\n";
        $ics .= "METHOD:PUBLISH\r\n";
        $ics .= "X-WR-CALNAME:Jadwal Kerja & Cuti - {$now->locale('id')->translatedFormat('F Y')}\r\n";
        $ics .= "X-WR-TIMEZONE:Asia/Jakarta\r\n";

        // Tambahkan Setiap Cuti & Izin Sakit Staf ke Kalender (.ics)
        foreach ($leaves as $leave) {
            $nama = $leave->employee->full_name ?? ($leave->employee->nama ?? 'Staf');
            $jenisLabel = match ($leave->jenis_cuti) {
                'sakit' => 'Izin Sakit',
                'tahunan' => 'Cuti Tahunan',
                'menikah' => 'Cuti Menikah',
                default => 'Cuti / Izin '.ucfirst($leave->jenis_cuti),
            };

            $dtStart = Carbon::parse($leave->tanggal_mulai)->format('Ymd');
            // End date untuk iCal all-day event bersifat eksklusif (ditambah 1 hari)
            $dtEnd = Carbon::parse($leave->tanggal_selesai)->copy()->addDay()->format('Ymd');

            $summary = "[{$jenisLabel}] {$nama}";
            $desc = "Jenis: {$jenisLabel}\\nPegawai: {$nama}\\nDurasi: {$leave->jumlah_hari} hari\\nAlasan: ".($leave->alasan ?? '-');

            $ics .= "BEGIN:VEVENT\r\n";
            $ics .= "UID:leave-{$leave->id}-".time()."@aksesdigital.co.id\r\n";
            $ics .= 'DTSTAMP:'.gmdate('Ymd\THis\Z')."\r\n";
            $ics .= "DTSTART;VALUE=DATE:{$dtStart}\r\n";
            $ics .= "DTEND;VALUE=DATE:{$dtEnd}\r\n";
            $ics .= 'SUMMARY:'.addcslashes($summary, ',;')."\r\n";
            $ics .= 'DESCRIPTION:'.addcslashes($desc, ',;')."\r\n";
            $ics .= "STATUS:CONFIRMED\r\n";
            $ics .= "TRANSP:TRANSPARENT\r\n";
            $ics .= "END:VEVENT\r\n";
        }

        // Tambahkan Agenda Kantor
        foreach ($agendas as $agenda) {
            $tgl = Carbon::parse($agenda->tanggal)->format('Ymd');
            $ics .= "BEGIN:VEVENT\r\n";
            $ics .= "UID:agenda-{$agenda->id}-".time()."@aksesdigital.co.id\r\n";
            $ics .= 'DTSTAMP:'.gmdate('Ymd\THis\Z')."\r\n";

            if ($agenda->waktu_mulai && $agenda->waktu_selesai) {
                $startStr = $tgl.'T'.str_replace(':', '', substr($agenda->waktu_mulai, 0, 5)).'00';
                $endStr = $tgl.'T'.str_replace(':', '', substr($agenda->waktu_selesai, 0, 5)).'00';
                $ics .= "DTSTART:{$startStr}\r\n";
                $ics .= "DTEND:{$endStr}\r\n";
            } else {
                $tglEnd = Carbon::parse($agenda->tanggal)->copy()->addDay()->format('Ymd');
                $ics .= "DTSTART;VALUE=DATE:{$tgl}\r\n";
                $ics .= "DTEND;VALUE=DATE:{$tglEnd}\r\n";
            }

            $ics .= 'SUMMARY:[Agenda] '.addcslashes($agenda->judul, ',;')."\r\n";
            $ics .= 'DESCRIPTION:'.addcslashes($agenda->deskripsi ?? 'Agenda Perusahaan', ',;')."\r\n";
            if (! empty($agenda->lokasi)) {
                $ics .= 'LOCATION:'.addcslashes($agenda->lokasi, ',;')."\r\n";
            }
            $ics .= "STATUS:CONFIRMED\r\n";
            $ics .= "END:VEVENT\r\n";
        }

        // Tambahkan Libur Nasional
        foreach ($holidays as $dateStr => $name) {
            if (Carbon::parse($dateStr)->month === $month) {
                $dtStart = Carbon::parse($dateStr)->format('Ymd');
                $dtEnd = Carbon::parse($dateStr)->copy()->addDay()->format('Ymd');

                $ics .= "BEGIN:VEVENT\r\n";
                $ics .= "UID:libur-{$dateStr}-".time()."@aksesdigital.co.id\r\n";
                $ics .= 'DTSTAMP:'.gmdate('Ymd\THis\Z')."\r\n";
                $ics .= "DTSTART;VALUE=DATE:{$dtStart}\r\n";
                $ics .= "DTEND;VALUE=DATE:{$dtEnd}\r\n";
                $ics .= 'SUMMARY:[Libur Resmi] '.addcslashes($name, ',;')."\r\n";
                $ics .= "DESCRIPTION:Hari Libur Nasional / Cuti Bersama Resmi Indonesia\r\n";
                $ics .= "STATUS:CONFIRMED\r\n";
                $ics .= "TRANSP:TRANSPARENT\r\n";
                $ics .= "END:VEVENT\r\n";
            }
        }

        $ics .= "END:VCALENDAR\r\n";

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="kalender_jadwal_'.$now->format('Y_m').'.ics"',
        ]);
    }
}
