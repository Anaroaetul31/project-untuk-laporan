@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-10">
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold px-4 py-3 rounded-xl flex items-center space-x-2">
            <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold px-4 py-3 rounded-xl flex items-center space-x-2">
            <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

        <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-5">
            <span class="bg-black/20 text-emerald-50 px-4 py-1.5 rounded-full text-[11px] font-semibold tracking-wide">
                Halaman Khusus Administrator
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 lg:gap-8 w-full">
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-2xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-3 tracking-tight leading-tight">Kelola Persetujuan Cuti</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-xl mb-4 sm:mb-7">
                    Daftar semua pengajuan cuti dan dispensasi karyawan yang membutuhkan persetujuan Anda.
                </div>
            </div>

            <div class="shrink-0 w-full lg:w-auto">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 sm:p-5 flex items-center space-x-4 shadow-sm min-w-[240px]">
                    <div class="bg-amber-400/20 text-amber-300 p-3 rounded-xl shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-emerald-100/90 uppercase tracking-widest mb-1">Status Antrean</div>
                        <div class="text-2xl font-extrabold text-white leading-none tracking-tight">
                            {{ $allRequests->where('status', 'menunggu')->count() }} Menunggu
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-6">
        <!-- Table Toolbar -->
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center bg-slate-50/50 gap-4">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-800">Daftar Antrean Cuti Karyawan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola dan berikan persetujuan untuk pengajuan cuti yang masuk.</p>
            </div>
            
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <form id="filter-form-cuti" action="{{ route('cuti.kelola') }}" method="GET" class="flex items-center space-x-2.5 flex-1 md:flex-initial">
                    <div class="relative flex-1 md:w-64">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="search" name="search" id="search-cuti" value="{{ request('search') }}" onsearch="if(!this.value) document.getElementById('filter-form-cuti').submit()" placeholder="Cari nama, NIP, alasan..." class="w-full bg-white border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] outline-none block pl-9 pr-4 py-2.5 transition-colors placeholder:text-slate-400">
                    </div>
                    <select name="status" id="filter-status-cuti" onchange="document.getElementById('filter-form-cuti').submit()" class="bg-white border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] outline-none block px-3.5 py-2.5 cursor-pointer transition-colors font-medium">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    @if(request('search') || request('status'))
                        <a href="{{ route('cuti.kelola') }}" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-500 rounded-xl transition-colors" title="Reset Pencarian">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>

                <!-- Tombol Tunggal Export Excel -->
                <a href="{{ route('hrd.approval-cuti.export', request()->all()) }}" class="inline-flex items-center space-x-2 px-4 py-2.5 bg-[#11763e] hover:bg-[#0c592e] text-white font-bold text-xs sm:text-[13px] rounded-xl transition-all shadow-sm shrink-0 cursor-pointer" title="Unduh rekap cuti ke file Excel (.xlsx)">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Export Excel</span>
                </a>
            </div>
        </div>
        
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/60 text-[11px] uppercase text-slate-400 font-bold border-b border-slate-200 tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Karyawan</th>
                        <th class="px-6 py-3.5">Jenis Cuti</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($allRequests as $req)
                    <tr class="cuti-row hover:bg-slate-50/60 transition-colors" data-name="{{ strtolower($req->employee->full_name ?? '') }}" data-status="{{ strtolower($req->status) }}">
                        <!-- 1. Karyawan -->
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 overflow-hidden shrink-0">
                                    <img src="{{ ($req->employee && $req->employee->photo) ? Storage::url($req->employee->photo) : ('https://ui-avatars.com/api/?name=' . urlencode($req->employee->full_name ?? 'U') . '&background=11763e&color=fff&bold=true') }}" alt="{{ $req->employee->full_name ?? 'Pegawai' }}" class="w-full h-full object-cover">
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 text-[13px] leading-snug truncate">
                                        {{ $req->employee->full_name ?? '-' }}
                                    </div>
                                    <div class="text-[11px] text-slate-400 truncate mt-0.5">
                                        {{ $req->employee->employee_code ?: ('AD-' . ($req->employee->id ?? '')) }} &bull; {{ $req->employee->position ?? ($req->employee->department ?? 'Staff') }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- 2. Jenis Cuti -->
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800 text-[13px]">
                                {{ $req->jenis_label }}
                            </div>
                            <div class="text-[11px] text-slate-400 mt-0.5">
                                {{ $req->jumlah_hari }} Hari{{ $req->alasan ? ' • ' . Str::limit($req->alasan, 35) : '' }}
                            </div>
                        </td>

                        <!-- 3. Tanggal -->
                        <td class="px-6 py-4">
                            <div class="text-xs font-semibold text-slate-800">
                                {{ $req->tanggal_mulai ? $req->tanggal_mulai->translatedFormat('d M Y') : '-' }}
                            </div>
                            <div class="text-[11px] text-slate-400 mt-0.5">
                                s/d {{ $req->tanggal_selesai ? $req->tanggal_selesai->translatedFormat('d M Y') : '-' }}
                            </div>
                        </td>

                        <!-- 4. Status -->
                        <td class="px-6 py-4">
                            @if($req->status === 'disetujui')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Disetujui
                                </span>
                            @elseif($req->status === 'ditolak')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                    Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    Menunggu
                                </span>
                            @endif
                        </td>

                        <!-- 5. Aksi -->
                        <td class="px-6 py-4 text-right">
                            <button type="button" 
                                onclick="openDetailModal(this)"
                                data-id="{{ $req->id }}"
                                data-kode="{{ $req->kode_pengajuan }}"
                                data-nama="{{ $req->employee->full_name ?? '-' }}"
                                data-nip="{{ $req->employee->employee_code ?? '-' }}"
                                data-jabatan="{{ $req->employee->position ?? '-' }}"
                                data-jenis="{{ $req->jenis_label }}"
                                data-keterangan="{{ $req->keterangan_jenis ?? '-' }}"
                                data-tanggal-mulai="{{ $req->tanggal_mulai ? $req->tanggal_mulai->format('d M Y') : '-' }}"
                                data-tanggal-selesai="{{ $req->tanggal_selesai ? $req->tanggal_selesai->format('d M Y') : '-' }}"
                                data-jumlah-hari="{{ $req->jumlah_hari }}"
                                data-alasan="{{ e($req->alasan) }}"
                                data-status="{{ $req->status }}"
                                data-status-label="{{ $req->status_label }}"
                                data-lampiran="{{ json_encode(array_map(fn($f) => asset('storage/' . $f), $req->lampiran_list)) }}"
                                data-created="{{ $req->created_at ? $req->created_at->format('d M Y, H:i') . ' WIB' : '-' }}"
                                data-approve-url="{{ route('cuti.approve', $req) }}"
                                data-reject-url="{{ route('cuti.reject', $req) }}"
                                class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 hover:border-emerald-200 text-xs font-semibold transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                <span>Detail</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <h3 class="text-sm font-bold text-slate-800 mb-1">Tidak Ada Data Pengajuan</h3>
                            <p class="text-xs text-slate-500 max-w-sm mx-auto">Tidak ditemukan pengajuan cuti yang sesuai dengan kriteria filter saat ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Server-Side Pagination Links -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-medium">
            <span>Menampilkan <strong>{{ $allRequests->firstItem() ?? 0 }}</strong> - <strong>{{ $allRequests->lastItem() ?? 0 }}</strong> dari <strong>{{ $allRequests->total() }}</strong> pengajuan cuti</span>
            <div class="flex items-center space-x-1">
                {{ $allRequests->links('pagination::tailwind') }}
            </div>
        </div>
    </div>

    <!-- Modal Detail Pengajuan Cuti (Compact & Presisi Modern HRIS Design) -->
    <div id="modalDetailCuti" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-200">
        <div class="relative w-full max-w-xl bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden transform transition-all my-auto animate-in fade-in zoom-in-95 duration-150 flex flex-col">
            
            <!-- Modal Header Kompak & Rapi -->
            <div class="px-4 py-3.5 sm:px-5 sm:py-4 bg-gradient-to-r from-emerald-50/70 via-white to-white border-b border-slate-100 flex items-start sm:items-center justify-between gap-3 shrink-0">
                <div class="flex items-start sm:items-center space-x-2.5 sm:space-x-3 min-w-0">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-100/80 text-[#11763e] flex items-center justify-center shadow-xs shrink-0 mt-0.5 sm:mt-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-sm font-extrabold text-slate-800 tracking-tight leading-tight">Detail Permohonan Cuti</h3>
                        <div class="text-[10px] sm:text-[11px] text-slate-400 mt-1 sm:mt-0.5 flex flex-wrap items-center gap-1 sm:gap-1.5 font-medium">
                            <span class="text-slate-400">Kode:</span>
                            <span id="modalKode" class="font-mono font-bold text-slate-700 bg-slate-100 border border-slate-200/60 px-1.5 py-0.5 rounded text-[9px] sm:text-[10px]">-</span>
                            <span class="text-slate-300 hidden sm:inline">&bull;</span>
                            <span class="text-slate-400 ml-1 sm:ml-0">Diajukan:</span>
                            <span id="modalWaktu" class="text-slate-600 font-semibold truncate">-</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-1.5 sm:space-x-2 shrink-0">
                    <span id="modalStatusBadge" class="text-[9px] sm:text-[10px] font-bold px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200/80 shadow-xs whitespace-nowrap">Menunggu</span>
                    <button type="button" onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-700 hover:bg-slate-100 p-1 sm:p-1.5 rounded-lg transition-colors cursor-pointer" title="Tutup Modal">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body Kompak & Pas (Tidak Terlalu Longgar) -->
            <div class="p-3.5 sm:p-5 space-y-3 sm:space-y-3.5 max-h-[75vh] sm:max-h-[72vh] overflow-y-auto">
                <!-- Card Data Karyawan -->
                <div class="p-3 sm:p-3.5 bg-gradient-to-r from-slate-50 via-slate-50/80 to-emerald-50/20 rounded-xl border border-slate-200/70 flex items-center justify-between gap-2">
                    <div class="flex items-center space-x-2.5 sm:space-x-3 min-w-0">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-[#0e5c2b] text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-xs" id="modalAvatar">
                            DP
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-xs sm:text-xs font-extrabold text-slate-900 leading-tight truncate" id="modalNama">-</h4>
                            <div class="text-[10px] sm:text-[11px] text-slate-500 mt-1 flex flex-wrap items-center gap-1 sm:gap-1.5 font-medium">
                                <span id="modalJabatan" class="text-emerald-700 font-bold bg-emerald-50 px-1.5 py-0.5 rounded text-[9px] sm:text-[10px] whitespace-nowrap">-</span>
                                <span class="text-slate-300 hidden sm:inline">&bull;</span>
                                <span class="text-slate-400 ml-1 sm:ml-0">NIP:</span>
                                <span id="modalNip" class="font-mono text-slate-700 font-semibold text-[10px] sm:text-[11px] whitespace-nowrap">-</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right pl-3 sm:pl-4 border-l border-slate-200 shrink-0">
                        <span class="text-[8px] sm:text-[9px] uppercase font-bold text-slate-400 tracking-wider block whitespace-nowrap">Total Durasi</span>
                        <div class="text-base sm:text-lg font-black text-emerald-700 leading-tight mt-0.5 whitespace-nowrap" id="modalJumlahHari">0 Hari</div>
                    </div>
                </div>

                <!-- Grid Informasi Cuti & Rentang Waktu -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-xs">
                        <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1">Kategori &amp; Rincian</div>
                        <div class="text-xs font-bold text-slate-800" id="modalJenis">-</div>
                        <div class="text-[11px] text-slate-600 mt-1 flex items-center gap-1">
                            <span class="text-slate-400">Rincian:</span>
                            <span id="modalKeterangan" class="font-bold text-emerald-800 bg-emerald-50 border border-emerald-200/60 px-1.5 py-0.5 rounded text-[10px]">-</span>
                        </div>
                    </div>

                    <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-xs">
                        <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1">Rentang Tanggal Cuti</div>
                        <div class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                            <span id="modalTanggalMulai">-</span>
                            <span class="text-slate-400 font-normal">&rarr;</span>
                            <span id="modalTanggalSelesai">-</span>
                        </div>
                        <div class="text-[10px] text-emerald-600 font-medium mt-1 flex items-center gap-1">
                            <svg class="w-3 h-3 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            <span>Hari Kerja (Weekend diabaikan)</span>
                        </div>
                    </div>
                </div>

                <!-- Alasan Cuti -->
                <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-xs space-y-1.5">
                    <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Alasan Cuti &amp; Catatan Serah Terima Tugas</div>
                    <div class="text-xs text-slate-700 leading-relaxed whitespace-pre-line bg-slate-50/80 p-2.5 rounded-lg border border-slate-100 font-normal" id="modalAlasan">-</div>
                </div>

                <!-- Berkas Pendukung -->
                <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-xs space-y-1.5">
                    <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Berkas Pendukung / Surat Dokter</div>
                    <div id="modalLampiranContainer" class="pt-0.5">
                        <!-- Populated via JS -->
                    </div>
                </div>

                <!-- Catatan Verifikasi HRD (Hanya bila status masih menunggu) -->
                <div id="modalCatatanSection" class="p-3 bg-slate-50/90 rounded-xl border border-slate-200/90 space-y-1.5">
                    <label for="modalCatatanPersetujuan" class="block text-[11px] font-bold text-slate-700">Catatan Verifikasi HRD (Opsional):</label>
                    <textarea id="modalCatatanPersetujuan" rows="2" placeholder="Tuliskan catatan verifikasi persetujuan atau alasan penolakan bila diperlukan..." class="w-full bg-white border border-slate-200 text-slate-700 text-xs rounded-lg p-2.5 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors resize-none shadow-xs"></textarea>
                </div>
            </div>

            <!-- Modal Footer: Aksi yang Kompak, Rapi dan Presisi -->
            <div class="px-4 py-3 sm:px-5 sm:py-3.5 bg-slate-50/90 border-t border-slate-200/80 flex items-center justify-between gap-2.5 sm:gap-3 shrink-0 rounded-b-2xl">
                <div>
                    <!-- Tombol Tutup Sekunder bila ada tombol aksi di kanan -->
                    <button type="button" id="modalBtnTutupKiri" onclick="closeDetailModal()" class="px-3.5 py-2 sm:px-4 sm:py-2 text-xs font-bold text-slate-600 hover:text-slate-800 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition-all shadow-xs cursor-pointer">
                        Tutup
                    </button>
                </div>
                
                <div class="flex items-center space-x-2 justify-end">
                    <!-- Tombol Tutup Utama bila permohonan sudah selesai/tidak ada aksi -->
                    <button type="button" id="modalBtnTutupKanan" onclick="closeDetailModal()" class="hidden px-4 py-2 sm:px-5 sm:py-2 text-xs font-bold text-white bg-[#11763e] hover:bg-[#0a4520] active:scale-95 rounded-xl transition-all shadow-xs cursor-pointer">
                        Tutup
                    </button>

                    <!-- Container Tombol Aksi Persetujuan -->
                    <div id="modalActionButtons" class="flex items-center space-x-2">
                        <!-- Form Tolak -->
                        <form id="modalRejectForm" method="POST" onsubmit="return handleModalSubmit('tolak')">
                            @csrf @method('PATCH')
                            <input type="hidden" name="catatan_persetujuan" class="modalHiddenCatatan">
                            <button type="submit" class="bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 hover:border-rose-300 text-xs font-bold px-3 py-2 sm:px-3.5 sm:py-2 rounded-xl shadow-xs transition-colors flex items-center space-x-1 sm:space-x-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                <span>Tolak</span>
                            </button>
                        </form>

                        <!-- Form Setujui -->
                        <form id="modalApproveForm" method="POST" onsubmit="return handleModalSubmit('setujui')">
                            @csrf @method('PATCH')
                            <input type="hidden" name="catatan_persetujuan" class="modalHiddenCatatan">
                            <button type="submit" class="bg-[#11763e] hover:bg-[#0a4520] active:scale-95 text-white text-xs font-bold px-3.5 py-2 sm:px-4 sm:py-2 rounded-xl shadow-xs transition-all flex items-center space-x-1 sm:space-x-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Setujui</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Modal backdrop and escape key listeners
        const modal = document.getElementById('modalDetailCuti');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeDetailModal();
                }
            });
        }
        // Pencarian otomatis (live search) saat mengetik & reset otomatis saat dikosongkan
        const searchInput = document.getElementById('search-cuti');
        const form = document.getElementById('filter-form-cuti');
        let debounceTimer = null;

        if (searchInput && form) {
            if (searchInput.value) {
                searchInput.focus();
                const len = searchInput.value.length;
                searchInput.setSelectionRange(len, len);
            }

            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                if (this.value.trim() === '') {
                    form.submit();
                    return;
                }
                debounceTimer = setTimeout(function() {
                    form.submit();
                }, 400);
            });
        }
    });

    function openDetailModal(btn) {
        const d = btn.dataset;
        document.getElementById('modalKode').textContent = d.kode || '-';
        document.getElementById('modalWaktu').textContent = d.created || '-';
        document.getElementById('modalNama').textContent = d.nama || '-';
        document.getElementById('modalNip').textContent = d.nip || '-';
        document.getElementById('modalJabatan').textContent = d.jabatan || '-';
        document.getElementById('modalJenis').textContent = d.jenis || '-';
        document.getElementById('modalKeterangan').textContent = d.keterangan || '-';
        document.getElementById('modalTanggalMulai').textContent = d.tanggalMulai || '-';
        document.getElementById('modalTanggalSelesai').textContent = d.tanggalSelesai || '-';
        document.getElementById('modalJumlahHari').textContent = (d.jumlahHari || '0') + ' Hari';
        document.getElementById('modalAlasan').textContent = d.alasan || '-';

        // Avatar initials
        const words = (d.nama || '').trim().split(' ');
        let initials = 'U';
        if (words.length >= 2) {
            initials = (words[0][0] + words[1][0]).toUpperCase();
        } else if (words.length === 1 && words[0].length > 0) {
            initials = words[0].substring(0, 2).toUpperCase();
        }
        document.getElementById('modalAvatar').textContent = initials;

        // Status badge & tombol footer
        const badge = document.getElementById('modalStatusBadge');
        const actionButtons = document.getElementById('modalActionButtons');
        const catatanSection = document.getElementById('modalCatatanSection');
        const btnTutupKiri = document.getElementById('modalBtnTutupKiri');
        const btnTutupKanan = document.getElementById('modalBtnTutupKanan');
        const status = (d.status || '').toLowerCase();

        if (status === 'disetujui') {
            badge.className = 'text-[11px] font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200/80 shadow-xs';
            badge.textContent = 'Disetujui';
            if (actionButtons) actionButtons.classList.add('hidden');
            if (catatanSection) catatanSection.classList.add('hidden');
            if (btnTutupKiri) btnTutupKiri.classList.add('hidden');
            if (btnTutupKanan) btnTutupKanan.classList.remove('hidden');
        } else if (status === 'ditolak') {
            badge.className = 'text-[11px] font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider bg-rose-100 text-rose-800 border border-rose-200/80 shadow-xs';
            badge.textContent = 'Ditolak';
            if (actionButtons) actionButtons.classList.add('hidden');
            if (catatanSection) catatanSection.classList.add('hidden');
            if (btnTutupKiri) btnTutupKiri.classList.add('hidden');
            if (btnTutupKanan) btnTutupKanan.classList.remove('hidden');
        } else {
            badge.className = 'text-[11px] font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200/80 shadow-xs';
            badge.textContent = 'Menunggu';
            if (actionButtons) actionButtons.classList.remove('hidden');
            if (catatanSection) catatanSection.classList.remove('hidden');
            if (btnTutupKiri) btnTutupKiri.classList.remove('hidden');
            if (btnTutupKanan) btnTutupKanan.classList.add('hidden');
        }

        // Lampiran (Mendukung 1 atau banyak berkas)
        const lampiranContainer = document.getElementById('modalLampiranContainer');
        let fileUrls = [];
        if (d.lampiran && d.lampiran.trim() !== '') {
            try {
                const parsed = JSON.parse(d.lampiran);
                if (Array.isArray(parsed)) fileUrls = parsed;
                else if (typeof parsed === 'string') fileUrls = [parsed];
            } catch (err) {
                fileUrls = [d.lampiran];
            }
        }

        if (fileUrls.length > 0) {
            lampiranContainer.innerHTML = `
                <div class="flex flex-wrap gap-2">
                    ${fileUrls.map((url, idx) => `
                        <a href="${url}" target="_blank" class="inline-flex items-center space-x-2 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3.5 py-2 rounded-xl transition-colors shadow-xs">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                            <span>${fileUrls.length > 1 ? `Berkas ${idx + 1}` : 'Buka / Unduh Berkas'}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                    `).join('')}
                </div>
            `;
        } else {
            lampiranContainer.innerHTML = `
                <div class="text-xs text-slate-400 italic">Tidak ada berkas pendukung yang dilampirkan.</div>
            `;
        }

        // Action URLs
        document.getElementById('modalApproveForm').action = d.approveUrl || '#';
        document.getElementById('modalRejectForm').action = d.rejectUrl || '#';
        document.getElementById('modalCatatanPersetujuan').value = '';

        // Tampilkan modal
        document.getElementById('modalDetailCuti').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('modalDetailCuti').classList.add('hidden');
    }

    function handleModalSubmit(action) {
        const catatan = document.getElementById('modalCatatanPersetujuan').value;
        document.querySelectorAll('.modalHiddenCatatan').forEach(el => el.value = catatan);

        if (action === 'tolak') {
            Swal.fire({
                title: 'Tolak Permohonan Cuti?',
                text: 'Permohonan cuti ini akan ditandai sebagai Ditolak.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Tolak',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs',
                    cancelButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('modalRejectForm').submit();
                }
            });
            return false;
        }

        Swal.fire({
            title: 'Setujui Permohonan Cuti?',
            text: 'Pengajuan cuti karyawan akan disahkan dan kuota cuti akan disesuaikan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#11763e',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('modalApproveForm').submit();
            }
        });
        return false;
    }
</script>
@endpush
@endsection
