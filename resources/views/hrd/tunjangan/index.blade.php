@extends('layouts.app')

@section('content')
<div class="space-y-4 sm:space-y-6 pb-12">
    <!-- Header Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-4 sm:p-8 overflow-hidden shadow-lg">
        <div class="absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none"></div>

        <div class="relative z-10 mb-2.5 sm:mb-4">
            <span class="bg-black/20 text-emerald-50 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center">
                <span>Administrasi HRD &bull; Penggajian & Remunerasi</span>
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 sm:gap-6 w-full">
            <div class="max-w-3xl">
                <h1 class="text-xl sm:text-3xl font-extrabold text-white mb-1.5 sm:mb-2 tracking-tight">Pengaturan Gaji, Tunjangan & Lembur</h1>
                <p class="text-emerald-50/90 text-xs sm:text-sm leading-relaxed mb-3 sm:mb-4">
                    Kelola skema gaji (bulanan/harian), tarif lembur per jam, daftar komponen tunjangan, dan potongan resmi per karyawan yang langsung terhubung ke proses penggajian bulanan.
                </p>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 sm:gap-4 text-[11px] sm:text-xs text-emerald-100 font-medium">
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 shrink-0"></span>
                        <span>{{ $totalEmployees ?? 0 }} Total Pegawai Aktif</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-300 shrink-0"></span>
                        <span>{{ $totalConfigured ?? 0 }} Karyawan Terkonfigurasi</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-blue-300 shrink-0"></span>
                        <span>{{ $totalAllowancesCount ?? 0 }} Tunjangan &bull; {{ $totalDeductionsCount ?? 0 }} Potongan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Sukses / Gagal -->
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center space-x-2.5 text-xs sm:text-sm font-medium">
        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- Toolbar Pencarian & Filter Divisi -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row items-center justify-between gap-3">
        <form method="GET" action="{{ route('hrd.tunjangan.index') }}" class="flex flex-col sm:flex-row items-center gap-2.5 w-full md:w-auto flex-1">
            <div class="relative w-full sm:w-80">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NIK, jabatan..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9.5 pr-4 py-2.5 text-xs text-slate-800 font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all outline-none">
            </div>

            <select name="department" onchange="this.form.submit()" class="w-full sm:w-auto bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl px-3 py-2.5 font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none cursor-pointer">
                <option value="">Semua Divisi</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept }}" {{ $department === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>

            <button type="submit" class="w-full sm:w-auto px-4 py-2.5 bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold rounded-xl transition-colors cursor-pointer">
                Filter
            </button>
            @if(!empty($search) || !empty($department))
                <a href="{{ route('hrd.tunjangan.index') }}" class="w-full sm:w-auto px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl text-center transition-colors">
                    Reset
                </a>
            @endif
        </form>

        <div class="text-xs text-slate-500 font-medium text-right w-full md:w-auto">
            Menampilkan <span class="font-bold text-slate-800">{{ $employees->count() }}</span> dari <span class="font-bold text-slate-800">{{ $employees->total() }}</span> pegawai
        </div>
    </div>

    <!-- Tabel Data Pengaturan Gaji, Tunjangan & Potongan Karyawan (Memanjang) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500 font-bold border-b border-slate-200 tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Pegawai</th>
                        <th class="px-6 py-4">Jabatan & Divisi</th>
                        <th class="px-6 py-4">Gaji Pokok Bulanan</th>
                        <th class="px-6 py-4">Tarif Lembur</th>
                        <th class="px-6 py-4">Total Tunjangan (+)</th>
                        <th class="px-6 py-4">Total Potongan (-)</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($employees as $emp)
                        @php
                            $setting = $emp->salarySetting;
                            $salaryType = $setting ? $setting->salary_type : 'bulanan';
                            $basicSalary = $setting ? (float)$setting->basic_salary : (float)($emp->base_salary ?: 5000000);
                            $dailyRate = $setting ? (float)$setting->daily_rate : 150000;
                            $overtimeRate = ($setting && $setting->overtime_rate_per_hour !== null) ? (float)$setting->overtime_rate_per_hour : 20000;
                            $allowances = $emp->allowanceItems->where('type', 'allowance');
                            $deductions = $emp->allowanceItems->where('type', 'deduction');
                            $totalAllowances = (float)$allowances->sum('amount');
                            $totalDeductions = (float)$deductions->sum('amount');
                            $initials = collect(explode(' ', $emp->full_name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->slice(0, 2)->join('') ?: 'P';
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <!-- Kolom Pegawai -->
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-[#11763e] flex items-center justify-center font-bold text-xs shrink-0 border border-emerald-200 shadow-2xs">
                                        {{ $initials }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-800 text-[13px] group-hover:text-[#11763e] transition-colors truncate">
                                            {{ $emp->full_name }}
                                        </div>
                                        <div class="text-[11px] text-slate-400 font-mono mt-0.5">
                                            {{ $emp->employee_code ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Jabatan & Divisi -->
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-800 text-xs">{{ $emp->position ?? '-' }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $emp->department ?? 'Umum' }}</div>
                            </td>

                            <!-- Gaji Pokok -->
                            <td class="px-6 py-4 font-mono">
                                <div class="font-bold text-slate-800 text-[13px]">Rp {{ number_format($basicSalary, 0, ',', '.') }}</div>
                                <div class="text-[10px] text-slate-400 font-sans">per bulan</div>
                            </td>

                            <!-- Tarif Lembur -->
                            <td class="px-6 py-4 font-mono">
                                <div class="font-bold text-blue-800 text-[13px]">Rp {{ number_format($overtimeRate, 0, ',', '.') }}</div>
                                <div class="text-[10px] text-slate-400 font-sans">per jam lembur</div>
                            </td>

                            <!-- Total Tunjangan -->
                            <td class="px-6 py-4">
                                <div class="font-bold font-mono text-emerald-700 text-xs">+Rp {{ number_format($totalAllowances, 0, ',', '.') }}</div>
                                @if($allowances->count() > 0)
                                    <div class="text-[10px] text-emerald-800 font-medium mt-0.5 truncate max-w-xs" title="{{ $allowances->pluck('title')->join(', ') }}">
                                        {{ $allowances->count() }} komponen ({{ Str::limit($allowances->pluck('title')->join(', '), 30) }})
                                    </div>
                                @else
                                    <div class="text-[10px] text-slate-400 mt-0.5">0 komponen</div>
                                @endif
                            </td>

                            <!-- Total Potongan -->
                            <td class="px-6 py-4">
                                <div class="font-bold font-mono text-rose-700 text-xs">-Rp {{ number_format($totalDeductions, 0, ',', '.') }}</div>
                                @if($deductions->count() > 0)
                                    <div class="text-[10px] text-rose-800 font-medium mt-0.5 truncate max-w-xs" title="{{ $deductions->pluck('title')->join(', ') }}">
                                        {{ $deductions->count() }} komponen ({{ Str::limit($deductions->pluck('title')->join(', '), 30) }})
                                    </div>
                                @else
                                    <div class="text-[10px] text-slate-400 mt-0.5">0 komponen</div>
                                @endif
                            </td>

                            <!-- Aksi: Edit (Hanya Ikon Saja) -->
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('hrd.tunjangan.edit', $emp->id) }}" title="Atur & Edit Gaji" class="p-2 rounded-xl text-[#11763e] bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 transition-all cursor-pointer hover:shadow-xs active:scale-95 inline-flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <p class="text-sm font-bold text-slate-700">Tidak ada data pegawai yang sesuai</p>
                                <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian atau filter divisi lain.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $employees->links() }}
    </div>
</div>

<!-- Modal Master Komponen Tunjangan / Potongan -->
<div id="modalMasterComponent" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xl overflow-hidden my-8 border border-slate-200">
        <div class="bg-slate-800 px-6 py-4 flex items-center justify-between text-white">
            <h3 class="text-sm font-bold">Kelola Master Komponen Tunjangan & Potongan</h3>
            <button type="button" onclick="closeMasterComponentModal()" class="text-slate-300 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="p-6 space-y-6">
            <!-- Form Tambah Baru -->
            <form method="POST" action="{{ route('hrd.tunjangan.component.store') }}" class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                @csrf
                <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Tambah Komponen Baru</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Komponen</label>
                        <input type="text" name="name" required placeholder="Contoh: Tunjangan Komunikasi" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-800 outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Tipe</label>
                        <select name="type" required class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-800 outline-none">
                            <option value="allowance">Tunjangan (+ Penambah)</option>
                            <option value="deduction">Potongan (- Pengurang)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Nominal Standar (Rp)</label>
                        <input type="text" name="default_amount" required placeholder="250.000" oninput="formatRupiahInput(this)" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-mono text-slate-800 outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Keterangan Singkat</label>
                        <input type="text" name="description" placeholder="Penjelasan singkat..." class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-800 outline-none">
                    </div>
                </div>
                <div class="text-right pt-1">
                    <button type="submit" class="px-4 py-1.5 bg-[#11763e] text-white text-xs font-bold rounded-lg hover:bg-[#0a4520] transition-colors cursor-pointer">
                        + Simpan Komponen
                    </button>
                </div>
            </form>

            <!-- Tabel Daftar Master Komponen -->
            <div>
                <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Daftar Komponen Aktif</h4>
                <div class="border border-slate-200 rounded-xl overflow-hidden max-h-60 overflow-y-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-100 text-slate-700 font-bold uppercase text-[10px]">
                            <tr>
                                <th class="px-3 py-2">Komponen</th>
                                <th class="px-3 py-2">Tipe</th>
                                <th class="px-3 py-2">Standar</th>
                                <th class="px-3 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($components as $comp)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-3 py-2 font-semibold text-slate-800">{{ $comp->name }}</td>
                                    <td class="px-3 py-2">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $comp->type === 'allowance' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                            {{ $comp->type === 'allowance' ? 'Tunjangan' : 'Potongan' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 font-mono font-medium text-slate-700">Rp {{ number_format($comp->default_amount, 0, ',', '.') }}</td>
                                    <td class="px-3 py-2 text-center">
                                        <form method="POST" action="{{ route('hrd.tunjangan.component.destroy', $comp->id) }}" onsubmit="return confirm('Hapus master komponen ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-500 hover:text-rose-700 p-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-4 text-center text-slate-400">Belum ada master komponen</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function formatRupiah(val) {
        if (val === null || val === undefined || val === '') return '';
        let number_string = val.toString().replace(/[^,\d]/g, '');
        let split = number_string.split(',');
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        return split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
    }

    function formatRupiahInput(input) {
        input.value = formatRupiah(input.value);
    }

    function openMasterComponentModal() {
        document.getElementById('modalMasterComponent').classList.remove('hidden');
    }

    function closeMasterComponentModal() {
        document.getElementById('modalMasterComponent').classList.add('hidden');
    }
</script>
@endsection

