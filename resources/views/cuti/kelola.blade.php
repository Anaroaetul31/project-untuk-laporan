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
        <!-- Animated Decorative Squares (center area, not overlapping content) -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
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

            <div class="shrink-0 flex flex-col space-y-4 w-full lg:w-[320px]">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 flex items-center space-x-4 shadow-sm">
                    <div class="bg-amber-400/20 text-amber-300 p-3 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-emerald-100/90 uppercase tracking-widest mb-1">Status Antrean</div>
                        <div class="text-[22px] font-extrabold text-white leading-none tracking-tight">
                            {{ $allRequests->where('status', 'menunggu')->count() }} Menunggu
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-6">
            <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center bg-slate-50/50 gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Daftar Antrean Cuti Karyawan</h2>
                    <p class="text-xs text-slate-500 mt-1">Kelola dan berikan persetujuan untuk pengajuan cuti yang masuk.</p>
                </div>
                
                <div class="flex items-center space-x-3 w-full md:w-auto">
                    <div class="relative flex-1 md:w-64">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" id="search-cuti" placeholder="Cari nama karyawan..." class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] outline-none block pl-9 pr-4 py-2.5 transition-colors">
                    </div>
                    <select id="filter-status-cuti" class="bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] outline-none block px-4 py-2.5 cursor-pointer transition-colors">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-bold border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4">Karyawan</th>
                            <th class="px-6 py-4">Jenis Cuti</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($allRequests as $req)
                        <tr class="cuti-row hover:bg-slate-50/50 transition-colors" data-name="{{ strtolower($req->employee->full_name ?? '') }}" data-status="{{ strtolower($req->status) }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-200 overflow-hidden shrink-0">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($req->employee->full_name ?? '-') }}&background=0d9488&color=fff" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $req->employee->full_name ?? '-' }}</div>
                                        <div class="text-[10px] text-slate-500 mt-0.5">{{ $req->alasan }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-700">{{ $req->jenis_label }}</span>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $req->jumlah_hari }} Hari</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-slate-600">{{ $req->tanggal_mulai->format('d M Y') }}</div>
                                <div class="text-[10px] text-slate-400">s/d {{ $req->tanggal_selesai->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($req->status === 'disetujui')
                                    <span class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-md">Disetujui</span>
                                @elseif($req->status === 'ditolak')
                                    <span class="bg-rose-100 text-rose-700 text-[10px] font-bold px-2.5 py-1 rounded-md">Ditolak</span>
                                @else
                                    <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2.5 py-1 rounded-md">Menunggu</span>
                                @endif
                            </td>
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
                                    data-tanggal-mulai="{{ $req->tanggal_mulai->format('d M Y') }}"
                                    data-tanggal-selesai="{{ $req->tanggal_selesai->format('d M Y') }}"
                                    data-jumlah-hari="{{ $req->jumlah_hari }}"
                                    data-alasan="{{ e($req->alasan) }}"
                                    data-status="{{ $req->status }}"
                                    data-status-label="{{ $req->status_label }}"
                                    data-lampiran="{{ $req->lampiran ? asset('storage/' . $req->lampiran) : '' }}"
                                    data-created="{{ $req->created_at ? $req->created_at->format('d M Y, H:i') . ' WIB' : '-' }}"
                                    data-approve-url="{{ route('cuti.approve', $req) }}"
                                    data-reject-url="{{ route('cuti.reject', $req) }}"
                                    class="bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[11px] font-bold px-3 py-1.5 rounded-lg shadow-sm transition-colors inline-flex items-center space-x-1.5 cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    <span>Detail</span>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400 text-sm">Belum ada pengajuan cuti yang masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    <!-- Modal Detail Pengajuan Cuti -->
    <div id="modalDetailCuti" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden transform transition-all my-8 animate-in fade-in zoom-in-95 duration-150">
            <!-- Modal Header -->
            <div class="px-6 py-5 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Detail Permohonan Cuti</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Kode: <span id="modalKode" class="font-mono font-semibold text-slate-600">-</span> &bull; Waktu Diajukan: <span id="modalWaktu" class="text-slate-600 font-medium">-</span></p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <span id="modalStatusBadge" class="text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider bg-amber-100 text-amber-700">Menunggu</span>
                    <button type="button" onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-1.5 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body (Isi lengkap form saat karyawan mengajukan cuti) -->
            <div class="p-6 space-y-5 max-h-[72vh] overflow-y-auto">
                <!-- Data Karyawan -->
                <div class="p-4 bg-slate-50/80 rounded-xl border border-slate-100 flex items-center justify-between">
                    <div class="flex items-center space-x-3.5">
                        <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm shrink-0 border border-emerald-200" id="modalAvatar">
                            DP
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800" id="modalNama">-</h4>
                            <div class="text-xs text-slate-500 mt-0.5">
                                <span id="modalJabatan">-</span> &bull; NIP: <span id="modalNip" class="font-mono font-medium">-</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Total Durasi</span>
                        <div class="text-lg font-black text-emerald-700" id="modalJumlahHari">0 Hari</div>
                    </div>
                </div>

                <!-- Informasi Cuti & Rentang Waktu -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-3.5 bg-white rounded-xl border border-slate-200">
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Kategori & Rincian Cuti</div>
                        <div class="text-[13px] font-bold text-slate-800" id="modalJenis">-</div>
                        <div class="text-xs text-slate-500 mt-0.5">Rincian: <span id="modalKeterangan" class="font-medium text-slate-700">-</span></div>
                    </div>

                    <div class="p-3.5 bg-white rounded-xl border border-slate-200">
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Rentang Tanggal Cuti</div>
                        <div class="text-[13px] font-bold text-slate-800">
                            <span id="modalTanggalMulai">-</span> s/d <span id="modalTanggalSelesai">-</span>
                        </div>
                        <div class="text-xs text-emerald-600 font-medium mt-0.5">Hari Kerja (Sabtu &amp; Minggu tidak dihitung)</div>
                    </div>
                </div>

                <!-- Alasan Cuti & Catatan Serah Terima Tugas -->
                <div class="p-4 bg-white rounded-xl border border-slate-200">
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Alasan Cuti &amp; Catatan Serah Terima Tugas</div>
                    <div class="text-xs text-slate-700 leading-relaxed whitespace-pre-line bg-slate-50 p-3.5 rounded-lg border border-slate-100 font-normal" id="modalAlasan">-</div>
                </div>

                <!-- Berkas Pendukung / Surat Keterangan -->
                <div class="p-4 bg-white rounded-xl border border-slate-200">
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Berkas Pendukung / Surat Dokter</div>
                    <div id="modalLampiranContainer">
                        <!-- Populated via JS -->
                    </div>
                </div>

                <!-- Catatan Verifikasi HRD (Opsional) -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                    <label for="modalCatatanPersetujuan" class="block text-[11px] font-bold text-slate-700 mb-1.5">Catatan Verifikasi HRD (Opsional):</label>
                    <textarea id="modalCatatanPersetujuan" rows="2" placeholder="Tuliskan catatan verifikasi persetujuan atau alasan penolakan bila diperlukan..." class="w-full bg-white border border-slate-200 text-slate-700 text-xs rounded-xl p-3 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-colors resize-none"></textarea>
                </div>
            </div>

            <!-- Modal Footer: Tombol Aksi Setuju & Tolak -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="button" onclick="closeDetailModal()" class="w-full sm:w-auto px-4 py-2 text-xs font-bold text-slate-600 hover:text-slate-800 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition-colors shadow-sm">
                    Tutup
                </button>
                <div class="flex items-center space-x-2.5 w-full sm:w-auto justify-end">
                    <!-- Form Tolak -->
                    <form id="modalRejectForm" method="POST" onsubmit="return handleModalSubmit('tolak')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="catatan_persetujuan" class="modalHiddenCatatan">
                        <button type="submit" class="bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-[11px] font-bold px-4 py-2 rounded-xl shadow-sm transition-colors flex items-center space-x-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            <span>Tolak Pengajuan</span>
                        </button>
                    </form>

                    <!-- Form Setujui -->
                    <form id="modalApproveForm" method="POST" onsubmit="return handleModalSubmit('setujui')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="catatan_persetujuan" class="modalHiddenCatatan">
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold px-5 py-2 rounded-xl shadow-sm transition-colors flex items-center space-x-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            <span>Setujui Pengajuan</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search-cuti');
        const filterSelect = document.getElementById('filter-status-cuti');
        const rows = document.querySelectorAll('.cuti-row');

        function applyFilters() {
            const query = searchInput.value.toLowerCase().trim();
            const status = filterSelect.value.toLowerCase().trim();

            rows.forEach(row => {
                const name = (row.dataset.name || '').toLowerCase();
                const rowStatus = (row.dataset.status || '').toLowerCase();

                const matchQuery = !query || name.includes(query);
                const matchStatus = !status || rowStatus === status;

                if (matchQuery && matchStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        if (searchInput) searchInput.addEventListener('input', applyFilters);
        if (filterSelect) filterSelect.addEventListener('change', applyFilters);

        // Modal backdrop and escape key listeners
        const modal = document.getElementById('modalDetailCuti');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeDetailModal();
                }
            });
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDetailModal();
            }
        });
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

        // Status badge
        const badge = document.getElementById('modalStatusBadge');
        const status = (d.status || '').toLowerCase();
        if (status === 'disetujui') {
            badge.className = 'text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider bg-emerald-100 text-emerald-700';
            badge.textContent = 'Disetujui';
        } else if (status === 'ditolak') {
            badge.className = 'text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider bg-rose-100 text-rose-700';
            badge.textContent = 'Ditolak';
        } else {
            badge.className = 'text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider bg-amber-100 text-amber-700';
            badge.textContent = 'Menunggu';
        }

        // Lampiran
        const lampiranContainer = document.getElementById('modalLampiranContainer');
        if (d.lampiran && d.lampiran.trim() !== '') {
            lampiranContainer.innerHTML = `
                <a href="${d.lampiran}" target="_blank" class="inline-flex items-center space-x-2 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3.5 py-2 rounded-xl transition-colors shadow-sm">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                    <span>Buka / Unduh Berkas Lampiran</span>
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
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
            return confirm('Yakin ingin MENOLAK permohonan cuti ini?');
        }
        return confirm('Yakin ingin MENYETUJUI permohonan cuti ini?');
    }
</script>
@endpush
@endsection
