@extends('layouts.app')

@section('title', 'Pengaturan Akun - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Pengaturan Akun" 
    subtitle="Kelola profil akun, data kepegawaian, dan informasi wilayah pelayanan Anda."
    badge="PROFIL PENGGUNA">
    <x-slot:actions>
        <button type="submit" form="formPengaturanAkun" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl flex items-center gap-2 shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 cursor-pointer">
            <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Perubahan
        </button>
    </x-slot:actions>
</x-page-header>

<!-- Alert Error Handling -->
@if ($errors->any())
    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 shadow-xs">
        <div class="flex items-center gap-2 font-bold mb-2 text-sm">
            <i class="fa-solid fa-triangle-exclamation text-rose-500"></i> Terjadi Kesalahan Input:
        </div>
        <ul class="list-disc list-inside text-xs space-y-1 font-medium text-rose-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Hero Profile & Wilayah Overview Card -->
<div class="mb-8 bg-white border border-slate-200/90 rounded-2xl shadow-sm p-6 sm:p-7 relative overflow-hidden">
    <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-emerald-500/5 rounded-full blur-2xl pointer-events-none"></div>
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 relative z-10">
        <div class="flex items-center gap-4 sm:gap-5">
            <!-- Avatar Display -->
            <div class="relative group">
                @if($pegawai->foto)
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl border-2 border-emerald-500/30 shadow-md ring-4 ring-emerald-50 overflow-hidden bg-slate-100 flex items-center justify-center shrink-0">
                        <img id="avatarPreview" src="{{ \Illuminate\Support\Facades\Storage::url($pegawai->foto) }}" alt="{{ $pegawai->name }}" class="w-full h-full object-cover pointer-events-none transition-transform duration-75" style="object-position: center {{ $pegawai->foto_position ?? '15%' }}; transform: scale({{ $pegawai->foto_zoom ?? '1' }});">
                    </div>
                @else
                    <div id="avatarFallback" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-700 text-white font-extrabold text-2xl flex items-center justify-center shadow-md ring-4 ring-emerald-50 shrink-0">
                        {{ strtoupper(substr($pegawai->name ?? 'AU', 0, 2)) }}
                    </div>
                @endif
                <span class="absolute -bottom-1 -right-1 w-5 h-5 bg-emerald-500 border-2 border-white rounded-full flex items-center justify-center shadow-xs" title="Akun Aktif">
                    <i class="fa-solid fa-check text-[10px] text-white"></i>
                </span>
            </div>

            <!-- Profile Info Text -->
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-xl sm:text-2xl font-heading font-extrabold text-slate-900 tracking-tight">{{ $pegawai->name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                        {{ $pegawai->roles->pluck('name')->first() ?? 'Pegawai' }}
                    </span>
                    @if($pegawai->status)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                            Non-aktif
                        </span>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 font-medium">
                    <span class="flex items-center gap-1.5">
                        <i class="fa-solid fa-at text-slate-400 text-[11px]"></i> {{ $pegawai->username }}
                    </span>
                    <span class="text-slate-300">•</span>
                    <span class="flex items-center gap-1.5">
                        <i class="fa-regular fa-envelope text-slate-400 text-[11px]"></i> {{ $pegawai->email }}
                    </span>
                    @if($pegawai->kontak)
                        <span class="text-slate-300">•</span>
                        <span class="flex items-center gap-1.5">
                            <i class="fa-solid fa-phone text-slate-400 text-[11px]"></i> {{ $pegawai->kontak }}
                        </span>
                    @endif
                </div>

                <!-- Assigned Wilayah Badge inside Profile Header -->
                <div class="pt-1.5">
                    @if($pegawai->wilayahPelayanan)
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-xl bg-teal-50 border border-teal-200 text-teal-800 text-xs font-semibold">
                            <i class="fa-solid fa-map-location-dot text-teal-600"></i>
                            <span>Wilayah Penugasan: <strong class="font-bold text-teal-900">{{ $pegawai->wilayahPelayanan->nama_wilayah }}</strong></span>
                        </div>
                    @else
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold">
                            <i class="fa-solid fa-building text-slate-500"></i>
                            <span>Wilayah Penugasan: <strong class="font-bold text-slate-800">Kantor Pusat / Semua Wilayah</strong></span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if($isSuperAdmin)
        <!-- Super Admin Quick Wilayah Access -->
        <div class="shrink-0 bg-slate-50 border border-slate-200/80 rounded-xl p-3 text-right">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Akses Super Admin</span>
            <a href="{{ route('wilayah_pelayanan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline">
                <i class="fa-solid fa-map-location-dot text-xs"></i> Kelola Master Wilayah <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>
        @endif
    </div>
</div>

<form id="formPengaturanAkun" action="{{ route('pengaturan.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left 2 Columns: Informasi Akun Pegawai (Sesuai Edit Pegawai) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Section: Informasi Identitas Pegawai -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
                <div class="flex items-center gap-2.5 pb-4 mb-6 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i class="fa-solid fa-id-card text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-slate-900 text-base">Informasi Data Pegawai</h3>
                        <p class="text-slate-400 text-xs font-medium">Perbarui biodata dan identitas akun Anda di sistem.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $pegawai->name) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Username <span class="text-rose-500">*</span></label>
                        <input type="text" name="username" value="{{ old('username', $pegawai->username) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $pegawai->email) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kontak / No. WhatsApp</label>
                        <input type="text" name="kontak" value="{{ old('kontak', $pegawai->kontak) }}" placeholder="Contoh: 081234567890" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                    </div>

                    <!-- Upload Foto Profil -->
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Unggah Foto Profil Baru</label>
                        <div class="flex items-center gap-4">
                            <input type="file" name="foto" id="fotoInput" accept="image/*" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-all cursor-pointer">
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Format gambar: JPG, PNG, GIF, atau WebP. Ukuran maks. 2MB. Kosongkan jika tidak ingin mengganti.</p>
                    </div>
                </div>
            </div>

            <!-- Section: Keamanan & Password -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
                <div class="flex items-center gap-2.5 pb-4 mb-6 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-slate-900 text-base">Ubah Kata Sandi</h3>
                        <p class="text-slate-400 text-xs font-medium">Kosongkan kolom sandi jika Anda tidak ingin memperbarui kata sandi.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Password Baru <span class="text-slate-400 font-normal lowercase">(opsional)</span></label>
                        <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password baru" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                    </div>
                </div>
            </div>

        </div>

        <!-- Right 1 Column: Informasi Wilayah Pelayanan & Hak Akses -->
        <div class="space-y-6">
            
            <!-- Section: Wilayah Pelayanan Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 relative overflow-hidden">
                <div class="flex items-center gap-2.5 pb-4 mb-4 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                        <i class="fa-solid fa-map-location-dot text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-slate-900 text-base">Wilayah Pelayanan</h3>
                        <p class="text-slate-400 text-xs font-medium">Informasi penugasan operasional kerja.</p>
                    </div>
                </div>

                @if($isSuperAdmin)
                    <!-- Super Admin can re-assign own wilayah or view full select -->
                    <div class="mb-4">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Pilih Wilayah Penugasan</label>
                        <select name="wilayah_pelayanan_id" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                            <option value="">-- Pusat / Seluruh Wilayah (Nasional) --</option>
                            @foreach($wilayahs as $wilayah)
                                <option value="{{ $wilayah->id }}" {{ old('wilayah_pelayanan_id', $pegawai->wilayah_pelayanan_id) == $wilayah->id ? 'selected' : '' }}>
                                    {{ $wilayah->nama_wilayah }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1.5">Sebagai Super Admin, Anda dapat mengubah wilayah penugasan akun Anda.</p>
                    </div>
                @endif

                <!-- Display Wilayah Detail Card -->
                <div class="p-4 rounded-xl bg-gradient-to-br from-slate-50 to-teal-50/40 border border-teal-100 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-[10px] font-bold text-teal-600 uppercase tracking-widest block">Wilayah Saat Ini</span>
                            <h4 class="font-heading font-extrabold text-slate-900 text-base mt-0.5">
                                {{ $pegawai->wilayahPelayanan ? $pegawai->wilayahPelayanan->nama_wilayah : 'Pusat / Semua Wilayah' }}
                            </h4>
                        </div>
                        <div class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-location-dot text-xs"></i>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-teal-100/80 text-xs text-slate-600 space-y-1.5">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-info text-teal-500 text-[11px] mt-0.5"></i>
                            <div>
                                <strong class="text-slate-700">Keterangan:</strong>
                                <p class="text-slate-500 text-[11px] mt-0.5 leading-relaxed">
                                    {{ $pegawai->wilayahPelayanan && $pegawai->wilayahPelayanan->keterangan ? $pegawai->wilayahPelayanan->keterangan : 'Melayani seluruh transaksi dan operasional logistik kantor pusat.' }}
                                </p>
                            </div>
                        </div>
                        @if($pegawai->wilayahPelayanan)
                        <div class="flex items-center gap-2 text-[11px] text-slate-400 pt-1">
                            <i class="fa-regular fa-calendar text-[10px]"></i>
                            <span>Terdaftar sejak: {{ $pegawai->wilayahPelayanan->created_at ? $pegawai->wilayahPelayanan->created_at->format('d M Y') : '-' }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="mt-4 p-3 rounded-xl bg-slate-50 border border-slate-100 text-[11px] text-slate-500 leading-normal flex items-start gap-2">
                    <i class="fa-solid fa-shield-halved text-slate-400 mt-0.5"></i>
                    <span>Hak akses data barang, transaksi, dan operasional disesuaikan secara otomatis berdasarkan wilayah penugasan ini.</span>
                </div>
            </div>

            <!-- Section: Jabatan & Hak Akses Pegawai -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
                <div class="flex items-center gap-2.5 pb-4 mb-4 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-user-shield text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-slate-900 text-base">Jabatan & Hak Akses</h3>
                        <p class="text-slate-400 text-xs font-medium">Peran otoritas pengguna dalam sistem.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Jabatan Aktif</span>
                        <div class="flex flex-wrap gap-1.5">
                            @forelse($pegawai->roles as $role)
                                <span class="px-3 py-1 bg-blue-50 border border-blue-200/80 text-blue-700 text-xs font-bold rounded-lg flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-tie text-[10px]"></i> {{ $role->name }}
                                </span>
                            @empty
                                <span class="text-xs text-slate-400 italic">Tidak ada peran terdaftar</span>
                            @endforelse
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Status Kepegawaian</span>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full {{ $pegawai->status ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                            <span class="text-xs font-bold text-slate-700">{{ $pegawai->status ? 'Pegawai Aktif' : 'Non-Aktif' }}</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Terdaftar Pada</span>
                        <p class="text-xs font-semibold text-slate-600">
                            {{ $pegawai->created_at ? $pegawai->created_at->translatedFormat('d F Y') : '-' }}
                        </p>
                    </div>

                    @if($pegawai->getAllPermissions() && $pegawai->getAllPermissions()->count() > 0)
                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">Permission</span>
                        <div class="flex flex-wrap gap-1">
                            @foreach($pegawai->getAllPermissions() as $perm)
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-medium">
                                    {{ $perm->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

        </div>

    </div>

    <!-- Submit Bottom Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 sm:p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-xs text-slate-500 font-medium">
            <i class="fa-solid fa-clock-rotate-left text-slate-400 mr-1"></i> Perubahan data akan dicatat otomatis ke log aktivitas sistem.
        </div>
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <a href="{{ route('dashboard') }}" class="flex-1 sm:flex-initial text-center px-5 py-2.5 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                Batal
            </a>
            <button type="submit" class="flex-1 sm:flex-initial px-6 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl flex items-center justify-center gap-2 shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 cursor-pointer">
                <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Perubahan
            </button>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    document.getElementById('fotoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const preview = document.getElementById('avatarPreview');
                const fallback = document.getElementById('avatarFallback');
                if (preview) {
                    preview.src = event.target.result;
                } else if (fallback) {
                    const img = document.createElement('img');
                    img.id = 'avatarPreview';
                    img.src = event.target.result;
                    img.className = 'w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover border-2 border-emerald-500/30 shadow-md ring-4 ring-emerald-50';
                    fallback.parentNode.replaceChild(img, fallback);
                }
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
