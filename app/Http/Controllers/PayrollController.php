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

        return view('penggajian.index', compact(
            'employee',
            'currentPayroll',
            'payrollHistory',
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
        $employee = Employee::where('email', Auth::user()->email)->first();
        if (! $employee) {
            abort(404, 'Data karyawan tidak ditemukan.');
        }

        $payroll = null;
        if ($id) {
            $payroll = Payroll::where('employee_id', $employee->id)->find($id);
        }

        if (! $payroll) {
            $monthParam = $request->query('month');
            if ($monthParam) {
                try {
                    $selectedDate = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
                    $startOfMonth = $selectedDate->copy()->startOfMonth()->toDateString();
                    $endOfMonth = $selectedDate->copy()->endOfMonth()->toDateString();

                    $payroll = Payroll::where('employee_id', $employee->id)
                        ->where(function ($q) use ($startOfMonth, $endOfMonth) {
                            $q->whereBetween('period_end', [$startOfMonth, $endOfMonth])
                              ->orWhereBetween('period_start', [$startOfMonth, $endOfMonth]);
                        })
                        ->orderBy('period_end', 'desc')
                        ->first();
                } catch (\Exception $e) {
                    // ignore
                }
            }
        }

        if (! $payroll) {
            $payroll = Payroll::where('employee_id', $employee->id)
                ->orderBy('period_end', 'desc')
                ->first();
        }

        // Jika sama sekali belum ada record payroll di database, buat objek sementara dari data pegawai agar dokumen tetap tampil rapi
        if (! $payroll) {
            $now = Carbon::now();
            $basicSalary = (float) ($employee->basic_salary ?? 5000000);
            $allowances = 500000;
            $deductions = 200000;
            $netSalary = $basicSalary + $allowances - $deductions;

            $payroll = (object) [
                'id' => 1,
                'employee_id' => $employee->id,
                'period_start' => $now->copy()->startOfMonth()->toDateString(),
                'period_end' => $now->copy()->endOfMonth()->toDateString(),
                'basic_salary' => $basicSalary,
                'allowances' => $allowances,
                'deductions' => $deductions,
                'net_salary' => $netSalary,
                'status' => 'draft',
                'created_at' => $now,
            ];
        }

        $setting = Setting::first();

        return view('penggajian.cetak', compact('employee', 'payroll', 'setting'));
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

        return view('hrd.payroll', compact('payrolls', 'employees', 'departments'));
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
            'basic_salary' => 'nullable|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|in:draft,processed,paid',
        ]);

        $periodStart = $validated['period_start'];
        $periodEnd = $validated['period_end'];
        $status = $validated['status'] ?? 'paid';

        if ($validated['employee_id'] === 'all') {
            $employees = Employee::where('status', '!=', 'Nonaktif')->get();
            if ($employees->isEmpty()) {
                $employees = Employee::all();
            }

            $count = 0;
            foreach ($employees as $emp) {
                $baseSalary = $request->filled('basic_salary') && $request->basic_salary > 0
                    ? $request->basic_salary
                    : ($emp->base_salary ?: 5000000);
                $allowances = $request->filled('allowances') ? $request->allowances : 1000000;
                $deductions = $request->filled('deductions') ? $request->deductions : 250000;
                $netSalary = max(0, $baseSalary + $allowances - $deductions);

                Payroll::updateOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'period_start' => $periodStart,
                        'period_end' => $periodEnd,
                    ],
                    [
                        'basic_salary' => $baseSalary,
                        'allowances' => $allowances,
                        'deductions' => $deductions,
                        'net_salary' => $netSalary,
                        'status' => $status,
                    ]
                );
                $count++;
            }

            return redirect()->route('hrd.payroll')->with('success', "Proses payroll berhasil diterbitkan untuk seluruh ({$count}) karyawan.");
        }

        $employee = Employee::findOrFail($validated['employee_id']);
        $baseSalary = $request->filled('basic_salary')
            ? $request->basic_salary
            : ($employee->base_salary ?: 5000000);
        $allowances = $request->input('allowances', 0);
        $deductions = $request->input('deductions', 0);
        $netSalary = max(0, $baseSalary + $allowances - $deductions);

        Payroll::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
            ],
            [
                'basic_salary' => $baseSalary,
                'allowances' => $allowances,
                'deductions' => $deductions,
                'net_salary' => $netSalary,
                'status' => $status,
            ]
        );

        return redirect()->route('hrd.payroll')->with('success', "Proses payroll untuk {$employee->full_name} berhasil dibuat.");
    }
}
