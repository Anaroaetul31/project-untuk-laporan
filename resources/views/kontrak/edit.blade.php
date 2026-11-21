@extends('layouts.app')

@section('title', 'Edit Kontrak')

@section('content')
<div class="flex flex-col gap-6 max-w-4xl mx-auto">
    <!-- Header Page -->
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 rounded-2xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Edit Data Kontrak</h1>
                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Perbarui rincian informasi dan berkas surat kontrak.</p>
            </div>
        </div>
        <a href="{{ route('kontrak.index') }}" class="px-4 py-2 bg-primary-100 text-primary-700 hover:bg-primary-200 dark:bg-primary-800 dark:text-primary-300 dark:hover:bg-primary-700 rounded-xl text-sm font-semibold transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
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
        <form action="{{ route('kontrak.update', $kontrak->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Grid Nomor & Nama Kontrak -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-primary-800 dark:text-primary-200 mb-2">
                            Nomor Kontrak <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nomor_kontrak" value="{{ old('nomor_kontrak', $kontrak->nomor_kontrak) }}" 
                               class="w-full px-4 py-3 bg-gray-50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-xl focus:ring-2 focus:ring-accent focus:border-accent text-sm transition-all shadow-sm" 
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-primary-800 dark:text-primary-200 mb-2">
                            Nama Kontrak <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nama_kontrak" value="{{ old('nama_kontrak', $kontrak->nama_kontrak) }}" 
                               class="w-full px-4 py-3 bg-gray-50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-xl focus:ring-2 focus:ring-accent focus:border-accent text-sm transition-all shadow-sm" 
                               required>
                    </div>
                </div>

                <!-- Grid Tanggal & Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-primary-800 dark:text-primary-200 mb-2">
                            Tanggal Kontrak <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', $kontrak->tanggal) }}" 
                               class="w-full px-4 py-3 bg-gray-50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-xl focus:ring-2 focus:ring-accent focus:border-accent text-sm transition-all shadow-sm" 
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-primary-800 dark:text-primary-200 mb-2">
                            Status <span class="text-rose-500">*</span>
                        </label>
                        <select name="status" class="w-full px-4 py-3 bg-gray-50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-xl focus:ring-2 focus:ring-accent focus:border-accent text-sm transition-all shadow-sm cursor-pointer" required>
                            <option value="draft" {{ old('status', $kontrak->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="disetujui" {{ old('status', $kontrak->status) == 'disetujui' ? 'selected' : '' }}>Disetujui (Otomatis Ambil TTD Pegawai)</option>
                            <option value="ditolak" {{ old('status', $kontrak->status) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            <option value="menunggu_verifikasi_pelanggan" {{ old('status', $kontrak->status) == 'menunggu_verifikasi_pelanggan' ? 'selected' : '' }}>Menunggu Verifikasi Pelanggan</option>
                            <option value="selesai" {{ old('status', $kontrak->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                </div>

                <!-- Upload File Surat Kontrak -->
                <div>
                    <label class="block text-sm font-bold text-primary-800 dark:text-primary-200 mb-2">
                        Upload Surat Kontrak (Ganti File Baru)
                    </label>
                    @if($kontrak->file_surat_kontrak)
                        <div class="mb-3 p-3 bg-accent/10 border border-accent/20 rounded-xl flex items-center justify-between text-xs text-primary-800 dark:text-primary-200">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                File saat ini: <strong>{{ basename($kontrak->file_surat_kontrak) }}</strong>
                            </span>
                            <a href="{{ route('kontrak.downloadFile', $kontrak->id) }}" target="_blank" class="px-2.5 py-1 bg-accent text-white rounded-lg font-bold hover:bg-accent-600 transition-colors">Lihat File</a>
                        </div>
                    @endif

                    <div class="relative border-2 border-dashed border-primary-200 dark:border-primary-800 rounded-2xl p-6 text-center bg-gray-50/50 dark:bg-primary-950/30 hover:border-accent transition-colors group cursor-pointer" onclick="document.getElementById('file_surat_kontrak').click()">
                        <input type="file" name="file_surat_kontrak" id="file_surat_kontrak" class="hidden" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="previewFileName(this)">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <div class="p-4 bg-accent/10 text-accent rounded-full group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            </div>
                            <p class="text-sm font-bold text-primary-800 dark:text-primary-200" id="file-label">Klik untuk mengganti berkas surat kontrak</p>
                            <p class="text-xs text-primary-500">Kosongkan jika tidak ingin mengubah file</p>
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
                    Simpan Perubahan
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
</script>
@endpush
