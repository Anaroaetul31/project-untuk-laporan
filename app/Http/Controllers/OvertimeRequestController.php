<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\OvertimeRequest;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OvertimeRequestController extends Controller
{
    /**
     * Halaman Pegawai: Riwayat & Form Pengajuan Lembur
     */
    public function index(Request $request)
    {
        $employee = Employee::where('email', Auth::user()?->email)->first();
        if (! $employee) {
            return redirect()->route('dashboard')->with('error', 'Data profil pegawai belum terhubung dengan akun ini.');
        }

        $setting = Setting::first();
        $hourlyRate = (float) ($setting->upah_lembur_per_jam ?? 20000);

        $bulan = (int) $request->get('bulan', date('m'));
        $tahun = (int) $request->get('tahun', date('Y'));
        $status = $request->get('status');

        $periodStart = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $periodEnd = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();

        // Sinkronisasi durasi aktual lembur pegawai ini dari data absensi kepulangan
        OvertimeRequest::syncDurasiAktual($employee->id, $periodStart, $periodEnd);

        $query = OvertimeRequest::where('employee_id', $employee->id)
            ->whereBetween('tanggal', [$periodStart->toDateString(), $periodEnd->toDateString()]);

        if ($status && in_array($status, ['menunggu', 'disetujui', 'ditolak'])) {
            $query->where('status', $status);
        }

        $overtimes = $query->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Statistik bulan ini
        $allMonthOvertimes = OvertimeRequest::where('employee_id', $employee->id)
            ->whereBetween('tanggal', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->get();

        $totalApprovedHours = (float) $allMonthOvertimes->where('status', 'disetujui')->sum('durasi_dibayar');
        $totalPendingCount = (int) $allMonthOvertimes->where('status', 'menunggu')->count();
        $totalApprovedCount = (int) $allMonthOvertimes->where('status', 'disetujui')->count();
        $totalEstimatedPay = $totalApprovedHours * $hourlyRate;

        // Jam pulang kantor standar
        $jamPulangKantor = $setting && $setting->jam_pulang ? substr($setting->jam_pulang, 0, 5) : '16:00';

        return view('lembur.index', compact(
            'employee',
            'overtimes',
            'totalApprovedHours',
            'totalPendingCount',
            'totalApprovedCount',
            'totalEstimatedPay',
            'hourlyRate',
            'bulan',
            'tahun',
            'status',
            'jamPulangKantor'
        ));
    }

    /**
     * Pegawai membatalkan pengajuan lembur yang masih berstatus menunggu
     */
    public function destroy($id)
    {
        $employee = Employee::where('email', Auth::user()?->email)->first();
        $overtime = OvertimeRequest::where('employee_id', $employee?->id)->findOrFail($id);

        if ($overtime->status !== 'menunggu') {
            return back()->with('error', 'Hanya pengajuan lembur dengan status Menunggu yang dapat dibatalkan.');
        }

        $overtime->delete();

        return back()->with('success', 'Pengajuan lembur berhasil dibatalkan.');
    }

    /**
     * Pegawai mengajukan lembur
     */
    public function store(Request $request)
    {
        $currentEmployee = Employee::where('email', Auth::user()?->email)->first();

        $employeeId = $currentEmployee?->id ?? $request->employee_id;
        if (! $employeeId) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Data pegawai tidak ditemukan untuk akun ini.'], 422);
            }

            return back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'durasi_jam' => 'nullable|numeric|min:0.5|max:12',
            'keterangan_pekerjaan' => 'required|string|min:5|max:1000',
        ], [
            'tanggal.required' => 'Tanggal lembur wajib diisi.',
            'jam_mulai.required' => 'Jam mulai lembur wajib diisi.',
            'jam_selesai.required' => 'Perkiraan jam selesai lembur wajib diisi.',
            'keterangan_pekerjaan.required' => 'Keterangan pekerjaan lembur wajib diisi.',
            'keterangan_pekerjaan.min' => 'Keterangan pekerjaan minimal 5 karakter (jelaskan apa yang sedang dikerjakan).',
            'keterangan_pekerjaan.max' => 'Keterangan pekerjaan maksimal 1000 karakter.',
        ]);

        // Hitung durasi jam jika tidak diinput manual
        $start = Carbon::parse($validated['tanggal'].' '.$validated['jam_mulai']);
        $end = Carbon::parse($validated['tanggal'].' '.$validated['jam_selesai']);

        if ($end->lessThanOrEqualTo($start)) {
            $end->addDay(); // Handle lembur melewati tengah malam
        }

        $computedDuration = round(abs($end->diffInMinutes($start)) / 60, 2);
        $durasiJam = ! empty($validated['durasi_jam']) && $validated['durasi_jam'] > 0
            ? (float) $validated['durasi_jam']
            : max(0.5, $computedDuration);

        // Cek apakah sudah ada pengajuan pada tanggal ini
        $existing = OvertimeRequest::where('employee_id', $employeeId)
            ->whereDate('tanggal', $validated['tanggal'])
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->first();

        if ($existing) {
            $statusText = $existing->status === 'disetujui' ? 'telah disetujui HRD' : 'sedang menunggu persetujuan HRD';
            $msg = "Anda sudah memiliki pengajuan lembur pada tanggal ini yang {$statusText}.";

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $overtime = OvertimeRequest::create([
            'employee_id' => $employeeId,
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => Carbon::parse($validated['jam_mulai'])->format('H:i:s'),
            'jam_selesai' => Carbon::parse($validated['jam_selesai'])->format('H:i:s'),
            'durasi_jam' => $durasiJam,
            'keterangan_pekerjaan' => $validated['keterangan_pekerjaan'],
            'status' => 'menunggu',
        ]);

        $successMsg = 'Pengajuan lembur berhasil diajukan! Menunggu persetujuan HRD.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'data' => $overtime,
            ]);
        }

        return back()->with('success', $successMsg);
    }

    /**
     * Halaman HRD: Persetujuan Lembur Karyawan
     */
    public function hrdIndex(Request $request)
    {
        $setting = Setting::first();
        $hourlyRate = (float) ($setting->upah_lembur_per_jam ?? 20000);

        // Sinkronisasi otomatis durasi aktual lembur dengan presensi kepulangan pegawai
        OvertimeRequest::syncDurasiAktual();

        $query = OvertimeRequest::with(['employee', 'approver']);

        // Filter Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('keterangan_pekerjaan', 'like', "%{$search}%")
                    ->orWhere('catatan_hrd', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($eq) use ($search) {
                        $eq->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_code', 'like', "%{$search}%")
                            ->orWhere('department', 'like', "%{$search}%")
                            ->orWhere('position', 'like', "%{$search}%");
                    });
            });
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter Bulan & Tahun
        $bulan = $request->filled('bulan') ? (int) $request->bulan : (int) date('m');
        $tahun = $request->filled('tahun') ? (int) $request->tahun : (int) date('Y');

        if ($request->filled('bulan') || $request->filled('tahun')) {
            $query->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun);
        }

        // KPI Counts (Scope bulan terpilih untuk metrik akurat)
        $kpiQuery = OvertimeRequest::query();
        if ($request->filled('bulan') || $request->filled('tahun')) {
            $kpiQuery->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
        }
        $kpiRecords = $kpiQuery->get();

        $counts = [
            'semua' => $kpiRecords->count(),
            'menunggu' => $kpiRecords->where('status', 'menunggu')->count(),
            'disetujui' => $kpiRecords->where('status', 'disetujui')->count(),
            'ditolak' => $kpiRecords->where('status', 'ditolak')->count(),
            'total_jam_disetujui' => $kpiRecords->where('status', 'disetujui')->sum(fn ($r) => (float) $r->durasi_dibayar),
            'total_biaya_lembur' => $kpiRecords->where('status', 'disetujui')->sum(fn ($r) => (float) $r->durasi_dibayar) * $hourlyRate,
        ];

        $overtimes = $query->orderBy('tanggal', 'desc')->orderBy('jam_mulai', 'desc')->paginate(10)->appends($request->query());

        return view('hrd.lembur.index', compact('overtimes', 'counts', 'setting', 'hourlyRate', 'bulan', 'tahun'));
    }

    /**
     * HRD Menyetujui Lembur
     */
    public function approve(Request $request, $id)
    {
        $overtime = OvertimeRequest::findOrFail($id);

        $overtime->status = 'disetujui';
        $overtime->approved_by = Auth::id();
        $overtime->approved_at = now();
        if ($request->filled('catatan_hrd')) {
            $overtime->catatan_hrd = $request->catatan_hrd;
        }
        $overtime->save();

        $employeeName = $overtime->employee?->full_name ?? 'Karyawan';
        $msg = "Pengajuan lembur untuk {$employeeName} ({$overtime->durasi_jam} jam) telah disetujui.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * HRD Menolak Lembur
     */
    public function reject(Request $request, $id)
    {
        $overtime = OvertimeRequest::findOrFail($id);

        $overtime->status = 'ditolak';
        $overtime->catatan_hrd = $request->catatan_hrd ?? 'Pengajuan lembur ditolak oleh HRD.';
        $overtime->approved_by = Auth::id();
        $overtime->approved_at = now();
        $overtime->save();

        $employeeName = $overtime->employee?->full_name ?? 'Karyawan';
        $msg = "Pengajuan lembur untuk {$employeeName} telah ditolak.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return redirect()->back()->with('success', $msg);
    }
}
