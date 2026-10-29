<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Employee;
use App\Models\Jabatan;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Spatie\Permission\Models\Role;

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
        $roles = Role::orderBy('id')->get();

        return view('pegawai.create', compact('jabatans', 'divisis', 'roles'));
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $jabatans = Jabatan::where('status', 'aktif')->orderBy('nama_jabatan')->get();
        $divisis = Divisi::where('status', 'aktif')->orderBy('nama_divisi')->get();
        $roles = Role::orderBy('id')->get();

        return view('pegawai.edit', compact('employee', 'jabatans', 'divisis', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateEmployee($request);

        $year = date('Y');
        $last = Employee::where('employee_code', 'like', "AD-{$year}-%")->max('employee_code');
        $next = $last ? ((int) substr($last, -4)) + 1 : 1;
        $employeeCode = "AD-{$year}-".str_pad((string) $next, 4, '0', STR_PAD_LEFT);

        $rawPassword = $validated['password'];
        $hashedPassword = Hash::make($rawPassword);

        $photoPath = $this->handlePhotoUpload($request);
        if ($photoPath) {
            $validated['photo'] = $photoPath;
        }

        $validated['employee_code'] = $employeeCode;
        $validated['password'] = $hashedPassword;
        $chosenRole = $request->input('role', 'pegawai');
        $validated['role'] = $chosenRole;

        Employee::create($validated);

        // Otomatis buat akun di tabel pengguna dengan kata sandi yang diinput admin
        $user = User::updateOrCreate(
            ['email' => $validated['email']],
            [
                'nama' => $validated['full_name'],
                'kata_sandi' => $hashedPassword,
            ]
        );

        // Sinkronisasi Spatie Role ke Akun Pengguna
        if ($user && Role::where('name', $chosenRole)->exists()) {
            $user->syncRoles([$chosenRole]);
        }

        return redirect('/pegawai')->with('success', "Pegawai {$validated['full_name']} berhasil ditambahkan dan Akun Pengguna siap digunakan.");
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $oldEmail = $employee->email;

        $dataToUpdate = $this->validateEmployee($request, $employee->id);

        if ($request->filled('password')) {
            $hashedPassword = Hash::make($request->password);
            $dataToUpdate['password'] = $hashedPassword;

            // Sinkronisasi kata sandi ke tabel pengguna
            User::where('email', $oldEmail)->update([
                'kata_sandi' => $hashedPassword,
            ]);
        } else {
            unset($dataToUpdate['password']);
        }

        $newRole = null;
        if ($request->filled('role')) {
            $newRole = $request->input('role');
            if (in_array($employee->role, ['manager', 'admin']) && ! in_array($newRole, ['manager', 'admin'])) {
                $otherManagerCount = Employee::whereIn('role', ['manager', 'admin'])->where('id', '!=', $employee->id)->count();
                if ($otherManagerCount === 0) {
                    return back()->with('error', 'Tidak dapat mengubah peran satu-satunya Manager / Admin penanggung jawab sistem.');
                }
            }
            $dataToUpdate['role'] = $newRole;
        }

        $photoPath = $this->handlePhotoUpload($request, $employee->photo);
        if ($photoPath) {
            $dataToUpdate['photo'] = $photoPath;
        }

        $employee->update($dataToUpdate);

        // Jika email atau nama berubah, sinkronkan ke tabel pengguna
        $user = User::where('email', $oldEmail)->first();
        if ($user) {
            $user->update([
                'email' => $dataToUpdate['email'],
                'nama' => $dataToUpdate['full_name'],
            ]);

            // Sinkronkan role pengguna jika role diperbarui
            if ($newRole && Role::where('name', $newRole)->exists()) {
                $user->syncRoles([$newRole]);
            }
        }

        return redirect('/pegawai')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        // Proteksi: Tidak boleh menghapus akun diri sendiri yang sedang aktif login
        if ($employee->email === Auth::user()->email) {
            return redirect('/pegawai')->with('error', 'Anda tidak dapat menghapus profil pegawai Anda sendiri yang sedang aktif login.');
        }

        // Proteksi: Tidak boleh menghapus satu-satunya Manager / Admin di sistem
        if (in_array($employee->role, ['manager', 'admin'])) {
            $otherManagerCount = Employee::whereIn('role', ['manager', 'admin'])->where('id', '!=', $employee->id)->count();
            if ($otherManagerCount === 0) {
                return redirect('/pegawai')->with('error', 'Tidak dapat menghapus satu-satunya Manager / Admin penanggung jawab sistem.');
            }
        }

        if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
            Storage::disk('public')->delete($employee->photo);
        }

        if ($employee->face_photo && Storage::disk('public')->exists($employee->face_photo)) {
            Storage::disk('public')->delete($employee->face_photo);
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
        $existingEmployee = $ignoreId ? Employee::find($ignoreId) : null;
        $existingUser = $existingEmployee ? User::where('email', $existingEmployee->email)->first() : null;
        $userIgnoreId = $existingUser ? $existingUser->id : null;

        $rules = [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:pegawai,email'.($ignoreId ? ",{$ignoreId}" : '').'|unique:pengguna,email'.($userIgnoreId ? ",{$userIgnoreId}" : ''),
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'role' => 'nullable|string|exists:roles,name',
            'status' => 'required|string',
            'office_id' => 'nullable|integer',
            'join_date' => 'nullable|date',
            'annual_leave_quota' => 'nullable|integer|min:0|max:60',
        ];

        if (! $ignoreId) {
            $rules['password'] = 'required|string|min:6|confirmed';
        } elseif ($request->filled('password')) {
            $rules['password'] = 'nullable|string|min:6|confirmed';
        }

        $validated = $request->validate($rules, [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'position.required' => 'Jabatan wajib diisi.',
            'department.required' => 'Divisi wajib dipilih.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if (! empty($validated['phone_number'])) {
            $phone = preg_replace('/[^0-9]/', '', (string) $validated['phone_number']);
            if (str_starts_with($phone, '62')) {
                $phone = '0'.substr($phone, 2);
            } elseif (! str_starts_with($phone, '0')) {
                $phone = '0'.$phone;
            }
            $validated['phone_number'] = $phone;
        }

        $validated['office_id'] = $request->input('office_id', 1);
        $validated['annual_leave_quota'] = $validated['annual_leave_quota'] ?? 12;

        return $validated;
    }

    /**
     * Export data pegawai ke Excel (.xlsx) standar korporat rapi dan elegan
     */
    public function export()
    {
        $employees = Employee::orderBy('full_name', 'asc')->get();
        $totalEmployees = $employees->count();

        $jabatanGaji = Jabatan::pluck('gaji_pokok', 'nama_jabatan')->toArray();

        $setting = Setting::first();
        $namaPerusahaan = $setting->nama_kantor ?? 'PT Akses Digital Nusantara';

        $spreadsheet = new Spreadsheet;
        $spreadsheet->getDefaultStyle()->getFont()->setName('Segoe UI')->setSize(10);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pegawai');
        $sheet->setShowGridLines(true);

        // Page setup landscape A4
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);

        // 1. Judul Dokumen Standar Laporan Excel
        $sheet->setCellValue('A1', 'LAPORAN DATA PEGAWAI');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('14532D');
        $sheet->getRowDimension(1)->setRowHeight(22);

        $tanggalUnduh = Carbon::now()->locale('id')->translatedFormat('d F Y, H:i').' WIB';
        $sheet->setCellValue('A2', $namaPerusahaan.'  •  Tanggal Unduh: '.$tanggalUnduh);
        $sheet->getStyle('A2')->getFont()->setSize(9.5)->getColor()->setRGB('64748B');
        $sheet->getRowDimension(2)->setRowHeight(18);

        // Baris pemisah
        $sheet->getRowDimension(3)->setRowHeight(6);

        // 2. Header Tabel Standar (Warna Hijau Excel, Teks Putih Kontras & Jelas)
        $headers = [
            'A4' => 'No',
            'B4' => 'NIK / ID Pegawai',
            'C4' => 'Nama Lengkap',
            'D4' => 'Email',
            'E4' => 'No. Telepon',
            'F4' => 'Divisi',
            'G4' => 'Jabatan',
            'H4' => 'Gaji Pokok',
            'I4' => 'Status',
            'J4' => 'Tanggal Masuk',
            'K4' => 'Sisa Cuti',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $headerColor = '107C41'; // Standard Excel Green
        $sheet->getStyle('A4:K4')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 10,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => $headerColor],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '0E6B38'],
                ],
            ],
        ]);

        $sheet->getStyle('C4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('D4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('F4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('G4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('H4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getRowDimension(4)->setRowHeight(25);

        // Freeze baris header agar tetap terlihat saat scroll data banyak
        $sheet->freezePane('A5');

        // 3. Baris Data (Grid Border Jelas, Zebra Halus)
        $row = 5;
        $no = 1;

        $borderGrid = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1'],
                ],
            ],
        ];

        if ($totalEmployees === 0) {
            $sheet->mergeCells('A5:K5');
            $sheet->setCellValue('A5', 'Belum ada data pegawai yang terdaftar.');
            $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A5')->getFont()->setItalic(true)->setSize(10)->getColor()->setRGB('64748B');
            $sheet->getStyle('A5:K5')->applyFromArray($borderGrid);
            $sheet->getRowDimension(5)->setRowHeight(25);
            $row = 6;
        } else {
            foreach ($employees as $item) {
                $isZebra = ($no % 2 === 0);
                $gaji = (float) ($item->base_salary ?: ($jabatanGaji[$item->position] ?? 0));
                $tglMasuk = $item->join_date ? Carbon::parse($item->join_date)->locale('id')->translatedFormat('d M Y') : '-';
                $sisaCuti = ($item->annual_leave_quota ?? 0).' Hari';

                $sheet->setCellValue('A'.$row, $no);
                $sheet->setCellValue('B'.$row, $item->employee_code ?: '-');
                $sheet->setCellValue('C'.$row, $item->full_name);
                $sheet->setCellValue('D'.$row, $item->email);
                $sheet->setCellValue('E'.$row, $item->phone_number ? "'".$item->phone_number : '-');
                $sheet->setCellValue('F'.$row, $item->department ?: '-');
                $sheet->setCellValue('G'.$row, $item->position ?: '-');
                $sheet->setCellValue('H'.$row, $gaji);
                $sheet->setCellValue('I'.$row, ucfirst($item->status ?? 'aktif'));
                $sheet->setCellValue('J'.$row, $tglMasuk);
                $sheet->setCellValue('K'.$row, $sisaCuti);

                // Alignment & Formatting
                $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('C'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('D'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('E'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('F'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('G'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('H'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle('H'.$row)->getNumberFormat()->setFormatCode('"Rp " #,##0');
                $sheet->getStyle('I'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('J'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('K'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Font & Grid Borders
                $sheet->getStyle('A'.$row.':K'.$row)->getFont()->setSize(10)->getColor()->setRGB('1E293B');
                $sheet->getStyle('B'.$row)->getFont()->setBold(true);
                $sheet->getStyle('C'.$row)->getFont()->setBold(true);

                if ($isZebra) {
                    $sheet->getStyle('A'.$row.':K'.$row)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('F0FDF4');
                }

                $sheet->getStyle('A'.$row.':K'.$row)->applyFromArray($borderGrid);
                $sheet->getStyle('A'.$row.':K'.$row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getRowDimension($row)->setRowHeight(24);

                $row++;
                $no++;
            }
        }

        // 4. Baris Total Standar (Double Border Bawah Standar Akuntansi)
        $sheet->mergeCells('A'.$row.':F'.$row);
        $sheet->setCellValue('A'.$row, 'TOTAL PEGAWAI TERDAFTAR :');
        $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A'.$row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('14532D');

        $sheet->setCellValue('G'.$row, $totalEmployees.' Orang');
        $sheet->getStyle('G'.$row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('14532D');
        $sheet->getStyle('G'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

        if ($totalEmployees > 0) {
            $sheet->setCellValue('H'.$row, '=SUM(H5:H'.($row - 1).')');
        } else {
            $sheet->setCellValue('H'.$row, 0);
        }
        $sheet->getStyle('H'.$row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('14532D');
        $sheet->getStyle('H'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('H'.$row)->getNumberFormat()->setFormatCode('"Rp " #,##0');

        $sheet->setCellValue('I'.$row, '-');
        $sheet->getStyle('I'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('I'.$row)->getFont()->setSize(10)->getColor()->setRGB('94A3B8');

        $sheet->setCellValue('J'.$row, '-');
        $sheet->getStyle('J'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('J'.$row)->getFont()->setSize(10)->getColor()->setRGB('94A3B8');

        $sheet->setCellValue('K'.$row, '-');
        $sheet->getStyle('K'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('K'.$row)->getFont()->setSize(10)->getColor()->setRGB('94A3B8');

        // Styling latar dan border baris total
        $sheet->getStyle('A'.$row.':K'.$row)->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F0FDF4'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1'],
                ],
                'top' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '86EFAC']],
                'bottom' => ['borderStyle' => Border::BORDER_DOUBLE, 'color' => ['rgb' => '14532D']],
            ],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(25);

        // 5. Lebar Kolom Standar Lapang & Nyaman Dibaca
        $sheet->getColumnDimension('A')->setWidth(7);
        $sheet->getColumnDimension('B')->setWidth(18);
        $sheet->getColumnDimension('C')->setWidth(26);
        $sheet->getColumnDimension('D')->setWidth(26);
        $sheet->getColumnDimension('E')->setWidth(18);
        $sheet->getColumnDimension('F')->setWidth(24);
        $sheet->getColumnDimension('G')->setWidth(22);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(16);
        $sheet->getColumnDimension('J')->setWidth(16);
        $sheet->getColumnDimension('K')->setWidth(14);

        $filename = 'data_pegawai_'.date('Y-m-d_His').'.xlsx';
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 200, $headers);
    }
}
