<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::query();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query->orderBy('created_at', 'desc')->get();

        return view('pegawai.index', compact('employees'));
    }

    public function create()
    {
        $jabatans = \App\Models\Jabatan::where('status', 'aktif')->orderBy('nama_jabatan')->get();
        return view('pegawai.create', compact('jabatans'));
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $jabatans = \App\Models\Jabatan::where('status', 'aktif')->orderBy('nama_jabatan')->get();
        return view('pegawai.edit', compact('employee', 'jabatans'));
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

        // Otomatis buat akun di tabel pengguna
        \App\Models\User::updateOrCreate(
            ['email' => $validated['email']],
            [
                'nama' => $validated['full_name'],
                'kata_sandi' => Hash::make('password123'),
            ]
        );

        return redirect('/pegawai')->with('success', 'Pegawai berhasil ditambahkan dan Akun Pengguna dibuat (Sandi: password123)');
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
        
        // Hapus juga akun penggunanya
        \App\Models\User::where('email', $employee->email)->delete();
        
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
