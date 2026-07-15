@extends('layouts.app')

@section('title', 'Edit Vendor')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('data-master.vendor.index') }}" class="text-primary-500 hover:text-primary-700 dark:hover:text-primary-300 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Edit Vendor</h1>
            </div>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Perbarui data vendor dan PIC.</p>
        </div>
    </div>

    @if($errors->any())
    <div class="p-4 mb-4 text-sm text-rose-800 rounded-xl bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400 border border-rose-200 dark:border-rose-800">
        <div class="font-bold mb-1">Terjadi Kesalahan:</div>
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('data-master.vendor.update', $vendor->id) }}" method="POST" class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm p-6 lg:p-8 space-y-8">
        @csrf
        @method('PUT')
        
        <!-- Data Vendor -->
        <div class="space-y-6">
            <h4 class="font-bold text-primary-900 dark:text-white text-base border-b border-primary-100 dark:border-primary-800 pb-2">Data Vendor</h4>
            
            <div>
                <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Nama Vendor <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_vendor" required value="{{ old('nama_vendor', $vendor->nama_vendor) }}" class="w-full px-4 py-2.5 bg-primary-50/50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent transition-colors text-[13px]" placeholder="Misal: PT Teknologi Bersama">
            </div>
            
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Email Vendor <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" required value="{{ old('email', $vendor->email) }}" class="w-full px-4 py-2.5 bg-primary-50/50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent transition-colors text-[13px]" placeholder="hello@vendor.com">
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Kontak Vendor <span class="text-rose-500">*</span></label>
                    <input type="text" name="no_telepon" required value="{{ old('no_telepon', $vendor->no_telepon) }}" class="w-full px-4 py-2.5 bg-primary-50/50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent transition-colors text-[13px]" placeholder="(021) 1234567">
                </div>
            </div>

            <div>
                <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Alamat Vendor</label>
                <input type="text" name="alamat_vendor" value="{{ old('alamat_vendor', $vendor->alamat_vendor) }}" class="w-full px-4 py-2.5 bg-primary-50/50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent transition-colors text-[13px]" placeholder="Masukkan alamat lengkap vendor">
            </div>
        </div>

        <!-- Data PIC -->
        <div class="pt-2">
            <div class="flex items-center justify-between border-b border-primary-100 dark:border-primary-800 pb-3 mb-5">
                <h4 class="font-bold text-primary-900 dark:text-white text-base">Data PIC</h4>
                <button type="button" onclick="addPicRow()" class="text-[13px] font-semibold text-accent hover:text-accent/80 transition-colors flex items-center gap-1.5 bg-accent/10 px-3 py-1.5 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah PIC
                </button>
            </div>

            <div id="pic-container" class="space-y-5">
                <!-- Javascript will render PIC inputs -->
            </div>
        </div>

        <div class="pt-6 border-t border-primary-100 dark:border-primary-800 flex justify-end gap-3">
            <a href="{{ route('data-master.vendor.index') }}" class="px-5 py-2.5 text-[14px] font-semibold text-primary-700 dark:text-primary-300 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 text-[14px] font-semibold text-white bg-accent rounded-xl hover:bg-accent/90 shadow-sm shadow-accent/20 transition-all">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    let picIndex = 0;

    function addPicRow(pic = null) {
        let i = picIndex++;
        let rowHtml = `
            <div class="pic-row relative p-5 bg-white dark:bg-primary-900 rounded-xl border border-primary-200 dark:border-primary-700 shadow-sm">
                <div class="flex justify-between items-center mb-4 pb-3 border-b border-primary-100 dark:border-primary-800/60">
                    <span class="text-[14px] font-bold text-primary-800 dark:text-primary-200">PIC</span>
                    <button type="button" onclick="$(this).closest('.pic-row').remove()" class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 dark:hover:bg-rose-500/10 p-1.5 rounded-lg transition-colors tooltip" data-tip="Hapus PIC">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
                <div class="grid grid-cols-2 gap-6 mb-4">
                    <div>
                        <label class="block text-[12px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Nama PIC <span class="text-rose-500">*</span></label>
                        <input type="text" name="data_pic[${i}][nama_pic]" required value="${pic ? pic.nama_pic : ''}" class="w-full px-3 py-2.5 bg-primary-50/50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent transition-colors text-[13px]">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Bagian PIC <span class="text-rose-500">*</span></label>
                        <input type="text" name="data_pic[${i}][bagian_pic]" required value="${pic ? pic.bagian_pic : ''}" class="w-full px-3 py-2.5 bg-primary-50/50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent transition-colors text-[13px]">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[12px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Email PIC <span class="text-rose-500">*</span></label>
                        <input type="email" name="data_pic[${i}][email_pic]" required value="${pic ? pic.email_pic : ''}" class="w-full px-3 py-2.5 bg-primary-50/50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent transition-colors text-[13px]">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Kontak PIC <span class="text-rose-500">*</span></label>
                        <input type="text" name="data_pic[${i}][kontak_pic]" required value="${pic ? pic.kontak_pic : ''}" class="w-full px-3 py-2.5 bg-primary-50/50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent transition-colors text-[13px]">
                    </div>
                </div>
            </div>
        `;
        $('#pic-container').append(rowHtml);
    }

    $(document).ready(function() {
        let oldPics = @json(old('data_pic'));
        let vendorPics = @json($vendor->data_pic);
        
        if (typeof vendorPics === 'string') {
            try {
                // Decode just in case it's HTML escaped, then parse JSON
                let decoded = $('<textarea/>').html(vendorPics).text();
                vendorPics = JSON.parse(decoded);
            } catch(e) {
                vendorPics = [];
            }
        }
        
        let picsToLoad = oldPics ? oldPics : (vendorPics ? vendorPics : []);
        
        if (picsToLoad && picsToLoad.length > 0) {
            picsToLoad.forEach(pic => addPicRow(pic));
        } else {
            addPicRow(); // Add one row default
        }
    });
</script>
@endsection
