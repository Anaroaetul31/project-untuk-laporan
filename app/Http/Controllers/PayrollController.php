<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayrollController extends Controller
{
    /**
     * Tampilan Slip Gaji Karyawan (Pengguna yang login)
     */
    public function index()
    {
        $employee = Employee::where('email', Auth::user()->email)->first();

        $currentPayroll = null;
        $payrollHistory = collect();

        if ($employee) {
            $currentPayroll = Payroll::where('employee_id', $employee->id)
                ->orderBy('period_end', 'desc')
                ->first();

            $payrollHistory = Payroll::where('employee_id', $employee->id)
                ->orderBy('period_end', 'desc')
                ->get();
        }

        return view('penggajian.index', compact('employee', 'currentPayroll', 'payrollHistory'));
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

        $payrolls = $query->orderBy('period_end', 'desc')->get();
        $employees = Employee::where('status', 'aktif')->orderBy('full_name')->get();

        return view('hrd.payroll', compact('payrolls', 'employees'));
    }

    /**
     * Proses Generate Payroll Karyawan untuk Periode Bulan Ini
     */
    public function generateMonthlyPayroll(Request $request)
    {
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        $employees = Employee::where('status', 'aktif')->get();
        $count = 0;

        foreach ($employees as $emp) {
            // Cek apakah sudah digenerate bulan ini
            $exists = Payroll::where('employee_id', $emp->id)
                ->where('period_start', $startOfMonth)
                ->where('period_end', $endOfMonth)
                ->first();

            $baseSalary = $emp->base_salary ?: 5000000;
            $allowances = 1000000; // Tunjangan standar
            $deductions = 250000;  // Potongan standar (BPJS dll)
            $netSalary = max(0, $baseSalary + $allowances - $deductions);

            if (! $exists) {
                Payroll::create([
                    'employee_id' => $emp->id,
                    'period_start' => $startOfMonth,
                    'period_end' => $endOfMonth,
                    'basic_salary' => $baseSalary,
                    'allowances' => $allowances,
                    'deductions' => $deductions,
                    'net_salary' => $netSalary,
                    'status' => 'paid',
                ]);
                $count++;
            }
        }

        return redirect()->route('hrd.payroll')->with('success', "Proses payroll berhasil dibuat untuk {$count} karyawan.");
    }
}
