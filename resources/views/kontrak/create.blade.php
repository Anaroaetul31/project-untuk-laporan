@extends('layouts.app')

@section('title', 'Tambah Kontrak')

@section('content')
<div class="flex flex-col gap-6 max-w-4xl mx-auto relative">

    <!-- Modal Popup Pilih Proposal Teknis -->
    <div id="proposalModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-primary-950/60 backdrop-blur-sm transition-all duration-300">
        <div class="bg-white dark:bg-primary-900 rounded-3xl shadow-2xl w-full max-w-lg p-6 border border-gray-100 dark:border-primary-800 transform transition-all relative mx-4">
            <div class="flex items-center gap-4 mb-6">
                <div class="p-3.5 bg-accent/10 text-accent rounded-2xl shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-primary-900 dark:text-white tracking-tight">Pilih Proposal Teknis</h3>
                    <p class="text-xs text-primary-500 dark:text-primary-400 mt-1">Proposal teknis berstatus <span class="font-bold text-emerald-600 dark:text-emerald-400">Diterima</span></p>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-primary-800 dark:text-primary-200 mb-2">
                    Daftar Proposal Teknis Terbukti Diterima <span class="text-rose-500">*</span>
                </label>
                
                <select id="modalProposalSelect" class="w-full px-4 py-3 bg-gray-50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white text-sm rounded-xl focus:ring-2 focus:ring-accent focus:border-accent block transition-all shadow-sm cursor-pointer">
                    <option value="">-- Pilih Proposal Teknis Diterima --</option>
                    @forelse($proposals as $proposal)
                        <option value="{{ $proposal->id }}"
                                data-corporate="{{ $proposal->pelangganCorporate->nama_corporate ?? 'Pelanggan Corporate #' . $proposal->pelanggan_corporate_id }}">
                            Proposal #{{ $proposal->id }} - {{ $proposal->pelangganCorporate->nama_corporate ?? 'Corporate #' . $proposal->pelanggan_corporate_id }} ({{ \Carbon\Carbon::parse($proposal->created_at)->format('d/m/Y') }})
                        </option>
                    @empty
                        <option value="" disabled>-- Tidak ada Proposal Teknis berstatus Diterima --</option>
                    @endforelse
                </select>
                
                <p id="modalError" class="text-rose-500 text-xs mt-2 hidden font-semibold flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Silakan pilih salah satu proposal teknis terlebih dahulu (atau lewati untuk menginput manual).
                </p>
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-gray-100 dark:border-primary-800">
                <button type="button" onclick="tutupModalProposal()" class="px-4 py-2.5 bg-gray-100 dark:bg-primary-800 text-gray-700 dark:text-primary-300 rounded-xl text-xs font-semibold hover:bg-gray-200 dark:hover:bg-primary-700 transition-colors">
                    Lewati (Input Manual)
                </button>
                <button type="button" onclick="pilihProposal()" class="px-5 py-2.5 bg-accent hover:bg-accent-600 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-accent/20 flex items-center gap-2">
                    Gunakan Proposal Ini
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Header Page -->
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-accent/10 dark:bg-accent/20 text-accent rounded-2xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Tambah Kontrak Baru</h1>
                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Masukkan rincian data kontrak dan unggah berkas surat kontrak.</p>
            </div>
        </div>
        <a href="{{ route('kontrak.index') }}" class="px-4 py-2 bg-primary-100 text-primary-700 hover:bg-primary-200 dark:bg-primary-800 dark:text-primary-300 dark:hover:bg-primary-700 rounded-xl text-sm font-semibold transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    <!-- Proposal Banner Info -->
    <div id="selectedProposalBanner" class="hidden bg-emerald-50 border border-emerald-200 text-emerald-900 px-5 py-4 rounded-2xl text-sm font-bold flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-emerald-500 text-white rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <span class="text-xs uppercase tracking-wider text-emerald-600 block">Proposal Terpilih</span>
                <span id="bannerText" class="text-base font-extrabold text-emerald-900">-</span>
            </div>
        </div>
        <button type="button" onclick="bukaModalProposal()" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg transition-colors">
            Ganti Proposal
        </button>
    </div>

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-2xl text-sm shadow-sm">
            <div class="font-bold mb-1">Terjadi Kesalahan Validation:</div>
            <ul class="list-disc ml-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Container -->
    <div class="bg-white dark:bg-primary-900 rounded-3xl border border-primary-100 dark:border-primary-800 shadow-sm p-8 transition-colors duration-300">
        <form action="{{ route('kontrak.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="space-y-6">
                <!-- Grid Field Utama -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-primary-800 dark:text-primary-200 mb-2">
                            Nomor Kontrak <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nomor_kontrak" id="nomor_kontrak" value="{{ old('nomor_kontrak') }}" 
                               class="w-full px-4 py-3 bg-gray-50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-xl focus:ring-2 focus:ring-accent focus:border-accent text-sm transition-all shadow-sm" 
                               placeholder="Contoh: KTR-2026/001" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-primary-800 dark:text-primary-200 mb-2">
                            Nama Kontrak <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nama_kontrak" id="nama_kontrak" value="{{ old('nama_kontrak') }}" 
                               class="w-full px-4 py-3 bg-gray-50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-xl focus:ring-2 focus:ring-accent focus:border-accent text-sm transition-all shadow-sm" 
                               placeholder="Contoh: Kontrak Layanan Internet PT ABC" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-primary-800 dark:text-primary-200 mb-2">
                            Tanggal Kontrak <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" 
                               class="w-full px-4 py-3 bg-gray-50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-xl focus:ring-2 focus:ring-accent focus:border-accent text-sm transition-all shadow-sm" 
                               required>
                    </div>
                </div>

                <!-- Upload File Surat Kontrak -->
                <div>
                    <label class="block text-sm font-bold text-primary-800 dark:text-primary-200 mb-2">
                        Upload Surat Kontrak (PDF/DOCX/Gambar)
                    </label>
                    <div class="relative border-2 border-dashed border-primary-200 dark:border-primary-800 rounded-2xl p-6 text-center bg-gray-50/50 dark:bg-primary-950/30 hover:border-accent transition-colors group cursor-pointer" onclick="document.getElementById('file_surat_kontrak').click()">
                        <input type="file" name="file_surat_kontrak" id="file_surat_kontrak" class="hidden" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="previewFileName(this)">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <div class="p-4 bg-accent/10 text-accent rounded-full group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            </div>
                            <p class="text-sm font-bold text-primary-800 dark:text-primary-200" id="file-label">Klik atau seret file surat kontrak di sini</p>
                            <p class="text-xs text-primary-500">Format yang didukung: PDF, DOC, DOCX, JPG, PNG (Maks. 10MB)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end gap-3 pt-8 mt-8 border-t border-primary-100 dark:border-primary-800">
                <a href="{{ route('kontrak.index') }}" class="px-5 py-2.5 text-sm font-semibold text-primary-700 dark:text-primary-300 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 text-sm font-semibold text-white bg-accent rounded-xl hover:bg-accent-600 shadow-md shadow-accent/20 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Kontrak
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewFileName(input) {
        const label = document.getElementById('file-label');
        if (input.files && input.files[0]) {
            label.textContent = 'Terpilih: ' + input.files[0].name;
            label.classList.add('text-accent');
        }
    }

    function bukaModalProposal() {
        const modal = document.getElementById('proposalModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalProposal() {
        const modal = document.getElementById('proposalModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function pilihProposal() {
        const select = document.getElementById('modalProposalSelect');
        const errorMsg = document.getElementById('modalError');
        
        if (!select.value) {
            errorMsg.classList.remove('hidden');
            return;
        }
        
        errorMsg.classList.add('hidden');
        const selectedOption = select.options[select.selectedIndex];
        const proposalId = select.value;
        const corporateName = selectedOption.getAttribute('data-corporate') || '';

        // Auto fill form fields
        const namaKontrakInput = document.getElementById('nama_kontrak');
        const nomorKontrakInput = document.getElementById('nomor_kontrak');

        if (corporateName) {
            namaKontrakInput.value = 'Kontrak Layanan Internet - ' + corporateName;
        }
        if (!nomorKontrakInput.value) {
            const year = new Date().getFullYear();
            nomorKontrakInput.value = 'KTR-' + year + '/00' + proposalId;
        }

        // Show banner
        const banner = document.getElementById('selectedProposalBanner');
        const bannerText = document.getElementById('bannerText');
        bannerText.textContent = selectedOption.text.trim();
        banner.classList.remove('hidden');

        tutupModalProposal();
    }
</script>
@endpush
