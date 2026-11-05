@extends('layouts.app')
@section('title', 'Edit Data Pegawai - Stoknesia')

@section('styles')
<!-- Select2 CSS for Searchable Dropdown -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Select2 Modern Tailwind Styling - FiberTrust Theme */
    .select2-container {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single {
        background-color: #f8fafc !important; /* bg-slate-50 */
        border: 1px solid #e2e8f0 !important; /* border-slate-200 */
        border-radius: 0.75rem !important; /* rounded-xl */
        height: 42px !important;
        display: flex;
        align-items: center;
        padding-left: 1rem !important;
        padding-right: 2.25rem !important;
        position: relative !important;
        transition: all 0.2s ease;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important; /* text-slate-900 */
        font-size: 0.875rem !important; /* text-sm */
        font-weight: 500;
        line-height: 40px !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #94a3b8 !important; /* text-slate-400 */
    }
    .select2-container--default .select2-selection--single .select2-selection__clear {
        position: absolute !important;
        right: 26px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        margin: 0 !important;
        float: none !important;
        z-index: 2 !important;
        color: #94a3b8 !important;
        font-size: 1rem !important;
        line-height: 1 !important;
        cursor: pointer;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        color: #e42558 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 12px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #64748b transparent transparent transparent !important;
    }
    .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: transparent transparent #64748b transparent !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        background-color: #ffffff !important;
        border-color: #e42558 !important; /* brand pink/rose primary */
        box-shadow: 0 0 0 3px rgba(228, 37, 88, 0.15) !important;
        outline: none !important;
    }
    .select2-dropdown {
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15) !important;
        overflow: hidden !important;
        font-size: 0.8125rem !important;
        z-index: 9999 !important;
        padding: 4px !important;
        background: #ffffff !important;
    }
    .select2-results__options {
        max-height: 250px !important;
        overflow-y: auto !important;
        padding: 4px !important;
    }
    .select2-results__option {
        padding: 8px 12px !important;
        font-size: 0.8125rem !important;
        font-weight: 500 !important;
        border-radius: 0.5rem !important;
        margin-bottom: 2px !important;
        color: #0f172a !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #e42558 !important; /* brand primary */
        color: #ffffff !important;
    }
    .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #fdf2f5 !important;
        color: #cd1c46 !important;
        font-weight: 700 !important;
    }
    .select2-search--dropdown {
        padding: 8px !important;
    }
    .select2-search__field {
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.5rem !important;
        padding: 7px 12px !important;
        font-size: 0.8125rem !important;
        outline: none !important;
        color: #0f172a !important;
        background-color: #ffffff !important;
    }
    .select2-search__field:focus {
        border-color: #e42558 !important;
        box-shadow: 0 0 0 2px rgba(228, 37, 88, 0.15) !important;
    }
    .select2-selection__rendered, 
    .select2-results__option {
        color: #0f172a !important;
    }
</style>
@endsection

@section('content')

<x-page-header
    title="Edit Pegawai: {{ $pegawai->name }}"
    subtitle="Perbarui informasi akun, jabatan, dan hak akses pegawai."
    badge="MANAJEMEN SDM">
    <x-slot:actions>
        <a href="{{ route('pegawai.index') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold text-xs rounded-xl hover:bg-slate-50 transition-all flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

<form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700">
            <div class="flex items-center gap-2 font-bold mb-2">
                <i class="fa-solid fa-triangle-exclamation"></i> Terdapat Kesalahan:
            </div>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kolom Kiri: Informasi Pegawai & Permission -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            
            <!-- Informasi Pegawai -->
            <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm p-6">
                <h3 class="text-base font-bold text-slate-800 mb-6">Informasi Pegawai</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                    
                    <!-- Nama Pegawai -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Pegawai <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $pegawai->name) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400">
                    </div>

                    <!-- NIP -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">NIP <span class="text-rose-500">*</span></label>
                        <input type="text" name="nip" value="{{ old('nip', $pegawai->nip) }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400">
                    </div>

                    <!-- Username -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Username <span class="text-rose-500">*</span></label>
                        <input type="text" name="username" value="{{ old('username', $pegawai->username) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Email <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $pegawai->email) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400">
                    </div>

                    <!-- Jabatan -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jabatan <span class="text-rose-500">*</span></label>
                        <select name="roles[]" id="selectJabatan" required class="w-full">
                            <option value="">Pilih Jabatan</option>
                            @foreach($roles as $role)
                                @php
                                    if (session()->hasOldInput()) {
                                        $isSelected = is_array(old('roles')) && in_array($role->name, old('roles'));
                                    } else {
                                        $isSelected = in_array($role->name, $userRoles);
                                    }
                                @endphp
                                <option value="{{ $role->name }}" {{ $isSelected ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Wilayah Pelayanan -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Wilayah Pelayanan <span class="text-rose-500">*</span></label>
                        <select name="wilayah_pelayanan_id" id="selectWilayahPelayanan" required class="w-full">
                            <option value="">Pilih Wilayah Pelayanan</option>
                            @foreach($wilayahs as $wilayah)
                                <option value="{{ $wilayah->id }}" {{ old('wilayah_pelayanan_id', $pegawai->wilayah_pelayanan_id) == $wilayah->id ? 'selected' : '' }}>
                                    {{ $wilayah->nama_wilayah }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nomor HP -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nomor HP <span class="text-rose-500">*</span></label>
                        <div class="flex">
                            <span class="inline-flex items-center px-4 py-2.5 rounded-l-xl border border-r-0 border-slate-200 bg-slate-100 text-slate-600 text-sm font-medium">
                                +62
                            </span>
                            <input type="text" name="kontak" value="{{ old('kontak', $pegawai->kontak) }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-r-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400">
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Status <span class="text-rose-500">*</span></label>
                        <select name="status" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-600">
                            <option value="1" {{ old('status', $pegawai->status) == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('status', $pegawai->status) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>

                    <!-- Alamat -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Alamat <span class="text-rose-500">*</span></label>
                        <textarea name="alamat" rows="2" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400">{{ old('alamat', $pegawai->alamat) }}</textarea>
                    </div>

                    <!-- Password (Opsional) -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Password Baru <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input type="password" name="password" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" placeholder="Kosongkan jika tidak ingin ganti">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" placeholder="Ulangi password">
                    </div>

                </div>
            </div>
            
            <!-- Permission (Opsional) -->
            <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm p-6">
                <h3 class="text-base font-bold text-slate-800 mb-2">Permission (Opsional)</h3>
                <p class="text-xs text-slate-500 mb-4">Berikut adalah permission yang telah diberikan untuk pegawai ini (hanya dapat diubah melalui Manajemen Permission).</p>
                
                <div class="flex flex-wrap gap-2">
                    @forelse($pegawai->getAllPermissions() as $perm)
                        <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold border border-slate-200">
                            {{ $perm->name }}
                        </span>
                    @empty
                        <span class="text-xs text-slate-400 italic">Belum ada permission khusus</span>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Foto & Tanda Tangan -->
        <div class="lg:col-span-1">
            <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm p-6">
                <h3 class="text-base font-bold text-slate-800 mb-6">Foto Pegawai <span class="text-rose-500">*</span></h3>
                
                <div class="flex flex-col items-center">
                    <!-- Preview Area (Draggable & Zoomable) -->
                    <div id="photoPreview" class="w-full aspect-square bg-slate-200 rounded-2xl flex items-center justify-center mb-2 overflow-hidden relative border border-slate-300 select-none cursor-grab active:cursor-grabbing group">
                        <span id="photoPlaceholderText" class="text-5xl font-bold text-slate-400/50 {{ $pegawai->foto ? 'hidden' : '' }}">Foto</span>
                        <img id="imagePreview" src="{{ $pegawai->foto ? Storage::url($pegawai->foto) : '#' }}" alt="Preview" class="absolute inset-0 w-full h-full object-cover {{ $pegawai->foto ? '' : 'hidden' }} pointer-events-none transition-transform duration-75" style="object-position: center {{ old('foto_position', $pegawai->foto_position ?? '15%') }}; transform: scale({{ old('foto_zoom', $pegawai->foto_zoom ?? '1') }});">
                        
                        <!-- Overlay Hint Drag & Zoom -->
                        <div id="dragHint" class="absolute inset-x-0 bottom-0 bg-slate-900/60 text-white text-[11px] font-bold py-1.5 text-center backdrop-blur-xs opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-1.5 {{ $pegawai->foto ? '' : 'hidden' }}">
                            <i class="fa-solid fa-arrows-up-down text-xs"></i> Geser posisi & Scroll untuk Zoom
                        </div>
                    </div>

                    <!-- Input Tersembunyi Posisi & Zoom Foto -->
                    <input type="hidden" name="foto_position" id="fotoPositionInput" value="{{ old('foto_position', $pegawai->foto_position ?? '15%') }}">
                    <input type="hidden" name="foto_zoom" id="fotoZoomInput" value="{{ old('foto_zoom', $pegawai->foto_zoom ?? '1') }}">

                    <!-- Zoom Controller Bar -->
                    <div id="zoomControls" class="w-full mb-3 bg-slate-50 border border-slate-200 rounded-xl p-2.5 {{ $pegawai->foto ? '' : 'hidden' }}">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-xs font-bold text-slate-700 flex items-center gap-1">
                                <i class="fa-solid fa-magnifying-glass-plus text-emerald-600 text-xs"></i> Ukuran / Zoom
                            </span>
                            <span id="zoomValText" class="text-[11px] font-mono font-bold text-emerald-600">{{ round((float)old('foto_zoom', $pegawai->foto_zoom ?? '1') * 100) }}%</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="adjustZoom(-0.1)" class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-slate-600 font-bold hover:bg-slate-100 text-xs flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-minus"></i>
                            </button>
                            <input type="range" id="zoomRange" min="1" max="2.5" step="0.05" value="{{ old('foto_zoom', $pegawai->foto_zoom ?? '1') }}" 
                                   class="flex-1 h-1.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-emerald-600"
                                   oninput="setZoom(this.value)">
                            <button type="button" onclick="adjustZoom(0.1)" class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-slate-600 font-bold hover:bg-slate-100 text-xs flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                            <button type="button" onclick="setZoom(1)" class="px-2 py-1 text-[10px] font-bold bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">Reset</button>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-500 mb-4 text-center flex items-center justify-center gap-1">
                        <i class="fa-solid fa-hand-pointer text-emerald-600 text-xs"></i> Klik & geser untuk posisi, scroll untuk zoom foto
                    </p>

                    <!-- Upload Button -->
                    <label for="fotoUpload" class="w-full py-3 px-4 border-2 border-dashed border-slate-300 rounded-xl text-center cursor-pointer hover:bg-slate-50 transition-colors group">
                        <span class="text-sm font-bold text-slate-700 group-hover:text-slate-900">Upload Foto</span>
                        <input type="file" id="fotoUpload" name="foto" accept="image/*" class="hidden" onchange="previewImage(this, 'imagePreview', 'photoPlaceholderText')">
                    </label>
                    <p class="text-[11px] text-slate-500 mt-3 text-center">Biarkan kosong jika tidak ingin mengubah foto. (Maks. 2MB)</p>
                </div>
                
                <hr class="my-6 border-slate-200">
                
                <h3 class="text-base font-bold text-slate-800 mb-6">Tanda Tangan <span class="text-rose-500">*</span></h3>
                
                <div class="flex flex-col items-center">
                    <!-- Preview Area -->
                    <div id="signaturePreview" class="w-full h-32 bg-slate-100 rounded-2xl flex items-center justify-center mb-4 overflow-hidden relative border border-slate-300">
                        <span id="signaturePlaceholderText" class="text-xl font-bold text-slate-400/50 text-center px-4 {{ $pegawai->tanda_tangan ? 'hidden' : '' }}">Tanda Tangan</span>
                        <img id="signatureImagePreview" src="{{ $pegawai->tanda_tangan ? Storage::url($pegawai->tanda_tangan) : '#' }}" alt="Preview Tanda Tangan" class="absolute inset-0 w-full h-full object-contain bg-white {{ $pegawai->tanda_tangan ? '' : 'hidden' }}">
                    </div>

                    <!-- Upload Button -->
                    <label for="tandaTanganUpload" class="w-full py-3 px-4 border-2 border-dashed border-slate-300 rounded-xl text-center cursor-pointer hover:bg-slate-50 transition-colors group">
                        <span class="text-sm font-bold text-slate-700 group-hover:text-slate-900">Upload Tanda Tangan</span>
                        <input type="file" id="tandaTanganUpload" name="tanda_tangan" accept="image/*" class="hidden" onchange="previewImage(this, 'signatureImagePreview', 'signaturePlaceholderText')">
                    </label>
                    <p class="text-[11px] text-slate-500 mt-3 text-center">Biarkan kosong jika tidak ingin mengubah tanda tangan. (Maks. 2MB)</p>
                </div>
            </div>
        </div>

    </div>
    
    <div class="mt-6 flex items-center justify-end gap-3">
        <a href="{{ route('pegawai.index') }}" class="px-6 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-800 transition-all">
            Batal
        </a>
        <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-emerald-600 border border-transparent rounded-xl hover:bg-emerald-700 shadow-sm hover:-translate-y-0.5 transition-all">
            Simpan Perubahan
        </button>
    </div>
</form>

@endsection

@section('scripts')
<!-- Select2 JS for Searchable Dropdown -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#selectJabatan').select2({
        placeholder: 'Pilih Jabatan',
        allowClear: true,
        width: '100%'
    });

    $('#selectWilayahPelayanan').select2({
        placeholder: 'Pilih Wilayah Pelayanan',
        allowClear: true,
        width: '100%'
    });
});

function setZoom(val) {
    val = Math.max(1, Math.min(2.5, parseFloat(val) || 1));
    const formatted = val.toFixed(2);
    const img = document.getElementById('imagePreview');
    const zoomInput = document.getElementById('fotoZoomInput');
    const zoomRange = document.getElementById('zoomRange');
    const zoomText = document.getElementById('zoomValText');
    
    if (img) img.style.transform = `scale(${formatted})`;
    if (zoomInput) zoomInput.value = formatted;
    if (zoomRange) zoomRange.value = formatted;
    if (zoomText) zoomText.textContent = Math.round(val * 100) + '%';
}

function adjustZoom(delta) {
    const zoomInput = document.getElementById('fotoZoomInput');
    const curVal = parseFloat(zoomInput ? zoomInput.value : '1') || 1;
    setZoom(curVal + delta);
}

function initImageDrag() {
    const previewBox = document.getElementById('photoPreview');
    const img = document.getElementById('imagePreview');
    const input = document.getElementById('fotoPositionInput');
    const zoomInput = document.getElementById('fotoZoomInput');
    
    let isDragging = false;
    let startY = 0;
    let startVal = 15;

    function getCurPercent() {
        const valStr = input.value || '15%';
        return parseFloat(valStr) || 15;
    }

    function updatePos(percent) {
        percent = Math.max(0, Math.min(100, percent));
        const formatted = Math.round(percent) + '%';
        input.value = formatted;
        img.style.objectPosition = 'center ' + formatted;
    }

    previewBox.addEventListener('mousedown', function(e) {
        if (img.classList.contains('hidden')) return;
        isDragging = true;
        startY = e.clientY;
        startVal = getCurPercent();
        previewBox.classList.add('cursor-grabbing');
    });

    window.addEventListener('mousemove', function(e) {
        if (!isDragging) return;
        const deltaY = e.clientY - startY;
        const boxHeight = previewBox.clientHeight || 250;
        const deltaPercent = (deltaY / boxHeight) * 100;
        updatePos(startVal + deltaPercent);
    });

    window.addEventListener('mouseup', function() {
        if (isDragging) {
            isDragging = false;
            previewBox.classList.remove('cursor-grabbing');
        }
    });

    // Mouse wheel zoom inside previewBox
    previewBox.addEventListener('wheel', function(e) {
        if (img.classList.contains('hidden')) return;
        e.preventDefault();
        const curZoom = parseFloat(zoomInput.value) || 1;
        const delta = e.deltaY < 0 ? 0.05 : -0.05;
        setZoom(curZoom + delta);
    }, {passive: false});

    // Touch support for mobile
    previewBox.addEventListener('touchstart', function(e) {
        if (img.classList.contains('hidden')) return;
        isDragging = true;
        startY = e.touches[0].clientY;
        startVal = getCurPercent();
    }, {passive: true});

    window.addEventListener('touchmove', function(e) {
        if (!isDragging) return;
        const deltaY = e.touches[0].clientY - startY;
        const boxHeight = previewBox.clientHeight || 250;
        const deltaPercent = (deltaY / boxHeight) * 100;
        updatePos(startVal + deltaPercent);
    }, {passive: true});

    window.addEventListener('touchend', function() {
        isDragging = false;
    });
}

function previewImage(input, previewId, placeholderId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        
        reader.onload = function(e) {
            var imgEl = document.getElementById(previewId);
            imgEl.src = e.target.result;
            imgEl.classList.remove('hidden');
            document.getElementById(placeholderId).classList.add('hidden');
            
            var dragHint = document.getElementById('dragHint');
            if (dragHint) dragHint.classList.remove('hidden');

            var zoomControls = document.getElementById('zoomControls');
            if (zoomControls) zoomControls.classList.remove('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    initImageDrag();
    var imgEl = document.getElementById('imagePreview');
    var dragHint = document.getElementById('dragHint');
    var zoomControls = document.getElementById('zoomControls');
    if (imgEl && !imgEl.classList.contains('hidden')) {
        if (dragHint) dragHint.classList.remove('hidden');
        if (zoomControls) zoomControls.classList.remove('hidden');
    }
});
</script>
@endsection
