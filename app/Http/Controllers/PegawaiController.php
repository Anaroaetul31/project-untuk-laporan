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
        $pegawais = User::with(['wilayahPelayanan', 'roles', 'permissions'])->latest()->get();
        return view('pegawai.index', compact('pegawais'));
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

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pegawai');

        // Define Headers
        $headers = [
            'No', 'NIP', 'Nama', 'Username', 'Email', 'Jabatan', 'Grade', 
            'Wilayah Pelayanan', 'No HP', 'Alamat', 'Status', 'Dibuat Pada'
        ];

        // Set Headers
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        $lastCol = chr(ord('A') + count($headers) - 1);

        // Styling Headers
        $headerStyleArray = [
            'font' => [
                'name' => 'Calibri',
                'bold' => true,
                'size' => 11,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FFD1D5DB'],
                ],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF111827'],
            ],
        ];
        $sheet->getStyle('A1:' . $lastCol . '1')->applyFromArray($headerStyleArray);

        // Specific Column Widths
        $colWidths = [
            'A' => 8.141, 'B' => 16.425, 'C' => 17.567, 'D' => 15.282, 
            'E' => 29.421, 'F' => 16.425, 'G' => 11.711, 'H' => 25.851, 
            'I' => 22.28, 'J' => 144.965, 'K' => 12.854, 'L' => 23.423
        ];
        foreach ($colWidths as $c => $width) {
            $sheet->getColumnDimension($c)->setWidth($width);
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
                    'color' => ['argb' => 'FFD1D5DB'],
                ],
            ],
        ];

        // Populate Data
        $row = 2;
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
            
            // Zebra striping
            $bgColor = ($row % 2 == 0) ? 'FFFFFFFF' : 'FFF2F2F2'; // White for even, light gray for odd (relative to header which is row 1)
            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()
                  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                  ->getStartColor()->setARGB($bgColor);

            $row++;
        }

        if ($row > 2) {
            // Apply base data styling to all data rows
            $sheet->getStyle('A2:' . $lastCol . ($row - 1))->applyFromArray($dataStyleArray);
            // Center align the 'No' and 'Status' columns specifically
            $sheet->getStyle('A2:A' . ($row - 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('K2:K' . ($row - 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            
            // Apply specific Status styling AFTER the base styling to prevent overwriting
            $rowCounter = 2;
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

        // Add AutoFilter to the header row
        $sheet->setAutoFilter('A1:' . $lastCol . '1');
        // Set header row height
        $sheet->getRowDimension(1)->setRowHeight(25);

        $writer = new Xlsx($spreadsheet);
        
        $response = new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="data-pegawai.xlsx"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }
}
