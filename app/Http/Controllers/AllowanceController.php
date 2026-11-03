<?php

namespace App\Http\Controllers;

use App\Models\AllowanceComponent;
use App\Models\Employee;
use App\Models\EmployeeAllowanceItem;
use App\Models\EmployeeSalarySetting;
use Illuminate\Http\Request;

class AllowanceController extends Controller
{
    /**
     * Halaman Utama Menu Tunjangan & Potongan
     */
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $department = trim($request->input('department', ''));

        $query = Employee::query()->where('status', '!=', 'Nonaktif');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if (! empty($department)) {
            $query->where('department', $department);
        }

        $employees = $query->with(['salarySetting', 'allowanceItems', 'payrolls' => function ($q) {
                $q->orderBy('period_end', 'desc');
            }])
            ->orderBy('full_name', 'asc')
            ->paginate(12)
            ->withQueryString();

        $departments = Employee::distinct()->whereNotNull('department')->pluck('department');
        $components = AllowanceComponent::where('is_active', true)->orderBy('name', 'asc')->get();

        $totalEmployees = Employee::where('status', '!=', 'Nonaktif')->count();
        $totalConfigured = EmployeeSalarySetting::count();
        $totalAllowancesCount = EmployeeAllowanceItem::where('type', 'allowance')->count();
        $totalDeductionsCount = EmployeeAllowanceItem::where('type', 'deduction')->count();

        return view('hrd.tunjangan.index', compact(
            'employees',
            'departments',
            'components',
            'search',
            'department',
            'totalEmployees',
            'totalConfigured',
            'totalAllowancesCount',
            'totalDeductionsCount'
        ));
    }

    /**
     * Halaman Khusus Form Atur Gaji Karyawan (Pisah Halaman)
     */
    public function editEmployeeSalary($employeeId)
    {
        $employee = Employee::with(['salarySetting', 'allowanceItems'])->findOrFail($employeeId);
        $components = AllowanceComponent::where('is_active', true)->orderBy('name', 'asc')->get();
        $salarySetting = $employee->salarySetting;

        $allowances = $employee->allowanceItems->where('type', 'allowance')->values();
        $deductions = $employee->allowanceItems->where('type', 'deduction')->values();

        return view('hrd.tunjangan.edit', compact(
            'employee',
            'components',
            'salarySetting',
            'allowances',
            'deductions'
        ));
    }

    /**
     * Simpan / Update Pengaturan Gaji Pokok, Tunjangan & Potongan Per Karyawan
     */
    public function updateEmployeeSalary(Request $request, $employeeId)
    {
        $employee = Employee::findOrFail($employeeId);

        // Sanitize string number inputs with dots / currency format
        if ($request->has('basic_salary')) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $request->basic_salary);
            $request->merge(['basic_salary' => $cleaned !== '' ? (float) $cleaned : 0]);
        }
        if ($request->has('daily_rate')) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $request->daily_rate);
            $request->merge(['daily_rate' => $cleaned !== '' ? (float) $cleaned : 0]);
        }
        if ($request->has('overtime_rate_per_hour')) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $request->overtime_rate_per_hour);
            $request->merge(['overtime_rate_per_hour' => $cleaned !== '' ? (float) $cleaned : 0]);
        }
        if ($request->has('items') && is_array($request->items)) {
            $items = $request->items;
            foreach ($items as $k => $v) {
                if (isset($v['amount'])) {
                    $cleaned = preg_replace('/[^0-9]/', '', (string) $v['amount']);
                    $items[$k]['amount'] = $cleaned !== '' ? (float) $cleaned : 0;
                }
            }
            $request->merge(['items' => $items]);
        }

        $validated = $request->validate([
            'salary_type' => 'required|in:bulanan,harian',
            'basic_salary' => 'nullable|numeric|min:0',
            'daily_rate' => 'nullable|numeric|min:0',
            'overtime_rate_per_hour' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'items' => 'nullable|array',
            'items.*.title' => 'required|string|max:150',
            'items.*.type' => 'required|in:allowance,deduction',
            'items.*.amount' => 'required|numeric|min:0',
            'items.*.component_id' => 'nullable|exists:allowance_components,id',
        ]);

        // Simpan / update ke employee_salary_settings
        EmployeeSalarySetting::updateOrCreate(
            ['employee_id' => $employee->id],
            [
                'salary_type' => $validated['salary_type'],
                'basic_salary' => $validated['basic_salary'] ?? 0,
                'daily_rate' => $validated['daily_rate'] ?? 0,
                'overtime_rate_per_hour' => $validated['overtime_rate_per_hour'] ?? 20000,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        // Jika diset basic_salary, update juga base_salary di tabel pegawai agar konsisten
        if ($validated['salary_type'] === 'bulanan' && isset($validated['basic_salary'])) {
            $employee->update(['base_salary' => $validated['basic_salary']]);
        }

        // Hapus items lama dan ganti dengan items baru
        EmployeeAllowanceItem::where('employee_id', $employee->id)->delete();

        if (! empty($validated['items'])) {
            foreach ($validated['items'] as $item) {
                if (($item['amount'] ?? 0) > 0) {
                    EmployeeAllowanceItem::create([
                        'employee_id' => $employee->id,
                        'component_id' => $item['component_id'] ?? null,
                        'title' => trim($item['title']),
                        'type' => $item['type'],
                        'amount' => (float) $item['amount'],
                    ]);
                }
            }
        }

        return redirect()->route('hrd.tunjangan.index')->with('success', "Pengaturan gaji, tunjangan & potongan untuk {$employee->full_name} berhasil disimpan.");
    }

    /**
     * API Get Data Gaji, Tunjangan & Potongan Karyawan untuk AJAX modal / payroll auto-fill
     */
    public function getEmployeeSalaryData($employeeId)
    {
        $employee = Employee::with(['salarySetting', 'allowanceItems'])->findOrFail($employeeId);

        $salarySetting = $employee->salarySetting;
        $allowances = $employee->allowanceItems->where('type', 'allowance')->values();
        $deductions = $employee->allowanceItems->where('type', 'deduction')->values();

        $totalAllowance = (float) $allowances->sum('amount');
        $totalDeduction = (float) $deductions->sum('amount');

        $allowanceTitles = $allowances->map(fn ($item) => $item->title . ' (Rp ' . number_format($item->amount, 0, ',', '.') . ')')->join(', ');
        $deductionTitles = $deductions->map(fn ($item) => $item->title . ' (Rp ' . number_format($item->amount, 0, ',', '.') . ')')->join(', ');

        return response()->json([
            'success' => true,
            'employee' => [
                'id' => $employee->id,
                'full_name' => $employee->full_name,
                'employee_code' => $employee->employee_code,
                'position' => $employee->position,
                'department' => $employee->department,
                'base_salary' => (float) ($salarySetting ? $salarySetting->basic_salary : ($employee->base_salary ?: 5000000)),
                'daily_rate' => (float) ($salarySetting ? $salarySetting->daily_rate : 150000),
                'overtime_rate_per_hour' => (float) ($salarySetting && $salarySetting->overtime_rate_per_hour !== null ? $salarySetting->overtime_rate_per_hour : 20000),
                'salary_type' => $salarySetting ? $salarySetting->salary_type : 'bulanan',
                'notes' => $salarySetting ? $salarySetting->notes : null,
            ],
            'allowances' => $allowances,
            'deductions' => $deductions,
            'total_allowances' => $totalAllowance,
            'total_deductions' => $totalDeduction,
            'allowance_notes' => $allowanceTitles ?: null,
            'deduction_notes' => $deductionTitles ?: null,
        ]);
    }

    /**
     * Simpan Master Komponen Tunjangan / Potongan Baru
     */
    public function storeComponent(Request $request)
    {
        if ($request->has('default_amount')) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $request->default_amount);
            $request->merge(['default_amount' => $cleaned !== '' ? (float) $cleaned : 0]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'type' => 'required|in:allowance,deduction',
            'default_amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        AllowanceComponent::create($validated);

        return redirect()->back()->with('success', 'Komponen master ' . ($validated['type'] === 'allowance' ? 'tunjangan' : 'potongan') . ' berhasil ditambahkan.');
    }

    /**
     * Hapus Master Komponen
     */
    public function destroyComponent($id)
    {
        $component = AllowanceComponent::findOrFail($id);
        $component->delete();

        return redirect()->back()->with('success', 'Master komponen berhasil dihapus.');
    }
}
