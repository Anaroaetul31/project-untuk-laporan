@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto pb-10">
    <form action="{{ route('pegawai.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            
            <!-- Kolom Kiri: Informasi Pegawai -->
            <div class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
                <h2 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">Informasi Pegawai</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-6">
                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Nama Pegawai <span class="text-rose-500">*</span></label>
                        <input type="text" name="full_name" value="{{ $employee->full_name }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" required>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Email <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" value="{{ $employee->email }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" required>
                    </div>

                    <!-- Jabatan -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Jabatan <span class="text-rose-500">*</span></label>
                        @if(isset($jabatans) && $jabatans->count() > 0)
                            <select name="position" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer" required>
                                @foreach($jabatans as $jb)
                                    <option value="{{ $jb->nama_jabatan }}" {{ $employee->position == $jb->nama_jabatan ? 'selected' : '' }}>
                                        {{ $jb->nama_jabatan }} ({{ $jb->kode_jabatan }})
                                    </option>
                                @endforeach
                                @if(!$jabatans->pluck('nama_jabatan')->contains($employee->position))
                                    <option value="{{ $employee->position }}" selected>{{ $employee->position }}</option>
                                @endif
                            </select>
                        @else
                            <input type="text" name="position" value="{{ $employee->position }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" required>
                        @endif
                    </div>

                    <!-- Divisi -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Divisi <span class="text-rose-500">*</span></label>
                        <select name="department" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer" required>
                            <option value="Teknologi Informasi" {{ $employee->department == 'Teknologi Informasi' ? 'selected' : '' }}>Teknologi Informasi</option>
                            <option value="Sumber Daya Manusia" {{ $employee->department == 'Sumber Daya Manusia' ? 'selected' : '' }}>Sumber Daya Manusia</option>
                            <option value="Pemasaran" {{ $employee->department == 'Pemasaran' ? 'selected' : '' }}>Pemasaran</option>
                            <option value="Finansial" {{ $employee->department == 'Finansial' ? 'selected' : '' }}>Finansial</option>
                            <option value="Operasional" {{ $employee->department == 'Operasional' ? 'selected' : '' }}>Operasional</option>
                        </select>
                    </div>

                    <!-- Nomor HP -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Nomor HP <span class="text-rose-500">*</span></label>
                        <div class="flex">
                            <span class="inline-flex items-center px-3 md:px-4 rounded-l-xl border border-r-0 border-slate-200 bg-slate-200/50 text-slate-600 text-[13px] font-bold">
                                +62
                            </span>
                            <input type="text" name="phone_number" value="{{ Str::startsWith($employee->phone_number, '0') ? substr($employee->phone_number, 1) : $employee->phone_number }}" class="flex-1 w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-none rounded-r-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-3 md:px-4 py-2.5 transition-colors outline-none" placeholder="80000000001">
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Status <span class="text-rose-500">*</span></label>
                        <select name="status" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer" required>
                            <option value="Pegawai Tetap" {{ $employee->status == 'Pegawai Tetap' ? 'selected' : '' }}>Pegawai Tetap</option>
                            <option value="Pegawai Kontrak" {{ $employee->status == 'Pegawai Kontrak' ? 'selected' : '' }}>Pegawai Kontrak</option>
                            <option value="Magang" {{ $employee->status == 'Magang' ? 'selected' : '' }}>Magang</option>
                        </select>
                    </div>
                    
                    <!-- Lokasi Kerja -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Lokasi Kerja <span class="text-rose-500">*</span></label>
                        <select name="office_id" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer" required>
                            <option value="1" {{ $employee->office_id == 1 ? 'selected' : '' }}>Kantor Pusat</option>
                            <option value="2" {{ $employee->office_id == 2 ? 'selected' : '' }}>Cabang Sudirman</option>
                            <option value="3" {{ $employee->office_id == 3 ? 'selected' : '' }}>Kerja Jarak Jauh (WFH)</option>
                        </select>
                    </div>

                    <!-- Tanggal Bergabung -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Tanggal Bergabung</label>
                        <input type="date" name="join_date" value="{{ optional($employee->join_date)->format('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer text-slate-500">
                    </div>

                    <!-- Alamat -->
                    <div class="sm:col-span-2">
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Alamat <span class="text-rose-500">*</span></label>
                        <textarea name="address" rows="2" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-3 transition-colors outline-none resize-none"></textarea>
                    </div>

                    <!-- Kata Sandi -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Ubah Kata Sandi</label>
                        <input type="password" name="password" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" placeholder="Kosongkan jika tidak diubah">
                    </div>
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" placeholder="Ulangi kata sandi jika diubah">
                    </div>

                    <!-- Jatah Cuti -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Jatah Cuti Tahunan</label>
                        <input type="number" name="annual_leave_quota" value="{{ $employee->annual_leave_quota }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none">
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Foto Pegawai & Aksi -->
            <div class="md:col-span-1 space-y-6">
                
                <!-- Foto Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h2 class="text-[14px] font-bold text-slate-800 mb-4 border-b border-slate-100 pb-3">Foto Pegawai <span class="text-rose-500">*</span></h2>
                    
                    <div id="photo-preview-container" class="bg-slate-200/70 rounded-2xl aspect-square w-full max-w-[240px] mx-auto flex items-center justify-center mb-5 overflow-hidden">
                        @if(isset($employee->photo))
                            <img src="{{ Storage::url($employee->photo) }}" class="w-full h-full object-cover" alt="Foto Pegawai">
                        @else
                            <span class="text-5xl font-bold text-slate-400">Foto</span>
                        @endif
                    </div>
                    
                    <div class="relative w-full max-w-[240px] mx-auto">
                        <input type="file" name="photo" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" title="Upload Foto">
                        <div class="border-2 border-dashed border-slate-300 rounded-xl py-3 text-center text-[12px] font-bold text-slate-800 bg-white hover:bg-slate-50 hover:border-slate-400 transition-colors pointer-events-none">
                            Ganti Foto Pegawai
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col space-y-3">
                    <button type="submit" class="w-full py-3.5 bg-[#11763e] hover:bg-emerald-800 text-white font-bold text-[13px] rounded-xl shadow-sm transition-colors">
                        Perbarui Data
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
        document.querySelector('input[name="photo"]').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewContainer = document.getElementById('photo-preview-container');
                    previewContainer.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover" alt="Preview Foto">`;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
    @endpush
</div>
@endsection
