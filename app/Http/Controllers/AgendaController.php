<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Employee;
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

        // 2. Ambil Hari Libur Resmi Perusahaan dari Schedule (Bukan jadwal akhir pekan biasa)
        $holidays = Schedule::where('is_holiday', true)
            ->whereNotNull('shift_name')
            ->where('shift_name', '!=', 'Akhir Pekan')
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->unique('date');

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
                'waktu' => $a->waktu_mulai ? substr($a->waktu_mulai, 0, 5) . ($a->waktu_selesai ? ' - ' . substr($a->waktu_selesai, 0, 5) . ' WIB' : ' WIB') : 'Sepanjang Hari',
                'kategori' => $a->kategori,
                'deskripsi' => $a->deskripsi,
                'created_by' => $a->created_by ?? 'Manajer',
            ];
        }

        foreach ($holidays as $h) {
            $hDate = Carbon::parse($h->date)->format('Y-m-d');
            $activeDates[] = $hDate;
            $holidayDates[] = $hDate;
            $items[] = [
                'id' => 'h-' . $h->id,
                'type' => 'libur',
                'judul' => $h->shift_name ?? 'Libur Resmi',
                'tanggal' => $hDate,
                'tanggal_formatted' => Carbon::parse($h->date)->locale('id')->isoFormat('dddd, D MMMM Y'),
                'waktu' => 'Libur Nasional',
                'kategori' => 'libur',
                'deskripsi' => 'Hari Libur Resmi / Cuti Bersama Perusahaan',
                'created_by' => 'Sistem HRD',
            ];
        }

        usort($items, function ($a, $b) {
            return strcmp($a['tanggal'], $b['tanggal']);
        });

        $totalAgendaBulanIni = $agendas->count();
        $totalLiburBulanIni = $holidays->count();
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
            'holidays',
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
     * Mendapatkan agenda perusahaan untuk kalender mini (Hanya agenda & hari libur, TANPA data cuti pegawai)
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

        // 2. Ambil Hari Libur Resmi Perusahaan dari Schedule (Bukan jadwal akhir pekan biasa)
        $holidays = Schedule::where('is_holiday', true)
            ->whereNotNull('shift_name')
            ->where('shift_name', '!=', 'Akhir Pekan')
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->unique('date');

        $items = [];
        $activeDates = [];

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

        foreach ($holidays as $h) {
            $hDate = Carbon::parse($h->date)->format('Y-m-d');
            $activeDates[] = $hDate;
            $items[] = [
                'id' => 'h-'.$h->id,
                'type' => 'libur',
                'judul' => $h->shift_name ?? 'Libur Resmi',
                'tanggal' => $hDate,
                'tanggal_formatted' => Carbon::parse($h->date)->locale('id')->isoFormat('dddd, D MMMM Y'),
                'waktu' => 'Libur Nasional',
                'kategori' => 'libur',
                'deskripsi' => 'Hari Libur Resmi / Cuti Bersama Perusahaan',
                'created_by' => 'Sistem HRD',
            ];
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
     * Menyimpan agenda baru oleh Manajer
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'nullable|string',
            'waktu_selesai' => 'nullable|string',
            'kategori' => 'required|in:rapat,kegiatan,libur,deadline,lainnya',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $employee = Employee::where('email', $user->email)->first();
        $createdByName = $employee ? $employee->full_name : ($user->nama ?? 'Manajer');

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
     * Menghapus agenda
     */
    public function destroy($id)
    {
        $agenda = Agenda::findOrFail($id);
        $agenda->delete();

        return response()->json([
            'success' => true,
            'message' => 'Agenda berhasil dihapus.',
        ]);
    }
}
