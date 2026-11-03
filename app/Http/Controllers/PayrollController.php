<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayrollController extends Controller
{
    /**
     * Tampilan Slip Gaji Karyawan (Pengguna yang login)
     */
    public function index(Request $request)
    {
        $employee = Employee::where('email', Auth::user()->email)->first();

        // Tentukan bulan yang dipilih dari URL query. Jika tidak ada parameter month, selalu kembali ke bulan saat ini (default).
        $monthParam = $request->query('month');

        try {
            $selectedDate = $monthParam ? Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth() : Carbon::now()->startOfMonth();
        } catch (\Exception $e) {
            $selectedDate = Carbon::now()->startOfMonth();
        }

        $prevMonth = $selectedDate->copy()->subMonth()->format('Y-m');
        $nextMonth = $selectedDate->copy()->addMonth()->format('Y-m');

        $currentPayroll = null;
        $payrollHistory = collect();
        $daysPresent = 0;
        $lateCount = 0;
        $ontimeCount = 0;
        $totalWorkDays = 22;
        $attendanceScore = 0;
        $usedLeave = 0;
        $remainingLeave = 12;
        $overtimeBreakdown = collect();

        if ($employee) {
            $startOfMonth = $selectedDate->copy()->startOfMonth()->toDateString();
            $endOfMonth = $selectedDate->copy()->endOfMonth()->toDateString();

            // Coba ambil payroll yang periode_end atau period_start-nya berada di bulan ini
            $currentPayroll = Payroll::where('employee_id', $employee->id)
                ->where(function ($q) use ($startOfMonth, $endOfMonth) {
                    $q->whereBetween('period_end', [$startOfMonth, $endOfMonth])
                        ->orWhereBetween('period_start', [$startOfMonth, $endOfMonth]);
                })
                ->orderBy('period_end', 'desc')
                ->first();

            $payrollHistory = Payroll::where('employee_id', $employee->id)
                ->orderBy('period_end', 'desc')
                ->get();

            $monthlyAttendances = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->get();

            // Rincian lembur per tanggal (hanya yang overtime_hours > 0)
            $overtimeBreakdown = $monthlyAttendances
                ->where('overtime_hours', '>', 0)
                ->sortBy('date')
                ->values();

            $daysPresent = $monthlyAttendances->count();
            $lateCount = $monthlyAttendances->where('status', 'terlambat')->count();
            $ontimeCount = $monthlyAttendances->where('status', 'hadir')->count();

            $totalWorkDays = $selectedDate->copy()->startOfMonth()->diffInDaysFiltered(function (Carbon $date) {
                return ! $date->isWeekend();
            }, $selectedDate->copy()->endOfMonth()) ?: 22;

            $attendanceScore = $totalWorkDays > 0 ? round(($daysPresent / $totalWorkDays) * 100) : 0;

            $quota = (int) ($employee->annual_leave_quota ?? 12);
            $usedLeave = (int) $employee->leaveRequests()
                ->where('jenis_cuti', 'tahunan')
                ->where('status', 'disetujui')
                ->sum('jumlah_hari');
            $remainingLeave = max(0, $quota - $usedLeave);
        }

        $setting = Setting::first();
        $employeeSalarySetting = $employee ? $employee->salarySetting : null;
        $overtimeRatePerHour = ($employeeSalarySetting && $employeeSalarySetting->overtime_rate_per_hour > 0)
            ? (float) $employeeSalarySetting->overtime_rate_per_hour
            : (float) ($setting->upah_lembur_per_jam ?? 20000);

        return view('penggajian.index', compact(
            'employee',
            'currentPayroll',
            'payrollHistory',
            'overtimeBreakdown',
            'overtimeRatePerHour',
            'daysPresent',
            'lateCount',
            'ontimeCount',
            'totalWorkDays',
            'attendanceScore',
            'usedLeave',
            'remainingLeave',
            'setting',
            'selectedDate',
            'prevMonth',
            'nextMonth'
        ));
    }

    /**
     * Cetak Dokumen Resmi Slip Gaji (Format PDF / Print Bersih)
     */
    public function cetak(Request $request, ?int $id = null)
    {
        $user = Auth::user();
        $payroll = null;
        $employee = null;

        if ($id) {
            if ($user && $user->isHrd()) {
                // HRD / Admin dapat mencetak slip gaji karyawan manapun berdasarkan ID
                $payroll = Payroll::with('employee')->findOrFail($id);
                $employee = $payroll->employee;
            } else {
                // Pegawai biasa hanya dapat mencetak slip gaji miliknya sendiri
                $employee = Employee::where('email', $user?->email)->first();
                if (! $employee) {
                    abort(404, 'Data profil pegawai Anda tidak ditemukan.');
                }
                $payroll = Payroll::where('employee_id', $employee->id)->findOrFail($id);
            }
        } else {
            // Tanpa ID: ambil data pegawai yang sedang login
            $employee = Employee::where('email', $user?->email)->first();
            if (! $employee) {
                abort(404, 'Data karyawan tidak ditemukan.');
            }

            $monthParam = $request->query('month');
            $selectedDate = null;
            if ($monthParam) {
                try {
                    $selectedDate = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
                } catch (\Exception $e) {
                    $selectedDate = Carbon::now()->startOfMonth();
                }
            }

            if ($selectedDate) {
                $startOfMonth = $selectedDate->copy()->startOfMonth()->toDateString();
                $endOfMonth = $selectedDate->copy()->endOfMonth()->toDateString();

                $payroll = Payroll::where('employee_id', $employee->id)
                    ->where(function ($q) use ($startOfMonth, $endOfMonth) {
                        $q->whereBetween('period_end', [$startOfMonth, $endOfMonth])
                            ->orWhereBetween('period_start', [$startOfMonth, $endOfMonth]);
                    })
                    ->orderBy('period_end', 'desc')
                    ->first();
            }

            // Jika tidak ada parameter month dan id, ambil payroll terakhir karyawan
            if (! $payroll && ! $monthParam) {
                $payroll = Payroll::where('employee_id', $employee->id)
                    ->orderBy('period_end', 'desc')
                    ->first();
            }
        }

        // Jika memang belum ada data payroll untuk periode tersebut, jangan buat data palsu
        if (! $payroll) {
            $monthParam = $request->query('month');
            $periodeNama = ! empty($monthParam) ? Carbon::parse($monthParam.'-01')->locale('id')->translatedFormat('F Y') : 'bulan yang dipilih';

            return redirect()->route('penggajian.index', ['month' => $monthParam ?? date('Y-m')])
                ->with('error', "Slip gaji untuk periode {$periodeNama} belum tersedia karena belum diproses atau diterbitkan oleh bagian HRD / Keuangan.");
        }

        if (! $employee && $payroll->employee) {
            $employee = $payroll->employee;
        }

        $setting = Setting::first();
        $employeeSalarySetting = $employee ? $employee->salarySetting : null;
        $overtimeRatePerHour = ($employeeSalarySetting && $employeeSalarySetting->overtime_rate_per_hour > 0)
            ? (float) $employeeSalarySetting->overtime_rate_per_hour
            : (float) ($setting->upah_lembur_per_jam ?? 20000);

        // Ambil rincian presensi lembur pada periode payroll ini untuk bukti rincian lembur per tanggal
        $overtimeAttendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$payroll->period_start, $payroll->period_end])
            ->where('overtime_hours', '>', 0)
            ->orderBy('date', 'asc')
            ->get();

        return view('penggajian.cetak', compact('employee', 'payroll', 'setting', 'overtimeAttendances', 'overtimeRatePerHour'));
    }

    /**
     * Tampilan Administrasi Payroll HRD
     */
    public function hrdIndex(Request $request)
    {
        $query = Payroll::with('employee');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('department', $request->department);
            });
        }

        $payrolls = $query->orderBy('period_end', 'desc')->paginate(10)->appends($request->query());
        $employees = Employee::orderBy('full_name')->get();
        $departments = Employee::whereNotNull('department')->where('department', '!=', '')->distinct()->pluck('department');
        $setting = Setting::first();

        return view('hrd.payroll', compact('payrolls', 'employees', 'departments', 'setting'));
    }

    /**
     * Halaman Formulir Proses Payroll Baru dialihkan ke Single Page hrd.payroll
     */
    public function create()
    {
        return redirect()->route('hrd.payroll');
    }

    /**
     * Preview perhitungan absensi, hari kerja, dan kelayakan bonus kehadiran
     */
    public function previewAttendance(Request $request)
    {
        $employeeId = $request->query('employee_id');
        $periodStart = $request->query('period_start', now()->startOfMonth()->toDateString());
        $periodEnd = $request->query('period_end', now()->endOfMonth()->toDateString());

        $setting = Setting::first();
        $defaultDailyRate = (float) ($setting->gaji_harian_default ?? 150000);
        $dailyRate = $request->filled('daily_rate') ? (float) $request->daily_rate : $defaultDailyRate;
        $bonusNominal = (float) ($setting->bonus_kehadiran_penuh ?? 300000);
        $maxLateBonus = (int) ($setting->max_terlambat_bonus ?? 0);

        $startDate = Carbon::parse($periodStart);
        $endDate = Carbon::parse($periodEnd);
        $expectedWorkDays = $startDate->diffInDaysFiltered(function (Carbon $date) {
            return ! $date->isWeekend();
        }, $endDate) ?: 22;

        if ($employeeId === 'all') {
            $employees = Employee::where('status', '!=', 'Nonaktif')->get();
            if ($employees->isEmpty()) {
                $employees = Employee::all();
            }

            $totalEmployees = $employees->count();
            $eligibleBonusCount = 0;
            $totalDaysPresent = 0;

            foreach ($employees as $emp) {
                $attendances = Attendance::where('employee_id', $emp->id)
                    ->whereBetween('date', [$periodStart, $periodEnd])
                    ->get();
                $present = $attendances->whereIn('status', ['hadir', 'terlambat'])->count();
                $late = $attendances->where('status', 'terlambat')->count();
                $totalDaysPresent += $present;

                if ($present >= $expectedWorkDays && $late <= $maxLateBonus) {
                    $eligibleBonusCount++;
                }
            }

            $totalOvertimeHours = (float) (Attendance::whereIn('employee_id', $employees->pluck('id'))
                ->whereBetween('date', [$periodStart, $periodEnd])
                ->sum('overtime_hours') ?? 0);

            $hourlyOvertimeRate = (float) ($setting->upah_lembur_per_jam ?? 20000);
            $totalOvertimePay = $totalOvertimeHours * $hourlyOvertimeRate;

            return response()->json([
                'mode' => 'all',
                'total_employees' => $totalEmployees,
                'expected_work_days' => $expectedWorkDays,
                'avg_days_present' => $totalEmployees > 0 ? round($totalDaysPresent / $totalEmployees, 1) : 0,
                'eligible_bonus_count' => $eligibleBonusCount,
                'total_overtime_hours' => $totalOvertimeHours,
                'total_overtime_pay' => $totalOvertimePay,
                'hourly_overtime_rate' => $hourlyOvertimeRate,
                'daily_rate' => $dailyRate,
                'bonus_nominal' => $bonusNominal,
                'max_late_bonus' => $maxLateBonus,
            ]);
        }

        $employee = Employee::with(['salarySetting', 'allowanceItems'])->find($employeeId);
        if (! $employee) {
            return response()->json(['error' => 'Karyawan tidak ditemukan'], 404);
        }

        // Tunjangan & Potongan dari Menu Pengaturan Tunjangan Karyawan
        $salarySetting = $employee->salarySetting;
        $configuredSalaryType = $salarySetting ? $salarySetting->salary_type : 'harian';
        $configuredBasicSalary = $salarySetting ? (float)$salarySetting->basic_salary : (float)($employee->base_salary ?: 5000000);
        $configuredDailyRate = ($salarySetting && $salarySetting->daily_rate > 0) ? (float)$salarySetting->daily_rate : $defaultDailyRate;

        // Jika request tidak secara eksplisit menyertakan daily_rate, pakai rate dari menu tunjangan
        if (!$request->filled('daily_rate') && $salarySetting && $salarySetting->daily_rate > 0) {
            $dailyRate = $configuredDailyRate;
        }

        $allowancesList = $employee->allowanceItems->where('type', 'allowance')->values();
        $deductionsList = $employee->allowanceItems->where('type', 'deduction')->values();
        $totalConfiguredAllowances = (float) $allowancesList->sum('amount');
        $totalConfiguredDeductions = (float) $deductionsList->sum('amount');
        $autoAllowanceNotes = $allowancesList->map(fn($item) => $item->title . ' (Rp ' . number_format($item->amount, 0, ',', '.') . ')')->join(', ');
        $autoDeductionNotes = $deductionsList->map(fn($item) => $item->title . ' (Rp ' . number_format($item->amount, 0, ',', '.') . ')')->join(', ');

        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$periodStart, $periodEnd])
            ->get();

        $daysPresent = $attendances->whereIn('status', ['hadir', 'terlambat'])->count();
        $lateDays = $attendances->where('status', 'terlambat')->count();
        $ontimeDays = $attendances->where('status', 'hadir')->count();

        $isEligibleBonus = ($daysPresent >= $expectedWorkDays && $lateDays <= $maxLateBonus);
        $calculatedBonus = $isEligibleBonus ? $bonusNominal : 0;
        $calculatedBasicSalary = $daysPresent * $dailyRate;

        // Hitung Lembur yang Disetujui (Ambil tarif lembur per jam dari setting karyawan jika ada, fallback ke setting kantor)
        $hourlyOvertimeRate = ($salarySetting && $salarySetting->overtime_rate_per_hour > 0)
            ? (float) $salarySetting->overtime_rate_per_hour
            : (float) ($setting->upah_lembur_per_jam ?? 20000);
        $overtimeHours = (float) (Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$periodStart, $periodEnd])
            ->sum('overtime_hours') ?? 0);
        $overtimePay = $overtimeHours * $hourlyOvertimeRate;

        $overtimeAttendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$periodStart, $periodEnd])
            ->where('overtime_hours', '>', 0)
            ->orderBy('date', 'asc')
            ->get(['date', 'clock_in_time', 'clock_out_time', 'overtime_hours']);

        $overtimeBreakdown = $overtimeAttendances->map(function ($att) use ($hourlyOvertimeRate) {
            return [
                'date' => $att->date,
                'formatted_date' => Carbon::parse($att->date)->locale('id')->isoFormat('D MMM Y'),
                'clock_in' => $att->clock_in_time ? substr($att->clock_in_time, 0, 5) : '-',
                'clock_out' => $att->clock_out_time ? substr($att->clock_out_time, 0, 5) : '-',
                'hours' => (float) $att->overtime_hours,
                'subtotal' => ((float) $att->overtime_hours) * $hourlyOvertimeRate,
            ];
        });

        return response()->json([
            'mode' => 'single',
            'employee_name' => $employee->full_name,
            'expected_work_days' => $expectedWorkDays,
            'days_present' => $daysPresent,
            'late_days' => $lateDays,
            'ontime_days' => $ontimeDays,
            'base_salary' => (float) ($employee->base_salary ?: 5000000),
            'daily_rate' => $dailyRate,
            'calculated_basic_salary' => $calculatedBasicSalary,
            'bonus' => $calculatedBonus,
            'eligible_bonus' => $isEligibleBonus,
            'overtime_hours' => $overtimeHours,
            'overtime_pay' => $overtimePay,
            'hourly_overtime_rate' => $hourlyOvertimeRate,
            'overtime_breakdown' => $overtimeBreakdown,
            'bonus_notes' => $isEligibleBonus
                ? "Bonus Kehadiran Penuh ({$daysPresent}/{$expectedWorkDays} Hari, {$lateDays} Terlambat)"
                : "Belum memenuhi syarat bonus kehadiran ({$daysPresent}/{$expectedWorkDays} Hari, {$lateDays} Terlambat)",
            'salary_type' => $configuredSalaryType,
            'configured_basic_salary' => $configuredBasicSalary,
            'configured_daily_rate' => $configuredDailyRate,
            'configured_allowances' => $totalConfiguredAllowances,
            'configured_deductions' => $totalConfiguredDeductions,
            'allowance_notes' => $autoAllowanceNotes ?: null,
            'deduction_notes' => $autoDeductionNotes ?: null,
            'allowances_list' => $allowancesList,
            'deductions_list' => $deductionsList,
        ]);
    }

    /**
     * Proses Generate Payroll Karyawan untuk Periode Tertentu
     */
    public function generateMonthlyPayroll(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required', // ID pegawai atau 'all'
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'salary_type' => 'nullable|string|in:harian,bulanan',
            'daily_rate' => 'nullable|numeric|min:0',
            'basic_salary' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'bonus_notes' => 'nullable|string|max:255',
            'overtime_pay' => 'nullable|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'allowance_notes' => 'nullable|string|max:255',
            'deductions' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|in:draft,processed,paid',
            'auto_bonus' => 'nullable|boolean',
        ]);

        $periodStart = $validated['period_start'];
        $periodEnd = $validated['period_end'];
        $status = $validated['status'] ?? 'paid';
        $salaryType = $validated['salary_type'] ?? 'harian';

        $setting = Setting::first();
        $defaultDailyRate = (float) ($setting->gaji_harian_default ?? 150000);
        $bonusNominal = (float) ($setting->bonus_kehadiran_penuh ?? 300000);
        $maxLateBonus = (int) ($setting->max_terlambat_bonus ?? 0);
        $hourlyOvertimeRate = (float) ($setting->upah_lembur_per_jam ?? 20000);

        $startDate = Carbon::parse($periodStart);
        $endDate = Carbon::parse($periodEnd);
        $expectedWorkDays = $startDate->diffInDaysFiltered(function (Carbon $date) {
            return ! $date->isWeekend();
        }, $endDate) ?: 22;

        if ($validated['employee_id'] === 'all') {
            $employees = Employee::with(['salarySetting', 'allowanceItems'])->where('status', '!=', 'Nonaktif')->get();
            if ($employees->isEmpty()) {
                $employees = Employee::with(['salarySetting', 'allowanceItems'])->all();
            }

            $count = 0;
            $bonusGivenCount = 0;

            foreach ($employees as $emp) {
                $attendances = Attendance::where('employee_id', $emp->id)
                    ->whereBetween('date', [$periodStart, $periodEnd])
                    ->get();
                $daysPresent = $attendances->whereIn('status', ['hadir', 'terlambat'])->count();
                $lateDays = $attendances->where('status', 'terlambat')->count();

                $empSalarySetting = $emp->salarySetting;
                $empSalaryType = $empSalarySetting ? $empSalarySetting->salary_type : $salaryType;

                if ($empSalaryType === 'harian') {
                    $dailyRate = ($empSalarySetting && $empSalarySetting->daily_rate > 0)
                        ? (float) $empSalarySetting->daily_rate
                        : ($request->filled('daily_rate') && $request->daily_rate > 0 ? (float) $request->daily_rate : $defaultDailyRate);
                    $baseSalary = $daysPresent * $dailyRate;
                } else {
                    $dailyRate = 0;
                    $baseSalary = ($empSalarySetting && $empSalarySetting->basic_salary > 0)
                        ? (float) $empSalarySetting->basic_salary
                        : ($request->filled('basic_salary') && $request->basic_salary > 0 ? (float) $request->basic_salary : ($emp->base_salary ?: 5000000));
                }

                // Otomasi Bonus Kehadiran
                $bonus = 0;
                $bonusNotes = null;
                if ($request->has('bonus') && $request->bonus !== null && $request->bonus > 0 && ! $request->boolean('auto_bonus')) {
                    $bonus = (float) $request->bonus;
                    $bonusNotes = $request->filled('bonus_notes') ? $request->bonus_notes : 'Bonus / Insentif Tambahan';
                } elseif ($daysPresent >= $expectedWorkDays && $lateDays <= $maxLateBonus) {
                    $bonus = $bonusNominal;
                    $bonusNotes = $request->filled('bonus_notes')
                        ? $request->bonus_notes
                        : "Bonus Kehadiran Penuh ({$daysPresent}/{$expectedWorkDays} Hari, {$lateDays} Terlambat)";
                    $bonusGivenCount++;
                }

                // Hitung Upah Lembur Otomatis (Gunakan tarif per jam dari setting karyawan jika ada)
                $empHourlyOvertimeRate = ($empSalarySetting && $empSalarySetting->overtime_rate_per_hour > 0)
                    ? (float) $empSalarySetting->overtime_rate_per_hour
                    : $hourlyOvertimeRate;
                $overtimeHours = (float) ($attendances->sum('overtime_hours') ?? 0);
                $overtimePay = $overtimeHours * $empHourlyOvertimeRate;

                // Tunjangan & Potongan dari Menu Pengaturan Tunjangan Karyawan
                $empAllowances = $emp->allowanceItems->where('type', 'allowance');
                $empDeductions = $emp->allowanceItems->where('type', 'deduction');

                if ($empAllowances->isNotEmpty()) {
                    $allowances = (float) $empAllowances->sum('amount');
                    $allowanceNotes = $empAllowances->map(fn($item) => $item->title . ' (Rp ' . number_format($item->amount, 0, ',', '.') . ')')->join(', ');
                } else {
                    $allowances = $request->filled('allowances') ? (float) $request->allowances : 0;
                    $allowanceNotes = $request->filled('allowance_notes') ? $request->allowance_notes : null;
                }

                if ($empDeductions->isNotEmpty()) {
                    $deductions = (float) $empDeductions->sum('amount');
                } else {
                    $deductions = $request->filled('deductions') ? (float) $request->deductions : 0;
                }

                $netSalary = max(0, $baseSalary + $allowances + $bonus + $overtimePay - $deductions);

                Payroll::updateOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'period_start' => $periodStart,
                        'period_end' => $periodEnd,
                    ],
                    [
                        'salary_type' => $salaryType,
                        'daily_rate' => $dailyRate,
                        'total_days_worked' => $daysPresent,
                        'late_days' => $lateDays,
                        'basic_salary' => $baseSalary,
                        'bonus' => $bonus,
                        'bonus_notes' => $bonusNotes,
                        'overtime_hours' => $overtimeHours,
                        'overtime_pay' => $overtimePay,
                        'allowances' => $allowances,
                        'allowance_notes' => $allowanceNotes,
                        'deductions' => $deductions,
                        'net_salary' => $netSalary,
                        'status' => $status,
                    ]
                );
                $count++;
            }

            $bonusMsg = $bonusGivenCount > 0 ? " ({$bonusGivenCount} karyawan memenuhi syarat bonus kehadiran penuh)" : '';

            return redirect()->route('hrd.payroll')->with('success', "Proses payroll berhasil diterbitkan untuk seluruh ({$count}) karyawan{$bonusMsg}.");
        }

        $employee = Employee::with(['salarySetting', 'allowanceItems'])->findOrFail($validated['employee_id']);
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$periodStart, $periodEnd])
            ->get();
        $daysPresent = $attendances->whereIn('status', ['hadir', 'terlambat'])->count();
        $lateDays = $attendances->where('status', 'terlambat')->count();

        $empSalarySetting = $employee->salarySetting;
        $empSalaryType = $empSalarySetting ? $empSalarySetting->salary_type : $salaryType;

        if ($empSalaryType === 'harian') {
            $dailyRate = ($empSalarySetting && $empSalarySetting->daily_rate > 0)
                ? (float) $empSalarySetting->daily_rate
                : ($request->filled('daily_rate') && $request->daily_rate > 0 ? (float) $request->daily_rate : $defaultDailyRate);
            $baseSalary = $daysPresent * $dailyRate;
        } else {
            $dailyRate = 0;
            $baseSalary = ($empSalarySetting && $empSalarySetting->basic_salary > 0)
                ? (float) $empSalarySetting->basic_salary
                : ($request->filled('basic_salary') ? (float) $request->basic_salary : ($employee->base_salary ?: 5000000));
        }

        // Cek Bonus Otomatis
        $bonus = 0;
        $bonusNotes = null;
        if ($request->has('bonus') && $request->bonus !== null && $request->bonus > 0 && ! $request->boolean('auto_bonus')) {
            $bonus = (float) $request->bonus;
            $bonusNotes = $request->filled('bonus_notes') ? $request->bonus_notes : 'Bonus / Insentif Tambahan';
        } elseif ($daysPresent >= $expectedWorkDays && $lateDays <= $maxLateBonus) {
            $bonus = $bonusNominal;
            $bonusNotes = $request->filled('bonus_notes')
                ? $request->bonus_notes
                : "Bonus Kehadiran Penuh ({$daysPresent}/{$expectedWorkDays} Hari, {$lateDays} Terlambat)";
        }

        // Hitung Upah Lembur Otomatis
        $empHourlyOvertimeRate = ($empSalarySetting && $empSalarySetting->overtime_rate_per_hour > 0)
            ? (float) $empSalarySetting->overtime_rate_per_hour
            : $hourlyOvertimeRate;
        $overtimeHours = (float) ($attendances->sum('overtime_hours') ?? 0);
        $overtimePay = $request->filled('overtime_pay')
            ? (float) $request->overtime_pay
            : ($overtimeHours * $empHourlyOvertimeRate);

        // Tunjangan & Potongan dari Pengaturan Gaji Karyawan
        $empAllowances = $employee->allowanceItems->where('type', 'allowance');
        $empDeductions = $employee->allowanceItems->where('type', 'deduction');

        if ($empAllowances->isNotEmpty()) {
            $allowances = (float) $empAllowances->sum('amount');
            $allowanceNotes = $empAllowances->map(fn ($item) => $item->title . ' (Rp ' . number_format($item->amount, 0, ',', '.') . ')')->join(', ');
        } else {
            $allowances = (float) $request->input('allowances', 0);
            $allowanceNotes = $request->filled('allowance_notes') ? $request->allowance_notes : null;
        }

        if ($empDeductions->isNotEmpty()) {
            $deductions = (float) $empDeductions->sum('amount');
        } else {
            $deductions = (float) $request->input('deductions', 0);
        }

        $netSalary = max(0, $baseSalary + $allowances + $bonus + $overtimePay - $deductions);

        Payroll::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
            ],
            [
                'salary_type' => $salaryType,
                'daily_rate' => $dailyRate,
                'total_days_worked' => $daysPresent,
                'late_days' => $lateDays,
                'basic_salary' => $baseSalary,
                'bonus' => $bonus,
                'bonus_notes' => $bonusNotes,
                'overtime_hours' => $overtimeHours,
                'overtime_pay' => $overtimePay,
                'allowances' => $allowances,
                'allowance_notes' => $allowanceNotes,
                'deductions' => $deductions,
                'net_salary' => $netSalary,
                'status' => $status,
            ]
        );

        $extraMsg = [];
        if ($bonus > 0) {
            $extraMsg[] = 'Bonus Hadir: Rp '.number_format($bonus, 0, ',', '.');
        }
        if ($overtimePay > 0) {
            $extraMsg[] = "Upah Lembur ({$overtimeHours} Jam): Rp ".number_format($overtimePay, 0, ',', '.');
        }
        $bonusMsg = ! empty($extraMsg) ? ' Dilengkapi '.implode(' & ', $extraMsg).'.' : '';

        return redirect()->route('hrd.payroll')->with('success', "Proses payroll untuk {$employee->full_name} berhasil dibuat.{$bonusMsg}");
    }

    /**
     * Hapus Data Payroll Karyawan
     */
    public function destroy(int $id)
    {
        $payroll = Payroll::with('employee')->findOrFail($id);
        $empName = $payroll->employee->full_name ?? 'Karyawan';
        $payroll->delete();

        return redirect()->route('hrd.payroll')->with('success', "Data payroll untuk {$empName} berhasil dihapus.");
    }

    /**
     * Update Status Payroll (misal dari processed/draft menjadi paid)
     */
    public function updateStatus(Request $request, int $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:paid,processed,draft',
        ]);

        $payroll = Payroll::with('employee')->findOrFail($id);
        $payroll->status = $validated['status'];
        $payroll->save();

        $empName = $payroll->employee->full_name ?? 'Karyawan';
        $statusLabel = strtoupper($validated['status']);

        return redirect()->route('hrd.payroll')->with('success', "Status payroll untuk {$empName} berhasil diubah menjadi {$statusLabel}.");
    }
}
