<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Employee;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DivisiController extends Controller
{
    /**
     * Menampilkan daftar divisi
     */
    public function index(Request $request)
    {
        $query = Divisi::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_divisi', 'like', "%{$search}%")
                    ->orWhere('kode_divisi', 'like', "%{$search}%")
                    ->orWhere('kepala_divisi', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $divisis = $query->orderBy('nama_divisi', 'asc')->paginate(10)->appends($request->query());

        // Hitung jumlah pegawai per divisi
        $employeeCounts = Employee::selectRaw('department, count(*) as count')
            ->whereNotNull('department')
            ->groupBy('department')
            ->pluck('count', 'department')
            ->toArray();

        foreach ($divisis->items() as $divisi) {
            $divisi->total_pegawai = $employeeCounts[$divisi->nama_divisi] ?? 0;
        }

        $totalDivisi = Divisi::count();
        $totalAktif = Divisi::where('status', 'aktif')->count();
        $totalPegawai = Employee::count();

        return view('hrd.divisi', compact('divisis', 'totalDivisi', 'totalAktif', 'totalPegawai'));
    }

    /**
     * Menyimpan divisi baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_divisi' => 'required|string|max:100',
            'kode_divisi' => 'required|string|max:50|unique:divisi,kode_divisi',
            'kepala_divisi' => 'nullable|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama_divisi.required' => 'Nama divisi wajib diisi.',
            'kode_divisi.required' => 'Kode divisi wajib diisi.',
            'kode_divisi.unique' => 'Kode divisi ini sudah terdaftar.',
            'status.required' => 'Status divisi wajib dipilih.',
        ]);

        Divisi::create($validated);

        return redirect()->route('hrd.divisi')->with('success', 'Divisi baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui data divisi
     */
    public function update(Request $request, $id)
    {
        $divisi = Divisi::findOrFail($id);

        $validated = $request->validate([
            'nama_divisi' => 'required|string|max:100',
            'kode_divisi' => 'required|string|max:50|unique:divisi,kode_divisi,'.$divisi->id,
            'kepala_divisi' => 'nullable|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama_divisi.required' => 'Nama divisi wajib diisi.',
            'kode_divisi.required' => 'Kode divisi wajib diisi.',
            'kode_divisi.unique' => 'Kode divisi ini sudah digunakan divisi lain.',
            'status.required' => 'Status divisi wajib dipilih.',
        ]);

        $oldName = $divisi->nama_divisi;

        $divisi->update($validated);

        // Jika nama divisi diubah, perbarui juga data jabatan dan pegawai terkait agar selalu sinkron
        if ($oldName !== $validated['nama_divisi']) {
            Jabatan::where('divisi', $oldName)->update(['divisi' => $validated['nama_divisi']]);
            Employee::where('department', $oldName)->update(['department' => $validated['nama_divisi']]);
        }

        return redirect()->route('hrd.divisi')->with('success', 'Data divisi berhasil diperbarui.');
    }

    /**
     * Menghapus divisi
     */
    public function destroy($id)
    {
        $divisi = Divisi::findOrFail($id);

        $terkait = Employee::where('department', $divisi->nama_divisi)->count();
        if ($terkait > 0) {
            return redirect()->route('hrd.divisi')->with('error', "Divisi '{$divisi->nama_divisi}' masih memiliki {$terkait} pegawai. Harap pindahkan pegawai terlebih dahulu sebelum menghapus divisi.");
        }

        $divisi->delete();

        return redirect()->route('hrd.divisi')->with('success', 'Divisi berhasil dihapus.');
    }

    /**
     * Export data divisi ke Excel (.xlsx) simpel, rapi, dan mudah dibaca
     */
    public function export()
    {
        $divisis = Divisi::orderBy('nama_divisi', 'asc')->get();

        $employeeCounts = Employee::selectRaw('department, count(*) as count')
            ->whereNotNull('department')
            ->groupBy('department')
            ->pluck('count', 'department')
            ->toArray();

        $setting = Setting::first();
        $namaPerusahaan = $setting->nama_kantor ?? 'PT Akses Digital Nusantara';
        $totalDivisi = $divisis->count();

        $spreadsheet = new Spreadsheet;
        $spreadsheet->getDefaultStyle()->getFont()->setName('Segoe UI')->setSize(10);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Divisi');
        $sheet->setShowGridLines(true);

        // Page setup landscape A4
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);

        // 1. Judul Dokumen Standar Laporan Excel
        $sheet->setCellValue('A1', 'LAPORAN DATA DIVISI & DEPARTEMEN');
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
            'B4' => 'Kode Divisi',
            'C4' => 'Nama Divisi / Departemen',
            'D4' => 'Kepala Divisi',
            'E4' => 'Status',
            'F4' => 'Jumlah Pegawai',
            'G4' => 'Deskripsi',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $headerColor = '107C41'; // Standard Excel Green
        $sheet->getStyle('A4:G4')->applyFromArray([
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
        $sheet->getStyle('G4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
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

        if ($totalDivisi === 0) {
            $sheet->mergeCells('A5:G5');
            $sheet->setCellValue('A5', 'Belum ada data divisi yang terdaftar.');
            $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A5')->getFont()->setItalic(true)->setSize(10)->getColor()->setRGB('64748B');
            $sheet->getStyle('A5:G5')->applyFromArray($borderGrid);
            $sheet->getRowDimension(5)->setRowHeight(25);
            $row = 6;
        } else {
            foreach ($divisis as $item) {
                $isZebra = ($no % 2 === 0);
                $sheet->setCellValue('A'.$row, $no);
                $sheet->setCellValue('B'.$row, $item->kode_divisi);
                $sheet->setCellValue('C'.$row, $item->nama_divisi);
                $sheet->setCellValue('D'.$row, $item->kepala_divisi ?: '-');
                $sheet->setCellValue('E'.$row, ucfirst($item->status ?? 'aktif'));
                $sheet->setCellValue('F'.$row, $employeeCounts[$item->nama_divisi] ?? 0);
                $sheet->setCellValue('G'.$row, $item->deskripsi ?: '-');

                // Alignment & Formatting
                $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('C'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('D'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('E'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('F'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('G'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setWrapText(true);

                // Font & Grid Borders
                $sheet->getStyle('A'.$row.':G'.$row)->getFont()->setSize(10)->getColor()->setRGB('1E293B');
                $sheet->getStyle('B'.$row)->getFont()->setBold(true);
                $sheet->getStyle('C'.$row)->getFont()->setBold(true);

                if ($isZebra) {
                    $sheet->getStyle('A'.$row.':G'.$row)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('F0FDF4');
                }

                // Dynamic row height based on text length to prevent text clipping
                $deskripsiLen = mb_strlen($item->deskripsi ?? '');
                $lineCount = max(1, (int) ceil($deskripsiLen / 50));
                $rowHeight = $lineCount > 1 ? ($lineCount * 18 + 8) : 24;

                $sheet->getStyle('A'.$row.':G'.$row)->applyFromArray($borderGrid);
                $sheet->getStyle('A'.$row.':G'.$row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getRowDimension($row)->setRowHeight($rowHeight);

                $row++;
                $no++;
            }
        }

        // 4. Baris Total Standar (Double Border Bawah Standar Akuntansi)
        $sheet->mergeCells('A'.$row.':E'.$row);
        $sheet->setCellValue('A'.$row, 'TOTAL PEGAWAI TERDAFTAR :');
        $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A'.$row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('14532D');

        if ($totalDivisi > 0) {
            $sheet->setCellValue('F'.$row, '=SUM(F5:F'.($row - 1).')');
        } else {
            $sheet->setCellValue('F'.$row, 0);
        }
        $sheet->getStyle('F'.$row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('14532D');
        $sheet->getStyle('F'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('G'.$row, '-');
        $sheet->getStyle('G'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('G'.$row)->getFont()->setSize(10)->getColor()->setRGB('94A3B8');

        // Styling latar dan border baris total
        $sheet->getStyle('A'.$row.':G'.$row)->applyFromArray([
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
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(24);
        $sheet->getColumnDimension('E')->setWidth(14);
        $sheet->getColumnDimension('F')->setWidth(18);
        $sheet->getColumnDimension('G')->setWidth(52);

        $filename = 'data_divisi_'.date('Y-m-d_His').'.xlsx';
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
