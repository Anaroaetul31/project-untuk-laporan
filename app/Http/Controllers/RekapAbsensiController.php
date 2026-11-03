<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class RekapAbsensiController extends Controller
{
    /**
     * Menampilkan rekap absensi dengan filter fleksibel (harian & rentang tanggal)
     * Menampilkan pegawai Hadir, Terlambat, Izin/Cuti, Alpa (Bolos), dan Belum Presensi
     */
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', $request->input('date', Carbon::now()->startOfMonth()->toDateString()));
        $endDate = $request->input('end_date', Carbon::parse($startDate)->endOfMonth()->toDateString());

        $rawCollection = $this->buildUnifiedAttendances($request, $startDate, $endDate);

        // Metrik Ringkasan untuk Periode Ini
        $totalPegawai = Employee::where('status', '!=', 'Nonaktif')->count();
        $totalHadir = $rawCollection->where('status', 'hadir')->count();
        $totalTerlambat = $rawCollection->where('status', 'terlambat')->count();
        $totalPresensi = $totalHadir + $totalTerlambat;
        $totalAlpa = $rawCollection->where('status', 'alpa')->count();
        $totalBelumAbsen = $rawCollection->where('status', 'belum_absen')->count();
        $totalIzinCuti = $rawCollection->filter(function ($item) {
            return in_array($item->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']);
        })->count();

        // Terapkan Filter Status jika dipilih
        $filteredCollection = $rawCollection;
        if ($request->filled('status')) {
            $st = $request->status;
            if ($st === 'izin') {
                $filteredCollection = $filteredCollection->filter(function ($item) {
                    return in_array($item->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']);
                });
            } else {
                $filteredCollection = $filteredCollection->where('status', $st);
            }
        }

        // Urutkan: tanggal terbaru lebih dulu, lalu prioritas status (hadir/terlambat -> alpa -> belum_absen -> izin)
        $sortedCollection = $filteredCollection->sortBy([
            ['date', 'desc'],
            function ($a, $b) {
                $prio = [
                    'hadir' => 1,
                    'terlambat' => 2,
                    'alpa' => 3,
                    'belum_absen' => 4,
                ];
                $prioA = $prio[$a->status] ?? 5;
                $prioB = $prio[$b->status] ?? 5;
                if ($prioA !== $prioB) {
                    return $prioA <=> $prioB;
                }

                return strcmp($a->employee->full_name ?? '', $b->employee->full_name ?? '');
            },
        ])->values();

        // Pagination Manual untuk Collection
        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $currentItems = $sortedCollection->slice(($page - 1) * $perPage, $perPage)->values();

        $attendances = new LengthAwarePaginator(
            $currentItems,
            $sortedCollection->count(),
            $perPage,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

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
            'totalAlpa',
            'totalBelumAbsen',
            'totalIzinCuti',
            'departments'
        ));
    }

    /**
     * Export rekap absensi ke format Excel (.xls) dengan format matriks visual sesuai template
     */
    public function exportExcel(Request $request)
    {
        $rawStart = $request->input('start_date', $request->input('date', date('Y-m-d')));
        $rawEnd = $request->input('end_date', $rawStart);

        // Rekapitulasi per bulan: otomatis mencakup awal bulan s/d akhir bulan dari periode yang dipilih
        $startCarbon = Carbon::parse($rawStart)->startOfMonth();
        $endCarbon = Carbon::parse($rawEnd)->endOfMonth();

        $setting = Setting::first();
        $namaPerusahaan = ($setting && ! empty($setting->nama_kantor)) ? $setting->nama_kantor : 'PT AKSES DIGITAL NUSANTARA';

        // 1. Khusus Unduh Excel Individu Pegawai Tertentu
        if ($request->filled('employee_id')) {
            $singleEmployee = Employee::find($request->employee_id);
            if ($singleEmployee) {
                return $this->exportExcelIndividual($singleEmployee, $startCarbon, $endCarbon, $namaPerusahaan);
            }
        }

        // 2. Ambil Data Seluruh Pegawai yang Sesuai Filter (Rekap Kolektif Perusahaan)
        $employeesQuery = Employee::query();
        $employee = null;

        if ($request->filled('search')) {
            $search = $request->search;
            $employeesQuery->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $employeesQuery->where('department', $request->department);
        }

        $employees = $employeesQuery->orderBy('employee_code', 'asc')->get();
        $employeeIds = $employees->pluck('id');

        // 2. Query Presensi Karyawan Sesuai Rentang Bulan Penuh
        $attendancesQuery = Attendance::with('employee')
            ->whereIn('employee_id', $employeeIds)
            ->whereBetween('date', [$startCarbon->format('Y-m-d'), $endCarbon->format('Y-m-d')]);

        if ($request->filled('status')) {
            $attendancesQuery->where('status', $request->status);
        }

        $attendances = $attendancesQuery->orderBy('date', 'asc')->get();

        // 3. Query Seluruh Perizinan & Cuti Karyawan (Semua Kategori Cuti & Izin)
        $leavesQuery = LeaveRequest::with('employee')
            ->whereIn('employee_id', $employeeIds)
            ->where(function ($q) use ($startCarbon, $endCarbon) {
                $s = $startCarbon->format('Y-m-d');
                $e = $endCarbon->format('Y-m-d');
                $q->whereBetween('tanggal_mulai', [$s, $e])
                    ->orWhereBetween('tanggal_selesai', [$s, $e])
                    ->orWhere(function ($sub) use ($s, $e) {
                        $sub->where('tanggal_mulai', '<=', $s)
                            ->where('tanggal_selesai', '>=', $e);
                    });
            });

        $allLeaves = $leavesQuery->orderBy('tanggal_mulai', 'asc')->get();

        // 4. Bangun Daftar Bulan dalam Periode yang Dipilih ("Dalam Setiap Bulanannya")
        $periodMonths = [];
        $curMonth = $startCarbon->copy()->startOfMonth();
        $lastMonth = $endCarbon->copy()->startOfMonth();

        while ($curMonth->lte($lastMonth)) {
            $periodMonths[] = $curMonth->copy();
            $curMonth->addMonth();
        }

        $now = Carbon::now();
        $monthlyData = [];
        $grandTotalKaryawan = $employees->count();
        $grandTotalHariKerja = 0;
        $grandTotalHadir = 0;
        $grandTotalTerlambat = 0;
        $grandTotalPresensi = 0;
        $grandTotalSakit = 0;
        $grandTotalTahunan = 0;
        $grandTotalMenikah = 0;
        $grandTotalLainnya = 0;
        $grandTotalIzinCuti = 0;
        $grandTotalAlpa = 0;

        foreach ($periodMonths as $mCarbon) {
            $mStart = $mCarbon->copy()->startOfMonth();
            $mEnd = $mCarbon->copy()->endOfMonth();
            $monthLabel = $mCarbon->locale('id')->translatedFormat('F Y');

            // Hitung total hari kerja (Senin - Jumat) di bulan ini
            $workDaysTotal = 0;
            $workDaysPassed = 0;
            $dayIter = $mStart->copy();
            while ($dayIter->lte($mEnd)) {
                if (! $dayIter->isWeekend()) {
                    $workDaysTotal++;
                    if ($dayIter->lte($now)) {
                        $workDaysPassed++;
                    }
                }
                $dayIter->addDay();
            }

            $effectiveWorkDays = $mStart->isCurrentMonth() ? max(1, $workDaysPassed) : max(1, $workDaysTotal);
            $grandTotalHariKerja += $effectiveWorkDays;

            $monthEmployees = [];
            $mTotHadir = 0;
            $mTotTerlambat = 0;
            $mTotPresensi = 0;
            $mTotSakit = 0;
            $mTotTahunan = 0;
            $mTotMenikah = 0;
            $mTotLainnya = 0;
            $mTotIzin = 0;
            $mTotAlpa = 0;

            foreach ($employees as $emp) {
                $empAtts = $attendances->where('employee_id', $emp->id)
                    ->filter(function ($att) use ($mStart, $mEnd) {
                        $d = Carbon::parse($att->date);

                        return $d->gte($mStart) && $d->lte($mEnd);
                    });

                $h = $empAtts->where('status', 'hadir')->count();
                $t = $empAtts->where('status', 'terlambat')->count();
                $totPresensi = $h + $t;

                $empLeaves = $allLeaves->where('employee_id', $emp->id);
                $sakit = 0;
                $tahunan = 0;
                $menikah = 0;
                $lainnya = 0;

                foreach ($empLeaves as $lv) {
                    if ($lv->status === 'ditolak') {
                        continue;
                    }

                    $lStart = Carbon::parse($lv->tanggal_mulai);
                    $lEnd = Carbon::parse($lv->tanggal_selesai);

                    if ($lStart->lte($mEnd) && $lEnd->gte($mStart)) {
                        $overlapStart = $lStart->copy()->max($mStart);
                        $overlapEnd = $lEnd->copy()->min($mEnd);
                        $days = $overlapStart->diffInDays($overlapEnd) + 1;
                        if ($days < 1) {
                            $days = 1;
                        }
                        if ($lv->jumlah_hari && $lv->jumlah_hari < $days) {
                            $days = (int) $lv->jumlah_hari;
                        }

                        match ($lv->jenis_cuti) {
                            'sakit' => $sakit += $days,
                            'tahunan' => $tahunan += $days,
                            'menikah' => $menikah += $days,
                            default => $lainnya += $days,
                        };
                    }
                }

                $totIzin = $sakit + $tahunan + $menikah + $lainnya;
                $alpa = max(0, $effectiveWorkDays - $totPresensi - $totIzin);

                $persenKehadiran = $effectiveWorkDays > 0 ? round(($totPresensi / $effectiveWorkDays) * 100) : 0;
                if ($persenKehadiran > 100) {
                    $persenKehadiran = 100;
                }
                $persenKedisiplinan = $totPresensi > 0 ? round(($h / max(1, $totPresensi)) * 100) : 0;

                $mTotHadir += $h;
                $mTotTerlambat += $t;
                $mTotPresensi += $totPresensi;
                $mTotSakit += $sakit;
                $mTotTahunan += $tahunan;
                $mTotMenikah += $menikah;
                $mTotLainnya += $lainnya;
                $mTotIzin += $totIzin;
                $mTotAlpa += $alpa;

                $monthEmployees[] = [
                    'code' => $emp->employee_code ?: ('PEG-'.str_pad($emp->id, 4, '0', STR_PAD_LEFT)),
                    'name' => $emp->full_name,
                    'position' => $emp->position ?: '-',
                    'department' => $emp->department ?: '-',
                    'work_days' => $effectiveWorkDays,
                    'hadir' => $h,
                    'terlambat' => $t,
                    'total_presensi' => $totPresensi,
                    'sakit' => $sakit,
                    'tahunan' => $tahunan,
                    'menikah' => $menikah,
                    'lainnya' => $lainnya,
                    'total_izin' => $totIzin,
                    'alpa' => $alpa,
                    'persen_kehadiran' => $persenKehadiran,
                    'persen_kedisiplinan' => $persenKedisiplinan,
                ];
            }

            $grandTotalHadir += $mTotHadir;
            $grandTotalTerlambat += $mTotTerlambat;
            $grandTotalPresensi += $mTotPresensi;
            $grandTotalSakit += $mTotSakit;
            $grandTotalTahunan += $mTotTahunan;
            $grandTotalMenikah += $mTotMenikah;
            $grandTotalLainnya += $mTotLainnya;
            $grandTotalIzinCuti += $mTotIzin;
            $grandTotalAlpa += $mTotAlpa;

            $avgKehadiranBulan = count($monthEmployees) > 0 ? round(array_sum(array_column($monthEmployees, 'persen_kehadiran')) / count($monthEmployees)) : 0;
            $avgKedisiplinanBulan = $mTotPresensi > 0 ? round(($mTotHadir / $mTotPresensi) * 100) : 0;

            $monthlyData[] = [
                'month_label' => $monthLabel,
                'work_days' => $effectiveWorkDays,
                'employees' => $monthEmployees,
                'tot_hadir' => $mTotHadir,
                'tot_terlambat' => $mTotTerlambat,
                'tot_presensi' => $mTotPresensi,
                'tot_sakit' => $mTotSakit,
                'tot_tahunan' => $mTotTahunan,
                'tot_menikah' => $mTotMenikah,
                'tot_lainnya' => $mTotLainnya,
                'tot_izin' => $mTotIzin,
                'tot_alpa' => $mTotAlpa,
                'avg_kehadiran' => $avgKehadiranBulan,
                'avg_kedisiplinan' => $avgKedisiplinanBulan,
            ];
        }

        $grandAvgKehadiran = count($monthlyData) > 0 ? round(array_sum(array_column($monthlyData, 'avg_kehadiran')) / count($monthlyData)) : 0;
        $grandAvgKedisiplinan = $grandTotalPresensi > 0 ? round(($grandTotalHadir / $grandTotalPresensi) * 100) : 0;

        // Ringkasan per Divisi
        $deptSummary = [];
        $departments = $employees->pluck('department')->unique()->filter()->values();
        if ($departments->isEmpty()) {
            $departments = collect(['Umum']);
        }

        foreach ($departments as $dept) {
            $deptEmps = $employees->where('department', $dept);
            $dHadir = 0;
            $dTerlambat = 0;
            $dPresensi = 0;
            $dSakit = 0;
            $dTahunan = 0;
            $dMenikah = 0;
            $dLainnya = 0;
            $dIzin = 0;
            $dAlpa = 0;
            $dPersenList = [];

            foreach ($monthlyData as $m) {
                foreach ($m['employees'] as $eData) {
                    $empObj = $employees->firstWhere('employee_code', $eData['code']);
                    if ($empObj && $empObj->department === $dept) {
                        $dHadir += $eData['hadir'];
                        $dTerlambat += $eData['terlambat'];
                        $dPresensi += $eData['total_presensi'];
                        $dSakit += $eData['sakit'];
                        $dTahunan += $eData['tahunan'];
                        $dMenikah += $eData['menikah'];
                        $dLainnya += $eData['lainnya'];
                        $dIzin += $eData['total_izin'];
                        $dAlpa += $eData['alpa'];
                        $dPersenList[] = $eData['persen_kehadiran'];
                    }
                }
            }

            $deptSummary[] = [
                'name' => $dept,
                'count' => $deptEmps->count(),
                'hadir' => $dHadir,
                'terlambat' => $dTerlambat,
                'presensi' => $dPresensi,
                'sakit' => $dSakit,
                'tahunan' => $dTahunan,
                'menikah' => $dMenikah,
                'lainnya' => $dLainnya,
                'izin' => $dIzin,
                'alpa' => $dAlpa,
                'avg_kehadiran' => count($dPersenList) > 0 ? round(array_sum($dPersenList) / count($dPersenList)) : 0,
            ];
        }

        $deptLabel = $request->input('department') ?: 'Semua Divisi';
        $statusLabel = $request->filled('status') ? ucfirst($request->status) : 'Semua Status';

        if (count($periodMonths) === 1) {
            $periodeText = 'Bulan '.$periodMonths[0]->locale('id')->translatedFormat('F Y');
        } else {
            $periodeText = $periodMonths[0]->locale('id')->translatedFormat('F Y').' s/d '.end($periodMonths)->locale('id')->translatedFormat('F Y');
        }
        $cetakText = now()->locale('id')->translatedFormat('d F Y, H:i').' WIB';

        $filename = 'Rekap_Absensi_Bulanan_'.$startCarbon->format('Ym').($startCarbon->format('Ym') !== $endCarbon->format('Ym') ? '_'.$endCarbon->format('Ym') : '').'.xls';
        if ($employee) {
            $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $employee->full_name);
            $filename = 'Rekap_Bulanan_'.$safeName.'_'.$startCarbon->format('Ym').'.xls';
        }

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use (
            $namaPerusahaan,
            $monthlyData,
            $deptSummary,
            $allLeaves,
            $grandTotalKaryawan,
            $grandTotalHariKerja,
            $grandTotalPresensi,
            $grandTotalHadir,
            $grandTotalTerlambat,
            $grandTotalIzinCuti,
            $grandAvgKehadiran,
            $deptLabel,
            $statusLabel,
            $periodeText,
            $cetakText
        ) {
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head>';
            echo '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">';
            echo '<!--[if gte mso 9]>';
            echo '<xml>';
            echo ' <x:ExcelWorkbook>';
            echo '  <x:ExcelWorksheets>';
            echo '   <x:ExcelWorksheet>';
            echo '    <x:Name>REKAP BULANAN</x:Name>';
            echo '    <x:WorksheetOptions>';
            echo '     <x:DisplayGridlines/>';
            echo '    </x:WorksheetOptions>';
            echo '   </x:ExcelWorksheet>';
            echo '  </x:ExcelWorksheets>';
            echo ' </x:ExcelWorkbook>';
            echo '</xml>';
            echo '<![endif]-->';
            echo '<style>';
            echo 'body, table { font-family: "Calibri", "Segoe UI", Arial, sans-serif; font-size: 10pt; border-collapse: collapse; }';
            echo '.corporate-banner { background-color: #11763e; color: #ffffff; font-size: 14pt; font-weight: bold; text-align: center; vertical-align: middle; height: 38px; border: 1.5pt solid #0a4520; }';
            echo '.corporate-title { font-size: 12pt; font-weight: bold; color: #1e293b; text-align: center; vertical-align: middle; height: 26px; }';
            echo '.corporate-period { font-size: 9.5pt; color: #475569; text-align: center; vertical-align: middle; height: 20px; }';
            echo '.card-title { font-size: 8.5pt; font-weight: bold; color: #64748b; text-transform: uppercase; text-align: center; vertical-align: middle; padding: 4px; }';
            echo '.card-value { font-size: 12pt; font-weight: bold; text-align: center; vertical-align: middle; padding: 4px; }';
            echo '.card-green { background-color: #ecfdf5; border: 0.5pt solid #a7f3d0; }';
            echo '.card-blue { background-color: #eff6ff; border: 0.5pt solid #bfdbfe; }';
            echo '.card-amber { background-color: #fffbeb; border: 0.5pt solid #fde68a; }';
            echo '.card-purple { background-color: #faf5ff; border: 0.5pt solid #e9d5ff; }';
            echo '.card-indigo { background-color: #eef2ff; border: 0.5pt solid #c7d2fe; }';
            echo '.section-title { background-color: #f1f5f9; color: #0f172a; font-size: 10.5pt; font-weight: bold; padding: 7px 10px; border: 1pt solid #cbd5e1; }';
            echo '.th-header { background-color: #1e293b; color: #ffffff; font-weight: bold; text-align: center; vertical-align: middle; border: 0.5pt solid #0f172a; padding: 6px; font-size: 9.5pt; white-space: nowrap; }';
            echo '.th-green { background-color: #11763e; color: #ffffff; font-weight: bold; text-align: center; vertical-align: middle; border: 0.5pt solid #0a4520; padding: 6px; font-size: 9.5pt; white-space: nowrap; }';
            echo '.th-amber { background-color: #d97706; color: #ffffff; font-weight: bold; text-align: center; vertical-align: middle; border: 0.5pt solid #b45309; padding: 6px; font-size: 9.5pt; white-space: nowrap; }';
            echo '.th-purple { background-color: #6b21a8; color: #ffffff; font-weight: bold; text-align: center; vertical-align: middle; border: 0.5pt solid #581c87; padding: 6px; font-size: 9.5pt; white-space: nowrap; }';
            echo '.th-rose { background-color: #be123c; color: #ffffff; font-weight: bold; text-align: center; vertical-align: middle; border: 0.5pt solid #9f1239; padding: 6px; font-size: 9.5pt; white-space: nowrap; }';
            echo '.td-center { border: 0.5pt solid #cbd5e1; text-align: center; vertical-align: middle; padding: 4px; white-space: nowrap; }';
            echo '.td-left { border: 0.5pt solid #cbd5e1; text-align: left; padding: 4px 8px; vertical-align: middle; white-space: nowrap; }';
            echo '.td-total { background-color: #f8fafc; font-weight: bold; border: 1pt solid #94a3b8; }';
            echo '.td-sign-title { font-size: 9.5pt; text-align: center; font-weight: bold; vertical-align: middle; }';
            echo '.td-sign-role { font-size: 9pt; text-align: center; color: #475569; vertical-align: middle; }';
            echo '.td-sign-name { font-size: 9.5pt; text-align: center; font-weight: bold; vertical-align: middle; }';
            echo '.font-bold { font-weight: bold; }';
            echo '.font-mono { font-family: "Consolas", monospace; }';
            echo '.text-ms { mso-number-format: "\@"; }';
            echo '</style>';
            echo '</head>';
            echo '<body>';
            echo '<table border="0" cellpadding="4" cellspacing="0">';

            // Definisi 17 Kolom Presisi
            echo '<colgroup>';
            echo '<col width="35" style="width: 35pt;">';   // 1. No
            echo '<col width="105" style="width: 105pt;">'; // 2. ID Pegawai
            echo '<col width="165" style="width: 165pt;">'; // 3. Nama Karyawan
            echo '<col width="120" style="width: 120pt;">'; // 4. Jabatan
            echo '<col width="115" style="width: 115pt;">'; // 5. Divisi
            echo '<col width="65" style="width: 65pt;">';   // 6. Hari Kerja
            echo '<col width="65" style="width: 65pt;">';   // 7. Tepat Waktu
            echo '<col width="65" style="width: 65pt;">';   // 8. Terlambat
            echo '<col width="65" style="width: 65pt;">';   // 9. Total Hadir
            echo '<col width="60" style="width: 60pt;">';   // 10. Sakit
            echo '<col width="65" style="width: 65pt;">';   // 11. Tahunan
            echo '<col width="65" style="width: 65pt;">';   // 12. Menikah
            echo '<col width="65" style="width: 65pt;">';   // 13. Lainnya
            echo '<col width="65" style="width: 65pt;">';   // 14. Total Izin
            echo '<col width="60" style="width: 60pt;">';   // 15. Alpa
            echo '<col width="75" style="width: 75pt;">';   // 16. % Kehadiran
            echo '<col width="75" style="width: 75pt;">';   // 17. % Kedisiplinan
            echo '</colgroup>';

            // Baris 1: Spasi
            echo '<tr height="10"><td colspan="17"></td></tr>';

            // Baris 2: Kop Perusahaan (Green Banner)
            echo '<tr height="38">';
            echo '<td colspan="17" class="corporate-banner">'.htmlspecialchars(strtoupper($namaPerusahaan)).'</td>';
            echo '</tr>';

            // Baris 3: Judul Laporan
            echo '<tr height="26">';
            echo '<td colspan="17" class="corporate-title">LAPORAN REKAPITULASI PRESENSI & PERIZINAN BULANAN KARYAWAN</td>';
            echo '</tr>';

            // Baris 4: Periode & Filter Info
            echo '<tr height="22">';
            echo '<td colspan="17" class="corporate-period">Periode: <strong>'.htmlspecialchars($periodeText).'</strong> &bull; Divisi: <strong>'.htmlspecialchars($deptLabel).'</strong> &bull; Filter Status: <strong>'.htmlspecialchars($statusLabel).'</strong> &bull; Waktu Unduh: '.htmlspecialchars($cetakText).'</td>';
            echo '</tr>';

            // Baris 5: Spasi
            echo '<tr height="12"><td colspan="17"></td></tr>';

            // Baris 6-7: Ringkasan Eksekutif KPI Bulanan (Total 17 Kolom: 3 + 3 + 4 + 4 + 3)
            echo '<tr height="20">';
            echo '<td colspan="3" class="card-title card-blue">TOTAL KARYAWAN</td>';
            echo '<td colspan="3" class="card-title card-indigo">HARI KERJA PERIODE</td>';
            echo '<td colspan="4" class="card-title card-green">TOTAL KEHADIRAN (TEPAT / TELAT)</td>';
            echo '<td colspan="4" class="card-title card-purple">TOTAL PERIZINAN & CUTI (SEMUA KATEGORI)</td>';
            echo '<td colspan="3" class="card-title card-amber">RATA-RATA KEHADIRAN</td>';
            echo '</tr>';

            echo '<tr height="28">';
            echo '<td colspan="3" class="card-value card-blue" style="color: #1d4ed8;">'.$grandTotalKaryawan.' Orang</td>';
            echo '<td colspan="3" class="card-value card-indigo" style="color: #4338ca;">'.$grandTotalHariKerja.' Hari</td>';
            echo '<td colspan="4" class="card-value card-green" style="color: #15803d;">'.$grandTotalPresensi.' Log ('.$grandTotalHadir.' / '.$grandTotalTerlambat.')</td>';
            echo '<td colspan="4" class="card-value card-purple" style="color: #7e22ce;">'.$grandTotalIzinCuti.' Hari</td>';
            echo '<td colspan="3" class="card-value card-amber" style="color: #b45309;">'.$grandAvgKehadiran.'%</td>';
            echo '</tr>';

            // Baris 8: Spasi
            echo '<tr height="16"><td colspan="17"></td></tr>';

            // ==========================================
            // BAGIAN I: REKAPITULASI PRESENSI & PERIZINAN DALAM SETIAP BULANNYA
            // ==========================================
            foreach ($monthlyData as $mIdx => $m) {
                $sectionNum = 'I'.(count($monthlyData) > 1 ? '.'.($mIdx + 1) : '');
                echo '<tr height="26">';
                echo '<td colspan="17" class="section-title">'.$sectionNum.'. REKAPITULASI PRESENSI & PERIZINAN BULANAN &mdash; BULAN '.strtoupper($m['month_label']).' ('.$m['work_days'].' HARI KERJA)</td>';
                echo '</tr>';

                echo '<tr height="28">';
                echo '<th rowspan="2" class="th-header">No.</th>';
                echo '<th rowspan="2" class="th-header">ID Pegawai</th>';
                echo '<th rowspan="2" class="th-header">Nama Karyawan</th>';
                echo '<th rowspan="2" class="th-header">Jabatan</th>';
                echo '<th rowspan="2" class="th-header">Divisi</th>';
                echo '<th rowspan="2" class="th-header">Hari Kerja</th>';
                echo '<th colspan="3" class="th-green">Presensi Kerja (Hari)</th>';
                echo '<th colspan="5" class="th-purple">Kategori Izin & Cuti (Hari)</th>';
                echo '<th rowspan="2" class="th-rose">Alpa</th>';
                echo '<th rowspan="2" class="th-header">% Kehadiran</th>';
                echo '<th rowspan="2" class="th-header">% Tepat Waktu</th>';
                echo '</tr>';

                echo '<tr height="24">';
                echo '<th class="th-green" style="font-size: 8.5pt;">Tepat Waktu</th>';
                echo '<th class="th-green" style="font-size: 8.5pt;">Terlambat</th>';
                echo '<th class="th-green" style="font-size: 8.5pt;">Total Hadir</th>';
                echo '<th class="th-purple" style="font-size: 8.5pt;">Sakit</th>';
                echo '<th class="th-purple" style="font-size: 8.5pt;">Tahunan</th>';
                echo '<th class="th-purple" style="font-size: 8.5pt;">Menikah</th>';
                echo '<th class="th-purple" style="font-size: 8.5pt;">Lainnya</th>';
                echo '<th class="th-purple" style="font-size: 8.5pt;">Total Izin</th>';
                echo '</tr>';

                $numEmp = 1;
                foreach ($m['employees'] as $item) {
                    $alpaStyle = $item['alpa'] > 0 ? 'color: #dc2626; font-weight: bold;' : 'color: #64748b;';
                    echo '<tr height="22">';
                    echo '<td class="td-center">'.$numEmp++.'</td>';
                    echo '<td class="td-center text-ms font-mono">'.htmlspecialchars($item['code']).'</td>';
                    echo '<td class="td-left font-bold">'.htmlspecialchars($item['name']).'</td>';
                    echo '<td class="td-left">'.htmlspecialchars($item['position']).'</td>';
                    echo '<td class="td-left">'.htmlspecialchars($item['department']).'</td>';
                    echo '<td class="td-center">'.$item['work_days'].'</td>';
                    echo '<td class="td-center" style="font-weight: bold; color: #15803d;">'.$item['hadir'].'</td>';
                    echo '<td class="td-center" style="font-weight: bold; color: #b45309;">'.$item['terlambat'].'</td>';
                    echo '<td class="td-center font-bold">'.$item['total_presensi'].'</td>';
                    echo '<td class="td-center" style="color: #0284c7; font-weight: bold;">'.$item['sakit'].'</td>';
                    echo '<td class="td-center" style="color: #7c3aed; font-weight: bold;">'.$item['tahunan'].'</td>';
                    echo '<td class="td-center" style="color: #db2777; font-weight: bold;">'.$item['menikah'].'</td>';
                    echo '<td class="td-center" style="color: #475569;">'.$item['lainnya'].'</td>';
                    echo '<td class="td-center font-bold" style="color: #d97706;">'.$item['total_izin'].'</td>';
                    echo '<td class="td-center" style="'.$alpaStyle.'">'.$item['alpa'].'</td>';
                    echo '<td class="td-center font-bold" style="color: #1d4ed8;">'.$item['persen_kehadiran'].'%</td>';
                    echo '<td class="td-center font-bold" style="color: #4338ca;">'.$item['persen_kedisiplinan'].'%</td>';
                    echo '</tr>';
                }

                if (empty($m['employees'])) {
                    echo '<tr height="24"><td colspan="17" class="td-center" style="color: #64748b; font-style: italic;">Tidak ada data karyawan yang sesuai dengan filter.</td></tr>';
                } else {
                    echo '<tr height="24" class="td-total">';
                    echo '<td colspan="5" class="td-center font-bold">TOTAL / RATA-RATA '.strtoupper($m['month_label']).'</td>';
                    echo '<td class="td-center font-bold">'.$m['work_days'].'</td>';
                    echo '<td class="td-center font-bold" style="color: #15803d;">'.$m['tot_hadir'].'</td>';
                    echo '<td class="td-center font-bold" style="color: #b45309;">'.$m['tot_terlambat'].'</td>';
                    echo '<td class="td-center font-bold">'.$m['tot_presensi'].'</td>';
                    echo '<td class="td-center font-bold" style="color: #0284c7;">'.$m['tot_sakit'].'</td>';
                    echo '<td class="td-center font-bold" style="color: #7c3aed;">'.$m['tot_tahunan'].'</td>';
                    echo '<td class="td-center font-bold" style="color: #db2777;">'.$m['tot_menikah'].'</td>';
                    echo '<td class="td-center font-bold" style="color: #475569;">'.$m['tot_lainnya'].'</td>';
                    echo '<td class="td-center font-bold" style="color: #d97706;">'.$m['tot_izin'].'</td>';
                    echo '<td class="td-center font-bold" style="color: #dc2626;">'.$m['tot_alpa'].'</td>';
                    echo '<td class="td-center font-bold" style="color: #1d4ed8;">'.$m['avg_kehadiran'].'%</td>';
                    echo '<td class="td-center font-bold" style="color: #4338ca;">'.$m['avg_kedisiplinan'].'%</td>';
                    echo '</tr>';
                }

                echo '<tr height="16"><td colspan="17"></td></tr>';
            }

            // ==========================================
            // BAGIAN II: RINGKASAN REKAPITULASI DIVISI & DEPARTEMEN
            // ==========================================
            echo '<tr height="26">';
            echo '<td colspan="17" class="section-title">II. RINGKASAN REKAPITULASI DIVISI & DEPARTEMEN (PERIODE BULANAN)</td>';
            echo '</tr>';

            echo '<tr height="28">';
            echo '<th class="th-header">No.</th>';
            echo '<th colspan="3" class="th-header">Divisi / Departemen</th>';
            echo '<th class="th-header">Pegawai</th>';
            echo '<th colspan="3" class="th-green">Presensi Kerja</th>';
            echo '<th colspan="5" class="th-purple">Perizinan & Cuti (Hari)</th>';
            echo '<th class="th-rose">Alpa</th>';
            echo '<th colspan="3" class="th-header">Rata-rata Kehadiran</th>';
            echo '</tr>';

            $numDept = 1;
            foreach ($deptSummary as $ds) {
                $alpaDeptStyle = $ds['alpa'] > 0 ? 'color: #dc2626; font-weight: bold;' : 'color: #64748b;';
                echo '<tr height="22">';
                echo '<td class="td-center">'.$numDept++.'</td>';
                echo '<td colspan="3" class="td-left font-bold">'.htmlspecialchars($ds['name']).'</td>';
                echo '<td class="td-center font-bold">'.$ds['count'].' Orang</td>';
                echo '<td class="td-center" style="font-weight: bold; color: #15803d;">'.$ds['hadir'].'</td>';
                echo '<td class="td-center" style="font-weight: bold; color: #b45309;">'.$ds['terlambat'].'</td>';
                echo '<td class="td-center font-bold">'.$ds['presensi'].'</td>';
                echo '<td class="td-center" style="color: #0284c7; font-weight: bold;">'.$ds['sakit'].'</td>';
                echo '<td class="td-center" style="color: #7c3aed; font-weight: bold;">'.$ds['tahunan'].'</td>';
                echo '<td class="td-center" style="color: #db2777; font-weight: bold;">'.$ds['menikah'].'</td>';
                echo '<td class="td-center" style="color: #475569;">'.$ds['lainnya'].'</td>';
                echo '<td class="td-center font-bold" style="color: #d97706;">'.$ds['izin'].'</td>';
                echo '<td class="td-center" style="'.$alpaDeptStyle.'">'.$ds['alpa'].'</td>';
                echo '<td colspan="3" class="td-center font-bold" style="color: #1d4ed8;">'.$ds['avg_kehadiran'].'%</td>';
                echo '</tr>';
            }

            echo '<tr height="16"><td colspan="17"></td></tr>';

            // ==========================================
            // BAGIAN III: DAFTAR RINCIAN PENGAJUAN PERIZINAN & CUTI KARYAWAN
            // ==========================================
            echo '<tr height="26">';
            echo '<td colspan="17" class="section-title">III. DAFTAR RINCIAN PENGAJUAN PERIZINAN & CUTI KARYAWAN (SEMUA KATEGORI IZIN)</td>';
            echo '</tr>';

            echo '<tr height="28">';
            echo '<th class="th-header">No.</th>';
            echo '<th colspan="2" class="th-header">Kode Pengajuan</th>';
            echo '<th colspan="2" class="th-header">ID Pegawai</th>';
            echo '<th colspan="3" class="th-header">Nama Karyawan</th>';
            echo '<th colspan="2" class="th-header">Jabatan & Divisi</th>';
            echo '<th colspan="2" class="th-purple">Kategori Izin / Cuti</th>';
            echo '<th colspan="2" class="th-header">Periode Tanggal</th>';
            echo '<th class="th-header">Durasi</th>';
            echo '<th class="th-header">Alasan / Keperluan</th>';
            echo '<th class="th-header">Status Persetujuan</th>';
            echo '</tr>';

            $numLeave = 1;
            foreach ($allLeaves as $lv) {
                $emp = $lv->employee;
                $tglMulai = Carbon::parse($lv->tanggal_mulai)->format('d/m/Y');
                $tglSelesai = Carbon::parse($lv->tanggal_selesai)->format('d/m/Y');
                $durasi = ($lv->jumlah_hari ?: 1).' Hari';
                $posisiDivisi = ($emp->position ?? '-').' ('.($emp->department ?? '-').')';

                $kategoriBadge = match ($lv->jenis_cuti) {
                    'sakit' => '<span style="color: #0284c7; font-weight: bold;">Izin Sakit</span>',
                    'tahunan' => '<span style="color: #7c3aed; font-weight: bold;">Cuti Tahunan</span>',
                    'menikah' => '<span style="color: #db2777; font-weight: bold;">Cuti Menikah</span>',
                    default => '<span style="color: #475569; font-weight: bold;">'.($lv->jenis_label ?? 'Izin Lainnya').'</span>',
                };

                $statusPengajuan = match ($lv->status) {
                    'disetujui' => '<span style="color: #15803d; font-weight: bold;">Disetujui</span>',
                    'menunggu' => '<span style="color: #b45309; font-weight: bold;">Menunggu Review</span>',
                    'ditolak' => '<span style="color: #dc2626; font-weight: bold;">Ditolak</span>',
                    default => ucfirst($lv->status),
                };

                echo '<tr height="22">';
                echo '<td class="td-center">'.$numLeave++.'</td>';
                echo '<td colspan="2" class="td-center text-ms font-mono">'.htmlspecialchars($lv->kode_pengajuan ?? '-').'</td>';
                echo '<td colspan="2" class="td-center text-ms font-mono">'.htmlspecialchars($emp->employee_code ?? '-').'</td>';
                echo '<td colspan="3" class="td-left font-bold">'.htmlspecialchars($emp->full_name ?? '-').'</td>';
                echo '<td colspan="2" class="td-left">'.htmlspecialchars($posisiDivisi).'</td>';
                echo '<td colspan="2" class="td-center">'.$kategoriBadge.'</td>';
                echo '<td colspan="2" class="td-center font-mono">'.$tglMulai.' - '.$tglSelesai.'</td>';
                echo '<td class="td-center font-bold">'.$durasi.'</td>';
                echo '<td class="td-left">'.htmlspecialchars($lv->alasan ?: '-').'</td>';
                echo '<td class="td-center">'.$statusPengajuan.'</td>';
                echo '</tr>';
            }

            if ($allLeaves->isEmpty()) {
                echo '<tr height="30"><td colspan="17" class="td-center" style="color: #64748b; font-style: italic;">Tidak ada catatan pengajuan izin atau cuti pada periode ini.</td></tr>';
            }

            // Pengesahan Dokumen HRD
            echo '<tr height="25"><td colspan="17"></td></tr>';
            echo '<tr height="20">';
            echo '<td colspan="6" class="td-sign-title">Mengetahui,</td>';
            echo '<td colspan="5"></td>';
            echo '<td colspan="6" class="td-sign-title">Jakarta, '.now()->locale('id')->translatedFormat('d F Y').'</td>';
            echo '</tr>';
            echo '<tr height="18">';
            echo '<td colspan="6" class="td-sign-role">Direktur / Pimpinan Perusahaan</td>';
            echo '<td colspan="5"></td>';
            echo '<td colspan="6" class="td-sign-role">Bagian HRD & Kepegawaian</td>';
            echo '</tr>';
            echo '<tr height="55"><td colspan="17"></td></tr>';
            echo '<tr height="20">';
            echo '<td colspan="6" class="td-sign-name">( ............................................ )</td>';
            echo '<td colspan="5"></td>';
            echo '<td colspan="6" class="td-sign-name">( ............................................ )</td>';
            echo '</tr>';

            echo '</table>';
            echo '</body>';
            echo '</html>';
        }, 200, $headers);
    }

    /**
     * Unduh Laporan Rekap Presensi & Perizinan Khusus Individu Pegawai Tertentu ke Format Excel
     */
    private function exportExcelIndividual(Employee $employee, Carbon $startCarbon, Carbon $endCarbon, string $namaPerusahaan)
    {
        // 1. Ambil Rentang Bulan
        $periodMonths = [];
        $curMonth = $startCarbon->copy()->startOfMonth();
        $lastMonth = $endCarbon->copy()->startOfMonth();

        while ($curMonth->lte($lastMonth)) {
            $periodMonths[] = $curMonth->copy();
            $curMonth->addMonth();
        }

        if (empty($periodMonths)) {
            $periodMonths[] = $startCarbon->copy()->startOfMonth();
        }

        if (count($periodMonths) === 1) {
            $periodeText = $periodMonths[0]->locale('id')->translatedFormat('F Y');
        } else {
            $periodeText = $periodMonths[0]->locale('id')->translatedFormat('F Y').' s/d '.end($periodMonths)->locale('id')->translatedFormat('F Y');
        }
        $cetakText = now()->locale('id')->translatedFormat('d F Y, H:i').' WIB';

        // 2. Query Presensi Pegawai
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startCarbon->format('Y-m-d'), $endCarbon->format('Y-m-d')])
            ->orderBy('date', 'asc')
            ->orderBy('clock_in_time', 'asc')
            ->get();

        // 3. Query Pengajuan Cuti / Izin Pegawai
        $leaves = LeaveRequest::where('employee_id', $employee->id)
            ->where(function ($q) use ($startCarbon, $endCarbon) {
                $s = $startCarbon->format('Y-m-d');
                $e = $endCarbon->format('Y-m-d');
                $q->whereBetween('tanggal_mulai', [$s, $e])
                    ->orWhereBetween('tanggal_selesai', [$s, $e])
                    ->orWhere(function ($sub) use ($s, $e) {
                        $sub->where('tanggal_mulai', '<=', $s)
                            ->where('tanggal_selesai', '>=', $e);
                    });
            })
            ->orderBy('tanggal_mulai', 'asc')
            ->get();

        // 4. Kalkulasi Rekap Bulanan untuk Pegawai Ini
        $now = Carbon::now();
        $monthlyData = [];
        $totHadirAll = 0;
        $totTerlambatAll = 0;
        $totPresensiAll = 0;
        $totSakitAll = 0;
        $totTahunanAll = 0;
        $totMenikahAll = 0;
        $totLainnyaAll = 0;
        $totIzinAll = 0;
        $totAlpaAll = 0;
        $totWorkDaysAll = 0;

        foreach ($periodMonths as $mCarbon) {
            $mStart = $mCarbon->copy()->startOfMonth();
            $mEnd = $mCarbon->copy()->endOfMonth();
            $monthLabel = $mCarbon->locale('id')->translatedFormat('F Y');

            // Hitung hari kerja (Senin - Jumat)
            $workDaysTotal = 0;
            $workDaysPassed = 0;
            $dayIter = $mStart->copy();
            while ($dayIter->lte($mEnd)) {
                if (! $dayIter->isWeekend()) {
                    $workDaysTotal++;
                    if ($dayIter->lte($now)) {
                        $workDaysPassed++;
                    }
                }
                $dayIter->addDay();
            }

            $effectiveWorkDays = $mStart->isCurrentMonth() ? max(1, $workDaysPassed) : max(1, $workDaysTotal);
            $totWorkDaysAll += $effectiveWorkDays;

            $empAtts = $attendances->filter(function ($att) use ($mStart, $mEnd) {
                $d = Carbon::parse($att->date);

                return $d->gte($mStart) && $d->lte($mEnd);
            });

            $h = $empAtts->where('status', 'hadir')->count();
            $t = $empAtts->where('status', 'terlambat')->count();
            $totPres = $h + $t;

            $empLeaves = $leaves->filter(function ($lv) use ($mStart, $mEnd) {
                $lStart = Carbon::parse($lv->tanggal_mulai);
                $lEnd = Carbon::parse($lv->tanggal_selesai);

                return $lStart->lte($mEnd) && $lEnd->gte($mStart);
            });

            $sakit = 0;
            $tahunan = 0;
            $menikah = 0;
            $lainnya = 0;

            foreach ($empLeaves as $lv) {
                $lStart = Carbon::parse($lv->tanggal_mulai);
                $lEnd = Carbon::parse($lv->tanggal_selesai);
                $overlapStart = $lStart->gt($mStart) ? $lStart : $mStart;
                $overlapEnd = $lEnd->lt($mEnd) ? $lEnd : $mEnd;
                $days = $overlapStart->diffInDays($overlapEnd) + 1;

                if ($lv->jenis_cuti === 'sakit') {
                    $sakit += $days;
                } elseif ($lv->jenis_cuti === 'tahunan') {
                    $tahunan += $days;
                } elseif ($lv->jenis_cuti === 'menikah') {
                    $menikah += $days;
                } else {
                    $lainnya += $days;
                }
            }

            $totIzin = $sakit + $tahunan + $menikah + $lainnya;
            $accountedDays = $totPres + $totIzin;
            $alpa = max(0, $effectiveWorkDays - $accountedDays);

            $persenKehadiran = $effectiveWorkDays > 0 ? min(100, round((($totPres + $totIzin) / $effectiveWorkDays) * 100)) : 0;
            $persenKedisiplinan = $totPres > 0 ? round(($h / $totPres) * 100) : 0;

            $totHadirAll += $h;
            $totTerlambatAll += $t;
            $totPresensiAll += $totPres;
            $totSakitAll += $sakit;
            $totTahunanAll += $tahunan;
            $totMenikahAll += $menikah;
            $totLainnyaAll += $lainnya;
            $totIzinAll += $totIzin;
            $totAlpaAll += $alpa;

            $monthlyData[] = [
                'month_label' => $monthLabel,
                'work_days' => $effectiveWorkDays,
                'hadir' => $h,
                'terlambat' => $t,
                'total_presensi' => $totPres,
                'sakit' => $sakit,
                'tahunan' => $tahunan,
                'menikah' => $menikah,
                'lainnya' => $lainnya,
                'total_izin' => $totIzin,
                'alpa' => $alpa,
                'persen_kehadiran' => $persenKehadiran,
                'persen_kedisiplinan' => $persenKedisiplinan,
            ];
        }

        $persenKehadiranOverall = $totWorkDaysAll > 0 ? min(100, round((($totPresensiAll + $totIzinAll) / $totWorkDaysAll) * 100)) : 0;
        $persenKedisiplinanOverall = $totPresensiAll > 0 ? round(($totHadirAll / $totPresensiAll) * 100) : 0;

        // 5. Nama File & Header Excel
        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $employee->full_name);
        $filename = 'Laporan_Presensi_Individual_'.$safeName.'_'.$startCarbon->format('Ym').'.xls';

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use (
            $namaPerusahaan,
            $employee,
            $periodeText,
            $cetakText,
            $totWorkDaysAll,
            $totHadirAll,
            $totTerlambatAll,
            $totPresensiAll,
            $totSakitAll,
            $totTahunanAll,
            $totMenikahAll,
            $totLainnyaAll,
            $totIzinAll,
            $totAlpaAll,
            $persenKehadiranOverall,
            $monthlyData,
            $attendances,
            $leaves
        ) {
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head>';
            echo '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">';
            echo '<!--[if gte mso 9]>';
            echo '<xml>';
            echo ' <x:ExcelWorkbook>';
            echo '  <x:ExcelWorksheets>';
            echo '   <x:ExcelWorksheet>';
            $sheetName = substr('REKAP - '.strtoupper($employee->full_name), 0, 30);
            echo '    <x:Name>'.htmlspecialchars($sheetName).'</x:Name>';
            echo '    <x:WorksheetOptions>';
            echo '     <x:DisplayGridlines/>';
            echo '    </x:WorksheetOptions>';
            echo '   </x:ExcelWorksheet>';
            echo '  </x:ExcelWorksheets>';
            echo ' </x:ExcelWorkbook>';
            echo '</xml>';
            echo '<![endif]-->';
            echo '<style>';
            echo 'body, table { font-family: "Calibri", "Segoe UI", Arial, sans-serif; font-size: 10pt; border-collapse: collapse; }';
            echo '.corporate-banner { background-color: #11763e; color: #ffffff; font-size: 14pt; font-weight: bold; text-align: center; vertical-align: middle; height: 38px; border: 1.5pt solid #0a4520; }';
            echo '.corporate-title { font-size: 12pt; font-weight: bold; color: #1e293b; text-align: center; vertical-align: middle; height: 26px; }';
            echo '.corporate-period { font-size: 9.5pt; color: #475569; text-align: center; vertical-align: middle; height: 20px; }';
            echo '.profile-label { background-color: #f8fafc; font-weight: bold; color: #475569; border: 0.5pt solid #cbd5e1; padding: 4px 8px; font-size: 9.5pt; vertical-align: middle; }';
            echo '.profile-value { background-color: #ffffff; color: #0f172a; border: 0.5pt solid #cbd5e1; padding: 4px 8px; font-size: 9.5pt; vertical-align: middle; }';
            echo '.card-title { font-size: 8pt; font-weight: bold; color: #64748b; text-transform: uppercase; text-align: center; vertical-align: middle; padding: 4px; }';
            echo '.card-value { font-size: 12pt; font-weight: bold; text-align: center; vertical-align: middle; padding: 4px; }';
            echo '.card-green { background-color: #ecfdf5; border: 0.5pt solid #a7f3d0; color: #065f46; }';
            echo '.card-blue { background-color: #eff6ff; border: 0.5pt solid #bfdbfe; color: #1e40af; }';
            echo '.card-amber { background-color: #fffbeb; border: 0.5pt solid #fde68a; color: #92400e; }';
            echo '.card-purple { background-color: #faf5ff; border: 0.5pt solid #e9d5ff; color: #6b21a8; }';
            echo '.card-indigo { background-color: #eef2ff; border: 0.5pt solid #c7d2fe; color: #3730a3; }';
            echo '.section-title { background-color: #f1f5f9; color: #0f172a; font-size: 10pt; font-weight: bold; padding: 7px 10px; border: 1pt solid #cbd5e1; }';
            echo '.th-header { background-color: #1e293b; color: #ffffff; font-weight: bold; text-align: center; vertical-align: middle; border: 0.5pt solid #0f172a; padding: 6px; font-size: 9.5pt; white-space: nowrap; }';
            echo '.th-green { background-color: #11763e; color: #ffffff; font-weight: bold; text-align: center; vertical-align: middle; border: 0.5pt solid #0a4520; padding: 6px; font-size: 9.5pt; white-space: nowrap; }';
            echo '.th-amber { background-color: #d97706; color: #ffffff; font-weight: bold; text-align: center; vertical-align: middle; border: 0.5pt solid #b45309; padding: 6px; font-size: 9.5pt; white-space: nowrap; }';
            echo '.th-purple { background-color: #6b21a8; color: #ffffff; font-weight: bold; text-align: center; vertical-align: middle; border: 0.5pt solid #581c87; padding: 6px; font-size: 9.5pt; white-space: nowrap; }';
            echo '.th-rose { background-color: #be123c; color: #ffffff; font-weight: bold; text-align: center; vertical-align: middle; border: 0.5pt solid #9f1239; padding: 6px; font-size: 9.5pt; white-space: nowrap; }';
            echo '.td-center { border: 0.5pt solid #cbd5e1; text-align: center; vertical-align: middle; padding: 4px; white-space: nowrap; }';
            echo '.td-left { border: 0.5pt solid #cbd5e1; text-align: left; padding: 4px 8px; vertical-align: middle; white-space: nowrap; }';
            echo '.td-total { background-color: #f8fafc; font-weight: bold; border: 1pt solid #94a3b8; }';
            echo '.td-sign-title { font-size: 9.5pt; text-align: center; font-weight: bold; vertical-align: middle; }';
            echo '.td-sign-role { font-size: 9pt; text-align: center; color: #475569; vertical-align: middle; }';
            echo '.td-sign-name { font-size: 9.5pt; text-align: center; font-weight: bold; vertical-align: middle; }';
            echo '.font-bold { font-weight: bold; }';
            echo '.font-mono { font-family: "Consolas", monospace; }';
            echo '.text-ms { mso-number-format: "\@"; }';
            echo '</style>';
            echo '</head>';
            echo '<body>';
            echo '<table border="0" cellpadding="4" cellspacing="0">';

            // Definisi 12 Kolom
            echo '<colgroup>';
            echo '<col width="35" style="width: 35pt;">';   // 1. No
            echo '<col width="115" style="width: 115pt;">'; // 2. Tanggal / Bulan / Kode
            echo '<col width="75" style="width: 75pt;">';   // 3. Hari / Kategori Cuti
            echo '<col width="85" style="width: 85pt;">';   // 4. Jam Masuk / Tgl Mulai
            echo '<col width="110" style="width: 110pt;">'; // 5. Jarak Masuk / Tgl Selesai
            echo '<col width="85" style="width: 85pt;">';   // 6. Jam Pulang / Durasi
            echo '<col width="110" style="width: 110pt;">'; // 7. Jarak Pulang / Keperluan
            echo '<col width="85" style="width: 85pt;">';   // 8. Durasi Kerja / Status Cuti
            echo '<col width="90" style="width: 90pt;">';   // 9. Status Presensi
            echo '<col width="90" style="width: 90pt;">';   // 10. Keterangan
            echo '<col width="95" style="width: 95pt;">';   // 11. % Hadir / Validasi
            echo '<col width="95" style="width: 95pt;">';   // 12. % Disiplin / Catatan
            echo '</colgroup>';

            // Baris 1: Spasi
            echo '<tr height="10"><td colspan="12"></td></tr>';

            // Baris 2: Kop Perusahaan (Green Banner)
            echo '<tr height="38">';
            echo '<td colspan="12" class="corporate-banner">'.htmlspecialchars(strtoupper($namaPerusahaan)).'</td>';
            echo '</tr>';

            // Baris 3: Judul Laporan Individual
            echo '<tr height="26">';
            echo '<td colspan="12" class="corporate-title">LAPORAN REKAPITULASI PRESENSI &amp; PERIZINAN KARYAWAN (INDIVIDU)</td>';
            echo '</tr>';

            // Baris 4: Periode & Keterangan
            echo '<tr height="20">';
            echo '<td colspan="12" class="corporate-period">Dokumen Resmi Riwayat Kehadiran Pegawai | Periode: '.htmlspecialchars($periodeText).'</td>';
            echo '</tr>';

            // Baris 5: Spasi
            echo '<tr height="8"><td colspan="12"></td></tr>';

            // Baris 6: Profil Pegawai Header
            echo '<tr height="26">';
            echo '<td colspan="12" class="section-title">&#9642; DATA PROFIL &amp; IDENTITAS PEGAWAI</td>';
            echo '</tr>';

            // Baris 7-10: Informasi Pegawai
            $quota = $employee->annual_leave_quota ?? 12;
            $sisaCuti = method_exists($employee, 'remainingAnnualLeave') ? $employee->remainingAnnualLeave() : $quota;

            echo '<tr height="22">';
            echo '<td colspan="2" class="profile-label">Nama Lengkap</td>';
            echo '<td colspan="4" class="profile-value"><b>'.htmlspecialchars($employee->full_name).'</b></td>';
            echo '<td colspan="2" class="profile-label">Jabatan</td>';
            echo '<td colspan="4" class="profile-value">'.htmlspecialchars($employee->position ?? '-').'</td>';
            echo '</tr>';

            echo '<tr height="22">';
            echo '<td colspan="2" class="profile-label">Nomor Induk Pegawai (NIP)</td>';
            echo '<td colspan="4" class="profile-value text-ms">'.htmlspecialchars($employee->employee_code).'</td>';
            echo '<td colspan="2" class="profile-label">Divisi / Departemen</td>';
            echo '<td colspan="4" class="profile-value">'.htmlspecialchars($employee->department ?? '-').'</td>';
            echo '</tr>';

            echo '<tr height="22">';
            echo '<td colspan="2" class="profile-label">Email &amp; No. Kontak</td>';
            echo '<td colspan="4" class="profile-value">'.htmlspecialchars(($employee->email ?? '-').' / '.($employee->phone_number ?? '-')).'</td>';
            echo '<td colspan="2" class="profile-label">Sisa Cuti Tahunan</td>';
            echo '<td colspan="4" class="profile-value"><b>'.$sisaCuti.' Hari</b> (Hak Kuota: '.$quota.' Hari)</td>';
            echo '</tr>';

            echo '<tr height="22">';
            echo '<td colspan="2" class="profile-label">Periode Evaluasi</td>';
            echo '<td colspan="4" class="profile-value">'.htmlspecialchars($periodeText).'</td>';
            echo '<td colspan="2" class="profile-label">Waktu Dokumen Dibuat</td>';
            echo '<td colspan="4" class="profile-value text-ms">'.htmlspecialchars($cetakText).'</td>';
            echo '</tr>';

            // Baris 11: Spasi
            echo '<tr height="10"><td colspan="12"></td></tr>';

            // Baris 12-13: 6 Executive KPI Cards
            echo '<tr height="20">';
            echo '<td colspan="2" class="card-blue card-title">TOTAL HARI KERJA</td>';
            echo '<td colspan="2" class="card-green card-title">TEPAT WAKTU</td>';
            echo '<td colspan="2" class="card-amber card-title">TERLAMBAT</td>';
            echo '<td colspan="2" class="card-indigo card-title">TOTAL HADIR FISIK</td>';
            echo '<td colspan="2" class="card-purple card-title">TOTAL IZIN &amp; CUTI</td>';
            echo '<td colspan="2" class="card-green card-title">% TINGKAT KEHADIRAN</td>';
            echo '</tr>';

            echo '<tr height="30">';
            echo '<td colspan="2" class="card-blue card-value">'.$totWorkDaysAll.' <span style="font-size: 8.5pt; font-weight: normal; color: #475569;">Hari</span></td>';
            echo '<td colspan="2" class="card-green card-value" style="color: #065f46;">'.$totHadirAll.' <span style="font-size: 8.5pt; font-weight: normal; color: #475569;">Hari</span></td>';
            echo '<td colspan="2" class="card-amber card-value" style="color: #92400e;">'.$totTerlambatAll.' <span style="font-size: 8.5pt; font-weight: normal; color: #475569;">Hari</span></td>';
            echo '<td colspan="2" class="card-indigo card-value" style="color: #3730a3;">'.$totPresensiAll.' <span style="font-size: 8.5pt; font-weight: normal; color: #475569;">Hari</span></td>';
            echo '<td colspan="2" class="card-purple card-value" style="color: #6b21a8;">'.$totIzinAll.' <span style="font-size: 8.5pt; font-weight: normal; color: #475569;">Hari</span></td>';
            echo '<td colspan="2" class="card-green card-value" style="color: #065f46;">'.$persenKehadiranOverall.'%</td>';
            echo '</tr>';

            // Baris 14: Spasi
            echo '<tr height="14"><td colspan="12"></td></tr>';

            // Baris 15: Header Tabel I
            echo '<tr height="26">';
            echo '<td colspan="12" class="section-title">&#9642; TABEL I: REKAPITULASI PRESENSI &amp; PERIZINAN BULANAN (IKHTISAR)</td>';
            echo '</tr>';

            echo '<tr height="28">';
            echo '<th class="th-header">No</th>';
            echo '<th class="th-header">Bulan Evaluasi</th>';
            echo '<th class="th-header">Hari Kerja</th>';
            echo '<th class="th-green">Tepat Waktu</th>';
            echo '<th class="th-amber">Terlambat</th>';
            echo '<th class="th-header">Total Hadir</th>';
            echo '<th class="th-purple">Izin Sakit</th>';
            echo '<th class="th-purple">Cuti Tahunan</th>';
            echo '<th class="th-purple">Izin Lainnya</th>';
            echo '<th class="th-purple">Total Izin</th>';
            echo '<th class="th-rose">Alpa</th>';
            echo '<th class="th-header">% Kehadiran</th>';
            echo '</tr>';

            $noBulan = 1;
            foreach ($monthlyData as $m) {
                echo '<tr height="22">';
                echo '<td class="td-center">'.$noBulan++.'</td>';
                echo '<td class="td-left font-bold">'.htmlspecialchars($m['month_label']).'</td>';
                echo '<td class="td-center">'.$m['work_days'].'</td>';
                echo '<td class="td-center" style="color: #11763e; font-weight: bold;">'.$m['hadir'].'</td>';
                echo '<td class="td-center" style="color: #b45309; font-weight: bold;">'.$m['terlambat'].'</td>';
                echo '<td class="td-center font-bold">'.$m['total_presensi'].'</td>';
                echo '<td class="td-center">'.($m['sakit'] > 0 ? $m['sakit'] : '-').'</td>';
                echo '<td class="td-center">'.($m['tahunan'] > 0 ? $m['tahunan'] : '-').'</td>';
                $lain = $m['menikah'] + $m['lainnya'];
                echo '<td class="td-center">'.($lain > 0 ? $lain : '-').'</td>';
                echo '<td class="td-center font-bold" style="color: #6b21a8;">'.($m['total_izin'] > 0 ? $m['total_izin'] : '-').'</td>';
                echo '<td class="td-center" style="'.($m['alpa'] > 0 ? 'color: #be123c; font-weight: bold;' : 'color: #64748b;').'">'.($m['alpa'] > 0 ? $m['alpa'] : '-').'</td>';
                echo '<td class="td-center font-bold">'.$m['persen_kehadiran'].'%</td>';
                echo '</tr>';
            }

            // Total Baris Tabel I
            $totLainAll = $totMenikahAll + $totLainnyaAll;
            echo '<tr height="24" class="td-total">';
            echo '<td colspan="2" class="td-center font-bold">TOTAL / RATA-RATA</td>';
            echo '<td class="td-center font-bold">'.$totWorkDaysAll.'</td>';
            echo '<td class="td-center font-bold" style="color: #11763e;">'.$totHadirAll.'</td>';
            echo '<td class="td-center font-bold" style="color: #b45309;">'.$totTerlambatAll.'</td>';
            echo '<td class="td-center font-bold">'.$totPresensiAll.'</td>';
            echo '<td class="td-center font-bold">'.($totSakitAll > 0 ? $totSakitAll : '-').'</td>';
            echo '<td class="td-center font-bold">'.($totTahunanAll > 0 ? $totTahunanAll : '-').'</td>';
            echo '<td class="td-center font-bold">'.($totLainAll > 0 ? $totLainAll : '-').'</td>';
            echo '<td class="td-center font-bold" style="color: #6b21a8;">'.($totIzinAll > 0 ? $totIzinAll : '-').'</td>';
            echo '<td class="td-center font-bold" style="'.($totAlpaAll > 0 ? 'color: #be123c;' : '').'">'.($totAlpaAll > 0 ? $totAlpaAll : '-').'</td>';
            echo '<td class="td-center font-bold">'.$persenKehadiranOverall.'%</td>';
            echo '</tr>';

            // Baris: Spasi
            echo '<tr height="14"><td colspan="12"></td></tr>';

            // Baris: Header Tabel II (Log Presensi Harian)
            echo '<tr height="26">';
            echo '<td colspan="12" class="section-title">&#9642; TABEL II: LOG PRESENSI HARIAN PEGAWAI (RINCIAN TANGGAL, JAM &amp; GPS)</td>';
            echo '</tr>';

            echo '<tr height="28">';
            echo '<th class="th-header">No</th>';
            echo '<th class="th-header">Tanggal</th>';
            echo '<th class="th-header">Hari</th>';
            echo '<th class="th-green">Jam Masuk</th>';
            echo '<th class="th-green">Jarak Masuk (GPS)</th>';
            echo '<th class="th-header">Jam Pulang</th>';
            echo '<th class="th-header">Jarak Pulang (GPS)</th>';
            echo '<th class="th-header">Durasi Kerja</th>';
            echo '<th colspan="2" class="th-amber">Status Kehadiran</th>';
            echo '<th colspan="2" class="th-header">Verifikasi Sistem</th>';
            echo '</tr>';

            if ($attendances->isEmpty()) {
                echo '<tr height="26">';
                echo '<td colspan="12" class="td-center" style="padding: 12px; color: #64748b; font-style: italic;">Tidak ada catatan presensi harian pada rentang periode ini.</td>';
                echo '</tr>';
            } else {
                $noAtt = 1;
                foreach ($attendances as $att) {
                    $attDate = Carbon::parse($att->date);
                    $tglStr = $attDate->locale('id')->translatedFormat('d/m/Y');
                    $hariStr = $attDate->locale('id')->translatedFormat('l');

                    $inTime = $att->clock_in_time ? substr($att->clock_in_time, 0, 5).' WIB' : '-';
                    $inDist = $att->clock_in_distance !== null ? round($att->clock_in_distance).' m dari kantor' : '-';

                    $outTime = $att->clock_out_time ? substr($att->clock_out_time, 0, 5).' WIB' : 'Belum checkout';
                    $outDist = $att->clock_out_distance !== null ? round($att->clock_out_distance).' m dari kantor' : '-';

                    $durasiKerja = '-';
                    if ($att->clock_in_time && $att->clock_out_time) {
                        try {
                            $cin = Carbon::parse($att->date.' '.$att->clock_in_time);
                            $cout = Carbon::parse($att->date.' '.$att->clock_out_time);
                            $diffMins = $cin->diffInMinutes($cout);
                            $hours = floor($diffMins / 60);
                            $mins = $diffMins % 60;
                            $durasiKerja = "{$hours} jam {$mins} mnt";
                        } catch (\Exception $e) {
                            $durasiKerja = '-';
                        }
                    }

                    $statusPres = ucfirst($att->status);
                    $statusColor = '#475569';
                    if (strtolower($att->status) === 'terlambat') {
                        $statusPres = 'Terlambat';
                        $statusColor = '#b45309';
                    } elseif (strtolower($att->status) === 'hadir') {
                        $statusPres = 'Tepat Waktu';
                        $statusColor = '#11763e';
                    }

                    echo '<tr height="22">';
                    echo '<td class="td-center">'.$noAtt++.'</td>';
                    echo '<td class="td-center text-ms">'.htmlspecialchars($tglStr).'</td>';
                    echo '<td class="td-center">'.htmlspecialchars($hariStr).'</td>';
                    echo '<td class="td-center text-ms font-bold">'.htmlspecialchars($inTime).'</td>';
                    echo '<td class="td-center text-ms">'.htmlspecialchars($inDist).'</td>';
                    echo '<td class="td-center text-ms '.($att->clock_out_time ? 'font-bold' : 'style="color: #64748b; font-style: italic;"').'">'.htmlspecialchars($outTime).'</td>';
                    echo '<td class="td-center text-ms">'.htmlspecialchars($outDist).'</td>';
                    echo '<td class="td-center text-ms font-mono">'.htmlspecialchars($durasiKerja).'</td>';
                    echo '<td colspan="2" class="td-center font-bold" style="color: '.$statusColor.';">'.htmlspecialchars($statusPres).'</td>';
                    echo '<td colspan="2" class="td-center" style="color: #065f46; font-size: 9pt;">Tervalidasi Face-ID &amp; GPS</td>';
                    echo '</tr>';
                }
            }

            // Baris: Spasi
            echo '<tr height="14"><td colspan="12"></td></tr>';

            // Baris: Header Tabel III (Daftar Pengajuan Cuti & Izin)
            echo '<tr height="26">';
            echo '<td colspan="12" class="section-title">&#9642; TABEL III: RIWAYAT PENGAJUAN PERIZINAN &amp; CUTI PEGAWAI</td>';
            echo '</tr>';

            echo '<tr height="28">';
            echo '<th class="th-header">No</th>';
            echo '<th class="th-header">Kode Pengajuan</th>';
            echo '<th colspan="2" class="th-purple">Kategori Cuti / Izin</th>';
            echo '<th colspan="2" class="th-header">Rentang Tanggal</th>';
            echo '<th class="th-header">Durasi</th>';
            echo '<th colspan="2" class="th-header">Alasan / Keperluan</th>';
            echo '<th class="th-header">Status</th>';
            echo '<th colspan="2" class="th-header">Catatan Persetujuan HRD</th>';
            echo '</tr>';

            if ($leaves->isEmpty()) {
                echo '<tr height="26">';
                echo '<td colspan="12" class="td-center" style="padding: 12px; color: #64748b; font-style: italic;">Tidak ada riwayat pengajuan cuti atau izin pada rentang periode ini.</td>';
                echo '</tr>';
            } else {
                $noLv = 1;
                foreach ($leaves as $lv) {
                    $tglMulai = $lv->tanggal_mulai ? Carbon::parse($lv->tanggal_mulai)->locale('id')->translatedFormat('d/m/Y') : '-';
                    $tglSelesai = $lv->tanggal_selesai ? Carbon::parse($lv->tanggal_selesai)->locale('id')->translatedFormat('d/m/Y') : '-';
                    $rentangTgl = ($tglMulai === $tglSelesai) ? $tglMulai : "{$tglMulai} - {$tglSelesai}";

                    $kategori = LeaveRequest::JENIS[$lv->jenis_cuti] ?? ucfirst($lv->jenis_cuti);
                    if ($lv->keterangan_jenis) {
                        $kategori .= ' ('.$lv->keterangan_jenis.')';
                    }

                    $stText = ucfirst($lv->status);
                    $stStyle = 'color: #475569;';
                    if ($lv->status === 'disetujui') {
                        $stText = 'Disetujui';
                        $stStyle = 'color: #11763e; font-weight: bold;';
                    } elseif ($lv->status === 'menunggu') {
                        $stText = 'Menunggu';
                        $stStyle = 'color: #b45309; font-weight: bold;';
                    } elseif ($lv->status === 'ditolak') {
                        $stText = 'Ditolak';
                        $stStyle = 'color: #be123c; font-weight: bold;';
                    }

                    echo '<tr height="22">';
                    echo '<td class="td-center">'.$noLv++.'</td>';
                    echo '<td class="td-center text-ms font-mono">'.htmlspecialchars($lv->kode_pengajuan).'</td>';
                    echo '<td colspan="2" class="td-left font-bold" style="color: #581c87;">'.htmlspecialchars($kategori).'</td>';
                    echo '<td colspan="2" class="td-center text-ms">'.htmlspecialchars($rentangTgl).'</td>';
                    echo '<td class="td-center font-bold">'.$lv->jumlah_hari.' Hari</td>';
                    echo '<td colspan="2" class="td-left">'.htmlspecialchars($lv->alasan ?: '-').'</td>';
                    echo '<td class="td-center" style="'.$stStyle.'">'.htmlspecialchars($stText).'</td>';
                    echo '<td colspan="2" class="td-left">'.htmlspecialchars($lv->catatan_persetujuan ?: '-').'</td>';
                    echo '</tr>';
                }
            }

            // Baris: Spasi
            echo '<tr height="18"><td colspan="12"></td></tr>';

            // Baris Pengesahan / Tanda Tangan
            echo '<tr height="20">';
            echo '<td colspan="4" class="td-sign-title">Pegawai Yang Bersangkutan,</td>';
            echo '<td colspan="4"></td>';
            echo '<td colspan="4" class="td-sign-title">Mengetahui / Mengesahkan,</td>';
            echo '</tr>';

            echo '<tr height="18">';
            echo '<td colspan="4" class="td-sign-role">Karyawan Terkait</td>';
            echo '<td colspan="4"></td>';
            echo '<td colspan="4" class="td-sign-role">Departemen HRD &amp; Personalia</td>';
            echo '</tr>';

            echo '<tr height="55"><td colspan="12"></td></tr>';

            echo '<tr height="20">';
            echo '<td colspan="4" class="td-sign-name">( '.htmlspecialchars($employee->full_name).' )</td>';
            echo '<td colspan="4"></td>';
            echo '<td colspan="4" class="td-sign-name">( ............................................ )</td>';
            echo '</tr>';

            echo '<tr height="18">';
            echo '<td colspan="4" class="td-sign-role">NIP: '.htmlspecialchars($employee->employee_code).'</td>';
            echo '<td colspan="4"></td>';
            echo '<td colspan="4" class="td-sign-role">Manager / Supervisor HRD</td>';
            echo '</tr>';

            echo '</table>';
            echo '</body>';
            echo '</html>';
        }, 200, $headers);
    }

    /**
     * Tampilan cetak / Export PDF Resmi Rekap Absensi
     */
    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date', $request->input('date', Carbon::now()->startOfMonth()->toDateString()));
        $endDate = $request->input('end_date', Carbon::parse($startDate)->endOfMonth()->toDateString());

        $attendances = $this->buildUnifiedAttendances($request, $startDate, $endDate);

        if ($request->filled('status')) {
            $st = $request->status;
            if ($st === 'izin') {
                $attendances = $attendances->filter(function ($item) {
                    return in_array($item->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']);
                });
            } else {
                $attendances = $attendances->where('status', $st);
            }
        }

        $totalHadir = $attendances->where('status', 'hadir')->count();
        $totalTerlambat = $attendances->where('status', 'terlambat')->count();
        $totalAlpa = $attendances->where('status', 'alpa')->count();
        $totalBelumAbsen = $attendances->where('status', 'belum_absen')->count();
        $totalIzin = $attendances->filter(fn ($i) => in_array($i->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']))->count();
        $totalPresensi = $totalHadir + $totalTerlambat;

        $attendances = $attendances->sortBy([
            ['date', 'asc'],
            function ($a, $b) {
                return strcmp($a->employee->full_name ?? '', $b->employee->full_name ?? '');
            },
        ])->values();

        return view('hrd.rekap-absensi-cetak', compact(
            'attendances',
            'startDate',
            'endDate',
            'totalHadir',
            'totalTerlambat',
            'totalAlpa',
            'totalBelumAbsen',
            'totalIzin',
            'totalPresensi'
        ));
    }

    /**
     * Membangun koleksi presensi gabungan (Hadir, Terlambat, Izin/Cuti, Alpa/Bolos, Belum Absen)
     */
    protected function buildUnifiedAttendances(Request $request, string $startDate, string $endDate)
    {
        $search = $request->input('search');
        $department = $request->input('department');

        // 1. Ambil daftar karyawan aktif
        $empQuery = Employee::query()->where('status', '!=', 'Nonaktif');
        if (! empty($search)) {
            $empQuery->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }
        if (! empty($department)) {
            $empQuery->where('department', $department);
        }

        $employees = $empQuery->with('defaultShift')->orderBy('full_name', 'asc')->get();
        $employeeIds = $employees->pluck('id');

        // 2. Ambil catatan presensi aktual di database
        $actualAttendances = Attendance::with(['employee', 'shift'])
            ->whereIn('employee_id', $employeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        // 3. Ambil perizinan / cuti resmi yang disetujui
        $approvedLeaves = LeaveRequest::whereIn('employee_id', $employeeIds)
            ->where('status', 'disetujui')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal_mulai', [$startDate, $endDate])
                    ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                    ->orWhere(function ($sub) use ($startDate, $endDate) {
                        $sub->where('tanggal_mulai', '<=', $startDate)
                            ->where('tanggal_selesai', '>=', $endDate);
                    });
            })
            ->get();

        // 4. Pengaturan jam kerja & jadwal shift
        $setting = Setting::first();
        $defaultJamPulang = ($setting && ! empty($setting->jam_pulang)) ? $setting->jam_pulang : '16:00:00';
        $defaultJamPulang = strlen($defaultJamPulang) === 5 ? $defaultJamPulang.':00' : $defaultJamPulang;

        $schedules = Schedule::with('shift')
            ->whereIn('employee_id', $employeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $today = Carbon::today();
        $todayStr = $today->toDateString();
        $nowTime = Carbon::now()->format('H:i:s');

        // Index actual attendances: [ "employee_id_YYYY-MM-DD" => Attendance ]
        $attMap = [];
        foreach ($actualAttendances as $att) {
            $dStr = Carbon::parse($att->date)->toDateString();
            $attMap[$att->employee_id.'_'.$dStr] = $att;
        }

        // Tentukan batas tanggal iterasi (dari startDate sampai endDate, tapi evaluasi alpa maksimal sampai today)
        $startCarbon = Carbon::parse($startDate);
        $endCarbon = Carbon::parse($endDate);

        $unifiedCollection = collect();

        // Iterasi tanggal dari yang terbaru mundur ke tanggal awal (DESC)
        $curDate = $endCarbon->copy();
        while ($curDate->gte($startCarbon)) {
            $curDateStr = $curDate->toDateString();
            $isWeekend = $curDate->isWeekend();
            $isFuture = $curDate->gt($today);
            $isToday = ($curDateStr === $todayStr);
            $isPast = $curDate->lt($today);

            foreach ($employees as $emp) {
                // Jangan hitung jika tanggal sebelum karyawan bergabung
                if ($emp->join_date && Carbon::parse($emp->join_date)->gt($curDate)) {
                    continue;
                }

                $key = $emp->id.'_'.$curDateStr;

                // KONDISI 1: Ada catatan absensi aktual di database (Hadir / Terlambat)
                if (isset($attMap[$key])) {
                    $unifiedCollection->push($attMap[$key]);

                    continue;
                }

                // Jangan evaluasi alpa/cuti untuk tanggal masa depan jika belum terjadi
                if ($isFuture) {
                    continue;
                }

                // Cek apakah tanggal ini adalah akhir pekan
                if ($isWeekend) {
                    // Cek apakah karyawan ini dijadwalkan shift di akhir pekan ini
                    $empSchedule = $schedules->first(fn ($s) => $s->employee_id == $emp->id && Carbon::parse($s->date)->toDateString() === $curDateStr);
                    if (! $empSchedule || ! $empSchedule->shift) {
                        // Karyawan memang libur di akhir pekan, jangan ditandai alpa
                        continue;
                    }
                }

                // KONDISI 2: Cek apakah karyawan sedang izin / cuti resmi yang disetujui
                $matchingLeave = $approvedLeaves->first(function ($lv) use ($emp, $curDateStr) {
                    if ($lv->employee_id != $emp->id) {
                        return false;
                    }
                    $mulai = Carbon::parse($lv->tanggal_mulai)->toDateString();
                    $selesai = Carbon::parse($lv->tanggal_selesai)->toDateString();

                    return $curDateStr >= $mulai && $curDateStr <= $selesai;
                });

                if ($matchingLeave) {
                    $leaveItem = new Attendance([
                        'employee_id' => $emp->id,
                        'date' => $curDateStr,
                        'clock_in_time' => null,
                        'clock_out_time' => null,
                        'clock_in_distance' => null,
                        'clock_out_distance' => null,
                        'status' => $matchingLeave->jenis_cuti,
                    ]);
                    $leaveItem->setRelation('employee', $emp);
                    $leaveItem->keterangan = LeaveRequest::JENIS[$matchingLeave->jenis_cuti] ?? ucfirst($matchingLeave->jenis_cuti);
                    if ($matchingLeave->alasan) {
                        $leaveItem->keterangan .= ' ('.$matchingLeave->alasan.')';
                    }
                    $unifiedCollection->push($leaveItem);

                    continue;
                }

                // KONDISI 3: Tidak ada presensi & tidak ada cuti
                // Cek jam pulang spesifik untuk karyawan ini (dari shift jadwal / default shift / setting)
                $empSchedule = $schedules->first(fn ($s) => $s->employee_id == $emp->id && Carbon::parse($s->date)->toDateString() === $curDateStr);
                $empJamPulang = $empSchedule?->shift?->jam_pulang
                    ?? $emp->defaultShift?->jam_pulang
                    ?? $defaultJamPulang;
                $empJamPulang = strlen($empJamPulang) === 5 ? $empJamPulang.':00' : $empJamPulang;

                if ($isPast) {
                    // Tanggal sudah lewat -> otomatis ALPA (BOLOS)
                    $status = 'alpa';
                } elseif ($isToday) {
                    // Hari ini: jika sudah melewati jam pulang -> ALPA (BOLOS), jika belum -> BELUM PRESENSI
                    $status = ($nowTime >= $empJamPulang) ? 'alpa' : 'belum_absen';
                } else {
                    continue;
                }

                $absentItem = new Attendance([
                    'employee_id' => $emp->id,
                    'date' => $curDateStr,
                    'clock_in_time' => null,
                    'clock_out_time' => null,
                    'clock_in_distance' => null,
                    'clock_out_distance' => null,
                    'status' => $status,
                ]);
                $absentItem->setRelation('employee', $emp);
                $unifiedCollection->push($absentItem);
            }

            $curDate->subDay();
        }

        return $unifiedCollection;
    }

    /**
     * Export rekap kehadiran satu karyawan dalam format CSV
     */
    public function exportKaryawan(Request $request)
    {
        $employeeId = $request->input('employee_id');
        $month = $request->input('month'); // format YYYY-MM

        if (! $employeeId || ! $month) {
            return redirect()->back()->with('error', 'Data tidak lengkap untuk export.');
        }

        $employee = Employee::find($employeeId);
        if (! $employee) {
            return redirect()->back()->with('error', 'Karyawan tidak ditemukan.');
        }

        $attendances = Attendance::where('employee_id', $employeeId)
            ->whereYear('date', substr($month, 0, 4))
            ->whereMonth('date', substr($month, 5, 2))
            ->orderBy('date', 'asc')
            ->get();

        $csvFileName = 'rekap_absensi_'.str_replace(' ', '_', $employee->full_name).'_'.$month.'.csv';
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$csvFileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($attendances, $employee, $month) {
            $handle = fopen('php://output', 'w');

            // Info Karyawan
            fputcsv($handle, ['NAMA KARYAWAN', $employee->full_name], ';');
            fputcsv($handle, ['JABATAN', $employee->position ?? '-'], ';');
            $periodeIndo = Carbon::parse($month.'-01')->locale('id')->translatedFormat('F Y');
            fputcsv($handle, ['PERIODE', $periodeIndo], ';');
            fputcsv($handle, [], ';'); // Empty row for spacing

            // CSV Headers
            fputcsv($handle, ['Tanggal', 'Hari', 'Jam Masuk', 'Jam Pulang', 'Status'], ';');

            foreach ($attendances as $absen) {
                $hariIndo = Carbon::parse($absen->date)->locale('id')->translatedFormat('l');
                fputcsv($handle, [
                    $absen->date,
                    $hariIndo,
                    $absen->clock_in_time ? date('H:i', strtotime($absen->clock_in_time)) : '-',
                    $absen->clock_out_time ? date('H:i', strtotime($absen->clock_out_time)) : '-',
                    ucfirst($absen->status),
                ], ';');
            }
            fclose($handle);
        }, 200, $headers);
    }
}
