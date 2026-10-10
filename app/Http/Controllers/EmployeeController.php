<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('created_at', 'desc')->get();

        return view('pegawai.index', compact('employees'));
    }

    public function create()
    {
        return view('pegawai.create');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('pegawai.edit', compact('employee'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateEmployee($request);

        $year = date('Y');
        $last = Employee::where('employee_code', 'like', "AD-{$year}-%")->max('employee_code');
        $next = $last ? ((int) substr($last, -4)) + 1 : 1;
        $employeeCode = "AD-{$year}-".str_pad((string) $next, 4, '0', STR_PAD_LEFT);

        $password = $request->input('password', 'password123');

        Employee::create($validated + [
            'employee_code' => $employeeCode,
            'password' => Hash::make($password),
            'role' => 'pegawai',
        ]);

        return redirect('/pegawai')->with('success', 'Pegawai berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        
        $dataToUpdate = $this->validateEmployee($request, $employee->id);
        
        if ($request->filled('password')) {
            $dataToUpdate['password'] = Hash::make($request->password);
        }

        $employee->update($dataToUpdate);

        return redirect('/pegawai')->with('success', 'Data pegawai berhasil diperbarui');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect('/pegawai')->with('success', 'Pegawai berhasil dihapus');
    }

    private function validateEmployee(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:pegawai,email'.($ignoreId ? ",{$ignoreId}" : ''),
            'phone_number' => 'nullable|string|max:20',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'status' => 'required|string',
            'office_id' => 'required|integer',
            'join_date' => 'nullable|date',
            'annual_leave_quota' => 'nullable|integer|min:0|max:60',
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh pegawai lain.',
            'position.required' => 'Jabatan wajib diisi.',
            'department.required' => 'Divisi wajib dipilih.',
        ]);

        $validated['annual_leave_quota'] = $validated['annual_leave_quota'] ?? 12;

        return $validated;
    }
}
