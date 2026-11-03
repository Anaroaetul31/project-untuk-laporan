<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\Shift;
use App\Models\ShiftSwap;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ShiftController extends Controller
{
    /**
     * Tampilan Utama Manajemen Shift & Plotting Jadwal
     */
    public function index(Request $request)
    {
        $shifts = Shift::orderBy('jam_masuk', 'asc')->get();
        $employees = Employee::orderBy('full_name', 'asc')->get();

        // Filter Penugasan Jadwal
        $dateFromRaw = $request->input('date_from', now()->format('Y-m'));
        // Jika format YYYY-MM (dari input type=month), expand ke hari pertama & terakhir bulan
        if (strlen($dateFromRaw) === 7) {
            $selectedDateFrom = Carbon::parse($dateFromRaw.'-01')->format('Y-m-d');
            $selectedDateTo = Carbon::parse($dateFromRaw.'-01')->endOfMonth()->format('Y-m-d');
        } else {
            $selectedDateFrom = $dateFromRaw;
            $selectedDateTo = $request->input('date_to', Carbon::parse($dateFromRaw)->endOfMonth()->format('Y-m-d'));
        }
        $selectedMonth = (int) substr($selectedDateFrom, 5, 2);
        $selectedYear = (int) substr($selectedDateFrom, 0, 4);
        $selectedEmployeeId = $request->input('employee_id');
        $selectedShiftId = $request->input('shift_id');

        $scheduleQuery = Schedule::with(['employee', 'shift'])
            ->whereBetween('date', [$selectedDateFrom, $selectedDateTo]);

        if ($selectedEmployeeId) {
            $scheduleQuery->where('employee_id', $selectedEmployeeId);
        }

        if ($selectedShiftId) {
            $scheduleQuery->where('shift_id', $selectedShiftId);
        }

        $schedules = $scheduleQuery->orderBy('date', 'desc')
            ->paginate(15)
            ->appends($request->query());

        // Metrik Ringkasan
        $totalShifts = $shifts->count();
        $totalEmployees = $employees->count();
        $totalSchedulesThisMonth = Schedule::whereBetween('date', [$selectedDateFrom, $selectedDateTo])
            ->count();
        $nightShiftCount = $shifts->where('lintas_hari', true)->count();

        // Data Permintaan Tukar Shift untuk Verifikasi HRD
        $pendingHrdSwapCount = ShiftSwap::where('status_akhir', 'menunggu_hrd')->count();
        $shiftSwaps = ShiftSwap::with(['pengaju', 'rekan', 'pengajuShift', 'rekanShift', 'pengajuJadwal', 'rekanJadwal'])
            ->latest()
            ->paginate(10, ['*'], 'swap_page')
            ->appends($request->query());

        $activeTab = $request->input('tab', 'jadwal');

        return view('hrd.shift.index', compact(
            'shifts',
            'employees',
            'schedules',
            'selectedDateFrom',
            'selectedDateTo',
            'selectedMonth',
            'selectedYear',
            'selectedEmployeeId',
            'selectedShiftId',
            'totalShifts',
            'totalEmployees',
            'totalSchedulesThisMonth',
            'nightShiftCount',
            'pendingHrdSwapCount',
            'shiftSwaps',
            'activeTab'
        ));
    }

    /**
     * Simpan Master Shift Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_shift' => 'required|string|max:100',
            'kode_shift' => 'nullable|string|max:20',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i',
            'toleransi_menit' => 'required|integer|min:0|max:120',
            'warna' => 'nullable|string|max:20',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $jamMasuk = $validated['jam_masuk'].':00';
        $jamPulang = $validated['jam_pulang'].':00';

        // Deteksi otomatis jika jam pulang lebih kecil dari jam masuk (misal 23:00 - 07:00)
        $isOvernight = ($jamPulang < $jamMasuk) || $request->boolean('lintas_hari');

        Shift::create([
            'nama_shift' => $validated['nama_shift'],
            'kode_shift' => strtoupper($validated['kode_shift'] ?? substr($validated['nama_shift'], 0, 4)),
            'jam_masuk' => $jamMasuk,
            'jam_pulang' => $jamPulang,
            'toleransi_menit' => $validated['toleransi_menit'],
            'lintas_hari' => $isOvernight,
            'warna' => $validated['warna'] ?: '#10b981',
            'keterangan' => $validated['keterangan'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('hrd.shift.index')->with('success', 'Master shift baru berhasil ditambahkan.');
    }

    /**
     * Update Master Shift
     */
    public function update(Request $request, $id)
    {
        $shift = Shift::findOrFail($id);

        $validated = $request->validate([
            'nama_shift' => 'required|string|max:100',
            'kode_shift' => 'nullable|string|max:20',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i',
            'toleransi_menit' => 'required|integer|min:0|max:120',
            'warna' => 'nullable|string|max:20',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $jamMasuk = strlen($validated['jam_masuk']) === 5 ? $validated['jam_masuk'].':00' : $validated['jam_masuk'];
        $jamPulang = strlen($validated['jam_pulang']) === 5 ? $validated['jam_pulang'].':00' : $validated['jam_pulang'];

        $isOvernight = ($jamPulang < $jamMasuk) || $request->boolean('lintas_hari');

        $shift->update([
            'nama_shift' => $validated['nama_shift'],
            'kode_shift' => strtoupper($validated['kode_shift'] ?? substr($validated['nama_shift'], 0, 4)),
            'jam_masuk' => $jamMasuk,
            'jam_pulang' => $jamPulang,
            'toleransi_menit' => $validated['toleransi_menit'],
            'lintas_hari' => $isOvernight,
            'warna' => $validated['warna'] ?: $shift->warna,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('hrd.shift.index')->with('success', 'Data shift berhasil diperbarui.');
    }

    /**
     * Hapus Master Shift
     */
    public function destroy($id)
    {
        $shift = Shift::findOrFail($id);

        // Putus relasi pada jadwal terkait sebelum menghapus
        Schedule::where('shift_id', $shift->id)->update(['shift_id' => null]);
        Employee::where('default_shift_id', $shift->id)->update(['default_shift_id' => null]);

        $shift->delete();

        return redirect()->route('hrd.shift.index')->with('success', 'Master shift berhasil dihapus.');
    }

    /**
     * Halaman Dedicated: Penugasan Jadwal Shift Pegawai
     */
    public function assignPage(Request $request)
    {
        $shifts = Shift::orderBy('jam_masuk', 'asc')->get();
        $employees = Employee::orderBy('full_name', 'asc')->get();
        $totalShifts = $shifts->count();
        $nightShiftCount = $shifts->where('lintas_hari', true)->count();
        $totalSchedulesThisMonth = Schedule::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->count();
        $pendingHrdSwapCount = ShiftSwap::where('status_akhir', 'menunggu_hrd')->count();
        $activeTab = 'atur_jadwal';

        return view('hrd.shift.assign', compact(
            'shifts',
            'employees',
            'totalShifts',
            'nightShiftCount',
            'totalSchedulesThisMonth',
            'pendingHrdSwapCount',
            'activeTab'
        ));
    }

    /**
     * Halaman Dedicated: Buat Jadwal Shift Otomatis 1 Bulan
     */
    public function autoGeneratePage(Request $request)
    {
        $shifts = Shift::orderBy('jam_masuk', 'asc')->get();
        $employees = Employee::orderBy('full_name', 'asc')->get();
        $selectedMonth = now()->month;
        $selectedYear = now()->year;
        $totalShifts = $shifts->count();
        $nightShiftCount = $shifts->where('lintas_hari', true)->count();
        $totalSchedulesThisMonth = Schedule::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->count();
        $pendingHrdSwapCount = ShiftSwap::where('status_akhir', 'menunggu_hrd')->count();
        $activeTab = 'buat_jadwal';

        return view('hrd.shift.auto-generate', compact(
            'shifts',
            'employees',
            'selectedMonth',
            'selectedYear',
            'totalShifts',
            'nightShiftCount',
            'totalSchedulesThisMonth',
            'pendingHrdSwapCount',
            'activeTab'
        ));
    }

    /**
     * Server-side Search Pegawai untuk Modal / Halaman Assign & Auto Generate
     */
    public function searchEmployees(Request $request)
    {
        $search = trim($request->input('q', ''));
        $dept = trim($request->input('dept', ''));

        // Jika tidak ada pencarian dan tidak memilih divisi, kembalikan kosong (server-side filter)
        if (empty($search) && empty($dept)) {
            return response()->json([
                'success' => true,
                'data' => [],
                'total' => 0,
            ]);
        }

        $query = Employee::query();

        if (!empty($search)) {
            // Pencarian nama dimulai dari awalan kata (misal: "s" -> Siti, "d" -> Dimas)
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "{$search}%")
                  ->orWhere('full_name', 'like', "% {$search}%");
            });
        }

        if (!empty($dept)) {
            $query->where('department', $dept);
        }

        $employees = $query->orderBy('full_name', 'asc')
            ->limit(50)
            ->get(['id', 'full_name', 'employee_code', 'department']);

        return response()->json([
            'success' => true,
            'data' => $employees,
            'total' => $employees->count(),
        ]);
    }

    /**
     * Plotting / Penugasan Shift ke Pegawai (Bisa per tanggal atau rentang tanggal)
     */
    public function assign(Request $request)
    {
        $request->validate([
            'employee_ids' => 'required|array|min:1',
            'employee_ids.*' => 'exists:pegawai,id',
            'shift_id' => 'required|exists:shifts,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $shift = Shift::findOrFail($request->shift_id);
        $period = CarbonPeriod::create($request->start_date, $request->end_date);
        $skipWeekends = $request->boolean('skip_weekends');

        $assignedCount = 0;

        foreach ($request->employee_ids as $empId) {
            foreach ($period as $date) {
                if ($skipWeekends && ($date->isSaturday() || $date->isSunday())) {
                    continue;
                }

                Schedule::updateOrCreate(
                    [
                        'employee_id' => $empId,
                        'date' => $date->toDateString(),
                    ],
                    [
                        'shift_id' => $shift->id,
                        'shift_name' => $shift->nama_shift,
                        'start_time' => $shift->jam_masuk,
                        'end_time' => $shift->jam_pulang,
                        'toleransi_menit' => $shift->toleransi_menit,
                        'lintas_hari' => $shift->lintas_hari,
                        'is_holiday' => false,
                    ]
                );
                $assignedCount++;
            }
        }

        return redirect()->route('hrd.shift.index')->with(
            'success',
            "Berhasil menugaskan {$shift->nama_shift} kepada ".count($request->employee_ids)." pegawai ({$assignedCount} jadwal tersimpan)."
        );
    }

    /**
     * Generate Jadwal Shift Otomatis 1 Bulan (Pola Rotasi / Acak Cerdas)
     */
    public function autoGenerate(Request $request)
    {
        $validated = $request->validate([
            'employee_ids' => 'required|array|min:1',
            'employee_ids.*' => 'exists:pegawai,id',
            'shift_ids' => 'required|array|min:1',
            'shift_ids.*' => 'exists:shifts,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2050',
            'pattern_mode' => 'nullable|in:rotasi,acak_cerdas',
            'off_pattern' => 'required|in:weekend,rotasi_1_hari,rotasi_2_hari,none',
            'overwrite' => 'nullable|boolean',
        ], [
            'employee_ids.required' => 'Pilih minimal 1 pegawai untuk di-generate jadwalnya.',
            'shift_ids.required' => 'Pilih minimal 1 master shift yang diikutsertakan dalam pola.',
        ]);

        $month = (int) $validated['month'];
        $year = (int) $validated['year'];
        $patternMode = $validated['pattern_mode'] ?? 'rotasi';
        $offPattern = $validated['off_pattern'];
        $overwrite = $request->boolean('overwrite', true);

        $shifts = Shift::whereIn('id', $validated['shift_ids'])
            ->orderBy('jam_masuk', 'asc')
            ->get();

        if ($shifts->isEmpty()) {
            return redirect()->back()->with('error', 'Shift yang dipilih tidak ditemukan.');
        }

        $employees = Employee::whereIn('id', $validated['employee_ids'])->get();
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $period = CarbonPeriod::create($startDate, $endDate);

        $shiftCount = $shifts->count();
        $savedCount = 0;

        DB::beginTransaction();
        try {
            foreach ($employees as $empIndex => $emp) {
                $dayIndex = 0;
                $lastAssignedShift = null;

                foreach ($period as $date) {
                    $dateStr = $date->toDateString();

                    // Cek jika sudah ada jadwal dan opsi overwrite dinonaktifkan
                    if (! $overwrite) {
                        $alreadyExists = Schedule::where('employee_id', $emp->id)->where('date', $dateStr)->exists();
                        if ($alreadyExists) {
                            $dayIndex++;

                            continue;
                        }
                    }

                    // Tentukan apakah hari ini Hari Libur (Off)
                    $isOffDay = false;
                    if ($offPattern === 'weekend') {
                        $isOffDay = $date->isSaturday() || $date->isSunday();
                    } elseif ($offPattern === 'rotasi_1_hari') {
                        // Pola 6 hari kerja, 1 hari libur (berdasarkan offset per pegawai)
                        $cyclePos = ($dayIndex + $empIndex) % 7;
                        $isOffDay = ($cyclePos === 6);
                    } elseif ($offPattern === 'rotasi_2_hari') {
                        // Pola 5 hari kerja, 2 hari libur bergilir
                        $cyclePos = ($dayIndex + $empIndex) % 7;
                        $isOffDay = ($cyclePos === 5 || $cyclePos === 6);
                    }

                    if ($isOffDay) {
                        Schedule::updateOrCreate(
                            [
                                'employee_id' => $emp->id,
                                'date' => $dateStr,
                            ],
                            [
                                'shift_id' => null,
                                'shift_name' => 'Libur (Off)',
                                'start_time' => null,
                                'end_time' => null,
                                'toleransi_menit' => null,
                                'lintas_hari' => false,
                                'is_holiday' => true,
                            ]
                        );
                        $lastAssignedShift = null;
                        $savedCount++;
                        $dayIndex++;

                        continue;
                    }

                    // Pemilihan Shift Berdasarkan Mode
                    $assignedShift = null;

                    if ($patternMode === 'rotasi') {
                        // Pola Rotasi Adil Berurutan (Pagi -> Siang -> Malam), di-offset per pegawai agar tidak bentrok
                        $shiftIndex = ($dayIndex + $empIndex) % $shiftCount;
                        $assignedShift = $shifts[$shiftIndex];
                    } else {
                        // Acak Cerdas (Smart Random):
                        // Jeda Istirahat: Jika shift sebelumnya adalah shift malam / lintas hari, hari ini jangan langsung shift pagi!
                        $candidateShifts = $shifts->all();

                        if ($lastAssignedShift && ($lastAssignedShift->lintas_hari || $lastAssignedShift->jam_masuk >= '20:00:00')) {
                            // Filter keluar shift pagi (jam masuk < 12:00) agar ada istirahat cukup
                            $restedCandidates = array_filter($candidateShifts, function ($s) {
                                return $s->jam_masuk >= '12:00:00';
                            });
                            if (! empty($restedCandidates)) {
                                $candidateShifts = array_values($restedCandidates);
                            }
                        }

                        $randomKey = array_rand($candidateShifts);
                        $assignedShift = $candidateShifts[$randomKey];
                    }

                    $lastAssignedShift = $assignedShift;

                    Schedule::updateOrCreate(
                        [
                            'employee_id' => $emp->id,
                            'date' => $dateStr,
                        ],
                        [
                            'shift_id' => $assignedShift->id,
                            'shift_name' => $assignedShift->nama_shift,
                            'start_time' => $assignedShift->jam_masuk,
                            'end_time' => $assignedShift->jam_pulang,
                            'toleransi_menit' => $assignedShift->toleransi_menit,
                            'lintas_hari' => $assignedShift->lintas_hari,
                            'is_holiday' => false,
                        ]
                    );

                    $savedCount++;
                    $dayIndex++;
                }
            }

            DB::commit();

            $monthName = $startDate->locale('id')->translatedFormat('F Y');

            return redirect()->route('hrd.shift.index', ['month' => $month, 'year' => $year])
                ->with('success', "Berhasil me-generate {$savedCount} jadwal shift otomatis periode {$monthName} untuk {$employees->count()} pegawai!");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Gagal membuat jadwal otomatis: '.$e->getMessage());
        }
    }

    /**
     * Hapus satu penugasan jadwal
     */
    public function destroySchedule($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('hrd.shift.index')->with('success', 'Jadwal shift pegawai berhasil dihapus.');
    }

    /**
     * Set Shift Tetap / Default untuk Pegawai
     */
    public function setDefaultShift(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:pegawai,id',
            'default_shift_id' => 'nullable|exists:shifts,id',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $employee->default_shift_id = $request->default_shift_id ?: null;
        $employee->save();

        return redirect()->route('hrd.shift.index')->with('success', "Shift tetap untuk {$employee->full_name} berhasil disimpan.");
    }

    /**
     * Ekspor Jadwal Shift ke Excel
     */
    public function exportExcel(Request $request)
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        $query = Schedule::with(['employee', 'shift'])
            ->whereMonth('date', $month)
            ->whereYear('date', $year);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('shift_id')) {
            $query->where('shift_id', $request->shift_id);
        }

        $schedules = $query->orderBy('date', 'asc')->get();
        $setting = Setting::first();
        $namaKantor = $setting->nama_kantor ?? 'CV Akses Digital';

        $monthName = Carbon::createFromDate($year, $month, 1)->locale('id')->translatedFormat('F Y');

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Jadwal Shift');

        // Header Dokumen
        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', strtoupper($namaKantor));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new Color('FF11763E'));

        $sheet->mergeCells('A2:G2');
        $sheet->setCellValue('A2', 'LAPORAN PENUGASAN JADWAL SHIFT KERJA - PERIODE '.strtoupper($monthName));
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11);

        $sheet->setCellValue('A4', 'No');
        $sheet->setCellValue('B4', 'Tanggal');
        $sheet->setCellValue('C4', 'ID Pegawai');
        $sheet->setCellValue('D4', 'Nama Pegawai');
        $sheet->setCellValue('E4', 'Nama Shift');
        $sheet->setCellValue('F4', 'Jam Kerja');
        $sheet->setCellValue('G4', 'Keterangan Shift');

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '11763E']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CCCCCC']]],
        ];
        $sheet->getStyle('A4:G4')->applyFromArray($headerStyle);
        $sheet->getRowDimension(4)->setRowHeight(25);

        $row = 5;
        $no = 1;

        foreach ($schedules as $item) {
            $dateStr = Carbon::parse($item->date)->locale('id')->translatedFormat('l, d/m/Y');
            $jamStr = ($item->start_time && $item->end_time)
                ? substr($item->start_time, 0, 5).' - '.substr($item->end_time, 0, 5).' WIB'
                : '-';
            $overnightStr = $item->lintas_hari ? ' (Lintas Hari)' : '';

            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValue('B'.$row, $dateStr);
            $sheet->setCellValue('C'.$row, $item->employee->employee_code ?? '-');
            $sheet->setCellValue('D'.$row, $item->employee->full_name ?? '-');
            $sheet->setCellValue('E'.$row, $item->shift_name ?? ($item->shift->nama_shift ?? '-'));
            $sheet->setCellValue('F'.$row, $jamStr.$overnightStr);
            $sheet->setCellValue('G'.$row, 'Toleransi: '.($item->toleransi_menit ?? 15).' Menit');

            $row++;
        }

        // Auto width
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'Jadwal_Shift_'.str_replace(' ', '_', $monthName).'.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$fileName.'"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
