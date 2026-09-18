@extends('layouts.app')
@section('title', 'Edit Data Pegawai - Stoknesia')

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

<form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
    @csrf
    @method('PUT')
    
    <div class="p-6 md:p-8">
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

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
            
            <!-- Section: Informasi Akun -->
            <div class="md:col-span-2">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider border-b border-slate-200 pb-2 mb-4">Informasi Akun</h3>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $pegawai->name) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Username <span class="text-rose-500">*</span></label>
                <input type="text" name="username" value="{{ old('username', $pegawai->username) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">NIP</label>
                <input type="text" name="nip" value="{{ old('nip', $pegawai->nip) }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" placeholder="Kosongkan jika tidak ada">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Email <span class="text-rose-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $pegawai->email) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Kontak / No. HP</label>
                <input type="text" name="kontak" value="{{ old('kontak', $pegawai->kontak) }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">Alamat</label>
                <textarea name="alamat" rows="2" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" placeholder="Masukkan alamat lengkap">{{ old('alamat', $pegawai->alamat) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Password Baru <span class="text-slate-400 font-normal">(Opsional)</span></label>
                <input type="password" name="password" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all" placeholder="Kosongkan jika tidak ingin ganti">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all" placeholder="Ulangi password baru">
            </div>

            <!-- Section: Jabatan & Wilayah -->
            <div class="md:col-span-2 mt-4">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider border-b border-slate-200 pb-2 mb-4">Akses & Jabatan</h3>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Jabatan (Role)</label>
                <select name="roles[]" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    <option value="">-- Pilih Jabatan --</option>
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

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Wilayah Pelayanan</label>
                <select name="wilayah_pelayanan_id" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    <option value="">-- Pusat / Semua Wilayah --</option>
                    @foreach($wilayahs as $wilayah)
                        <option value="{{ $wilayah->id }}" {{ old('wilayah_pelayanan_id', $pegawai->wilayah_pelayanan_id) == $wilayah->id ? 'selected' : '' }}>
                            {{ $wilayah->nama_wilayah }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Section: Foto & Status -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Foto Profil</label>
                @if($pegawai->foto)
                    <div class="mb-3">
                        <img src="{{ Storage::url($pegawai->foto) }}" alt="{{ $pegawai->name }}" class="w-16 h-16 rounded-full object-cover border border-slate-200 shadow-sm">
                    </div>
                @endif
                <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-all">
                <p class="text-[11px] text-slate-500 mt-1">Biarkan kosong jika tidak ingin mengubah foto.</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Status Akun</label>
                <select name="status" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    <option value="1" {{ old('status', $pegawai->status) == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status', $pegawai->status) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            
            <!-- (Opsional) Hak Akses Ekstra / Direct Permissions -->
            <div class="md:col-span-2 mt-4">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider border-b border-slate-200 pb-2 mb-4">Izin Khusus (Opsional)</h3>
                <p class="text-xs text-slate-500 mb-4">Pilih izin khusus jika pegawai ini membutuhkan akses ekstra di luar jabatannya.</p>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($permissions as $permission)
                        @php
                            if (session()->hasOldInput()) {
                                $isChecked = is_array(old('permissions')) && in_array($permission->name, old('permissions'));
                            } else {
                                $isChecked = in_array($permission->name, $userPermissions);
                            }
                        @endphp
                        <label for="permission_{{ $permission->id }}" class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl bg-slate-50 hover:bg-slate-100 cursor-pointer transition-colors">
                            <input type="checkbox" id="permission_{{ $permission->id }}" name="permissions[]" value="{{ $permission->name }}" 
                                {{ $isChecked ? 'checked' : '' }}
                                class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                            <span class="text-sm text-slate-700 font-medium">{{ $permission->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
    
    <div class="p-6 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-3">
        <a href="{{ route('pegawai.index') }}" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-800 transition-all">
            Batal
        </a>
        <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-emerald-600 border border-transparent rounded-xl hover:bg-emerald-700 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
            Simpan Perubahan
        </button>
    </div>
</form>
@endsection
