<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WilayahPelayanan;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalPegawai = User::count();
        $totalAktif = User::where('status', 1)->count();
        $totalNonaktif = User::where('status', 0)->count();
        $totalWilayah = WilayahPelayanan::count();

        return view('pegawai.index', compact('totalPegawai', 'totalAktif', 'totalNonaktif', 'totalWilayah'));
    }

    /**
     * Get data for DataTables (Server-side)
     */
    public function getDataJson(Request $request)
    {
        $query = User::with(['wilayahPelayanan', 'roles', 'permissions']);

        // Global search
        if ($request->filled('search') && isset($request->search['value'])) {
            $search = trim($request->search['value']);
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        // Custom filters
        if ($request->filled('role')) {
            $role = $request->role;
            $query->whereHas('roles', function($q) use ($role) {
                $q->where('name', $role);
            });
        }

        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'aktif') {
                $query->where('status', 1);
            } elseif ($status === 'nonaktif') {
                $query->where('status', 0);
            }
        }

        $totalRecords = User::count();
        $totalFiltered = $query->count();

        // Order logic
        if ($request->has('order')) {
            $orderColumnIndex = $request->order[0]['column'];
            $orderDir = $request->order[0]['dir'];
            $columns = ['id', 'name', 'id', 'wilayah_pelayanan_id', 'alamat', 'status'];

            if (isset($columns[$orderColumnIndex]) && $columns[$orderColumnIndex] != 'id') {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        // Pagination
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        
        if ($length != -1) {
            $query->offset($start)->limit($length);
        }

        $pegawais = $query->get();
        $data = [];

        foreach ($pegawais as $pegawai) {
            
            // Profil HTML
            $fotoHtml = '';
            if ($pegawai->foto) {
                $zoom = $pegawai->foto_zoom ?? '1';
                $pos = $pegawai->foto_position ?? '15%';
                $fotoHtml = '<img src="' . Storage::url($pegawai->foto) . '" alt="' . htmlspecialchars($pegawai->name) . '" class="w-full h-full object-cover" style="object-position: center ' . $pos . '; transform: scale(' . $zoom . ');">';
            } else {
                $fotoHtml = '<span class="text-slate-600 font-extrabold text-xs">' . strtoupper(substr($pegawai->name, 0, 2)) . '</span>';
            }

            $kontakHtml = $pegawai->kontak ? '<span class="text-[11px] text-slate-400 flex items-center mt-0.5"><i class="fa-solid fa-phone text-[9px] mr-1"></i>' . htmlspecialchars($pegawai->kontak) . '</span>' : '';

            $profil = '
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center overflow-hidden shrink-0 border border-slate-200/80 shadow-xs">
                    ' . $fotoHtml . '
                </div>
                <div class="min-w-0">
                    <span class="font-extrabold text-slate-900 text-xs block truncate">' . htmlspecialchars($pegawai->name) . '</span>
                    <span class="text-[11px] text-slate-500 block truncate">' . htmlspecialchars($pegawai->email) . '</span>
                    <span class="text-[11px] text-slate-400 font-mono block">' . htmlspecialchars($pegawai->username) . '</span>
                    ' . $kontakHtml . '
                </div>
            </div>';

            // Jabatan HTML
            $jabatanHtml = '';
            if ($pegawai->roles->count() > 0) {
                foreach ($pegawai->roles as $role) {
                    $roleColor = match($role->name) {
                        'Super Admin' => 'bg-violet-50 text-violet-700 border-violet-200/60',
                        'Manager Purchasing' => 'bg-amber-50 text-amber-700 border-amber-200/60',
                        'Staff Purchasing' => 'bg-sky-50 text-sky-700 border-sky-200/60',
                        'Staff Gudang' => 'bg-teal-50 text-teal-700 border-teal-200/60',
                        default => 'bg-slate-100 text-slate-600 border-slate-200/60',
                    };
                    $jabatanHtml .= '<span class="inline-flex items-center px-2.5 py-1 rounded-lg border text-[11px] font-extrabold ' . $roleColor . ' mr-1 mb-1">' . htmlspecialchars($role->name) . '</span>';
                }
            } else {
                $jabatanHtml = '<span class="text-slate-400 italic text-[11px]">Belum ada role</span>';
            }

            // Wilayah HTML
            $wilayahHtml = '';
            if ($pegawai->wilayahPelayanan) {
                $wilayahHtml = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-sky-50 text-sky-700 border border-sky-200/60 rounded-lg text-[11px] font-bold"><i class="fa-solid fa-location-dot text-[10px]"></i> ' . htmlspecialchars($pegawai->wilayahPelayanan->nama_wilayah) . '</span>';
            } else {
                $wilayahHtml = '<span class="text-slate-400 italic text-[11px]">Pusat / Semua Wilayah</span>';
            }

            // Status HTML
            $statusHtml = '';
            if ($pegawai->status) {
                $statusHtml = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-[11px] font-extrabold"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Aktif</span>';
            } else {
                $statusHtml = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200/60 text-[11px] font-extrabold"><span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> Non-Aktif</span>';
            }

            // Aksi HTML
            $aksiHtml = '<div class="flex items-center justify-center gap-2">';
            $aksiHtml .= '<a href="' . route('pegawai.edit', $pegawai->id) . '" class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200/60 flex items-center justify-center transition-colors shadow-xs" title="Edit Pegawai"><i class="fa-solid fa-pen-to-square text-[11px]"></i></a>';
            if (auth()->id() !== $pegawai->id) {
                $aksiHtml .= '<form action="' . route('pegawai.destroy', $pegawai->id) . '" method="POST" onsubmit="return confirm(\'Yakin ingin menghapus pegawai ' . htmlspecialchars(addslashes($pegawai->name)) . '?\');">';
                $aksiHtml .= csrf_field();
                $aksiHtml .= method_field('DELETE');
                $aksiHtml .= '<button type="submit" class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200/60 flex items-center justify-center transition-colors shadow-xs" title="Hapus Pegawai"><i class="fa-solid fa-trash-can text-[11px]"></i></button>';
                $aksiHtml .= '</form>';
            }
            $aksiHtml .= '</div>';

            $data[] = [
                '',
                $profil,
                $jabatanHtml,
                $wilayahHtml,
                '<span class="text-slate-700 text-xs truncate block" title="' . htmlspecialchars($pegawai->alamat ?: '-') . '">' . htmlspecialchars($pegawai->alamat ?: '-') . '</span>',
                $statusHtml,
                $aksiHtml
            ];
        }

        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalRecords),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $wilayahs = WilayahPelayanan::all();
        $roles = Role::all();
        $permissions = Permission::all();
        return view('pegawai.create', compact('wilayahs', 'roles', 'permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'nip' => 'nullable|string|max:50|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'kontak' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'wilayah_pelayanan_id' => 'nullable|exists:wilayah_pelayanans,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto_position' => 'nullable|string|max:50',
            'foto_zoom' => 'nullable|string|max:50',
            'tanda_tangan' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|boolean',
            'roles' => 'nullable|array',
        ]);

        $data = $request->except(['password', 'foto', 'tanda_tangan', 'roles', 'permissions']);
        $data['password'] = Hash::make($request->password);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_pegawai', 'public');
        }

        if ($request->hasFile('tanda_tangan')) {
            $data['tanda_tangan'] = $request->file('tanda_tangan')->store('tanda_tangan_pegawai', 'public');
        }

        $user = User::create($data);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Not used for now
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $pegawai)
    {
        $wilayahs = WilayahPelayanan::all();
        $roles = Role::all();
        $permissions = Permission::all();
        $userRoles = $pegawai->roles->pluck('name')->toArray();
        $userPermissions = $pegawai->permissions->pluck('name')->toArray();

        return view('pegawai.edit', compact('pegawai', 'wilayahs', 'roles', 'permissions', 'userRoles', 'userPermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $pegawai)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $pegawai->id,
            'nip' => 'nullable|string|max:50|unique:users,nip,' . $pegawai->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $pegawai->id,
            'password' => 'nullable|string|min:8|confirmed',
            'kontak' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'wilayah_pelayanan_id' => 'nullable|exists:wilayah_pelayanans,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto_position' => 'nullable|string|max:50',
            'foto_zoom' => 'nullable|string|max:50',
            'tanda_tangan' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|boolean',
            'roles' => 'nullable|array',
            'permissions' => 'nullable|array',
        ]);

        $data = $request->except(['password', 'foto', 'tanda_tangan', 'roles', 'permissions']);
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($pegawai->foto && Storage::disk('public')->exists($pegawai->foto)) {
                Storage::disk('public')->delete($pegawai->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_pegawai', 'public');
        }

        if ($request->hasFile('tanda_tangan')) {
            // Delete old signature if exists
            if ($pegawai->tanda_tangan && Storage::disk('public')->exists($pegawai->tanda_tangan)) {
                Storage::disk('public')->delete($pegawai->tanda_tangan);
            }
            $data['tanda_tangan'] = $request->file('tanda_tangan')->store('tanda_tangan_pegawai', 'public');
        }

        $pegawai->update($data);

        // Sync Roles
        if ($request->has('roles')) {
            $pegawai->syncRoles($request->roles);
        } else {
            $pegawai->syncRoles([]);
        }

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $pegawai)
    {
        // Prevent deleting oneself
        if (auth()->id() === $pegawai->id) {
            return redirect()->route('pegawai.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($pegawai->foto && Storage::disk('public')->exists($pegawai->foto)) {
            Storage::disk('public')->delete($pegawai->foto);
        }

        if ($pegawai->tanda_tangan && Storage::disk('public')->exists($pegawai->tanda_tangan)) {
            Storage::disk('public')->delete($pegawai->tanda_tangan);
        }

        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus.');
    }

    /**
     * Export data to Excel matching the required format.
     */
    public function exportExcel()
    {
        $pegawais = User::with(['wilayahPelayanan', 'roles'])->latest()->get();

        $templatePath = base_path('cohtohpdf/data-pegawai-20260924-120259.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pegawai');

        // Update the dynamic text in the template
        $totalPegawai = $pegawais->count();
        $totalAktif = $pegawais->where('status', true)->count();
        $totalNonaktif = $pegawais->where('status', false)->count();

        // Date in row 2
        \Carbon\Carbon::setLocale('id');
        $sheet->setCellValue('A2', 'Data Pegawai — Data per ' . \Carbon\Carbon::now()->translatedFormat('d F Y'));
        
        // Summary in row 4
        $sheet->setCellValue('A4', $totalPegawai);
        $sheet->setCellValue('E4', $totalAktif);
        $sheet->setCellValue('I4', $totalNonaktif);

        $lastCol = 'L';

        // Clear any existing data in the template from row 6 onwards
        $highestRow = $sheet->getHighestDataRow();
        if ($highestRow >= 6) {
            $sheet->removeRow(6, $highestRow - 5);
        }

        // Data Styling Base
        $dataStyleArray = [
            'font' => [
                'name' => 'Calibri',
                'size' => 11,
                'color' => ['argb' => 'FF000000'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FFD4D4DF'],
                ],
            ],
        ];

        // Populate Data
        $row = 6;
        foreach ($pegawais as $index => $pegawai) {
            $roleNames = $pegawai->roles->pluck('name')->implode(', ');
            $wilayah = $pegawai->wilayahPelayanan ? $pegawai->wilayahPelayanan->nama_wilayah : '-';
            
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValueExplicit('B' . $row, $pegawai->nip ?: '-', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('C' . $row, $pegawai->name);
            $sheet->setCellValue('D' . $row, $pegawai->username);
            $sheet->setCellValue('E' . $row, $pegawai->email);
            $sheet->setCellValue('F' . $row, $roleNames ?: '-');
            $sheet->setCellValue('G' . $row, '-');
            $sheet->setCellValue('H' . $row, $wilayah);
            $sheet->setCellValueExplicit('I' . $row, $pegawai->kontak ?: '-', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('J' . $row, $pegawai->alamat ?: '-');
            $sheet->setCellValue('K' . $row, $pegawai->status ? 'Aktif' : 'Nonaktif');
            $sheet->setCellValue('L' . $row, $pegawai->created_at ? $pegawai->created_at->format('Y-m-d H:i:s') : '-');
            
            // Zebra striping - light gray for even rows (relative to data start)
            $bgColor = (($row - 6) % 2 != 0) ? 'FFF2F2F2' : 'FFFFFFFF'; 
            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()
                  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                  ->getStartColor()->setARGB($bgColor);

            $row++;
        }

        if ($row > 6) {
            // Apply base data styling to all data rows
            $sheet->getStyle('A6:' . $lastCol . ($row - 1))->applyFromArray($dataStyleArray);
            
            // Center align the 'No' and 'Status' columns specifically
            $sheet->getStyle('A6:A' . ($row - 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('K6:K' . ($row - 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        }

        // Apply Data Validation (Dropdown) for Jabatan (Column F) up to 500 rows so user can add more
        $maxRow = max($row, 500);
        $jabatanValidation = new \PhpOffice\PhpSpreadsheet\Cell\DataValidation();
        $jabatanValidation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST)
            ->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION)
            ->setAllowBlank(true)
            ->setShowInputMessage(true)
            ->setShowErrorMessage(true)
            ->setShowDropDown(true)
            ->setErrorTitle('Pilihan Tidak Valid')
            ->setError('Silakan pilih jabatan dari daftar yang tersedia.')
            ->setFormula1('"Admin,Admin HO,Direktur,Finance HO,Kepala Cabang,Marketing,NOC,SPV Marketing,SS Teknisi,Teknisi"');

        // Apply Data Validation for Status (Column K)
        $statusValidation = clone $jabatanValidation;
        $statusValidation->setFormula1('"Aktif,Nonaktif"');

        for ($r = 6; $r <= $maxRow; $r++) {
            $sheet->getCell('F' . $r)->setDataValidation(clone $jabatanValidation);
            $sheet->getCell('K' . $r)->setDataValidation(clone $statusValidation);
        }

        if ($row > 6) {
            // Apply specific Status styling AFTER the base styling to prevent overwriting
            $rowCounter = 6;
            foreach ($pegawais as $pegawai) {
                if ($pegawai->status) {
                    $statusFontColor = 'FF006100'; // Dark Green
                    $statusBgColor = 'FFC6EFCE';   // Light Green
                } else {
                    $statusFontColor = 'FF9C0006'; // Dark Red
                    $statusBgColor = 'FFFFC7CE';   // Light Red
                }
                
                $sheet->getStyle('K' . $rowCounter)->getFont()->getColor()->setARGB($statusFontColor);
                $sheet->getStyle('K' . $rowCounter)->getFont()->setBold(true);
                $sheet->getStyle('K' . $rowCounter)->getFill()
                      ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                      ->getStartColor()->setARGB($statusBgColor);
                      
                $rowCounter++;
            }
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        $response = new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="data-pegawai.xlsx"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }

    /**
     * Import data from Excel.
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:5120'
        ]);

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($request->file('file'));
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestDataRow();

            for ($row = 6; $row <= $highestRow; $row++) {
                $nipCell = $sheet->getCell('B' . $row);
                $nameCell = $sheet->getCell('C' . $row);
                $usernameCell = $sheet->getCell('D' . $row);
                $emailCell = $sheet->getCell('E' . $row);
                $roleCell = $sheet->getCell('F' . $row);
                $wilayahCell = $sheet->getCell('H' . $row);
                $kontakCell = $sheet->getCell('I' . $row);
                $alamatCell = $sheet->getCell('J' . $row);
                $statusCell = $sheet->getCell('K' . $row);

                $nip = trim((string)($nipCell->getCalculatedValue() ?? $nipCell->getValue()));
                $name = trim((string)($nameCell->getCalculatedValue() ?? $nameCell->getValue()));
                $username = trim((string)($usernameCell->getCalculatedValue() ?? $usernameCell->getValue()));
                $email = trim((string)($emailCell->getCalculatedValue() ?? $emailCell->getValue()));
                $roleNames = trim((string)($roleCell->getCalculatedValue() ?? $roleCell->getValue()));
                $wilayahStr = trim((string)($wilayahCell->getCalculatedValue() ?? $wilayahCell->getValue()));
                $rawKontak = trim((string)($kontakCell->getCalculatedValue() ?? $kontakCell->getValue()));
                $rawAlamat = trim((string)($alamatCell->getCalculatedValue() ?? $alamatCell->getValue()));
                $statusStr = trim((string)($statusCell->getCalculatedValue() ?? $statusCell->getValue()));

                if (empty($name) || empty($email) || empty($username)) {
                    continue; // Skip invalid rows
                }

                $status = (strtolower($statusStr) === 'aktif' || $statusStr === '1') ? 1 : 0;
                $nip = ($nip === '-' || $nip === '') ? null : $nip;
                
                // Parse Kontak
                if ($rawKontak === '-' || $rawKontak === '') {
                    $kontak = null;
                } else {
                    $cleanKontak = preg_replace('/[^0-9]/', '', $rawKontak);
                    if (str_starts_with($cleanKontak, '62')) {
                        $cleanKontak = substr($cleanKontak, 2);
                    } elseif (str_starts_with($cleanKontak, '0')) {
                        $cleanKontak = substr($cleanKontak, 1);
                    }
                    $kontak = $cleanKontak ?: $rawKontak;
                }

                // Parse Alamat
                $alamat = ($rawAlamat === '-' || $rawAlamat === '') ? null : $rawAlamat;

                // Match user by email, username, or NIP
                $user = null;
                if (!empty($email)) {
                    $user = User::where('email', $email)->first();
                }
                if (!$user && !empty($username)) {
                    $user = User::where('username', $username)->first();
                }
                if (!$user && !empty($nip)) {
                    $user = User::where('nip', $nip)->first();
                }

                $data = [
                    'name' => $name,
                    'username' => $username,
                    'nip' => $nip,
                    'kontak' => $kontak,
                    'alamat' => $alamat,
                    'status' => $status
                ];

                // Setup Wilayah if Zone Code / Wilayah String exists
                if ($wilayahStr && $wilayahStr !== '-' && $wilayahStr !== 'Pusat / Semua Wilayah') {
                    // Match by Zone Code (kota_kab_code) or nama_wilayah or kota_kab_nama
                    $wilayah = WilayahPelayanan::where('kota_kab_code', $wilayahStr)
                        ->orWhere('nama_wilayah', $wilayahStr)
                        ->orWhere('kota_kab_nama', 'like', '%' . $wilayahStr . '%')
                        ->first();

                    if ($wilayah) {
                        $data['wilayah_pelayanan_id'] = $wilayah->id;
                    }
                }

                if (!$user) {
                    $data['password'] = Hash::make('password123'); // Default password
                    $data['email'] = $email;
                    $user = User::create($data);
                } else {
                    $user->update($data);
                }

                // Sync roles
                if ($roleNames && $roleNames !== '-') {
                    $rolesArray = array_map('trim', explode(',', $roleNames));
                    $validRoles = [];
                    foreach ($rolesArray as $rName) {
                        if (!empty($rName)) {
                            // Ensure the role exists in the database
                            $role = Role::firstOrCreate(['name' => $rName]);
                            $validRoles[] = $role->name;
                        }
                    }
                    if (!empty($validRoles)) {
                        $user->syncRoles($validRoles);
                    }
                }
            }

            return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diimpor.');
        } catch (\Exception $e) {
            return redirect()->route('pegawai.index')->with('error', 'Gagal mengimpor data: ' . $e->getMessage());
        }
    }
}
