<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Schedule;
use App\Models\Shift;
use App\Models\ShiftSwap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ShiftSwapController extends Controller
{
    /**
     * Halaman Utama Tukar Shift untuk Pegawai
     */
    public function index(Request $request)
    {
        $employee = Employee::where('email', Auth::user()->email)->first();

        if (! $employee) {
            return redirect()->route('dashboard')->with('error', 'Akun Anda tidak terhubung dengan profil pegawai.');
        }

        // Pengajuan yang diajukan oleh saya
        $myRequests = ShiftSwap::with(['rekan', 'pengajuShift', 'rekanShift', 'pengajuJadwal', 'rekanJadwal'])
            ->where('pengaju_id', $employee->id)
            ->latest()
            ->paginate(10, ['*'], 'my_page');

        // Ajakan tukar shift dari rekan lain yang ditujukan ke saya
        $incomingRequests = ShiftSwap::with(['pengaju', 'pengajuShift', 'rekanShift', 'pengajuJadwal', 'rekanJadwal'])
            ->where('rekan_id', $employee->id)
            ->latest()
            ->paginate(10, ['*'], 'incoming_page');

        // Daftar rekan kerja aktif (selain diri sendiri)
        $colleagues = Employee::where('id', '!=', $employee->id)
            ->where(function ($q) {
                $q->whereNotIn('status', ['Nonaktif', 'Resign'])
                    ->orWhereNull('status');
            })
            ->orderBy('full_name', 'asc')
            ->get();

        // Jadwal kerja saya mendatang yang memiliki shift
        $mySchedules = Schedule::with('shift')
            ->where('employee_id', $employee->id)
            ->where('date', '>=', now()->toDateString())
            ->whereNotNull('shift_id')
            ->where('is_holiday', false)
            ->orderBy('date', 'asc')
            ->get();

        // Ringkasan metrik
        $pendingIncomingCount = ShiftSwap::where('rekan_id', $employee->id)
            ->where('status_rekan', 'menunggu')
            ->count();

        $activeMyRequestCount = ShiftSwap::where('pengaju_id', $employee->id)
            ->whereIn('status_akhir', ['menunggu_rekan', 'menunggu_hrd'])
            ->count();

        $approvedCount = ShiftSwap::where(function ($q) use ($employee) {
            $q->where('pengaju_id', $employee->id)
                ->orWhere('rekan_id', $employee->id);
        })->where('status_akhir', 'disetujui')->count();

        return view('tukar_shift.index', compact(
            'employee',
            'myRequests',
            'incomingRequests',
            'colleagues',
            'mySchedules',
            'pendingIncomingCount',
            'activeMyRequestCount',
            'approvedCount'
        ));
    }

    /**
     * Endpoint API AJAX untuk mengambil jadwal mendatang milik rekan kerja yang dipilih
     */
    public function getColleagueSchedules(Request $request)
    {
        $colleagueId = $request->query('colleague_id');

        if (! $colleagueId) {
            return response()->json(['success' => false, 'schedules' => []]);
        }

        $schedules = Schedule::with('shift')
            ->where('employee_id', $colleagueId)
            ->where('date', '>=', now()->toDateString())
            ->whereNotNull('shift_id')
            ->where('is_holiday', false)
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'date' => $s->date->format('Y-m-d'),
                    'formatted_date' => $s->date->locale('id')->translatedFormat('l, d M Y'),
                    'shift_id' => $s->shift_id,
                    'shift_name' => $s->shift_name ?? ($s->shift->nama_shift ?? 'Shift'),
                    'jam' => substr($s->start_time ?? ($s->shift->jam_masuk ?? ''), 0, 5).' - '.substr($s->end_time ?? ($s->shift->jam_pulang ?? ''), 0, 5).' WIB',
                    'warna' => $s->shift->warna ?? '#10b981',
                    'lintas_hari' => (bool) ($s->lintas_hari || ($s->shift && $s->shift->lintas_hari)),
                ];
            });

        return response()->json([
            'success' => true,
            'schedules' => $schedules,
        ]);
    }

    /**
     * Kirim Pengajuan Tukar Shift Baru
     */
    public function store(Request $request)
    {
        $employee = Employee::where('email', Auth::user()->email)->first();

        if (! $employee) {
            return redirect()->back()->with('error', 'Profil pegawai tidak ditemukan.');
        }

        $validated = $request->validate([
            'pengaju_jadwal_id' => 'required|exists:jadwal_kerja,id',
            'rekan_id' => [
                'required',
                'exists:pegawai,id',
                Rule::notIn([$employee->id]),
            ],
            'rekan_jadwal_id' => 'required|exists:jadwal_kerja,id',
            'alasan' => 'required|string|max:500',
        ], [
            'pengaju_jadwal_id.required' => 'Pilih jadwal shift Anda yang ingin ditukar.',
            'rekan_id.required' => 'Pilih rekan kerja yang ingin diajak tukar shift.',
            'rekan_id.not_in' => 'Anda tidak dapat bertukar shift dengan diri sendiri.',
            'rekan_jadwal_id.required' => 'Pilih jadwal shift rekan yang ingin Anda gantikan.',
            'alasan.required' => 'Alasan penukaran shift wajib diisi.',
        ]);

        $mySchedule = Schedule::where('id', $validated['pengaju_jadwal_id'])
            ->where('employee_id', $employee->id)
            ->firstOrFail();

        $peerSchedule = Schedule::where('id', $validated['rekan_jadwal_id'])
            ->where('employee_id', $validated['rekan_id'])
            ->firstOrFail();

        if ($mySchedule->id === $peerSchedule->id) {
            return redirect()->back()->with('error', 'Jadwal yang dipilih untuk ditukar tidak boleh sama.');
        }

        // Cek apakah jadwal tersebut sudah pernah diajukan dan masih berstatus aktif
        $existing = ShiftSwap::where(function ($q) use ($mySchedule, $peerSchedule) {
            $q->whereIn('pengaju_jadwal_id', [$mySchedule->id, $peerSchedule->id])
                ->orWhereIn('rekan_jadwal_id', [$mySchedule->id, $peerSchedule->id]);
        })->whereIn('status_akhir', ['menunggu_rekan', 'menunggu_hrd'])->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Salah satu jadwal yang Anda pilih masih dalam proses pengajuan tukar shift lain yang belum selesai.');
        }

        // Generate Kode Pengajuan Unik: TS-YYYYMM-XXXX
        $prefix = 'TS-'.date('Ym').'-';
        $latest = ShiftSwap::where('kode_pengajuan', 'LIKE', $prefix.'%')->latest('id')->first();
        $nextNum = $latest ? ((int) substr($latest->kode_pengajuan, -4) + 1) : 1;
        $kodePengajuan = $prefix.str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        ShiftSwap::create([
            'kode_pengajuan' => $kodePengajuan,
            'pengaju_id' => $employee->id,
            'pengaju_jadwal_id' => $mySchedule->id,
            'pengaju_tanggal' => $mySchedule->date,
            'pengaju_shift_id' => $mySchedule->shift_id,
            'rekan_id' => $peerSchedule->employee_id,
            'rekan_jadwal_id' => $peerSchedule->id,
            'rekan_tanggal' => $peerSchedule->date,
            'rekan_shift_id' => $peerSchedule->shift_id,
            'alasan' => $validated['alasan'],
            'status_rekan' => 'menunggu',
            'status_hrd' => 'menunggu',
            'status_akhir' => 'menunggu_rekan',
        ]);

        return redirect()->route('tukar-shift.index')->with('success', "Pengajuan tukar shift ({$kodePengajuan}) berhasil diajukan! Menunggu konfirmasi dari rekan kerja.");
    }

    /**
     * Respon Rekan Kerja (Setujui atau Tolak)
     */
    public function rekanRespond(Request $request, $id)
    {
        $employee = Employee::where('email', Auth::user()->email)->first();

        if (! $employee) {
            return redirect()->back()->with('error', 'Profil pegawai tidak ditemukan.');
        }

        $swap = ShiftSwap::where('id', $id)
            ->where('rekan_id', $employee->id)
            ->where('status_rekan', 'menunggu')
            ->firstOrFail();

        $action = $request->input('action');
        $note = $request->input('catatan_rekan');

        if ($action === 'approve') {
            $swap->update([
                'status_rekan' => 'disetujui',
                'catatan_rekan' => $note,
                'respon_rekan_pada' => now(),
                'status_akhir' => 'menunggu_hrd', // Diteruskan ke HRD untuk approval
            ]);

            return redirect()->back()->with('success', 'Anda telah menyetujui ajakan tukar shift ini. Pengajuan telah diteruskan ke HRD untuk persetujuan final.');
        } elseif ($action === 'reject') {
            $swap->update([
                'status_rekan' => 'ditolak',
                'catatan_rekan' => $note,
                'respon_rekan_pada' => now(),
                'status_akhir' => 'ditolak',
            ]);

            return redirect()->back()->with('success', 'Anda telah menolak ajakan tukar shift ini.');
        }

        return redirect()->back()->with('error', 'Aksi tidak valid.');
    }

    /**
     * Batalkan Pengajuan oleh Pengaju Sendiri
     */
    public function cancel($id)
    {
        $employee = Employee::where('email', Auth::user()->email)->first();

        if (! $employee) {
            return redirect()->back()->with('error', 'Profil pegawai tidak ditemukan.');
        }

        $swap = ShiftSwap::where('id', $id)
            ->where('pengaju_id', $employee->id)
            ->whereIn('status_akhir', ['menunggu_rekan', 'menunggu_hrd'])
            ->firstOrFail();

        $swap->update([
            'status_akhir' => 'dibatalkan',
        ]);

        return redirect()->back()->with('success', 'Pengajuan tukar shift berhasil dibatalkan.');
    }

    /**
     * Persetujuan oleh HRD (Approve)
     */
    public function hrdApprove($id)
    {
        $swap = ShiftSwap::where('id', $id)
            ->where('status_akhir', 'menunggu_hrd')
            ->firstOrFail();

        // Tukar jadwal di tabel jadwal_kerja secara atomik via DB Transaction
        DB::beginTransaction();
        try {
            $mySchedule = Schedule::findOrFail($swap->pengaju_jadwal_id);
            $peerSchedule = Schedule::findOrFail($swap->rekan_jadwal_id);

            // Simpan snapshot shift Pengaju
            $tempShiftId = $mySchedule->shift_id;
            $tempShiftName = $mySchedule->shift_name;
            $tempStartTime = $mySchedule->start_time;
            $tempEndTime = $mySchedule->end_time;
            $tempToleransi = $mySchedule->toleransi_menit;
            $tempLintasHari = $mySchedule->lintas_hari;

            // Berikan shift Rekan ke jadwal Pengaju
            $mySchedule->update([
                'shift_id' => $peerSchedule->shift_id,
                'shift_name' => $peerSchedule->shift_name,
                'start_time' => $peerSchedule->start_time,
                'end_time' => $peerSchedule->end_time,
                'toleransi_menit' => $peerSchedule->toleransi_menit,
                'lintas_hari' => $peerSchedule->lintas_hari,
            ]);

            // Berikan shift Pengaju ke jadwal Rekan
            $peerSchedule->update([
                'shift_id' => $tempShiftId,
                'shift_name' => $tempShiftName,
                'start_time' => $tempStartTime,
                'end_time' => $tempEndTime,
                'toleransi_menit' => $tempToleransi,
                'lintas_hari' => $tempLintasHari,
            ]);

            // Update status tukar shift
            $swap->update([
                'status_hrd' => 'disetujui',
                'respon_hrd_pada' => now(),
                'status_akhir' => 'disetujui',
                'disetujui_pada' => now(),
            ]);

            DB::commit();

            return redirect()->back()->with('success', "Tukar shift {$swap->kode_pengajuan} berhasil disetujui HRD! Jadwal kedua karyawan telah otomatis bertukar di sistem.");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Gagal memproses pertukaran jadwal: '.$e->getMessage());
        }
    }

    /**
     * Penolakan oleh HRD (Reject)
     */
    public function hrdReject(Request $request, $id)
    {
        $swap = ShiftSwap::where('id', $id)
            ->where('status_akhir', 'menunggu_hrd')
            ->firstOrFail();

        $swap->update([
            'status_hrd' => 'ditolak',
            'catatan_hrd' => $request->input('catatan_hrd'),
            'respon_hrd_pada' => now(),
            'status_akhir' => 'ditolak',
        ]);

        return redirect()->back()->with('success', "Pengajuan tukar shift {$swap->kode_pengajuan} berhasil ditolak oleh HRD.");
    }
}
