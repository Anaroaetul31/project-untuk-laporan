<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Setting;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $currentEmployee = Employee::where('email', Auth::user()->email)->first();
        $isAdmin = Auth::user()?->isHrd() ?? false;

        $employees = Employee::orderBy('full_name')->get();

        // Pegawai biasa hanya melihat riwayat pengajuan cutinya sendiri
        if ($isAdmin) {
            $requests = LeaveRequest::with('employee')->latest()->get();
        } else {
            $requests = $currentEmployee
                ? LeaveRequest::with('employee')->where('employee_id', $currentEmployee->id)->latest()->get()
                : collect();
        }

        $activeRequest = $requests->firstWhere('status', 'menunggu');

        $counts = [
            'semua' => $requests->count(),
            'disetujui' => $requests->where('status', 'disetujui')->count(),
            'menunggu' => $requests->where('status', 'menunggu')->count(),
            'ditolak' => $requests->where('status', 'ditolak')->count(),
        ];

        // Pegawai yang sedang/akan cuti dalam 30 hari ke depan (sudah disetujui)
        $upcomingLeaves = LeaveRequest::with('employee')
            ->where('status', 'disetujui')
            ->whereDate('tanggal_selesai', '>=', today())
            ->whereDate('tanggal_mulai', '<=', today()->addDays(30))
            ->orderBy('tanggal_mulai')
            ->take(5)
            ->get();

        $remainingLeave = $currentEmployee?->remainingAnnualLeave();
        $quota = $currentEmployee ? (int) $currentEmployee->annual_leave_quota : 12;
        $usedLeave = $currentEmployee ? $currentEmployee->leaveRequests()->where('jenis_cuti', 'tahunan')->whereIn('status', ['menunggu', 'disetujui'])->whereYear('tanggal_mulai', now()->year)->sum('jumlah_hari') : 0;
        $sickLeave = $currentEmployee ? $currentEmployee->leaveRequests()->where('jenis_cuti', 'sakit')->whereIn('status', ['menunggu', 'disetujui'])->whereYear('tanggal_mulai', now()->year)->sum('jumlah_hari') : 0;
        $isAdmin = (Auth::user()?->isHrd() || ($currentEmployee && in_array(strtolower($currentEmployee->role), ['manager', 'admin', 'super_admin', 'hrd'])));

        // Jika admin/hrd, berikan semua pengajuan yang sedang menunggu
        $allRequests = $isAdmin ? LeaveRequest::with('employee')->latest()->get() : collect();

        return view('cuti.index', compact(
            'employees', 'requests', 'activeRequest', 'counts', 'upcomingLeaves', 'currentEmployee', 'remainingLeave', 'quota', 'usedLeave', 'sickLeave', 'isAdmin', 'allRequests'
        ));
    }

    public function kelola(Request $request)
    {
        $currentEmployee = Employee::where('email', Auth::user()?->email)->first();
        $isAdmin = true; // Halaman dalam grup /hrd memiliki hak akses pengelolaan cuti

        $query = LeaveRequest::with('employee');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_pengajuan', 'like', "%{$search}%")
                    ->orWhere('alasan', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($eq) use ($search) {
                        $eq->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_code', 'like', "%{$search}%")
                            ->orWhere('position', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $allRequests = $query->latest()->paginate(10)->appends($request->query());

        return view('cuti.kelola', compact('allRequests', 'isAdmin', 'currentEmployee'));
    }

    /**
     * Export data pengajuan cuti ke Excel (.xlsx) standar korporat eksekutif rapi dan mudah dibaca
     */
    public function export(Request $request)
    {
        $query = LeaveRequest::with('employee');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_pengajuan', 'like', "%{$search}%")
                    ->orWhere('alasan', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($eq) use ($search) {
                        $eq->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_code', 'like', "%{$search}%")
                            ->orWhere('position', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->latest()->get();
        $totalRequests = $requests->count();
        $countDisetujui = $requests->where('status', 'disetujui')->count();
        $countMenunggu = $requests->where('status', 'menunggu')->count();
        $countDitolak = $requests->where('status', 'ditolak')->count();
        $totalHariCuti = $requests->sum('jumlah_hari');

        $setting = Setting::first();
        $namaPerusahaan = $setting->nama_kantor ?? 'PT Akses Digital Nusantara';

        $spreadsheet = new Spreadsheet;
        $spreadsheet->getDefaultStyle()->getFont()->setName('Segoe UI')->setSize(10);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Persetujuan Cuti');
        $sheet->setShowGridLines(true);

        // Atur zoom 85% agar seluruh kolom tampil lapang & langsung terbaca tanpa scroll horizontal
        $sheet->getSheetView()->setZoomScale(85);

        // Page setup landscape A4
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);

        // 1. Judul Dokumen Standar Laporan Eksekutif
        $sheet->setCellValue('A1', 'LAPORAN PENGAJUAN & PERSETUJUAN CUTI KARYAWAN');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(15)->getColor()->setRGB('11763E');
        $sheet->getRowDimension(1)->setRowHeight(24);

        $tanggalUnduh = Carbon::now()->locale('id')->translatedFormat('d F Y, H:i').' WIB';
        $filterKeterangan = '';
        if ($request->filled('status')) {
            $filterKeterangan .= '  •  Filter Status: '.ucfirst($request->status);
        }
        if ($request->filled('search')) {
            $filterKeterangan .= '  •  Pencarian: "'.$request->search.'"';
        }

        $sheet->setCellValue('A2', $namaPerusahaan.'  •  Tanggal Unduh: '.$tanggalUnduh.$filterKeterangan);
        $sheet->getStyle('A2')->getFont()->setSize(9.5)->getColor()->setRGB('64748B');
        $sheet->getRowDimension(2)->setRowHeight(18);

        // Baris pemisah
        $sheet->getRowDimension(3)->setRowHeight(8);

        // 2. Kartu Ringkasan Eksekutif (KPI Cards Baris 4-5)
        $cardBorder = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'E2E8F0'],
                ],
            ],
        ];

        // Card 1: Total Pengajuan
        $sheet->mergeCells('A4:B4');
        $sheet->mergeCells('A5:B5');
        $sheet->setCellValue('A4', 'TOTAL PENGAJUAN');
        $sheet->setCellValue('A5', $totalRequests.' Berkas');
        $sheet->getStyle('A4')->getFont()->setSize(8)->setBold(true)->getColor()->setRGB('64748B');
        $sheet->getStyle('A5')->getFont()->setSize(13)->setBold(true)->getColor()->setRGB('0F172A');
        $sheet->getStyle('A4:B5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A4:B5')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
        ]);
        $sheet->getStyle('A4:B5')->applyFromArray($cardBorder);

        // Card 2: Disetujui
        $sheet->mergeCells('C4:D4');
        $sheet->mergeCells('C5:D5');
        $sheet->setCellValue('C4', 'DISETUJUI');
        $sheet->setCellValue('C5', $countDisetujui.' Pengajuan');
        $sheet->getStyle('C4')->getFont()->setSize(8)->setBold(true)->getColor()->setRGB('15803D');
        $sheet->getStyle('C5')->getFont()->setSize(13)->setBold(true)->getColor()->setRGB('15803D');
        $sheet->getStyle('C4:D5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('C4:D5')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FDF4']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'BBF7D0']]],
        ]);

        // Card 3: Menunggu
        $sheet->mergeCells('E4:F4');
        $sheet->mergeCells('E5:F5');
        $sheet->setCellValue('E4', 'MENUNGGU TINDAKAN');
        $sheet->setCellValue('E5', $countMenunggu.' Antrean');
        $sheet->getStyle('E4')->getFont()->setSize(8)->setBold(true)->getColor()->setRGB('B45309');
        $sheet->getStyle('E5')->getFont()->setSize(13)->setBold(true)->getColor()->setRGB('B45309');
        $sheet->getStyle('E4:F5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('E4:F5')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFFBEB']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FDE68A']]],
        ]);

        // Card 4: Ditolak
        $sheet->mergeCells('G4:H4');
        $sheet->mergeCells('G5:H5');
        $sheet->setCellValue('G4', 'DITOLAK');
        $sheet->setCellValue('G5', $countDitolak.' Berkas');
        $sheet->getStyle('G4')->getFont()->setSize(8)->setBold(true)->getColor()->setRGB('B91C1C');
        $sheet->getStyle('G5')->getFont()->setSize(13)->setBold(true)->getColor()->setRGB('B91C1C');
        $sheet->getStyle('G4:H5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('G4:H5')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF2F2']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FECACA']]],
        ]);

        // Card 5: Total Hari Cuti
        $sheet->mergeCells('I4:L4');
        $sheet->mergeCells('I5:L5');
        $sheet->setCellValue('I4', 'TOTAL DURASI CUTI');
        $sheet->setCellValue('I5', $totalHariCuti.' Hari Kerja');
        $sheet->getStyle('I4')->getFont()->setSize(8)->setBold(true)->getColor()->setRGB('0369A1');
        $sheet->getStyle('I5')->getFont()->setSize(13)->setBold(true)->getColor()->setRGB('0369A1');
        $sheet->getStyle('I4:L5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('I4:L5')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0F9FF']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'BAE6FD']]],
        ]);

        $sheet->getRowDimension(4)->setRowHeight(16);
        $sheet->getRowDimension(5)->setRowHeight(22);
        $sheet->getRowDimension(6)->setRowHeight(10); // Spacing sebelum tabel

        // 3. Header Tabel Standar
        $headers = [
            'A7' => 'No',
            'B7' => 'Kode Pengajuan',
            'C7' => 'NIK / ID Pegawai',
            'D7' => 'Nama Karyawan',
            'E7' => 'Divisi',
            'F7' => 'Jabatan',
            'G7' => 'Jenis Cuti',
            'H7' => 'Tanggal Mulai',
            'I7' => 'Tanggal Selesai',
            'J7' => 'Durasi Cuti',
            'K7' => 'Status',
            'L7' => 'Alasan Pengajuan',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $headerColor = '11763E'; // Brand corporate green
        $sheet->getStyle('A7:L7')->applyFromArray([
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
                    'color' => ['rgb' => '0E5C31'],
                ],
            ],
        ]);

        $sheet->getStyle('D7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('E7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('F7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('L7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getRowDimension(7)->setRowHeight(28);

        // Freeze baris header agar tetap terlihat saat scroll data
        $sheet->freezePane('A8');

        // 4. Baris Data (Tampilan Bersih, Jelas, & Ber-Badge Warna)
        $row = 8;
        $no = 1;

        $borderGrid = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'E2E8F0'],
                ],
            ],
        ];

        if ($totalRequests === 0) {
            $sheet->mergeCells('A8:L8');
            $sheet->setCellValue('A8', 'Belum ada data pengajuan cuti yang sesuai dengan filter pencarian.');
            $sheet->getStyle('A8')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A8')->getFont()->setItalic(true)->setSize(10)->getColor()->setRGB('64748B');
            $sheet->getStyle('A8:L8')->applyFromArray($borderGrid);
            $sheet->getRowDimension(8)->setRowHeight(28);
            $row = 9;
        } else {
            foreach ($requests as $item) {
                $isZebra = ($no % 2 === 0);
                $emp = $item->employee;

                $sheet->setCellValue('A'.$row, $no);
                $sheet->setCellValue('B'.$row, $item->kode_pengajuan);
                $sheet->setCellValue('C'.$row, $emp ? ($emp->employee_code ?: ('AD-'.$emp->id)) : '-');
                $sheet->setCellValue('D'.$row, $emp ? $emp->full_name : 'Karyawan');
                $sheet->setCellValue('E'.$row, $emp ? ($emp->department ?: '-') : '-');
                $sheet->setCellValue('F'.$row, $emp ? ($emp->position ?: '-') : '-');
                $sheet->setCellValue('G'.$row, $item->jenis_label);
                $sheet->setCellValue('H'.$row, $item->tanggal_mulai ? Carbon::parse($item->tanggal_mulai)->format('d/m/Y') : '-');
                $sheet->setCellValue('I'.$row, $item->tanggal_selesai ? Carbon::parse($item->tanggal_selesai)->format('d/m/Y') : '-');
                $sheet->setCellValue('J'.$row, (int) $item->jumlah_hari);
                $sheet->setCellValue('K'.$row, $item->status_label);
                $sheet->setCellValue('L'.$row, $item->alasan ?: '-');

                // Alignment & Formatting
                $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('C'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('D'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('E'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('F'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('G'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('H'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('I'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('J'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('J'.$row)->getNumberFormat()->setFormatCode('#,##0" Hari"');
                $sheet->getStyle('K'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('L'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setWrapText(true);

                // Font & Grid Borders
                $sheet->getStyle('A'.$row.':L'.$row)->getFont()->setSize(9.5)->getColor()->setRGB('1E293B');
                $sheet->getStyle('B'.$row)->getFont()->setBold(true);
                $sheet->getStyle('D'.$row)->getFont()->setBold(true);
                $sheet->getStyle('J'.$row)->getFont()->setBold(true);

                // Badge Status Warna Bersih
                if ($item->status === 'disetujui') {
                    $sheet->getStyle('K'.$row)->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['rgb' => '15803D']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DCFCE7']],
                    ]);
                } elseif ($item->status === 'ditolak') {
                    $sheet->getStyle('K'.$row)->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['rgb' => 'B91C1C']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']],
                    ]);
                } else {
                    $sheet->getStyle('K'.$row)->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['rgb' => 'B45309']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF3C7']],
                    ]);
                }

                // Zebra Striping Lembut (Slate Soft)
                if ($isZebra) {
                    $sheet->getStyle('A'.$row.':J'.$row)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('F8FAFC');
                    $sheet->getStyle('L'.$row)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('F8FAFC');
                }

                // Dynamic row height based on text length to prevent text clipping
                $alasanLen = mb_strlen($item->alasan ?? '');
                $lineCount = max(1, (int) ceil($alasanLen / 35));
                $rowHeight = $lineCount > 1 ? ($lineCount * 17 + 8) : 26;

                $sheet->getStyle('A'.$row.':L'.$row)->applyFromArray($borderGrid);
                $sheet->getStyle('A'.$row.':L'.$row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getRowDimension($row)->setRowHeight($rowHeight);

                $row++;
                $no++;
            }
        }

        // 5. Baris Total (Elegan & Jelas)
        $sheet->mergeCells('A'.$row.':I'.$row);
        $sheet->setCellValue('A'.$row, 'TOTAL DURASI CUTI :');
        $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A'.$row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('11763E');

        if ($totalRequests > 0) {
            $sheet->setCellValue('J'.$row, '=SUM(J8:J'.($row - 1).')');
        } else {
            $sheet->setCellValue('J'.$row, 0);
        }
        $sheet->getStyle('J'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('J'.$row)->getNumberFormat()->setFormatCode('#,##0" Hari"');
        $sheet->getStyle('J'.$row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('11763E');

        $sheet->mergeCells('K'.$row.':L'.$row);
        $sheet->setCellValue('K'.$row, 'Total: '.$totalRequests.' Pengajuan ('.$countDisetujui.' Disetujui, '.$countMenunggu.' Menunggu)');
        $sheet->getStyle('K'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('K'.$row)->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('475569');

        $sheet->getStyle('A'.$row.':L'.$row)->applyFromArray([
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
                'bottom' => ['borderStyle' => Border::BORDER_DOUBLE, 'color' => ['rgb' => '11763E']],
            ],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(26);

        // 6. Lebar Kolom Proporsional & Pas
        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(18);
        $sheet->getColumnDimension('C')->setWidth(16);
        $sheet->getColumnDimension('D')->setWidth(24);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(18);
        $sheet->getColumnDimension('G')->setWidth(16);
        $sheet->getColumnDimension('H')->setWidth(14);
        $sheet->getColumnDimension('I')->setWidth(14);
        $sheet->getColumnDimension('J')->setWidth(14);
        $sheet->getColumnDimension('K')->setWidth(15);
        $sheet->getColumnDimension('L')->setWidth(35);

        $filename = 'laporan_persetujuan_cuti_'.date('Y-m-d_His').'.xlsx';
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

    public function store(Request $request)
    {
        $currentEmployee = Employee::where('email', Auth::user()?->email)->first();
        if ($currentEmployee && ! $request->filled('employee_id')) {
            $request->merge(['employee_id' => $currentEmployee->id]);
        }

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:pegawai,id'],
            'jenis_cuti' => ['required', Rule::in(array_keys(LeaveRequest::JENIS))],
            'keterangan_jenis' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date', 'after:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'alasan' => ['required', 'string', 'max:500'],
            'lampiran' => [
                Rule::requiredIf(in_array($request->jenis_cuti, ['menikah', 'sakit'])),
                'nullable',
            ],
            'lampiran.*' => ['file', 'mimes:pdf,png,jpg,jpeg', 'max:5120'],
        ], [
            'employee_id.required' => 'Silakan pilih pegawai yang mengajukan cuti.',
            'jenis_cuti.required' => 'Silakan pilih kategori cuti.',
            'tanggal_mulai.required' => 'Tanggal mulai cuti wajib diisi.',
            'tanggal_mulai.after' => 'Pengajuan cuti/izin tidak dapat dilakukan untuk hari ini atau tanggal sebelumnya (minimal mulai besok).',
            'tanggal_selesai.required' => 'Tanggal selesai cuti wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'alasan.required' => 'Alasan cuti wajib diisi.',
            'alasan.max' => 'Alasan cuti maksimal 500 karakter.',
            'lampiran.required' => 'Berkas pendukung wajib dilampirkan untuk cuti menikah atau sakit.',
            'lampiran.*.mimes' => 'Setiap berkas harus berformat PDF, PNG, atau JPG.',
            'lampiran.*.max' => 'Ukuran setiap berkas maksimal 5 MB.',
        ]);

        $days = $this->countWorkingDays($validated['tanggal_mulai'], $validated['tanggal_selesai']);

        if ($days < 1) {
            return back()->withInput()->withErrors(['tanggal_mulai' => 'Rentang tanggal yang dipilih tidak mengandung hari kerja (Senin–Jumat).']);
        }

        $employee = Employee::findOrFail($validated['employee_id']);

        if ($validated['jenis_cuti'] === 'tahunan' && $days > $employee->remainingAnnualLeave()) {
            return back()->withInput()->withErrors([
                'tanggal_selesai' => "Sisa cuti tahunan {$employee->full_name} hanya {$employee->remainingAnnualLeave()} hari, sedangkan pengajuan {$days} hari.",
            ]);
        }

        $uploadedPaths = [];
        if ($request->hasFile('lampiran')) {
            $files = is_array($request->file('lampiran')) ? $request->file('lampiran') : [$request->file('lampiran')];
            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    $uploadedPaths[] = $file->store('lampiran-cuti', 'public');
                }
            }
        }

        $lampiranValue = count($uploadedPaths) === 1
            ? $uploadedPaths[0]
            : (count($uploadedPaths) > 1 ? json_encode($uploadedPaths) : null);

        LeaveRequest::create([
            'kode_pengajuan' => $this->generateCode(),
            'employee_id' => $employee->id,
            'diajukan_oleh' => Auth::id(),
            'jenis_cuti' => $validated['jenis_cuti'],
            'keterangan_jenis' => $validated['keterangan_jenis'] ?? null,
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'jumlah_hari' => $days,
            'alasan' => $validated['alasan'],
            'lampiran' => $lampiranValue,
            'status' => 'menunggu',
            'diproses_oleh' => null,
            'diproses_pada' => null,
            'catatan_persetujuan' => null,
        ]);

        return redirect()->route('cuti.index')->with('success', 'Pengajuan cuti berhasil diajukan dan menunggu persetujuan.');
    }

    public function approve(Request $request, LeaveRequest $leave)
    {
        return $this->process($request, $leave, 'disetujui', 'Pengajuan cuti telah disetujui.');
    }

    public function reject(Request $request, LeaveRequest $leave)
    {
        return $this->process($request, $leave, 'ditolak', 'Pengajuan cuti telah ditolak.');
    }

    public function resetStatus(Request $request, LeaveRequest $leave)
    {
        $leave->update([
            'status' => 'menunggu',
            'catatan_persetujuan' => null,
            'diproses_oleh' => null,
            'diproses_pada' => null,
        ]);

        return back()->with('success', 'Status pengajuan cuti berhasil dikembalikan ke status Menunggu.');
    }

    public function destroy(LeaveRequest $leave)
    {
        $currentEmployee = Employee::where('email', Auth::user()?->email)->first();
        $canDelete = (Auth::user()?->isHrd()) || ($currentEmployee && $leave->employee_id === $currentEmployee->id);

        if (! $canDelete) {
            return back()->with('error', 'Anda tidak memiliki hak akses untuk membatalkan pengajuan cuti ini.');
        }

        if ($leave->status !== 'menunggu') {
            return back()->with('error', 'Hanya pengajuan yang masih menunggu yang dapat dibatalkan.');
        }

        if ($leave->lampiran) {
            foreach ($leave->lampiran_list as $filePath) {
                Storage::disk('public')->delete($filePath);
            }
        }

        $leave->delete();

        return back()->with('success', 'Pengajuan cuti berhasil dibatalkan.');
    }

    private function process(Request $request, LeaveRequest $leave, string $status, string $message)
    {
        if ($leave->status === $status) {
            return back()->with('info', "Pengajuan ini sudah berstatus {$status}.");
        }

        $leave->update([
            'status' => $status,
            'catatan_persetujuan' => $request->input('catatan_persetujuan'),
            'diproses_oleh' => Auth::id(),
            'diproses_pada' => now(),
        ]);

        return back()->with('success', $message);
    }

    private function countWorkingDays(string $start, string $end): int
    {
        return collect(CarbonPeriod::create(Carbon::parse($start), Carbon::parse($end)))
            ->filter(fn (Carbon $date) => ! $date->isWeekend())
            ->count();
    }

    private function generateCode(): string
    {
        $prefix = 'CT-'.now()->format('Ym').'-';
        $last = LeaveRequest::where('kode_pengajuan', 'like', $prefix.'%')->max('kode_pengajuan');
        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
