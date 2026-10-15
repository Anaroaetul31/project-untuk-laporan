<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('full_name')->get();
        $requests = LeaveRequest::with('employee')->latest()->get();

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

        // Sisa cuti pegawai yang emailnya sama dengan akun yang login (jika ada)
        $currentEmployee = Employee::where('email', Auth::user()->email)->first();
        $remainingLeave = $currentEmployee?->remainingAnnualLeave();

        $quota = $currentEmployee ? (int) $currentEmployee->annual_leave_quota : 12;
        $usedLeave = $currentEmployee ? $currentEmployee->leaveRequests()->where('jenis_cuti', 'tahunan')->whereIn('status', ['menunggu', 'disetujui'])->whereYear('tanggal_mulai', now()->year)->sum('jumlah_hari') : 0;
        $sickLeave = $currentEmployee ? $currentEmployee->leaveRequests()->where('jenis_cuti', 'sakit')->whereIn('status', ['menunggu', 'disetujui'])->whereYear('tanggal_mulai', now()->year)->sum('jumlah_hari') : 0;
        $isAdmin = $currentEmployee && in_array($currentEmployee->role, ['admin', 'super_admin']);

        // Jika admin, berikan semua pengajuan yang sedang menunggu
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
