<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Employee;
use App\Models\Jabatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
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

        $totalEmployees = Employee::count();
        $totalWfo = Employee::where('office_id', '!=', 3)->count();
        $totalWfh = Employee::where('office_id', 3)->count();
        $totalCuti = Employee::where('status', 'Cuti')->count();

        $employees = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->query());
        $divisis = Divisi::where('status', 'aktif')->orderBy('nama_divisi')->get();
        $jabatans = Jabatan::where('status', 'aktif')->orderBy('nama_jabatan')->get();
        $departments = Employee::whereNotNull('department')->where('department', '!=', '')->distinct()->pluck('department');

        return view('pegawai.index', compact('employees', 'divisis', 'jabatans', 'totalEmployees', 'totalWfo', 'totalWfh', 'totalCuti', 'departments'));
    }

    public function create()
    {
        $jabatans = Jabatan::where('status', 'aktif')->orderBy('nama_jabatan')->get();
        $divisis = Divisi::where('status', 'aktif')->orderBy('nama_divisi')->get();

        return view('pegawai.create', compact('jabatans', 'divisis'));
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $jabatans = Jabatan::where('status', 'aktif')->orderBy('nama_jabatan')->get();
        $divisis = Divisi::where('status', 'aktif')->orderBy('nama_divisi')->get();

        return view('pegawai.edit', compact('employee', 'jabatans', 'divisis'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateEmployee($request);

        $year = date('Y');
        $last = Employee::where('employee_code', 'like', "AD-{$year}-%")->max('employee_code');
        $next = $last ? ((int) substr($last, -4)) + 1 : 1;
        $employeeCode = "AD-{$year}-".str_pad((string) $next, 4, '0', STR_PAD_LEFT);

        $password = $request->input('password', 'password123');

        $photoPath = $this->handlePhotoUpload($request);
        if ($photoPath) {
            $validated['photo'] = $photoPath;
        }

        Employee::create($validated + [
            'employee_code' => $employeeCode,
            'password' => Hash::make($password),
            'role' => 'pegawai',
        ]);

        // Otomatis buat akun di tabel pengguna
        User::updateOrCreate(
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

        $photoPath = $this->handlePhotoUpload($request, $employee->photo);
        if ($photoPath) {
            $dataToUpdate['photo'] = $photoPath;
        }

        $employee->update($dataToUpdate);

        return redirect('/pegawai')->with('success', 'Data pegawai berhasil diperbarui');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
            Storage::disk('public')->delete($employee->photo);
        }

        // Hapus juga akun penggunanya
        User::where('email', $employee->email)->delete();

        $employee->delete();

        return redirect('/pegawai')->with('success', 'Pegawai berhasil dihapus');
    }

    private function handlePhotoUpload(Request $request, ?string $currentPhoto = null): ?string
    {
        if ($request->filled('cropped_photo')) {
            $base64 = $request->input('cropped_photo');
            if (preg_match('/^data:image\/(\w+);base64,/', $base64, $type)) {
                $data = substr($base64, strpos($base64, ',') + 1);
                $decoded = base64_decode($data);
                if ($decoded !== false) {
                    if ($currentPhoto && Storage::disk('public')->exists($currentPhoto)) {
                        Storage::disk('public')->delete($currentPhoto);
                    }
                    $ext = strtolower($type[1] ?? 'png');
                    if ($ext === 'jpeg') {
                        $ext = 'jpg';
                    }
                    $filename = 'photos/'.Str::random(30).'.'.$ext;
                    Storage::disk('public')->put($filename, $decoded);

                    return $filename;
                }
            }
        }

        if ($request->hasFile('photo')) {
            if ($currentPhoto && Storage::disk('public')->exists($currentPhoto)) {
                Storage::disk('public')->delete($currentPhoto);
            }

            return $request->file('photo')->store('photos', 'public');
        }

        return null;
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
            'office_id' => 'nullable|integer',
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

        $validated['office_id'] = $request->input('office_id', 1);
        $validated['annual_leave_quota'] = $validated['annual_leave_quota'] ?? 12;

        return $validated;
    }
}
