@extends('layouts.app')

@section('content')
<div class="space-y-5 sm:space-y-6 pb-12">
    <!-- Header Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-8 overflow-hidden shadow-lg">
        <div class="absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none"></div>

        <div class="relative z-10 mb-3">
            <span class="bg-black/20 text-emerald-50 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center">
                Operasional Karyawan &bull; Pertukaran Jadwal Kerja
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 w-full">
            <div class="max-w-2xl">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white mb-2 tracking-tight">Tukar Shift Antar Karyawan</h1>
                <p class="text-emerald-50/90 text-xs sm:text-sm leading-relaxed mb-4">
                    Ajukan pertukaran shift kerja dengan rekan kerja Anda secara resmi. Jadwal otomatis diperbarui setelah rekan menyetujui dan disahkan oleh HRD.
                </p>
                <div class="flex flex-wrap items-center gap-4 text-xs text-emerald-100 font-medium">
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-300"></span>
                        <span>{{ $pendingIncomingCount }} Ajakan Perlu Direspon</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-blue-300"></span>
                        <span>{{ $activeMyRequestCount }} Pengajuan Saya Aktif</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                        <span>{{ $approvedCount }} Shift Berhasil Ditukar</span>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-auto">
                <button type="button" onclick="openCreateSwapModal()" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 bg-white text-emerald-900 hover:bg-emerald-50 px-5 py-3 rounded-xl text-xs sm:text-sm font-bold shadow-sm transition-all cursor-pointer">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                    <span>Ajukan Tukar Shift Baru</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-xs font-semibold flex items-center space-x-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl text-xs font-semibold flex items-center space-x-3 shadow-sm">
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl text-xs space-y-1 shadow-sm">
            <div class="font-bold">Harap periksa isian formulir:</div>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- SECTION 1: AJAKAN TUKAR DARI REKAN KERJA (INCOMING) -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-800">Ajakan Masuk dari Rekan Kerja</h2>
                    <p class="text-xs text-slate-500">Rekan kerja yang mengajak bertukar shift dengan Anda. Respon Anda diperlukan sebelum diteruskan ke HRD.</p>
                </div>
            </div>
            @if($pendingIncomingCount > 0)
                <span class="bg-amber-100 text-amber-800 text-[11px] font-bold px-2.5 py-1 rounded-full border border-amber-300 animate-pulse">
                    {{ $pendingIncomingCount }} Menunggu Respon
                </span>
            @endif
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="px-4 py-3.5">Kode & Rekan</th>
                        <th class="px-4 py-3.5">Shift Milik Rekan (Ditawarkan)</th>
                        <th class="px-4 py-3.5">Shift Milik Anda (Diminta)</th>
                        <th class="px-4 py-3.5">Alasan Rekan</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="px-4 py-3.5 text-center">Aksi Anda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($incomingRequests as $inc)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $inc->pengaju->full_name ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $inc->kode_pengajuan }} &bull; {{ $inc->pengaju->department ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($inc->pengaju_tanggal)->locale('id')->translatedFormat('l, d M Y') }}</div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold text-white mt-0.5" style="background-color: {{ $inc->pengajuShift->warna ?? '#10b981' }}">
                                    {{ $inc->pengajuShift->nama_shift ?? 'Shift' }} ({{ substr($inc->pengajuShift->jam_masuk ?? '', 0, 5) }} - {{ substr($inc->pengajuShift->jam_pulang ?? '', 0, 5) }})
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($inc->rekan_tanggal)->locale('id')->translatedFormat('l, d M Y') }}</div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold text-white mt-0.5" style="background-color: {{ $inc->rekanShift->warna ?? '#6366f1' }}">
                                    {{ $inc->rekanShift->nama_shift ?? 'Shift' }} ({{ substr($inc->rekanShift->jam_masuk ?? '', 0, 5) }} - {{ substr($inc->rekanShift->jam_pulang ?? '', 0, 5) }})
                                </span>
                            </td>
                            <td class="px-4 py-3 max-w-xs">
                                <p class="text-xs text-slate-700 italic truncate" title="{{ $inc->alasan }}">&ldquo;{{ $inc->alasan }}&rdquo;</p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if($inc->status_akhir === 'menunggu_rekan')
                                    <span class="bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        Perlu Respon Anda
                                    </span>
                                @elseif($inc->status_akhir === 'menunggu_hrd')
                                    <span class="bg-blue-50 text-blue-800 border border-blue-200 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        Menunggu Approval HRD
                                    </span>
                                @elseif($inc->status_akhir === 'disetujui')
                                    <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        ✓ Resmi Disetujui
                                    </span>
                                @elseif($inc->status_akhir === 'ditolak')
                                    <span class="bg-rose-50 text-rose-800 border border-rose-200 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        ✕ Ditolak
                                    </span>
                                @else
                                    <span class="bg-slate-100 text-slate-600 text-[10px] font-medium px-2 py-0.5 rounded-full">
                                        {{ ucfirst($inc->status_akhir) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if($inc->status_rekan === 'menunggu' && $inc->status_akhir === 'menunggu_rekan')
                                    <div class="flex items-center justify-center space-x-1.5">
                                        <form id="form-accept-swap-{{ $inc->id }}" action="{{ route('tukar-shift.rekan-respond', $inc->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" value="approve">
                                            <button type="button" onclick="confirmPeerRespond('{{ $inc->id }}', 'approve')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1 rounded-lg text-xs font-bold transition-colors cursor-pointer">
                                                Setujui
                                            </button>
                                        </form>
                                        <form id="form-reject-swap-{{ $inc->id }}" action="{{ route('tukar-shift.rekan-respond', $inc->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">
                                            <button type="button" onclick="confirmPeerRespond('{{ $inc->id }}', 'reject')" class="bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-700 border border-slate-200 px-2.5 py-1 rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400 text-xs">
                                Belum ada ajakan tukar shift dari rekan kerja.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($incomingRequests->hasPages())
            <div class="mt-4">
                {{ $incomingRequests->links() }}
            </div>
        @endif
    </div>

    <!-- SECTION 2: RIWAYAT PENGAJUAN SAYA (OUTGOING) -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-800">Riwayat Pengajuan Tukar Shift Saya</h2>
                    <p class="text-xs text-slate-500">Daftar pengajuan tukar shift yang Anda inisiasi kepada rekan kerja.</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="px-4 py-3.5">Kode & Diajukan</th>
                        <th class="px-4 py-3.5">Rekan Dituju</th>
                        <th class="px-4 py-3.5">Shift Saya (Ditawarkan)</th>
                        <th class="px-4 py-3.5">Shift Rekan (Diinginkan)</th>
                        <th class="px-4 py-3.5">Status Alur</th>
                        <th class="px-4 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($myRequests as $my)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-slate-800 font-mono">{{ $my->kode_pengajuan }}</div>
                                <div class="text-[10px] text-slate-400">{{ $my->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $my->rekan->full_name ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $my->rekan->employee_code ?? '' }} &bull; {{ $my->rekan->department ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($my->pengaju_tanggal)->locale('id')->translatedFormat('l, d M Y') }}</div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold text-white mt-0.5" style="background-color: {{ $my->pengajuShift->warna ?? '#10b981' }}">
                                    {{ $my->pengajuShift->nama_shift ?? 'Shift' }} ({{ substr($my->pengajuShift->jam_masuk ?? '', 0, 5) }} - {{ substr($my->pengajuShift->jam_pulang ?? '', 0, 5) }})
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($my->rekan_tanggal)->locale('id')->translatedFormat('l, d M Y') }}</div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold text-white mt-0.5" style="background-color: {{ $my->rekanShift->warna ?? '#6366f1' }}">
                                    {{ $my->rekanShift->nama_shift ?? 'Shift' }} ({{ substr($my->rekanShift->jam_masuk ?? '', 0, 5) }} - {{ substr($my->rekanShift->jam_pulang ?? '', 0, 5) }})
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($my->status_akhir === 'menunggu_rekan')
                                    <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        <span>Menunggu Persetujuan Rekan</span>
                                    </span>
                                @elseif($my->status_akhir === 'menunggu_hrd')
                                    <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-800 border border-blue-200 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        <span>Rekan Setuju &bull; Menunggu HRD</span>
                                    </span>
                                @elseif($my->status_akhir === 'disetujui')
                                    <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>✓ Disetujui & Jadwal Ditukar</span>
                                    </span>
                                @elseif($my->status_akhir === 'ditolak')
                                    <span class="inline-flex items-center gap-1 bg-rose-50 text-rose-800 border border-rose-200 text-[10px] font-bold px-2.5 py-1 rounded-full" title="{{ $my->catatan_hrd ?: $my->catatan_rekan }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        <span>✕ Ditolak</span>
                                    </span>
                                @elseif($my->status_akhir === 'dibatalkan')
                                    <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 text-[10px] font-medium px-2.5 py-1 rounded-full">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if(in_array($my->status_akhir, ['menunggu_rekan', 'menunggu_hrd']))
                                    <form id="form-cancel-swap-{{ $my->id }}" action="{{ route('tukar-shift.cancel', $my->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="button" onclick="confirmCancelSwap('{{ $my->id }}', '{{ $my->kode_pengajuan }}')" class="text-xs font-semibold text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 px-2.5 py-1 rounded-lg transition-colors cursor-pointer">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400 text-xs">
                                Anda belum memiliki riwayat pengajuan tukar shift.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($myRequests->hasPages())
            <div class="mt-4">
                {{ $myRequests->links() }}
            </div>
        @endif
    </div>
</div>

<!-- ================= MODAL PENGAJUAN TUKAR SHIFT ================= -->
<div id="modalCreateShiftSwap" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl border border-slate-200 overflow-hidden transform transition-all animate-fade-in">
        <div class="bg-[#11763e] px-6 py-4 text-white flex items-center justify-between">
            <h3 class="font-bold text-sm sm:text-base flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                <span>Ajukan Tukar Shift Baru</span>
            </h3>
            <button type="button" onclick="closeCreateSwapModal()" class="text-white/80 hover:text-white p-1 rounded-lg">✕</button>
        </div>

        <form action="{{ route('tukar-shift.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            @if(isset($errors) && $errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 p-3.5 rounded-xl text-xs space-y-1">
                    <div class="font-bold">Gagal mengajukan tukar shift:</div>
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. Pilih Jadwal Saya -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    1. Pilih Jadwal Shift Anda yang Ingin Ditukar <span class="text-rose-500">*</span>
                </label>
                <select name="pengaju_jadwal_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-semibold focus:bg-white focus:ring-1 focus:ring-emerald-500">
                    <option value="">-- Pilih Jadwal Anda --</option>
                    @foreach($mySchedules as $sched)
                        <option value="{{ $sched->id }}" {{ old('pengaju_jadwal_id') == $sched->id ? 'selected' : '' }}>
                            {{ $sched->date->locale('id')->translatedFormat('l, d M Y') }} &bull; {{ $sched->shift_name ?? ($sched->shift->nama_shift ?? 'Shift') }} ({{ substr($sched->start_time ?? ($sched->shift->jam_masuk ?? ''), 0, 5) }} - {{ substr($sched->end_time ?? ($sched->shift->jam_pulang ?? ''), 0, 5) }} WIB)
                        </option>
                    @endforeach
                </select>
                @if($mySchedules->isEmpty())
                    <p class="text-[11px] text-amber-600 mt-1">Anda belum memiliki jadwal shift mendatang yang terplot.</p>
                @endif
            </div>

            <!-- 2. Pilih Rekan Kerja -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    2. Pilih Rekan Kerja yang Diajak Tukar <span class="text-rose-500">*</span>
                </label>
                <select name="rekan_id" id="rekanSelect" onchange="loadColleagueSchedules(this.value)" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-semibold focus:bg-white focus:ring-1 focus:ring-emerald-500">
                    <option value="">-- Pilih Rekan Kerja --</option>
                    @foreach($colleagues as $col)
                        <option value="{{ $col->id }}" {{ old('rekan_id') == $col->id ? 'selected' : '' }}>
                            {{ $col->full_name }} ({{ $col->employee_code ?? '-' }} - {{ $col->department ?? 'Umum' }})
                        </option>
                    @endforeach
                </select>
                @if($colleagues->isEmpty())
                    <p class="text-[11px] text-amber-600 mt-1">Belum ada data rekan kerja aktif yang tersedia.</p>
                @endif
            </div>

            <!-- 3. Pilih Jadwal Rekan Kerja (Loaded Dynamically) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    3. Pilih Jadwal Shift Rekan yang Anda Inginkan <span class="text-rose-500">*</span>
                </label>
                <select name="rekan_jadwal_id" id="rekanJadwalSelect" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-semibold focus:bg-white focus:ring-1 focus:ring-emerald-500" disabled>
                    <option value="">-- Silakan pilih rekan kerja terlebih dahulu --</option>
                </select>
                <p id="rekanLoadingNotice" class="text-[11px] text-emerald-600 mt-1 hidden">Memuat jadwal rekan kerja...</p>
                <p id="rekanEmptyNotice" class="text-[11px] text-amber-600 mt-1 hidden">Rekan ini belum memiliki jadwal shift mendatang yang tersedia.</p>
            </div>

            <!-- 4. Alasan Tukar -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    4. Alasan Penukaran Shift <span class="text-rose-500">*</span>
                </label>
                <textarea name="alasan" rows="3" required placeholder="Contoh: Ada keperluan keluarga mendadak pada tanggal tersebut dan sudah sepakat dengan rekan untuk bertukar shift." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-1 focus:ring-emerald-500">{{ old('alasan') }}</textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                <button type="button" onclick="closeCreateSwapModal()" class="px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold rounded-xl shadow-sm transition-all cursor-pointer">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreateSwapModal() {
        document.getElementById('modalCreateShiftSwap').classList.remove('hidden');
    }
    function closeCreateSwapModal() {
        document.getElementById('modalCreateShiftSwap').classList.add('hidden');
    }

    function loadColleagueSchedules(colleagueId, selectedJadwalId = null) {
        const select = document.getElementById('rekanJadwalSelect');
        const loading = document.getElementById('rekanLoadingNotice');
        const emptyNotice = document.getElementById('rekanEmptyNotice');

        if (emptyNotice) emptyNotice.classList.add('hidden');

        if (!colleagueId) {
            select.innerHTML = '<option value="">-- Silakan pilih rekan kerja terlebih dahulu --</option>';
            select.disabled = true;
            return;
        }

        loading.classList.remove('hidden');
        select.disabled = true;

        fetch('{{ route('tukar-shift.jadwal-rekan') }}?colleague_id=' + encodeURIComponent(colleagueId), {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(res => res.json())
            .then(data => {
                loading.classList.add('hidden');
                select.disabled = false;
                select.innerHTML = '';

                if (data.success && data.schedules.length > 0) {
                    select.innerHTML = '<option value="">-- Pilih Jadwal Shift Rekan --</option>';
                    data.schedules.forEach(s => {
                        const opt = document.createElement('option');
                        opt.value = s.id;
                        opt.textContent = `${s.formatted_date} • ${s.shift_name} (${s.jam})`;
                        if (selectedJadwalId && String(s.id) === String(selectedJadwalId)) {
                            opt.selected = true;
                        }
                        select.appendChild(opt);
                    });
                } else {
                    select.innerHTML = '<option value="">Rekan ini belum memiliki jadwal shift mendatang</option>';
                    if (emptyNotice) emptyNotice.classList.remove('hidden');
                }
            })
            .catch(err => {
                loading.classList.add('hidden');
                select.disabled = false;
                select.innerHTML = '<option value="">Gagal memuat jadwal rekan</option>';
            });
    }

    @if(isset($errors) && $errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            openCreateSwapModal();
            @if(old('rekan_id'))
                loadColleagueSchedules("{{ old('rekan_id') }}", "{{ old('rekan_jadwal_id') }}");
            @endif
        });
    @endif

    function confirmPeerRespond(id, action) {
        const isApprove = action === 'approve';
        Swal.fire({
            title: isApprove ? 'Setujui Ajakan Tukar Shift?' : 'Tolak Ajakan Tukar Shift?',
            text: isApprove
                ? 'Setelah Anda menyetujui, pengajuan ini akan diteruskan ke HRD untuk persetujuan akhir dan perubahan jadwal.'
                : 'Ajakan tukar shift ini akan ditolak dan tidak akan dilanjutkan ke HRD.',
            icon: isApprove ? 'question' : 'warning',
            showCancelButton: true,
            confirmButtonColor: isApprove ? '#11763e' : '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: isApprove ? 'Ya, Saya Setuju' : 'Ya, Tolak',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const formId = isApprove ? 'form-accept-swap-' + id : 'form-reject-swap-' + id;
                document.getElementById(formId).submit();
            }
        });
    }

    function confirmCancelSwap(id, code) {
        Swal.fire({
            title: 'Batalkan Pengajuan?',
            text: `Apakah Anda yakin ingin membatalkan pengajuan tukar shift ${code}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Kembali',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-cancel-swap-' + id).submit();
            }
        });
    }
</script>
@endsection
