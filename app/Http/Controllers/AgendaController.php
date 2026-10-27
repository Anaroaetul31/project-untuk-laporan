<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Schedule;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function __construct()
    {
        Agenda::ensureTableExists();
    }

    /**
     * Halaman tampilan Kalender & Agenda Kerja Perusahaan (seperti notifikasi untuk semua karyawan)
     */
    public function index(Request $request)
    {
        $year = (int) $request->input('year', date('Y'));
        $month = (int) $request->input('month', date('n'));

        if ($month < 1) {
            $month = 12;
            $year--;
        } elseif ($month > 12) {
            $month = 1;
            $year++;
        }

        $currentDate = Carbon::createFromDate($year, $month, 1);
        $startDate = $currentDate->copy()->startOfMonth()->toDateString();
        $endDate = $currentDate->copy()->endOfMonth()->toDateString();

        // 1. Ambil Agenda Resmi Perusahaan
        $agendas = Agenda::whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        // 2. Ambil Hari Libur Resmi Perusahaan dari Schedule & Hari Libur Nasional Resmi Indonesia
        $dbHolidays = Schedule::where('is_holiday', true)
            ->whereNotNull('shift_name')
            ->where('shift_name', '!=', 'Akhir Pekan')
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $allNationalHolidays = ScheduleController::getIndonesianHolidays($year);
        $mergedHolidays = collect();

        foreach ($dbHolidays as $dbh) {
            $mergedHolidays->push([
                'id' => 'h-'.$dbh->id,
                'name' => $dbh->shift_name ?? 'Libur Resmi',
                'date' => Carbon::parse($dbh->date)->format('Y-m-d'),
            ]);
        }

        foreach ($allNationalHolidays as $hDate => $hName) {
            if ($hDate >= $startDate && $hDate <= $endDate) {
                $alreadyExists = $mergedHolidays->first(function ($item) use ($hDate) {
                    return $item['date'] === $hDate;
                });
                if (! $alreadyExists) {
                    $mergedHolidays->push([
                        'id' => 'nat-'.$hDate,
                        'name' => $hName,
                        'date' => $hDate,
                    ]);
                }
            }
        }

        $items = [];
        $activeDates = [];
        $holidayDates = [];

        foreach ($agendas as $a) {
            $dateStr = $a->tanggal->format('Y-m-d');
            $activeDates[] = $dateStr;
            $items[] = [
                'id' => $a->id,
                'type' => 'agenda',
                'judul' => $a->judul,
                'tanggal' => $dateStr,
                'tanggal_formatted' => $a->tanggal->locale('id')->isoFormat('dddd, D MMMM Y'),
                'waktu' => $a->waktu_mulai ? substr($a->waktu_mulai, 0, 5).($a->waktu_selesai ? ' - '.substr($a->waktu_selesai, 0, 5).' WIB' : ' WIB') : 'Sepanjang Hari',
                'kategori' => $a->kategori,
                'deskripsi' => $a->deskripsi,
                'created_by' => $a->created_by ?? 'Manajer',
            ];
        }

        foreach ($mergedHolidays as $h) {
            $hDate = $h['date'];
            $activeDates[] = $hDate;
            $holidayDates[] = $hDate;
            $items[] = [
                'id' => $h['id'],
                'type' => 'libur',
                'judul' => $h['name'],
                'tanggal' => $hDate,
                'tanggal_formatted' => Carbon::parse($hDate)->locale('id')->isoFormat('dddd, D MMMM Y'),
                'waktu' => 'Libur Nasional',
                'kategori' => 'libur',
                'deskripsi' => 'Hari Libur Resmi / Cuti Bersama Perusahaan',
                'created_by' => 'Sistem HRD',
            ];
        }

        // 3. Ambil Karyawan Cuti & Izin yang Telah Disetujui (Approved)
        $leaves = LeaveRequest::with('employee')
            ->where('status', 'disetujui')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal_mulai', [$startDate, $endDate])
                    ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                    ->orWhere(function ($sub) use ($startDate, $endDate) {
                        $sub->where('tanggal_mulai', '<=', $startDate)
                            ->where('tanggal_selesai', '>=', $endDate);
                    });
            })
            ->get();

        foreach ($leaves as $leave) {
            $empName = $leave->employee->full_name ?? 'Karyawan';
            $cat = match ($leave->jenis_cuti) {
                'sakit' => 'izin-sakit',
                'tahunan' => 'cuti-tahunan',
                default => 'cuti-lainnya',
            };

            $start = Carbon::parse(max($leave->tanggal_mulai->toDateString(), $startDate));
            $end = Carbon::parse(min($leave->tanggal_selesai->toDateString(), $endDate));

            $curr = $start->copy();
            while ($curr <= $end) {
                $dStr = $curr->toDateString();
                $activeDates[] = $dStr;
                $items[] = [
                    'id' => 'leave-'.$leave->id.'-'.$dStr,
                    'type' => 'cuti',
                    'judul' => $empName.' ('.$leave->jenis_label.')',
                    'tanggal' => $dStr,
                    'tanggal_formatted' => $curr->locale('id')->isoFormat('dddd, D MMMM Y'),
                    'waktu' => $leave->jenis_label,
                    'kategori' => $cat,
                    'deskripsi' => $leave->alasan ? 'Alasan: '.$leave->alasan : 'Cuti/Izin Disetujui',
                    'created_by' => $leave->employee->department ?? 'Staf Perusahaan',
                ];
                $curr->addDay();
            }
        }

        usort($items, function ($a, $b) {
            return strcmp($a['tanggal'], $b['tanggal']);
        });

        $totalAgendaBulanIni = $agendas->count();
        $totalLiburBulanIni = $mergedHolidays->count();
        $totalSemuaEvent = count($items);

        $todayStr = Carbon::today()->toDateString();
        $upcomingEvent = collect($items)->first(function ($it) use ($todayStr) {
            return $it['tanggal'] >= $todayStr;
        });

        $setting = Setting::first();
        $prevMonth = $currentDate->copy()->subMonth();
        $nextMonth = $currentDate->copy()->addMonth();

        return view('kalender_kerja.index', compact(
            'year',
            'month',
            'currentDate',
            'prevMonth',
            'nextMonth',
            'items',
            'agendas',
            'mergedHolidays',
            'activeDates',
            'holidayDates',
            'totalAgendaBulanIni',
            'totalLiburBulanIni',
            'totalSemuaEvent',
            'upcomingEvent',
            'setting'
        ));
    }

    /**
     * Mendapatkan data kalender mini (Agenda, Hari Libur Nasional, serta Cuti & Izin Pegawai)
     */
    public function getMonthly(Request $request)
    {
        $year = (int) $request->input('year', date('Y'));
        $month = (int) $request->input('month', date('n'));

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateString();
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString();

        // 1. Ambil Agenda Resmi Perusahaan
        $agendas = Agenda::whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        // 2. Ambil Hari Libur Resmi Perusahaan dari Schedule & Libur Nasional Indonesia
        $dbHolidays = Schedule::where('is_holiday', true)
            ->whereNotNull('shift_name')
            ->where('shift_name', '!=', 'Akhir Pekan')
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $allNationalHolidays = ScheduleController::getIndonesianHolidays($year);
        $mergedHolidays = collect();

        foreach ($dbHolidays as $dbh) {
            $mergedHolidays->push([
                'id' => 'h-'.$dbh->id,
                'name' => $dbh->shift_name ?? 'Libur Resmi',
                'date' => Carbon::parse($dbh->date)->format('Y-m-d'),
            ]);
        }

        foreach ($allNationalHolidays as $hDate => $hName) {
            if ($hDate >= $startDate && $hDate <= $endDate) {
                $alreadyExists = $mergedHolidays->first(function ($item) use ($hDate) {
                    return $item['date'] === $hDate;
                });
                if (! $alreadyExists) {
                    $mergedHolidays->push([
                        'id' => 'nat-'.$hDate,
                        'name' => $hName,
                        'date' => $hDate,
                    ]);
                }
            }
        }

        // 3. Ambil Karyawan Cuti & Izin yang Telah Disetujui (Approved)
        $leaves = LeaveRequest::with('employee')
            ->where('status', 'disetujui')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal_mulai', [$startDate, $endDate])
                    ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                    ->orWhere(function ($sub) use ($startDate, $endDate) {
                        $sub->where('tanggal_mulai', '<=', $startDate)
                            ->where('tanggal_selesai', '>=', $endDate);
                    });
            })
            ->get();

        $items = [];
        $activeDates = [];
        $holidayDates = [];

        foreach ($agendas as $a) {
            $dateStr = $a->tanggal->format('Y-m-d');
            $activeDates[] = $dateStr;
            $items[] = [
                'id' => $a->id,
                'type' => 'agenda',
                'judul' => $a->judul,
                'tanggal' => $dateStr,
                'tanggal_formatted' => $a->tanggal->locale('id')->isoFormat('dddd, D MMMM Y'),
                'waktu' => $a->waktu_mulai ? substr($a->waktu_mulai, 0, 5).($a->waktu_selesai ? ' - '.substr($a->waktu_selesai, 0, 5).' WIB' : ' WIB') : 'Sepanjang Hari',
                'kategori' => $a->kategori,
                'deskripsi' => $a->deskripsi,
                'created_by' => $a->created_by ?? 'Manajer',
            ];
        }

        foreach ($mergedHolidays as $h) {
            $hDate = $h['date'];
            $activeDates[] = $hDate;
            $holidayDates[] = $hDate;
            $items[] = [
                'id' => $h['id'],
                'type' => 'libur',
                'judul' => $h['name'],
                'tanggal' => $hDate,
                'tanggal_formatted' => Carbon::parse($hDate)->locale('id')->isoFormat('dddd, D MMMM Y'),
                'waktu' => 'Libur Nasional',
                'kategori' => 'libur',
                'deskripsi' => 'Hari Libur Resmi / Cuti Bersama Perusahaan',
                'created_by' => 'Sistem HRD',
            ];
        }

        foreach ($leaves as $leave) {
            $empName = $leave->employee->full_name ?? 'Karyawan';
            $cat = match ($leave->jenis_cuti) {
                'sakit' => 'izin-sakit',
                'tahunan' => 'cuti-tahunan',
                default => 'cuti-lainnya',
            };

            $start = Carbon::parse(max($leave->tanggal_mulai->toDateString(), $startDate));
            $end = Carbon::parse(min($leave->tanggal_selesai->toDateString(), $endDate));

            $curr = $start->copy();
            while ($curr <= $end) {
                $dStr = $curr->toDateString();
                $activeDates[] = $dStr;
                $items[] = [
                    'id' => 'leave-'.$leave->id.'-'.$dStr,
                    'type' => 'cuti',
                    'judul' => $empName.' ('.$leave->jenis_label.')',
                    'tanggal' => $dStr,
                    'tanggal_formatted' => $curr->locale('id')->isoFormat('dddd, D MMMM Y'),
                    'waktu' => $leave->jenis_label,
                    'kategori' => $cat,
                    'deskripsi' => $leave->alasan ? 'Alasan: '.$leave->alasan : 'Cuti/Izin Disetujui',
                    'created_by' => $leave->employee->department ?? 'Staf Perusahaan',
                ];
                $curr->addDay();
            }
        }

        // Urutkan item berdasarkan tanggal
        usort($items, function ($a, $b) {
            return strcmp($a['tanggal'], $b['tanggal']);
        });

        return response()->json([
            'success' => true,
            'year' => $year,
            'month' => $month,
            'active_dates' => array_values(array_unique($activeDates)),
            'agendas' => $items,
        ]);
    }

    /**
     * Menyimpan agenda baru oleh HRD / Admin
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if (! $user || ! $user->isHrd()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya HRD atau Administrator yang memiliki hak akses untuk menambah agenda resmi perusahaan.',
            ], 403);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'nullable|string',
            'waktu_selesai' => 'nullable|string',
            'kategori' => 'required|in:rapat,kegiatan,libur,deadline,lainnya',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $employee = Employee::where('email', $user->email)->first();
        $createdByName = $employee ? $employee->full_name : ($user->nama ?? 'HRD / Admin');

        $agenda = Agenda::create($validated + [
            'created_by' => $createdByName,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Agenda berhasil ditambahkan ke kalender.',
            'agenda' => $agenda,
        ]);
    }

    /**
     * Menghapus agenda resmi
     */
    public function destroy($id)
    {
        $user = auth()->user();
        if (! $user || ! $user->isHrd()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya HRD atau Administrator yang memiliki hak akses untuk menghapus agenda.',
            ], 403);
        }

        $agenda = Agenda::findOrFail($id);
        $agenda->delete();

        return response()->json([
            'success' => true,
            'message' => 'Agenda berhasil dihapus.',
        ]);
    }
}
