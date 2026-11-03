@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto pb-10">
    <form action="{{ route('pegawai.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            
            <!-- Kolom Kiri: Informasi Pegawai -->
            <div class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
                <h2 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">Informasi Pegawai</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-6">
                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Nama Pegawai <span class="text-rose-500">*</span></label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}" class="w-full bg-slate-50 border @error('full_name') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" placeholder="Masukkan nama lengkap" required>
                        @error('full_name')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Email <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-slate-50 border @error('email') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" placeholder="nama@perusahaan.com" required>
                        @error('email')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Divisi (Dipilih Lebih Dulu) -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Divisi <span class="text-rose-500">*</span></label>
                        @if(isset($divisis) && $divisis->count() > 0)
                            <select id="select-department" name="department" onchange="filterJabatanByDivisi(this.value)" class="w-full bg-slate-50 border @error('department') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer" required>
                                <option value="" disabled {{ old('department') ? '' : 'selected' }}>Pilih Divisi</option>
                                @foreach($divisis as $div)
                                    <option value="{{ $div->nama_divisi }}" {{ old('department') == $div->nama_divisi ? 'selected' : '' }}>
                                        {{ $div->nama_divisi }}
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input type="text" name="department" value="{{ old('department') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" placeholder="Contoh: Teknologi Informasi" required>
                        @endif
                        @error('department')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jabatan (Muncul Sesuai Divisi Terpilih) -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Jabatan <span class="text-rose-500">*</span></label>
                        @if(isset($jabatans) && $jabatans->count() > 0)
                            <select id="select-position" name="position" class="w-full bg-slate-50 border @error('position') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer" required>
                                <option value="" disabled {{ old('position') ? '' : 'selected' }}>Pilih Jabatan</option>
                                @foreach($jabatans as $jb)
                                    <option value="{{ $jb->nama_jabatan }}" data-divisi="{{ $jb->divisi }}" {{ old('position') == $jb->nama_jabatan ? 'selected' : '' }}>
                                        {{ $jb->nama_jabatan }} ({{ $jb->kode_jabatan }})
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input type="text" name="position" value="{{ old('position') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" placeholder="Contoh: Staf Keuangan" required>
                        @endif
                        @error('position')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor HP -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Nomor HP</label>
                        <div class="flex">
                            <span class="inline-flex items-center px-3 md:px-4 rounded-l-xl border border-r-0 border-slate-200 bg-slate-200/50 text-slate-600 text-[13px] font-bold">
                                +62
                            </span>
                            <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="flex-1 w-full bg-slate-50 border @error('phone_number') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror text-slate-800 text-[13px] rounded-none rounded-r-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-3 md:px-4 py-2.5 transition-colors outline-none" placeholder="80000000001">
                        </div>
                        @error('phone_number')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Status Kepegawaian <span class="text-rose-500">*</span></label>
                        <select name="status" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer" required>
                            <option value="Pegawai Tetap" {{ old('status') == 'Pegawai Tetap' ? 'selected' : '' }}>Pegawai Tetap</option>
                            <option value="Pegawai Kontrak" {{ old('status') == 'Pegawai Kontrak' ? 'selected' : '' }}>Pegawai Kontrak</option>
                            <option value="Magang" {{ old('status') == 'Magang' ? 'selected' : '' }}>Magang</option>
                        </select>
                    </div>

                    <!-- Peran Akun / Hak Akses -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Hak Akses / Peran <span class="text-rose-500">*</span></label>
                        <select name="role" class="w-full bg-slate-50 border @error('role') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer" required>
                            @php
                                $roleLabels = [
                                    'manager' => 'Manager (Akses Penuh Sistem & Pengelolaan)',
                                    'hrd' => 'HRD (Kelola Cuti, Shift & Jadwal)',
                                    'pegawai' => 'Pegawai (Akses Mandiri Presensi)',
                                ];
                            @endphp
                            @if(isset($roles) && $roles->count() > 0)
                                @foreach($roles as $r)
                                    <option value="{{ $r->name }}" {{ old('role', 'pegawai') == $r->name ? 'selected' : '' }}>
                                         {{ $roleLabels[$r->name] ?? ucfirst($r->name) }}
                                    </option>
                                @endforeach
                            @else
                                <option value="pegawai" {{ old('role', 'pegawai') == 'pegawai' ? 'selected' : '' }}>Pegawai (Akses Mandiri Presensi)</option>
                                <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager (Akses Penuh Sistem & Pengelolaan)</option>
                                <option value="hrd" {{ old('role') == 'hrd' ? 'selected' : '' }}>HRD (Kelola Cuti, Shift & Jadwal)</option>
                            @endif
                        </select>
                        @error('role')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal Bergabung -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Tanggal Bergabung</label>
                        <input type="date" name="join_date" value="{{ old('join_date') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer text-slate-500">
                    </div>

                    <!-- Alamat -->
                    <div class="sm:col-span-2">
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Alamat Domisili</label>
                        <textarea name="address" rows="2" class="w-full bg-slate-50 border @error('address') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-3 transition-colors outline-none resize-none" placeholder="Masukkan alamat lengkap domisili...">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kata Sandi -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Buat Kata Sandi <span class="text-rose-500">*</span></label>
                        <input type="password" name="password" class="w-full bg-slate-50 border @error('password') border-rose-300 ring-1 ring-rose-200 @else border-slate-200 @enderror text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" placeholder="Minimal 6 karakter" required>
                        @error('password')
                            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Konfirmasi Kata Sandi <span class="text-rose-500">*</span></label>
                        <input type="password" name="password_confirmation" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" placeholder="Ulangi kata sandi" required>
                    </div>

                    <!-- Jatah Cuti -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Jatah Cuti Tahunan</label>
                        <input type="number" name="annual_leave_quota" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" value="{{ old('annual_leave_quota', 12) }}">
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Foto Pegawai & Aksi -->
            <div class="md:col-span-1 space-y-6">
                
                <!-- Foto Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h2 class="text-[14px] font-bold text-slate-800 mb-4 border-b border-slate-100 pb-3">Foto Pegawai <span class="text-rose-500">*</span></h2>
                    
                    <div id="photo-cropper-wrapper" class="space-y-4">
                        <!-- Viewport Box (Interactive Frame) -->
                        <div id="photo-preview-container" class="relative bg-slate-100 rounded-2xl aspect-square w-full max-w-[240px] mx-auto overflow-hidden border-2 border-dashed border-slate-300 flex items-center justify-center select-none cursor-grab active:cursor-grabbing group shadow-inner">
                            <!-- Placeholder -->
                            <div id="photo-placeholder" class="flex flex-col items-center justify-center text-slate-400 p-4 text-center pointer-events-none">
                                <div class="w-12 h-12 rounded-full bg-slate-200/80 flex items-center justify-center text-slate-400 mb-2">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <span class="text-xs font-bold text-slate-600">Pilih Foto Pegawai</span>
                                <span class="text-[10px] text-slate-400 mt-0.5">JPG, PNG, atau WEBP</span>
                            </div>

                            <!-- Interactive Image -->
                            <img id="photo-preview-img" src="" class="absolute max-w-none pointer-events-none hidden transition-transform duration-75 select-none" alt="Preview Foto">

                            <!-- Avatar Guide Mask (Round border overlay) -->
                            <div id="photo-guide" class="absolute inset-0 pointer-events-none hidden rounded-full m-2 border-2 border-dashed border-emerald-500/50 shadow-[0_0_0_999px_rgba(15,23,42,0.35)]"></div>
                        </div>

                        <!-- Upload Button -->
                        <div class="relative w-full max-w-[240px] mx-auto">
                            <input type="file" id="input-photo" name="photo" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" title="Upload Foto">
                            <div class="border-2 border-dashed border-slate-300 rounded-xl py-2.5 text-center text-[12px] font-bold text-slate-800 bg-white hover:bg-slate-50 hover:border-emerald-600 hover:text-emerald-700 transition-colors pointer-events-none flex items-center justify-center space-x-1.5">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                <span id="btn-upload-text">Upload Foto Pegawai</span>
                            </div>
                        </div>

                        <!-- Hidden Input for Cropped Image -->
                        <input type="hidden" name="cropped_photo" id="cropped_photo">

                        <!-- Photo Adjuster Controls (Zoom In/Out, Up/Down) -->
                        <div id="photo-controls" class="hidden bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-3 max-w-[240px] mx-auto text-xs shadow-xs">
                            
                            <!-- Zoom Slider & Buttons -->
                            <div>
                                <div class="flex items-center justify-between text-[11px] font-bold text-slate-700 mb-1.5">
                                    <span class="flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"></path></svg>
                                        <span>Zoom (Perbesar)</span>
                                    </span>
                                    <span id="zoom-label" class="text-emerald-700 font-mono text-[11px] font-extrabold bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-100">100%</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button type="button" id="btn-zoom-out" class="w-7 h-7 rounded-lg bg-white border border-slate-200 hover:bg-emerald-50 hover:text-emerald-700 flex items-center justify-center font-bold text-slate-700 shadow-2xs transition-colors shrink-0" title="Zoom Out (-)">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg>
                                    </button>
                                    <input type="range" id="zoom-slider" min="0.5" max="3.0" step="0.05" value="1.0" class="flex-1 accent-[#11763e] cursor-pointer h-1.5 bg-slate-200 rounded-lg">
                                    <button type="button" id="btn-zoom-in" class="w-7 h-7 rounded-lg bg-white border border-slate-200 hover:bg-emerald-50 hover:text-emerald-700 flex items-center justify-center font-bold text-slate-700 shadow-2xs transition-colors shrink-0" title="Zoom In (+)">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Vertical Offset (Ke Atas / Ke Bawah) -->
                            <div>
                                <div class="flex items-center justify-between text-[11px] font-bold text-slate-700 mb-1.5">
                                    <span class="flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                        <span>Posisi Atas / Bawah</span>
                                    </span>
                                    <div class="flex space-x-1">
                                        <button type="button" id="btn-pos-up" class="px-2 py-0.5 rounded bg-white border border-slate-200 hover:bg-emerald-50 hover:text-emerald-700 text-[10px] font-bold text-slate-700 shadow-2xs transition-colors" title="Geser ke Atas">
                                            ▲ Atas
                                        </button>
                                        <button type="button" id="btn-pos-down" class="px-2 py-0.5 rounded bg-white border border-slate-200 hover:bg-emerald-50 hover:text-emerald-700 text-[10px] font-bold text-slate-700 shadow-2xs transition-colors" title="Geser ke Bawah">
                                            ▼ Bawah
                                        </button>
                                    </div>
                                </div>
                                <input type="range" id="pos-y-slider" min="-180" max="180" step="1" value="0" class="w-full accent-[#11763e] cursor-pointer h-1.5 bg-slate-200 rounded-lg">
                            </div>

                            <!-- Horizontal Offset (Geser Kiri / Kanan) & Reset -->
                            <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-[10px]">
                                <span class="text-slate-400">💡 Geser / Drag langsung</span>
                                <button type="button" id="btn-reset-photo" class="text-slate-600 hover:text-rose-600 font-bold flex items-center space-x-1 transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                    <span>Reset</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col space-y-3">
                    <button type="submit" id="btn-submit-employee" class="w-full py-3.5 bg-[#11763e] hover:bg-emerald-800 text-white font-bold text-[13px] rounded-xl shadow-sm transition-colors">
                        Simpan Data
                    </button>
                    <a href="{{ route('pegawai.index') }}" class="w-full py-3.5 bg-white border border-slate-200 text-slate-700 font-bold text-[13px] rounded-xl hover:bg-slate-50 transition-colors text-center shadow-sm flex items-center justify-center">
                        Batal
                    </a>
                </div>

            </div>

        </div>
    </form>
</div>

@push('scripts')
<script>
    (function() {
        const inputPhoto = document.getElementById('input-photo');
        const container = document.getElementById('photo-preview-container');
        const placeholder = document.getElementById('photo-placeholder');
        const img = document.getElementById('photo-preview-img');
        const guide = document.getElementById('photo-guide');
        const controls = document.getElementById('photo-controls');
        const croppedInput = document.getElementById('cropped_photo');
        const uploadText = document.getElementById('btn-upload-text');

        const zoomSlider = document.getElementById('zoom-slider');
        const zoomLabel = document.getElementById('zoom-label');
        const btnZoomIn = document.getElementById('btn-zoom-in');
        const btnZoomOut = document.getElementById('btn-zoom-out');

        const posYSlider = document.getElementById('pos-y-slider');
        const btnPosUp = document.getElementById('btn-pos-up');
        const btnPosDown = document.getElementById('btn-pos-down');
        const btnReset = document.getElementById('btn-reset-photo');

        let rawImage = null;
        let naturalW = 0;
        let naturalH = 0;
        let baseScale = 1;
        let scale = 1.0;
        let offsetX = 0;
        let offsetY = 0;

        let isDragging = false;
        let startDragX = 0;
        let startDragY = 0;

        function updateTransform() {
            if (!rawImage || naturalW === 0) return;
            const curW = naturalW * baseScale * scale;
            const curH = naturalH * baseScale * scale;

            // Center of container (240x240 => 120, 120)
            const left = 120 - (curW / 2) + offsetX;
            const top = 120 - (curH / 2) + offsetY;

            img.style.width = curW + 'px';
            img.style.height = curH + 'px';
            img.style.left = left + 'px';
            img.style.top = top + 'px';

            zoomSlider.value = scale;
            zoomLabel.textContent = Math.round(scale * 100) + '%';
            posYSlider.value = Math.round(offsetY);

            generateCrop();
        }

        function generateCrop() {
            if (!rawImage || naturalW === 0) return;
            const canvasSize = 500;
            const canvas = document.createElement('canvas');
            canvas.width = canvasSize;
            canvas.height = canvasSize;
            const ctx = canvas.getContext('2d');

            const ratio = canvasSize / 240;
            const curW = naturalW * baseScale * scale;
            const curH = naturalH * baseScale * scale;
            const destX = (120 - (curW / 2) + offsetX) * ratio;
            const destY = (120 - (curH / 2) + offsetY) * ratio;
            const destW = curW * ratio;
            const destH = curH * ratio;

            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(rawImage, destX, destY, destW, destH);

            croppedInput.value = canvas.toDataURL('image/jpeg', 0.92);
        }

        function loadImage(src) {
            const image = new Image();
            image.onload = function() {
                rawImage = image;
                naturalW = image.naturalWidth;
                naturalH = image.naturalHeight;

                // Base scale fits min dimension to 240px
                baseScale = Math.max(240 / naturalW, 240 / naturalH);
                scale = 1.0;
                offsetX = 0;
                offsetY = 0;

                img.src = src;
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
                guide.classList.remove('hidden');
                controls.classList.remove('hidden');
                if (uploadText) uploadText.textContent = 'Ganti Foto Pegawai';

                updateTransform();
            };
            image.src = src;
        }

        inputPhoto.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    loadImage(evt.target.result);
                };
                reader.readAsDataURL(file);
            }
        });

        // Zoom slider & buttons
        zoomSlider.addEventListener('input', function() {
            scale = parseFloat(this.value);
            updateTransform();
        });

        btnZoomIn.addEventListener('click', function() {
            scale = Math.min(3.0, scale + 0.15);
            updateTransform();
        });

        btnZoomOut.addEventListener('click', function() {
            scale = Math.max(0.5, scale - 0.15);
            updateTransform();
        });

        // Pos Y slider & buttons
        posYSlider.addEventListener('input', function() {
            offsetY = parseFloat(this.value);
            updateTransform();
        });

        btnPosUp.addEventListener('click', function() {
            offsetY -= 15;
            updateTransform();
        });

        btnPosDown.addEventListener('click', function() {
            offsetY += 15;
            updateTransform();
        });

        // Reset
        btnReset.addEventListener('click', function() {
            scale = 1.0;
            offsetX = 0;
            offsetY = 0;
            updateTransform();
        });

        // Mouse Drag on container
        container.addEventListener('mousedown', function(e) {
            if (!rawImage) return;
            isDragging = true;
            startDragX = e.clientX - offsetX;
            startDragY = e.clientY - offsetY;
            e.preventDefault();
        });

        window.addEventListener('mousemove', function(e) {
            if (!isDragging) return;
            offsetX = e.clientX - startDragX;
            offsetY = e.clientY - startDragY;
            updateTransform();
        });

        window.addEventListener('mouseup', function() {
            isDragging = false;
        });

        // Mouse wheel zoom over container
        container.addEventListener('wheel', function(e) {
            if (!rawImage) return;
            e.preventDefault();
            const delta = e.deltaY < 0 ? 0.08 : -0.08;
            scale = Math.max(0.5, Math.min(3.0, scale + delta));
            updateTransform();
        });

        // Touch support
        container.addEventListener('touchstart', function(e) {
            if (!rawImage || e.touches.length !== 1) return;
            isDragging = true;
            startDragX = e.touches[0].clientX - offsetX;
            startDragY = e.touches[0].clientY - offsetY;
        }, { passive: true });

        container.addEventListener('touchmove', function(e) {
            if (!isDragging || e.touches.length !== 1) return;
            offsetX = e.touches[0].clientX - startDragX;
            offsetY = e.touches[0].clientY - startDragY;
            updateTransform();
        }, { passive: true });

        container.addEventListener('touchend', function() {
            isDragging = false;
        });

        // Ensure final crop is ready before form submit
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function() {
                if (rawImage) {
                    generateCrop();
                }
            });
        }
    })();

    function filterJabatanByDivisi(selectedDivisi, selectedJabatan = '') {
        const posSelect = document.getElementById('select-position');
        if (!posSelect) return;

        let hasSelected = false;
        let countVisible = 0;

        for (let i = 0; i < posSelect.options.length; i++) {
            const opt = posSelect.options[i];
            if (!opt.value) {
                opt.style.display = '';
                continue;
            }

            const divisi = (opt.getAttribute('data-divisi') || '').trim();
            // Cocokkan jika divisi sama atau jika data-divisi jabatan kosong (bisa untuk umum)
            const match = !selectedDivisi || divisi === selectedDivisi || divisi === '';

            if (match) {
                opt.style.display = '';
                countVisible++;
                if (selectedJabatan && opt.value === selectedJabatan) {
                    opt.selected = true;
                    hasSelected = true;
                }
            } else {
                opt.style.display = 'none';
                if (opt.selected) {
                    opt.selected = false;
                }
            }
        }

        if (!hasSelected && (!selectedJabatan || posSelect.value === '')) {
            posSelect.selectedIndex = 0;
        }
    }

    // Jalankan saat load awal jika sudah ada divisi terpilih (misal old value)
    document.addEventListener('DOMContentLoaded', function() {
        const deptSelect = document.getElementById('select-department');
        const posSelect = document.getElementById('select-position');
        if (deptSelect && deptSelect.value) {
            filterJabatanByDivisi(deptSelect.value, "{{ old('position', '') }}");
        }
    });
</script>
@endpush
@endsection
