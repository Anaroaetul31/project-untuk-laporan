<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RekapAbsensiController extends Controller
{
    /**
     * Menampilkan rekap absensi dengan filter fleksibel (harian & rentang tanggal)
     */
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', $request->input('date', date('Y-m-d')));
        $endDate = $request->input('end_date', $startDate);

        $query = Attendance::with('employee')
            ->whereBetween('date', [$startDate, $endDate]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('department')) {
            $dept = $request->department;
            $query->whereHas('employee', function ($q) use ($dept) {
                $q->where('department', $dept);
            });
        }

        // Metrik Ringkasan (dihitung dari keseluruhan query tanpa limit pagination)
        $totalHadir = (clone $query)->where('status', 'hadir')->count();
        $totalTerlambat = (clone $query)->where('status', 'terlambat')->count();
        $totalPresensi = (clone $query)->count();
        $totalPegawai = Employee::count();

        $attendances = $query->orderBy('date', 'desc')
            ->orderBy('clock_in_time', 'desc')
            ->paginate(10)
            ->appends($request->query());

        // Ambil daftar departemen untuk filter dropdown
        $departments = Employee::distinct()->pluck('department')->filter()->values();

        return view('hrd.rekap-absensi', compact(
            'attendances',
            'startDate',
            'endDate',
            'totalHadir',
            'totalTerlambat',
            'totalPresensi',
            'totalPegawai',
            'departments'
        ));
    }

    /**
     * Export rekap absensi ke format Excel / CSV
     */
    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date', $request->input('date', date('Y-m-d')));
        $endDate = $request->input('end_date', $startDate);

        $query = Attendance::with('employee')
            ->whereBetween('date', [$startDate, $endDate]);

        $employee = null;
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
            $employee = Employee::find($request->employee_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('department')) {
            $dept = $request->department;
            $query->whereHas('employee', function ($q) use ($dept) {
                $q->where('department', $dept);
            });
        }

        $attendances = $query->orderBy('date', 'asc')
            ->orderBy('clock_in_time', 'asc')
            ->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setShowGridLines(true);

        // Styling Palette
        $headerColor = 'FF107569';
        $borderThin = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FFCBD5E1'],
                ],
            ],
        ];

        if ($employee) {
            $sheet->setTitle('Rekap Presensi');

            // 1. Judul & Perusahaan
            $sheet->setCellValue('A1', 'REKAPITULASI PRESENSI KARYAWAN');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setARGB('FF065F46');

            $sheet->setCellValue('A2', 'PT AKSES DIGITAL NUSANTARA');
            $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12)->getColor()->setARGB('FF334155');

            // 2. Metadata Karyawan
            $periodeText = Carbon::parse($startDate)->translatedFormat('d F Y').' s/d '.Carbon::parse($endDate)->translatedFormat('d F Y');
            $metaData = [
                ['Nama Karyawan', ': '.$employee->full_name],
                ['ID Pegawai', ': '.($employee->employee_code ?? '-')],
                ['Jabatan', ': '.($employee->position ?? '-')],
                ['Divisi', ': '.($employee->department ?? '-')],
                ['Periode', ': '.$periodeText],
                ['Tanggal Unduh', ': '.Carbon::now()->translatedFormat('d F Y, H:i').' WIB'],
            ];

            $currRow = 4;
            foreach ($metaData as $meta) {
                $sheet->setCellValue('A'.$currRow, $meta[0]);
                $sheet->setCellValue('B'.$currRow, $meta[1]);
                $sheet->getStyle('A'.$currRow)->getFont()->setBold(true)->getColor()->setARGB('FF475569');
                if ($meta[0] === 'Nama Karyawan') {
                    $sheet->getStyle('B'.$currRow)->getFont()->setBold(true);
                }
                $currRow++;
            }

            // 3. Header Tabel
            $currRow += 1;
            $tableHeaderRow = $currRow;
            $headers = ['No', 'Tanggal', 'Hari', 'Jam Masuk', 'Jam Pulang', 'Status Kehadiran'];
            $cols = ['A', 'B', 'C', 'D', 'E', 'F'];
            foreach ($headers as $idx => $h) {
                $sheet->setCellValue($cols[$idx].$tableHeaderRow, $h);
            }

            $sheet->getStyle("A{$tableHeaderRow}:F{$tableHeaderRow}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 10],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => $headerColor],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => 'FF0D5F55'],
                    ],
                ],
            ]);
            $sheet->getRowDimension($tableHeaderRow)->setRowHeight(26);

            // 4. Data Rows
            $currRow++;
            $dataStartRow = $currRow;
            $no = 1;
            $tepatCount = 0;
            $terlambatCount = 0;

            foreach ($attendances as $row) {
                $hari = Carbon::parse($row->date)->locale('id')->translatedFormat('l');
                $tgl = Carbon::parse($row->date)->format('d/m/Y');
                $isTerlambat = ($row->status === 'terlambat');
                if ($row->status === 'hadir') {
                    $tepatCount++;
                }
                if ($row->status === 'terlambat') {
                    $terlambatCount++;
                }

                $statusText = $row->status === 'hadir' ? 'Tepat Waktu' : ($isTerlambat ? 'Terlambat' : ucfirst($row->status));
                $jamMasuk = $row->clock_in_time ? substr($row->clock_in_time, 0, 5).' WIB' : '-';
                $jamPulang = $row->clock_out_time ? substr($row->clock_out_time, 0, 5).' WIB' : 'Belum Checkout';

                $sheet->setCellValue('A'.$currRow, $no++);
                $sheet->setCellValueExplicit('B'.$currRow, $tgl, DataType::TYPE_STRING);
                $sheet->setCellValue('C'.$currRow, $hari);
                $sheet->setCellValue('D'.$currRow, $jamMasuk);
                $sheet->setCellValue('E'.$currRow, $jamPulang);
                $sheet->setCellValue('F'.$currRow, $statusText);

                $sheet->getStyle("A{$currRow}:E{$currRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A{$currRow}:F{$currRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getRowDimension($currRow)->setRowHeight(20);

                // Badge Status
                $badge = [
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ];
                if ($row->status === 'hadir') {
                    $badge['font']['color'] = ['argb' => 'FF065F46'];
                    $badge['fill'] = ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFD1FAE5']];
                } elseif ($isTerlambat) {
                    $badge['font']['color'] = ['argb' => 'FF991B1B'];
                    $badge['fill'] = ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFEE2E2']];
                }
                $sheet->getStyle('F'.$currRow)->applyFromArray($badge);

                $currRow++;
            }

            $lastDataRow = $currRow - 1;
            if ($lastDataRow >= $dataStartRow) {
                $sheet->getStyle("A{$tableHeaderRow}:F{$lastDataRow}")->applyFromArray($borderThin);
            }

            // 5. Total Kehadiran Ringkasan Box
            $currRow += 1;
            $sheet->setCellValue('A'.$currRow, 'Total Kehadiran:');
            $sheet->setCellValue('B'.$currRow, count($attendances)." Hari (Tepat Waktu: {$tepatCount}, Terlambat: {$terlambatCount})");
            $sheet->mergeCells("B{$currRow}:F{$currRow}");
            $sheet->getStyle("A{$currRow}:F{$currRow}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FF065F46']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFECFDF5']],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => 'FFA7F3D0'],
                    ],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension($currRow)->setRowHeight(22);

            // Lebar Kolom
            $sheet->getColumnDimension('A')->setWidth(8);
            $sheet->getColumnDimension('B')->setWidth(18);
            $sheet->getColumnDimension('C')->setWidth(15);
            $sheet->getColumnDimension('D')->setWidth(16);
            $sheet->getColumnDimension('E')->setWidth(18);
            $sheet->getColumnDimension('F')->setWidth(20);

            $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $employee->full_name);
            $filename = 'rekap_presensi_'.$safeName.'_'.$startDate.'_sd_'.$endDate.'.xlsx';
        } else {
            // Rekap Seluruh Karyawan
            $sheet->setTitle('Rekap Seluruh Karyawan');

            $sheet->setCellValue('A1', 'REKAPITULASI PRESENSI SELURUH KARYAWAN');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setARGB('FF065F46');

            $sheet->setCellValue('A2', 'PT AKSES DIGITAL NUSANTARA');
            $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12)->getColor()->setARGB('FF334155');

            $periodeText = Carbon::parse($startDate)->translatedFormat('d F Y').' s/d '.Carbon::parse($endDate)->translatedFormat('d F Y');
            $sheet->setCellValue('A4', 'Periode');
            $sheet->setCellValue('B4', ': '.$periodeText);
            $sheet->setCellValue('A5', 'Tanggal Unduh');
            $sheet->setCellValue('B5', ': '.Carbon::now()->translatedFormat('d F Y, H:i').' WIB');
            $sheet->setCellValue('A6', 'Total Data');
            $sheet->setCellValue('B6', ': '.count($attendances).' Catatan Presensi');
            $sheet->getStyle('A4:A6')->getFont()->setBold(true)->getColor()->setARGB('FF475569');

            $tableHeaderRow = 8;
            $headers = ['No', 'ID Pegawai', 'Nama Karyawan', 'Jabatan', 'Divisi', 'Tanggal', 'Hari', 'Jam Masuk', 'Jam Pulang', 'Status Kehadiran'];
            $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
            foreach ($headers as $idx => $h) {
                $sheet->setCellValue($cols[$idx].$tableHeaderRow, $h);
            }

            $sheet->getStyle("A{$tableHeaderRow}:J{$tableHeaderRow}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 10],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => $headerColor],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => 'FF0D5F55'],
                    ],
                ],
            ]);
            $sheet->getRowDimension($tableHeaderRow)->setRowHeight(26);

            $currRow = $tableHeaderRow + 1;
            $dataStartRow = $currRow;
            $no = 1;

            foreach ($attendances as $row) {
                $emp = $row->employee;
                $hari = Carbon::parse($row->date)->locale('id')->translatedFormat('l');
                $tgl = Carbon::parse($row->date)->format('d/m/Y');
                $isTerlambat = ($row->status === 'terlambat');
                $statusText = $row->status === 'hadir' ? 'Tepat Waktu' : ($isTerlambat ? 'Terlambat' : ucfirst($row->status));
                $jamMasuk = $row->clock_in_time ? substr($row->clock_in_time, 0, 5).' WIB' : '-';
                $jamPulang = $row->clock_out_time ? substr($row->clock_out_time, 0, 5).' WIB' : 'Belum Checkout';

                $sheet->setCellValue('A'.$currRow, $no++);
                $sheet->setCellValueExplicit('B'.$currRow, $emp ? $emp->employee_code : '-', DataType::TYPE_STRING);
                $sheet->setCellValue('C'.$currRow, $emp ? $emp->full_name : '-');
                $sheet->setCellValue('D'.$currRow, $emp ? $emp->position : '-');
                $sheet->setCellValue('E'.$currRow, $emp ? $emp->department : '-');
                $sheet->setCellValueExplicit('F'.$currRow, $tgl, DataType::TYPE_STRING);
                $sheet->setCellValue('G'.$currRow, $hari);
                $sheet->setCellValue('H'.$currRow, $jamMasuk);
                $sheet->setCellValue('I'.$currRow, $jamPulang);
                $sheet->setCellValue('J'.$currRow, $statusText);

                $sheet->getStyle("A{$currRow}:B{$currRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("F{$currRow}:I{$currRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A{$currRow}:J{$currRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getRowDimension($currRow)->setRowHeight(20);

                $badge = [
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ];
                if ($row->status === 'hadir') {
                    $badge['font']['color'] = ['argb' => 'FF065F46'];
                    $badge['fill'] = ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFD1FAE5']];
                } elseif ($isTerlambat) {
                    $badge['font']['color'] = ['argb' => 'FF991B1B'];
                    $badge['fill'] = ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFEE2E2']];
                }
                $sheet->getStyle('J'.$currRow)->applyFromArray($badge);

                $currRow++;
            }

            $lastDataRow = $currRow - 1;
            if ($lastDataRow >= $dataStartRow) {
                $sheet->getStyle("A{$tableHeaderRow}:J{$lastDataRow}")->applyFromArray($borderThin);
            }

            $sheet->getColumnDimension('A')->setWidth(8);
            $sheet->getColumnDimension('B')->setWidth(16);
            $sheet->getColumnDimension('C')->setWidth(26);
            $sheet->getColumnDimension('D')->setWidth(18);
            $sheet->getColumnDimension('E')->setWidth(18);
            $sheet->getColumnDimension('F')->setWidth(16);
            $sheet->getColumnDimension('G')->setWidth(14);
            $sheet->getColumnDimension('H')->setWidth(16);
            $sheet->getColumnDimension('I')->setWidth(18);
            $sheet->getColumnDimension('J')->setWidth(20);

            $filename = 'rekap_absensi_'.$startDate.'_sd_'.$endDate.'.xlsx';
        }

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

    /**
     * Tampilan cetak / Export PDF Resmi Rekap Absensi
     */
    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date', $request->input('date', date('Y-m-d')));
        $endDate = $request->input('end_date', $startDate);

        $query = Attendance::with('employee')
            ->whereBetween('date', [$startDate, $endDate]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('department')) {
            $dept = $request->department;
            $query->whereHas('employee', function ($q) use ($dept) {
                $q->where('department', $dept);
            });
        }

        $attendances = $query->orderBy('date', 'asc')
            ->orderBy('clock_in_time', 'asc')
            ->get();

        $totalHadir = $attendances->where('status', 'hadir')->count();
        $totalTerlambat = $attendances->where('status', 'terlambat')->count();
        $totalPresensi = $attendances->count();

        return view('hrd.rekap-absensi-cetak', compact(
            'attendances',
            'startDate',
            'endDate',
            'totalHadir',
            'totalTerlambat',
            'totalPresensi'
        ));
    }
}
