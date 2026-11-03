@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-16">
    <!-- Header Banner Hijau Khas Antarmuka HRIS -->
    <div class="relative bg-[#11763e] rounded-2xl p-4 sm:p-8 overflow-hidden shadow-lg">
        <div class="absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none"></div>

        <div class="relative z-10 mb-2.5 sm:mb-4">
            <span class="bg-black/20 text-emerald-50 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center">
                <span>Administrasi HRD &bull; Pengaturan Gaji Karyawan</span>
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 sm:gap-6 w-full">
            <div class="max-w-2xl">
                <h1 class="text-xl sm:text-3xl font-extrabold text-white mb-1.5 sm:mb-2 tracking-tight">Atur Gaji: {{ $employee->full_name }}</h1>
                <p class="text-emerald-50/90 text-xs sm:text-sm leading-relaxed mb-3 sm:mb-4">
                    Konfigurasi skema gaji pokok (bulanan/harian), tarif upah lembur per jam, tunjangan rutin, dan potongan resmi untuk karyawan ini.
                </p>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 sm:gap-4 text-[11px] sm:text-xs text-emerald-100 font-medium">
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 shrink-0"></span>
                        <span class="font-mono">NIK: {{ $employee->employee_code ?? '-' }}</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-300 shrink-0"></span>
                        <span>Divisi {{ $employee->department ?? 'Umum' }}</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-blue-300 shrink-0"></span>
                        <span>Jabatan: {{ $employee->position ?? 'Staff' }}</span>
                    </div>
                </div>
            </div>

            <div class="shrink-0 flex items-center gap-2.5 sm:gap-3 w-full lg:w-auto">
                <a href="{{ route('hrd.tunjangan.index') }}" class="flex-1 lg:flex-initial flex items-center justify-center space-x-2 bg-white text-emerald-950 hover:bg-emerald-50 px-4 py-2.5 rounded-xl text-xs sm:text-[13px] font-bold shadow-sm hover:shadow transition-all cursor-pointer whitespace-nowrap active:scale-95">
                    <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>Kembali ke Daftar</span>
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-xs font-semibold flex items-center space-x-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Form Utama Atur Gaji -->
    <form method="POST" action="{{ route('hrd.tunjangan.update', $employee->id) }}" class="space-y-6">
        @csrf

        @php
            $currentSalaryType = $salarySetting ? $salarySetting->salary_type : 'bulanan';
            $currentBasicSalary = $salarySetting ? (float)$salarySetting->basic_salary : (float)($employee->base_salary ?: 5000000);
            $currentDailyRate = $salarySetting ? (float)$salarySetting->daily_rate : 150000;
            $currentOvertimeRate = ($salarySetting && $salarySetting->overtime_rate_per_hour !== null) ? (float)$salarySetting->overtime_rate_per_hour : 20000;
        @endphp

        <!-- Section 1: Gaji Pokok Bulanan -->
        <input type="hidden" name="salary_type" value="bulanan">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-4">
            <div class="flex items-center space-x-2.5 pb-4 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-xs">
                    1
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-800">Gaji Pokok Bulanan</h3>
                    <p class="text-xs text-slate-400">Nominal dasar upah tetap yang dibayarkan per bulan</p>
                </div>
            </div>

            <div class="p-3.5 bg-emerald-50/40 border border-emerald-100 rounded-xl">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Nominal Gaji Pokok (Rp) <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs sm:text-sm font-mono font-bold">Rp</span>
                        <input type="text" name="basic_salary" id="pageBasicSalary" value="{{ number_format($currentBasicSalary, 0, ',', '.') }}" placeholder="5.000.000" required oninput="formatRupiahInput(this)" class="w-full bg-white border border-slate-300 rounded-xl pl-9 pr-3.5 py-2 text-xs sm:text-sm font-mono font-bold text-slate-800 outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Upah Lembur -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-4">
            <div class="flex items-center space-x-2.5 pb-4 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs">
                    2
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-800">Upah Lembur Resmi</h3>
                    <p class="text-xs text-slate-400">Tarif kompensasi kerja lembur yang dihitung per jam</p>
                </div>
            </div>

            <div class="p-3.5 bg-blue-50/40 border border-blue-100 rounded-xl">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1 flex items-center justify-between">
                        <span>Upah Lembur / Jam (Rp)</span>
                        <span class="text-[10px] font-bold text-blue-700 bg-blue-100 px-2 py-0.5 rounded-full font-mono">Per Jam</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs sm:text-sm font-mono font-bold">Rp</span>
                        <input type="text" name="overtime_rate_per_hour" id="pageOvertimeRate" value="{{ number_format($currentOvertimeRate, 0, ',', '.') }}" placeholder="20.000" oninput="formatRupiahInput(this)" class="w-full bg-white border border-slate-300 rounded-xl pl-9 pr-3.5 py-2 text-xs sm:text-sm font-mono font-bold text-slate-800 outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Tunjangan Rutin (+) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-xs">
                        3
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-800">Daftar Tunjangan Rutin (+)</h3>
                        <p class="text-xs text-slate-400">Komponen penambah gaji setiap periode payroll</p>
                    </div>
                </div>
                <button type="button" onclick="addAllowanceRow('allowance')" class="inline-flex items-center space-x-1.5 px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-[#11763e] rounded-xl text-xs font-bold border border-emerald-200 transition-colors cursor-pointer self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>+ Tambah Tunjangan</span>
                </button>
            </div>

            <div id="allowanceContainer" class="space-y-3">
                <!-- Baris Dinamis Tunjangan -->
            </div>
            <div id="emptyAllowanceNotice" class="text-center py-6 text-slate-400 text-xs {{ $allowances->count() > 0 ? 'hidden' : '' }}">
                Belum ada tunjangan rutin yang ditambahkan untuk karyawan ini.
            </div>
        </div>

        <!-- Section 4: Potongan Rutin (-) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center font-bold text-xs">
                        4
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-800">Daftar Potongan Rutin (-)</h3>
                        <p class="text-xs text-slate-400">Potongan BPJS, PPh21, atau potongan wajib per bulan</p>
                    </div>
                </div>
                <button type="button" onclick="addAllowanceRow('deduction')" class="inline-flex items-center space-x-1.5 px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl text-xs font-bold border border-rose-200 transition-colors cursor-pointer self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>+ Tambah Potongan</span>
                </button>
            </div>

            <div id="deductionContainer" class="space-y-3">
                <!-- Baris Dinamis Potongan -->
            </div>
            <div id="emptyDeductionNotice" class="text-center py-6 text-slate-400 text-xs {{ $deductions->count() > 0 ? 'hidden' : '' }}">
                Belum ada potongan rutin yang ditambahkan untuk karyawan ini.
            </div>
        </div>

        <!-- Section 5: Catatan HRD -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-3">
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Catatan Internal HRD (Opsional)</label>
            <input type="text" name="notes" value="{{ $salarySetting->notes ?? '' }}" placeholder="Contoh: Kesepakatan kontrak baru, tunjangan khusus manajer, penyesuaian UMR, dsb." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs sm:text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all">
        </div>

        <!-- Tombol Simpan & Batal (Sejajar di Kanan) -->
        <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-200">
            <a href="{{ route('hrd.tunjangan.index') }}" class="px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-800 bg-white hover:bg-slate-100 rounded-xl border border-slate-200 transition-colors shadow-2xs">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 bg-[#11763e] hover:bg-[#0a4520] text-white text-xs sm:text-sm font-bold rounded-xl shadow-md shadow-emerald-900/15 hover:shadow-lg transition-all cursor-pointer flex items-center space-x-2">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>Simpan Pengaturan Gaji</span>
            </button>
        </div>
    </form>
</div>

<script>
    const masterComponents = @json($components);
    const existingAllowances = @json($allowances);
    const existingDeductions = @json($deductions);
    let rowIndex = 0;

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

    function toggleSalaryTypeInputs(type) {
        const wrapBasic = document.getElementById('wrapperBasicSalary');
        const wrapDaily = document.getElementById('wrapperDailyRate');
        if (type === 'harian') {
            wrapBasic.classList.add('hidden');
            wrapDaily.classList.remove('hidden');
        } else {
            wrapBasic.classList.remove('hidden');
            wrapDaily.classList.add('hidden');
        }
    }

    function addAllowanceRow(type, title = '', amount = '', componentId = null) {
        rowIndex++;
        const container = type === 'allowance' 
            ? document.getElementById('allowanceContainer') 
            : document.getElementById('deductionContainer');
        const emptyNotice = type === 'allowance'
            ? document.getElementById('emptyAllowanceNotice')
            : document.getElementById('emptyDeductionNotice');

        if (emptyNotice) emptyNotice.classList.add('hidden');

        const row = document.createElement('div');
        row.className = `flex items-center gap-3 p-3.5 rounded-xl border ${type === 'allowance' ? 'bg-emerald-50/40 border-emerald-100' : 'bg-rose-50/40 border-rose-100'} animate-in fade-in duration-150`;

        const formattedAmount = amount !== '' && amount !== null && amount !== undefined ? formatRupiah(Math.round(amount)) : '';

        row.innerHTML = `
            <input type="hidden" name="items[${rowIndex}][type]" value="${type}">
            <input type="hidden" name="items[${rowIndex}][component_id]" class="item-comp-id" value="${componentId || ''}">
            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama ${type === 'allowance' ? 'Tunjangan' : 'Potongan'}</label>
                    <input type="text" name="items[${rowIndex}][title]" value="${title}" placeholder="Contoh: ${type === 'allowance' ? 'Tunjangan Makan' : 'BPJS Kesehatan'}" required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-xs sm:text-sm text-slate-800 font-medium outline-none focus:ring-2 focus:ring-emerald-500/20 item-title-input">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Nominal (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs sm:text-sm font-mono font-bold">Rp</span>
                        <input type="text" name="items[${rowIndex}][amount]" value="${formattedAmount}" placeholder="0" required oninput="formatRupiahInput(this)" class="w-full bg-white border border-slate-300 rounded-xl pl-9 pr-3.5 py-2 text-xs sm:text-sm font-mono font-bold text-slate-800 outline-none focus:ring-2 focus:ring-emerald-500/20 item-amount-input">
                    </div>
                </div>
            </div>
            <button type="button" onclick="removeRow(this, '${type}')" title="Hapus baris" class="text-slate-400 hover:text-rose-600 hover:bg-rose-50 p-2 rounded-xl transition-colors shrink-0 self-end sm:self-center mt-2 sm:mt-5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
        `;

        container.appendChild(row);
    }

    function removeRow(btn, type) {
        const row = btn.closest('.flex');
        const container = row.parentElement;
        row.remove();

        const emptyNotice = type === 'allowance'
            ? document.getElementById('emptyAllowanceNotice')
            : document.getElementById('emptyDeductionNotice');

        if (container.children.length === 0 && emptyNotice) {
            emptyNotice.classList.remove('hidden');
        }
    }

    function applyMasterTemplate(selectElem, idx) {
        const option = selectElem.options[selectElem.selectedIndex];
        if (!option || !option.value) return;

        const name = option.getAttribute('data-name');
        const amount = option.getAttribute('data-amount');
        const row = selectElem.closest('.flex');

        const titleInput = row.querySelector('.item-title-input');
        const amountInput = row.querySelector('.item-amount-input');
        const compIdInput = row.querySelector('.item-comp-id');

        if (titleInput) titleInput.value = name;
        if (amountInput) amountInput.value = formatRupiah(Math.round(amount || 0));
        if (compIdInput) compIdInput.value = option.value;
    }

    // Inisialisasi baris yang sudah tersimpan di database
    document.addEventListener('DOMContentLoaded', function () {
        if (existingAllowances && existingAllowances.length > 0) {
            existingAllowances.forEach(item => {
                addAllowanceRow('allowance', item.title, item.amount, item.component_id);
            });
        }
        if (existingDeductions && existingDeductions.length > 0) {
            existingDeductions.forEach(item => {
                addAllowanceRow('deduction', item.title, item.amount, item.component_id);
            });
        }
    });
</script>
@endsection

