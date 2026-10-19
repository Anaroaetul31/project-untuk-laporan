<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Employee;
use App\Models\Jabatan;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class JabatanController extends Controller
{
    public function __construct()
    {
        $this->ensureTableExists();
    }

    /**
     * Memastikan tabel jabatan ada dan memiliki data awal
     */
    private function ensureTableExists()
    {
        if (! Schema::hasTable('jabatan')) {
            Schema::create('jabatan', function ($table) {
                $table->id();
                $table->string('nama_jabatan', 100);
                $table->string('kode_jabatan', 50)->unique();
                $table->decimal('gaji_pokok', 15, 2)->default(0);
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
                $table->text('deskripsi')->nullable();
                $table->timestamps();
            });

            Jabatan::insert([
                [
                    'nama_jabatan' => 'Direktur Utama',
                    'kode_jabatan' => 'DIR-01',
                    'gaji_pokok' => 25000000,
                    'status' => 'aktif',
                    'deskripsi' => 'Pimpinan tertinggi operasional perusahaan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_jabatan' => 'Manager HRD & Personalia',
                    'kode_jabatan' => 'MGR-HR',
                    'gaji_pokok' => 12000000,
                    'status' => 'aktif',
                    'deskripsi' => 'Pengelola manajemen talenta dan administrasi kepegawaian',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_jabatan' => 'Software Engineer',
                    'kode_jabatan' => 'ENG-01',
                    'gaji_pokok' => 9500000,
                    'status' => 'aktif',
                    'deskripsi' => 'Pengembangan dan pemeliharaan sistem aplikasi perusahaan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_jabatan' => 'Staf Keuangan',
                    'kode_jabatan' => 'FIN-02',
                    'gaji_pokok' => 6500000,
                    'status' => 'aktif',
                    'deskripsi' => 'Pencatatan transaksi dan pelaporan pembukuan keuangan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_jabatan' => 'Staf Operasional',
                    'kode_jabatan' => 'OPS-01',
                    'gaji_pokok' => 5500000,
                    'status' => 'aktif',
                    'deskripsi' => 'Pelaksana operasional harian kantor',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    /**
     * Menampilkan daftar jabatan
     */
    public function index(Request $request)
    {
        $query = Jabatan::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_jabatan', 'like', "%{$search}%")
                    ->orWhere('kode_jabatan', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('divisi')) {
            $query->where('divisi', $request->divisi);
        }

        $jabatans = $query->orderBy('nama_jabatan', 'asc')->paginate(10)->appends($request->query());

        // Hitung jumlah pegawai per jabatan
        $employeeCounts = Employee::selectRaw('position, count(*) as count')
            ->groupBy('position')
            ->pluck('count', 'position')
            ->toArray();

        foreach ($jabatans as $j) {
            $j->total_pegawai = $employeeCounts[$j->nama_jabatan] ?? 0;
        }

        $totalJabatan = Jabatan::count();
        $totalAktif = Jabatan::where('status', 'aktif')->count();
        $totalPegawai = Employee::count();
        $divisis = Divisi::where('status', 'aktif')->orderBy('nama_divisi', 'asc')->get();

        return view('hrd.jabatan', compact('jabatans', 'totalJabatan', 'totalAktif', 'totalPegawai', 'divisis'));
    }

    /**
     * Menyimpan jabatan baru
     */
    public function store(Request $request)
    {
        if ($request->has('gaji_pokok')) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $request->gaji_pokok);
            $request->merge(['gaji_pokok' => $cleaned !== '' ? $cleaned : 0]);
        }

        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:100',
            'kode_jabatan' => 'required|string|max:50|unique:jabatan,kode_jabatan',
            'divisi' => 'required|string|max:100',
            'gaji_pokok' => 'nullable|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'kode_jabatan.required' => 'Kode jabatan wajib diisi.',
            'kode_jabatan.unique' => 'Kode jabatan ini sudah terdaftar.',
            'divisi.required' => 'Divisi wajib dipilih.',
            'status.required' => 'Status jabatan wajib dipilih.',
        ]);

        $validated['gaji_pokok'] = $validated['gaji_pokok'] ?? 0;

        Jabatan::create($validated);

        return redirect()->route('hrd.jabatan')->with('success', 'Jabatan baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui data jabatan
     */
    public function update(Request $request, $id)
    {
        $jabatan = Jabatan::findOrFail($id);

        if ($request->has('gaji_pokok')) {
            $cleaned = preg_replace('/[^0-9]/', '', (string) $request->gaji_pokok);
            $request->merge(['gaji_pokok' => $cleaned !== '' ? $cleaned : 0]);
        }

        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:100',
            'kode_jabatan' => 'required|string|max:50|unique:jabatan,kode_jabatan,'.$jabatan->id,
            'divisi' => 'required|string|max:100',
            'gaji_pokok' => 'nullable|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'kode_jabatan.required' => 'Kode jabatan wajib diisi.',
            'kode_jabatan.unique' => 'Kode jabatan ini sudah digunakan jabatan lain.',
            'divisi.required' => 'Divisi wajib dipilih.',
            'status.required' => 'Status jabatan wajib dipilih.',
        ]);

        $oldName = $jabatan->nama_jabatan;
        $validated['gaji_pokok'] = $validated['gaji_pokok'] ?? 0;

        $jabatan->update($validated);

        // Jika nama jabatan diubah, perbarui juga pegawai terkait agar sinkron
        if ($oldName !== $validated['nama_jabatan']) {
            Employee::where('position', $oldName)->update(['position' => $validated['nama_jabatan']]);
        }

        return redirect()->route('hrd.jabatan')->with('success', 'Data jabatan berhasil diperbarui.');
    }

    /**
     * Menghapus jabatan
     */
    public function destroy($id)
    {
        $jabatan = Jabatan::findOrFail($id);

        $terkait = Employee::where('position', $jabatan->nama_jabatan)->count();
        if ($terkait > 0) {
            return redirect()->route('hrd.jabatan')->with('error', "Jabatan '{$jabatan->nama_jabatan}' masih digunakan oleh {$terkait} pegawai. Harap mutasi pegawai terlebih dahulu sebelum menghapus.");
        }

        $jabatan->delete();

        return redirect()->route('hrd.jabatan')->with('success', 'Jabatan berhasil dihapus.');
    }

    /**
     * Export data jabatan ke Excel (.xlsx) standar korporat rapi dan mudah dibaca
     */
    public function export()
    {
        $jabatans = Jabatan::orderBy('nama_jabatan', 'asc')->get();

        $employeeCounts = Employee::selectRaw('position, count(*) as count')
            ->groupBy('position')
            ->pluck('count', 'position')
            ->toArray();

        $setting = Setting::first();
        $namaPerusahaan = $setting->nama_kantor ?? 'PT Akses Digital Nusantara';
        $totalJabatan = $jabatans->count();

        $spreadsheet = new Spreadsheet;
        $spreadsheet->getDefaultStyle()->getFont()->setName('Segoe UI')->setSize(10);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Jabatan');
        $sheet->setShowGridLines(true);

        // Page setup landscape A4
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);

        // 1. Judul Dokumen Standar Laporan Excel
        $sheet->setCellValue('A1', 'LAPORAN DATA JABATAN');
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
            'B4' => 'Kode Jabatan',
            'C4' => 'Nama Jabatan',
            'D4' => 'Divisi',
            'E4' => 'Gaji Pokok',
            'F4' => 'Status',
            'G4' => 'Jumlah Pegawai',
            'H4' => 'Deskripsi',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $headerColor = '107C41'; // Standard Excel Green
        $sheet->getStyle('A4:H4')->applyFromArray([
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
        $sheet->getStyle('E4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('H4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getRowDimension(4)->setRowHeight(25);

        // Freeze baris header agar tetap terlihat saat scroll data banyak
        $sheet->freezePane('A5');

        // 3. Baris Data (Grid Border Jelas, Zebra Halus, Format Rp Akuntansi)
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

        if ($totalJabatan === 0) {
            $sheet->mergeCells('A5:H5');
            $sheet->setCellValue('A5', 'Belum ada data jabatan yang terdaftar.');
            $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A5')->getFont()->setItalic(true)->setSize(10)->getColor()->setRGB('64748B');
            $sheet->getStyle('A5:H5')->applyFromArray($borderGrid);
            $sheet->getRowDimension(5)->setRowHeight(25);
            $row = 6;
        } else {
            foreach ($jabatans as $item) {
                $isZebra = ($no % 2 === 0);
                $sheet->setCellValue('A'.$row, $no);
                $sheet->setCellValue('B'.$row, $item->kode_jabatan);
                $sheet->setCellValue('C'.$row, $item->nama_jabatan);
                $sheet->setCellValue('D'.$row, $item->divisi ?? '-');
                $sheet->setCellValue('E'.$row, (float) ($item->gaji_pokok ?? 0));
                $sheet->setCellValue('F'.$row, ucfirst($item->status ?? 'aktif'));
                $sheet->setCellValue('G'.$row, $employeeCounts[$item->nama_jabatan] ?? 0);
                $sheet->setCellValue('H'.$row, $item->deskripsi ?: '-');

                // Alignment & Formatting
                $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('C'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('D'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('E'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle('E'.$row)->getNumberFormat()->setFormatCode('"Rp " #,##0');
                $sheet->getStyle('F'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('G'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('H'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setWrapText(true);

                // Font & Grid Borders
                $sheet->getStyle('A'.$row.':H'.$row)->getFont()->setSize(10)->getColor()->setRGB('1E293B');
                $sheet->getStyle('B'.$row)->getFont()->setBold(true);
                $sheet->getStyle('C'.$row)->getFont()->setBold(true);

                if ($isZebra) {
                    $sheet->getStyle('A'.$row.':H'.$row)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('F0FDF4');
                }

                // Dynamic row height based on text length to prevent text clipping
                $deskripsiLen = mb_strlen($item->deskripsi ?? '');
                $lineCount = max(1, (int) ceil($deskripsiLen / 50));
                $rowHeight = $lineCount > 1 ? ($lineCount * 18 + 8) : 24;

                $sheet->getStyle('A'.$row.':H'.$row)->applyFromArray($borderGrid);
                $sheet->getStyle('A'.$row.':H'.$row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getRowDimension($row)->setRowHeight($rowHeight);

                $row++;
                $no++;
            }
        }

        // 4. Baris Total Standar (Double Border Bawah Standar Akuntansi)
        $sheet->mergeCells('A'.$row.':F'.$row);
        $sheet->setCellValue('A'.$row, 'TOTAL PEGAWAI TERDAFTAR :');
        $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A'.$row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('14532D');

        if ($totalJabatan > 0) {
            $sheet->setCellValue('G'.$row, '=SUM(G5:G'.($row - 1).')');
        } else {
            $sheet->setCellValue('G'.$row, 0);
        }
        $sheet->getStyle('G'.$row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('14532D');
        $sheet->getStyle('G'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('H'.$row, '-');
        $sheet->getStyle('H'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('H'.$row)->getFont()->setSize(10)->getColor()->setRGB('94A3B8');

        // Styling latar dan border baris total
        $sheet->getStyle('A'.$row.':H'.$row)->applyFromArray([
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
        $sheet->getColumnDimension('B')->setWidth(16);
        $sheet->getColumnDimension('C')->setWidth(28);
        $sheet->getColumnDimension('D')->setWidth(24);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(14);
        $sheet->getColumnDimension('G')->setWidth(18);
        $sheet->getColumnDimension('H')->setWidth(52);

        $filename = 'data_jabatan_'.date('Y-m-d_His').'.xlsx';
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
