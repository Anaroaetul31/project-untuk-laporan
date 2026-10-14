<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;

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

        if ($employee) {
            $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $employee->full_name);
            $filename = 'rekap_presensi_'.$safeName.'_'.$startDate.'_sd_'.$endDate.'.csv';
        } else {
            $filename = 'rekap_absensi_'.$startDate.'_sd_'.$endDate.'.csv';
        }

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($attendances, $startDate, $endDate, $employee) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM untuk Microsoft Excel
            fwrite($file, chr(0xEF).chr(0xBB).chr(0xBF));
            // Instruksi delimiter khusus Microsoft Excel agar otomatis terbagi rapi ke kolom A, B, C, D, ...
            fwrite($file, "sep=;\r\n");

            if ($employee) {
                // Header Profil Karyawan (Sederhana & Mudah Dibaca)
                fputcsv($file, ['REKAPITULASI PRESENSI KARYAWAN'], ';');
                fputcsv($file, ['PT AKSES DIGITAL NUSANTARA'], ';');
                fputcsv($file, [], ';');
                fputcsv($file, ['Nama Karyawan', $employee->full_name], ';');
                fputcsv($file, ['ID Pegawai', $employee->employee_code ?? '-'], ';');
                fputcsv($file, ['Jabatan', $employee->position ?? '-'], ';');
                fputcsv($file, ['Divisi', $employee->department ?? '-'], ';');
                $periodeText = Carbon::parse($startDate)->format('d/m/Y').' s/d '.Carbon::parse($endDate)->format('d/m/Y');
                fputcsv($file, ['Periode', $periodeText], ';');
                fputcsv($file, ['Tanggal Unduh', date('d/m/Y H:i').' WIB'], ';');
                fputcsv($file, [], ';');

                // Header Kolom Tabel yang Simpel & Jelas
                fputcsv($file, [
                    'No',
                    'Tanggal',
                    'Hari',
                    'Jam Masuk',
                    'Jam Pulang',
                    'Status',
                ], ';');

                $no = 1;
                foreach ($attendances as $row) {
                    $hari = Carbon::parse($row->date)->locale('id')->translatedFormat('l');
                    $statusText = match ($row->status) {
                        'hadir' => 'Tepat Waktu',
                        'terlambat' => 'Terlambat',
                        default => ucfirst($row->status),
                    };

                    fputcsv($file, [
                        $no++,
                        Carbon::parse($row->date)->format('d/m/Y'),
                        $hari,
                        $row->clock_in_time ? substr($row->clock_in_time, 0, 5).' WIB' : '-',
                        $row->clock_out_time ? substr($row->clock_out_time, 0, 5).' WIB' : 'Belum Checkout',
                        $statusText,
                    ], ';');
                }
            } else {
                fputcsv($file, ['REKAPITULASI PRESENSI SELURUH KARYAWAN'], ';');
                fputcsv($file, ['PT AKSES DIGITAL NUSANTARA'], ';');
                fputcsv($file, [], ';');
                fputcsv($file, ['Periode', Carbon::parse($startDate)->format('d/m/Y').' s/d '.Carbon::parse($endDate)->format('d/m/Y')], ';');
                fputcsv($file, ['Tanggal Unduh', date('d/m/Y H:i').' WIB'], ';');
                fputcsv($file, [], ';');

                // Header Tabel Umum
                fputcsv($file, [
                    'No',
                    'ID Pegawai',
                    'Nama Karyawan',
                    'Jabatan',
                    'Divisi',
                    'Tanggal',
                    'Hari',
                    'Jam Masuk',
                    'Jam Pulang',
                    'Status',
                ], ';');

                $no = 1;
                foreach ($attendances as $row) {
                    $emp = $row->employee;
                    $hari = Carbon::parse($row->date)->locale('id')->translatedFormat('l');
                    $statusText = match ($row->status) {
                        'hadir' => 'Tepat Waktu',
                        'terlambat' => 'Terlambat',
                        default => ucfirst($row->status),
                    };

                    fputcsv($file, [
                        $no++,
                        $emp ? $emp->employee_code : '-',
                        $emp ? $emp->full_name : '-',
                        $emp ? $emp->position : '-',
                        $emp ? $emp->department : '-',
                        Carbon::parse($row->date)->format('d/m/Y'),
                        $hari,
                        $row->clock_in_time ? substr($row->clock_in_time, 0, 5).' WIB' : '-',
                        $row->clock_out_time ? substr($row->clock_out_time, 0, 5).' WIB' : 'Belum Checkout',
                        $statusText,
                    ], ';');
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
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
