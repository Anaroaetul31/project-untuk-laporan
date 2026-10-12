@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto pb-10">
    <form action="{{ route('hrd.jabatan.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            
            <!-- Kolom Kiri: Informasi Jabatan -->
            <div class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
                <h2 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">Informasi Jabatan</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-6">
                    <!-- Nama Jabatan -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Nama Jabatan <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_jabatan" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" placeholder="Masukkan nama jabatan" required>
                    </div>

                    <!-- Kode Jabatan -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Kode Jabatan <span class="text-rose-500">*</span></label>
                        <input type="text" name="kode_jabatan" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none" placeholder="Contoh: MGR-IT" required>
                    </div>

                    <!-- Divisi -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Divisi <span class="text-rose-500">*</span></label>
                        <select name="divisi" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer" required>
                            <option value="" disabled selected>Pilih Divisi</option>
                            <option value="Teknologi Informasi">Teknologi Informasi</option>
                            <option value="Sumber Daya Manusia">Sumber Daya Manusia</option>
                            <option value="Pemasaran">Pemasaran</option>
                            <option value="Finansial">Finansial</option>
                            <option value="Operasional">Operasional</option>
                        </select>
                    </div>

                    <!-- Status Jabatan -->
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Status Jabatan <span class="text-rose-500">*</span></label>
                        <select name="status" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-2.5 transition-colors outline-none cursor-pointer" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <!-- Deskripsi Jabatan -->
                    <div class="sm:col-span-2">
                        <label class="block text-[13px] font-bold text-slate-700 mb-2">Deskripsi Jabatan</label>
                        <textarea name="deskripsi" rows="4" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-4 py-3 transition-colors outline-none resize-none" placeholder="Jelaskan peran dan tanggung jawab..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Rincian Gaji & Aksi -->
            <div class="md:col-span-1 space-y-6">
                
                <!-- Rincian Finansial Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h2 class="text-[14px] font-bold text-slate-800 mb-4 border-b border-slate-100 pb-3">Rincian Finansial <span class="text-rose-500">*</span></h2>
                    
                    <div class="space-y-4">
                        <!-- Gaji Pokok -->
                        <div>
                            <label class="block text-[13px] font-bold text-slate-700 mb-2">Gaji Pokok</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-3 md:px-4 rounded-l-xl border border-r-0 border-slate-200 bg-slate-200/50 text-slate-600 text-[13px] font-bold">
                                    Rp
                                </span>
                                <input type="number" name="gaji_pokok" class="flex-1 w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-none rounded-r-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-3 md:px-4 py-2.5 transition-colors outline-none" placeholder="0" required>
                            </div>
                        </div>

                        <!-- Tunjangan -->
                        <div>
                            <label class="block text-[13px] font-bold text-slate-700 mb-2">Tunjangan Jabatan</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-3 md:px-4 rounded-l-xl border border-r-0 border-slate-200 bg-slate-200/50 text-slate-600 text-[13px] font-bold">
                                    Rp
                                </span>
                                <input type="number" name="tunjangan" class="flex-1 w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-none rounded-r-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] px-3 md:px-4 py-2.5 transition-colors outline-none" placeholder="0" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col space-y-3">
                    <button type="submit" class="w-full py-3.5 bg-[#11763e] hover:bg-emerald-800 text-white font-bold text-[13px] rounded-xl shadow-sm transition-colors cursor-pointer">
                        Simpan Data
                    </button>
                    <a href="{{ route('hrd.jabatan') }}" class="w-full py-3.5 bg-white border border-slate-200 text-slate-700 font-bold text-[13px] rounded-xl hover:bg-slate-50 transition-colors text-center shadow-sm flex items-center justify-center">
                        Batal
                    </a>
                </div>

            </div>

        </div>
    </form>
</div>
@endsection
