@extends('layouts.app')

@section('title', isset($vendor) ? 'Edit Vendor' : 'Tambah Vendor Baru')

@section('content')
<div class="flex flex-col gap-6 max-w-5xl mx-auto w-full">
    
    @if($errors->any())
    <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-200 px-4 py-3 rounded-xl" role="alert">
        <p class="font-medium">Terdapat kesalahan pada isian form:</p>
        <ul class="list-disc ml-5 mt-1 text-sm">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('data-master.vendor.index') }}" class="p-2 text-primary-500 hover:text-primary-900 dark:hover:text-white transition-colors bg-white dark:bg-primary-900 rounded-lg border border-primary-100 dark:border-primary-800 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-[22px] font-bold text-primary-900 dark:text-white tracking-tight">{{ isset($vendor) ? 'Edit Vendor' : 'Tambah Vendor Baru' }}</h1>
            <p class="text-[13px] text-primary-500 dark:text-primary-400 mt-1">Lengkapi form identitas perusahaan vendor dan daftar kontak PIC.</p>
        </div>
    </div>

    <form action="{{ isset($vendor) ? route('data-master.vendor.update', $vendor->id) : route('data-master.vendor.store') }}" method="POST">
        @csrf
        @if(isset($vendor)) @method('PUT') @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Data Vendor -->
            <div class="bg-white dark:bg-primary-900 p-6 sm:p-8 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Informasi Vendor
                </h3>
                
                <div class="space-y-5">
                    <div>
                        <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Nama Vendor <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_vendor" required value="{{ old('nama_vendor', $vendor->nama_vendor ?? '') }}" placeholder="PT Contoh Maju"
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    </div>

                    <div>
                        <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Email Vendor <span class="text-red-500">*</span></label>
                        <input type="email" name="email_vendor" required value="{{ old('email_vendor', $vendor->email_vendor ?? '') }}" placeholder="info@contoh.com"
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    </div>

                    <div>
                        <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Kontak Vendor (Telp/HP) <span class="text-red-500">*</span></label>
                        <input type="text" name="kontak_vendor" required value="{{ old('kontak_vendor', $vendor->kontak_vendor ?? '') }}" placeholder="021xxxxxx"
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    </div>

                    <div>
                        <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Alamat Lengkap</label>
                        <textarea name="alamat_vendor" rows="3"
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">{{ old('alamat_vendor', $vendor->alamat_vendor ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Data PIC -->
            <div class="bg-white dark:bg-primary-900 p-6 sm:p-8 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm flex flex-col h-full">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Daftar PIC
                    </h3>
                    <button type="button" id="addPicBtn" class="px-3 py-1.5 bg-accent/10 hover:bg-accent/20 text-accent text-sm font-medium rounded-lg transition-colors flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah PIC
                    </button>
                </div>

                <div id="picContainer" class="space-y-4 flex-1 overflow-y-auto max-h-[500px] pr-2">
                    
                    @php
                        $pics = old('pic_nama') ? collect(old('pic_nama'))->map(function($nama, $i) {
                            return (object)[
                                'nama_pic' => $nama,
                                'bagian_pic' => old('pic_bagian')[$i] ?? '',
                                'email_pic' => old('pic_email')[$i] ?? '',
                                'kontak_pic' => old('pic_kontak')[$i] ?? '',
                            ];
                        }) : (isset($vendor) ? $vendor->pic_vendors : collect([ (object)['nama_pic'=>'', 'bagian_pic'=>'', 'email_pic'=>'', 'kontak_pic'=>''] ]));
                    @endphp

                    @foreach($pics as $i => $pic)
                    <div class="pic-row bg-primary-50 dark:bg-primary-950 p-4 rounded-xl border border-primary-200 dark:border-primary-800 relative">
                        @if($i > 0)
                            <button type="button" class="remove-pic absolute top-3 right-3 text-red-400 hover:text-red-600 p-1" title="Hapus PIC">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        @endif
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2 sm:col-span-1">
                                <label class="block text-xs font-semibold text-primary-900 dark:text-white mb-1">Nama PIC <span class="text-red-500">*</span></label>
                                <input type="text" name="pic_nama[]" required value="{{ $pic->nama_pic }}" placeholder="Nama Lengkap"
                                    class="w-full px-3 py-2 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-lg text-sm text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label class="block text-xs font-semibold text-primary-900 dark:text-white mb-1">Bagian/Jabatan <span class="text-red-500">*</span></label>
                                <input type="text" name="pic_bagian[]" required value="{{ $pic->bagian_pic }}" placeholder="Mis: Sales / Support"
                                    class="w-full px-3 py-2 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-lg text-sm text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label class="block text-xs font-semibold text-primary-900 dark:text-white mb-1">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="pic_email[]" required value="{{ $pic->email_pic }}" placeholder="email@pic.com"
                                    class="w-full px-3 py-2 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-lg text-sm text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label class="block text-xs font-semibold text-primary-900 dark:text-white mb-1">Kontak/HP <span class="text-red-500">*</span></label>
                                <input type="text" name="pic_kontak[]" required value="{{ $pic->kontak_pic }}" placeholder="08xxxxx"
                                    class="w-full px-3 py-2 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-lg text-sm text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        <div class="mt-8 bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm flex items-center justify-end gap-3">
            <a href="{{ route('data-master.vendor.index') }}" class="px-6 py-2 text-[13px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]">
                {{ isset($vendor) ? 'Simpan Perubahan' : 'Simpan Vendor' }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#addPicBtn').click(function() {
            const html = `
                <div class="pic-row bg-primary-50 dark:bg-primary-950 p-4 rounded-xl border border-primary-200 dark:border-primary-800 relative mt-4">
                    <button type="button" class="remove-pic absolute top-3 right-3 text-red-400 hover:text-red-600 p-1" title="Hapus PIC">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 sm:col-span-1">
                            <label class="block text-xs font-semibold text-primary-900 dark:text-white mb-1">Nama PIC <span class="text-red-500">*</span></label>
                            <input type="text" name="pic_nama[]" required placeholder="Nama Lengkap"
                                class="w-full px-3 py-2 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-lg text-sm text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <label class="block text-xs font-semibold text-primary-900 dark:text-white mb-1">Bagian/Jabatan <span class="text-red-500">*</span></label>
                            <input type="text" name="pic_bagian[]" required placeholder="Mis: Sales / Support"
                                class="w-full px-3 py-2 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-lg text-sm text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <label class="block text-xs font-semibold text-primary-900 dark:text-white mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="pic_email[]" required placeholder="email@pic.com"
                                class="w-full px-3 py-2 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-lg text-sm text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <label class="block text-xs font-semibold text-primary-900 dark:text-white mb-1">Kontak/HP <span class="text-red-500">*</span></label>
                            <input type="text" name="pic_kontak[]" required placeholder="08xxxxx"
                                class="w-full px-3 py-2 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-lg text-sm text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        </div>
                    </div>
                </div>
            `;
            $('#picContainer').append(html);
        });

        $(document).on('click', '.remove-pic', function() {
            $(this).closest('.pic-row').remove();
        });
    });
</script>
@endpush
