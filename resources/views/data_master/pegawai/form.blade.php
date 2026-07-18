@extends('layouts.app')

@section('title', isset($pegawai) ? 'Edit Data Pegawai' : 'Tambah Pegawai Baru')

@section('content')
<div class="flex flex-col gap-6">

    <div class="flex items-center gap-4">
        <a href="{{ route('pegawai.index') }}" class="p-2 text-primary-500 hover:text-primary-900 dark:hover:text-white transition-colors bg-white dark:bg-primary-900 rounded-lg border border-primary-100 dark:border-primary-800 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">{{ isset($pegawai) ? 'Edit Data Pegawai' : 'Tambah Pegawai Baru' }}</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Lengkapi informasi profil, akun pengguna, dan jabatan pegawai.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 sm:p-8 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <form action="{{ isset($pegawai) ? route('pegawai.update', $pegawai->id) : route('pegawai.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($pegawai)) @method('PUT') @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
                <!-- Kolom Kiri: Informasi Akun & Dasar -->
                <div class="space-y-6">
                    <h3 class="text-lg font-bold border-b border-primary-100 dark:border-primary-800 pb-2 text-primary-800 dark:text-primary-200">Informasi Akun User</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Username <span class="text-red-500">*</span></label>
                            <input type="text" name="username" required value="{{ old('username', $pegawai->user->username ?? '') }}"
                                class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                            @error('username') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" required value="{{ old('email', $pegawai->user->email ?? '') }}"
                                class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                            @error('email') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2 whitespace-normal">
                            Password {!! isset($pegawai) ? '<span class="text-xs font-normal text-primary-400 block mt-0.5">(Kosongkan jika tidak ingin diubah)</span>' : '<span class="text-red-500">*</span>' !!}
                        </label>
                        <input type="password" name="password" {{ isset($pegawai) ? '' : 'required' }} minlength="6"
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        @error('password') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <h3 class="text-lg font-bold border-b border-primary-100 dark:border-primary-800 pb-2 text-primary-800 dark:text-primary-200 mt-8">Berkas Pegawai</h3>
                    
                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Foto Profil (Opsional)</label>
                        <div class="flex items-center gap-4 mb-2">
                            <div id="preview-foto-wrapper" class="w-16 h-16 rounded-xl border border-primary-200 dark:border-primary-700 bg-primary-50 dark:bg-primary-950 overflow-hidden flex items-center justify-center shrink-0 shadow-inner {{ isset($pegawai) && $pegawai->foto ? '' : 'hidden' }}">
                                <img id="preview-foto" src="{{ isset($pegawai) && $pegawai->foto ? asset('storage/' . $pegawai->foto) : '' }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <input type="file" name="foto" id="input-foto" accept="image/*"
                                    class="w-full max-w-full overflow-hidden text-ellipsis px-4 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-accent/10 file:text-accent hover:file:bg-accent/20 transition-all">
                            </div>
                        </div>
                        @error('foto') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Foto Tanda Tangan (Opsional)</label>
                        <div class="flex flex-col gap-2">
                            <div id="preview-ttd-wrapper" class="w-full max-w-[280px] h-28 rounded-xl border border-primary-200 dark:border-primary-700 bg-primary-50 dark:bg-primary-950 overflow-hidden flex items-center justify-center shadow-inner relative {{ isset($pegawai) && $pegawai->ttd ? '' : 'hidden' }}">
                                <img id="preview-ttd" src="{{ isset($pegawai) && $pegawai->ttd ? asset('storage/' . $pegawai->ttd) : '' }}" class="max-w-full max-h-full object-contain p-2">
                            </div>
                            <input type="file" name="ttd" id="input-ttd" accept="image/*"
                                class="w-full max-w-full overflow-hidden text-ellipsis px-4 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-accent/10 file:text-accent hover:file:bg-accent/20 transition-all">
                        </div>
                        @error('ttd') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Kolom Kanan: Identitas Pegawai -->
                <div class="space-y-6">
                    <h3 class="text-lg font-bold border-b border-primary-100 dark:border-primary-800 pb-2 text-primary-800 dark:text-primary-200">Identitas Pegawai</h3>

                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" required value="{{ old('nama', $pegawai->nama ?? '') }}"
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('nama') border-red-500 focus:ring-red-500 @enderror">
                        @error('nama') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">NIP / Nomor Pegawai</label>
                            <input type="text" name="nip" value="{{ old('nip', $pegawai->nip ?? '') }}"
                                class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Nomor HP</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp', $pegawai->no_hp ?? '') }}"
                                class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Wilayah Pelayanan</label>
                        <input type="text" name="wilayah_pelayanan" value="{{ old('wilayah_pelayanan', $pegawai->wilayah_pelayanan ?? '') }}"
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Alamat Lengkap</label>
                        <textarea name="alamat" rows="2"
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">{{ old('alamat', $pegawai->alamat ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Jabatan (Role) <span class="text-red-500">*</span></label>
                        <input list="roleList" name="role_name" id="roleSelect" required value="{{ old('role_name', isset($pegawai) && $pegawai->jabatan ? $pegawai->jabatan->name : '') }}"
                            placeholder="Pilih atau ketik jabatan baru" autocomplete="off"
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        <datalist id="roleList">
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}"></option>
                            @endforeach
                        </datalist>
                        @error('role_name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div id="gradeContainer" class="hidden">
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Grade Marketing <span class="text-red-500">*</span></label>
                        <select name="grade_id" id="gradeSelect"
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                            <option value="">Pilih Grade</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade->id }}" {{ old('grade_id', $pegawai->marketing->grade_id ?? '') == $grade->id ? 'selected' : '' }}>
                                    {{ $grade->nama_grade }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1.5 text-xs text-primary-400 whitespace-normal break-words">Pilihan ini wajib diisi jika jabatan adalah Marketing.</p>
                        @error('grade_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="mt-10 flex items-center justify-end gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
                <a href="{{ route('pegawai.index') }}" class="px-6 py-2.5 bg-white dark:bg-primary-800 text-primary-700 dark:text-primary-200 hover:bg-primary-50 dark:hover:bg-primary-700 font-medium rounded-xl border border-primary-200 dark:border-primary-700 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-8 py-2.5 bg-accent hover:bg-accent-600 text-white font-medium rounded-xl transition-colors shadow-sm shadow-accent/20">
                    {{ isset($pegawai) ? 'Simpan Perubahan' : 'Tambah Pegawai' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        const roleSelect = $('#roleSelect');
        const gradeContainer = $('#gradeContainer');
        const gradeSelect = $('#gradeSelect');

        function toggleGradeVisibility() {
            const selectedRole = roleSelect.val() ? roleSelect.val().toLowerCase() : '';
            if (selectedRole === 'marketing') {
                gradeContainer.removeClass('hidden');
                gradeSelect.prop('required', true);
            } else {
                gradeContainer.addClass('hidden');
                gradeSelect.prop('required', false);
                gradeSelect.val('');
            }
        }

        // Initialize on load
        toggleGradeVisibility();

        // Bind on input (since it's a datalist/text input now)
        roleSelect.on('input', toggleGradeVisibility);

        // Preview Profile Photo
        $('#input-foto').on('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview-foto').attr('src', e.target.result);
                    $('#preview-foto-wrapper').removeClass('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        // Preview TTD
        $('#input-ttd').on('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview-ttd').attr('src', e.target.result);
                    $('#preview-ttd-wrapper').removeClass('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection
