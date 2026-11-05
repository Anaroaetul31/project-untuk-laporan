@extends('layouts.app')

@section('title', 'Edit Jabatan - Stoknesia')

@section('content')

<x-page-header
    title="Edit Jabatan: {{ $jabatan->name }}"
    subtitle="Perbarui nama jabatan atau sesuaikan hak akses (permissions) untuk jabatan ini."
    badge="PENGATURAN AKSES">
</x-page-header>

<form action="{{ route('jabatan.update', $jabatan->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left Side: Data Jabatan -->
        <div class="lg:col-span-4">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-6">Data Jabatan</h3>
                
                @if ($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="mb-5">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Jabatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $jabatan->name) }}" required 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400 disabled:opacity-60 disabled:bg-slate-100"
                        {{ $jabatan->name === 'Super Admin' ? 'readonly disabled title="Nama Super Admin tidak bisa diubah"' : '' }}>
                    @if($jabatan->name === 'Super Admin')
                        <input type="hidden" name="name" value="Super Admin">
                        <p class="text-[11px] text-rose-500 font-semibold mt-1.5">Nama jabatan utama tidak dapat diubah.</p>
                    @endif
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Guard Name <span class="text-rose-500">*</span></label>
                    <!-- Assuming guard name is static and not changeable via this UI as per standard Spatie behavior, but shown as requested -->
                    <select name="guard_name" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-500 pointer-events-none" readonly>
                        <option value="{{ $jabatan->guard_name }}">{{ $jabatan->guard_name }}</option>
                    </select>
                </div>

                <div class="flex flex-col gap-3 mt-4">
                    <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-md shadow-emerald-500/20 text-white font-bold rounded-xl flex items-center justify-center gap-2 transition-all transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-check"></i> Update Jabatan
                    </button>
                    <a href="{{ route('jabatan.index') }}" class="w-full py-3.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 font-bold rounded-xl text-center transition-colors">
                        Batal
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Side: Hak Akses Permission -->
        <div class="lg:col-span-8">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-5 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Hak Akses Permission</h3>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <button type="button" id="selectAll" class="px-4 py-2 bg-slate-50 hover:bg-emerald-50 border border-slate-200 hover:border-emerald-200 text-slate-600 hover:text-emerald-700 font-bold text-xs rounded-lg transition-all flex items-center gap-2 shadow-sm">
                            <i class="fa-regular fa-square-check"></i> Pilih Semua
                        </button>
                    </div>
                </div>

                @if($jabatan->name === 'Super Admin')
                    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-xl text-sm text-rose-700 font-semibold">
                        <i class="fa-solid fa-star mr-2"></i> Role Super Admin secara otomatis memiliki akses penuh (Bypass All Access).
                    </div>
                @endif

                @php
                    $groupedPermissions = [
                        'Master Data' => ['view_barang', 'kelola_barang', 'view_kategori_barang', 'kelola_kategori_barang', 'edit_barang', 'view_pemasok', 'kelola_pemasok', 'view_gudang', 'kelola_gudang', 'kelola_wilayah'],
                        'Pengadaan & Invoice' => ['view_po', 'buat_po', 'edit_po', 'hapus_po', 'approve_po', 'view_faktur', 'kelola_faktur', 'edit_supplier_invoice'],
                        'Gudang & Aset' => ['view_transaksi_gudang', 'kelola_transaksi_gudang', 'terima_barang', 'view_pengajuan_transfer', 'kelola_pengajuan_transfer', 'view_aset', 'kelola_aset'],
                        'Administrasi & Laporan' => ['lihat_laporan', 'view_pegawai', 'kelola_pegawai', 'lihat_log_aktivitas', 'kelola_wilayah_pelayanan'],
                        'Pengaturan Akses' => ['kelola_jabatan', 'kelola_permission']
                    ];
                    
                    $groupedFlat = collect($groupedPermissions)->flatten()->toArray();
                    $otherPermissions = $permissions->filter(function($p) use ($groupedFlat) {
                        return !in_array($p->name, $groupedFlat);
                    });
                    
                    if($otherPermissions->count() > 0) {
                        $groupedPermissions['Lainnya'] = $otherPermissions->pluck('name')->toArray();
                    }
                @endphp

                <div class="space-y-8">
                    @foreach($groupedPermissions as $groupName => $perms)
                        @php
                            $groupPerms = $permissions->whereIn('name', $perms);
                        @endphp
                        
                        @if($groupPerms->count() > 0)
                        <div>
                            <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3 mt-2">
                                <h4 class="px-4 py-1.5 bg-slate-50 border border-slate-100 text-slate-600 text-[11px] font-extrabold uppercase tracking-widest rounded-lg flex items-center gap-2">
                                    <i class="fa-solid fa-layer-group text-slate-400"></i> {{ $groupName }}
                                </h4>
                                <span class="text-[11px] font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-md">{{ $groupPerms->count() }} permission</span>
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 ml-1">
                                @foreach($groupPerms as $permission)
                                    @php
                                        $isChecked = (is_array(old('permissions')) && in_array($permission->name, old('permissions'))) || in_array($permission->name, $rolePermissions) || $jabatan->name === 'Super Admin';
                                    @endphp
                                    <label class="flex items-start gap-3 px-3.5 py-2.5 border rounded-xl cursor-pointer group transition-all duration-200 {{ $jabatan->name === 'Super Admin' ? 'opacity-60 grayscale cursor-not-allowed border-slate-200 bg-slate-50' : ($isChecked ? 'border-emerald-200 bg-emerald-50/30 shadow-sm' : 'border-slate-200/80 hover:border-emerald-300 hover:bg-slate-50 hover:shadow-sm') }}">
                                        <div class="pt-0.5">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                                class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500 perm-checkbox transition-all"
                                                {{ $isChecked ? 'checked' : '' }}
                                                {{ $jabatan->name === 'Super Admin' ? 'disabled' : '' }}>
                                        </div>
                                        <div>
                                            <span class="block text-[13px] font-bold transition-colors perm-label {{ $isChecked ? 'text-emerald-700' : 'text-slate-700 group-hover:text-emerald-600' }}">{{ $permission->name }}</span>
                                            <span class="inline-block px-2 py-0.5 bg-white border border-slate-200/80 text-slate-500 text-[9px] font-extrabold uppercase rounded shadow-sm mt-1.5">{{ $permission->guard_name }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    @endforeach
                    
                    @if($jabatan->name === 'Super Admin')
                        @foreach($permissions as $permission)
                            <input type="hidden" name="permissions[]" value="{{ $permission->name }}">
                        @endforeach
                    @endif
                </div>

            </div>
        </div>

    </div>
</form>

@endsection

@section('scripts')
<script>
    document.getElementById('selectAll').addEventListener('click', function() {
        const checkboxes = document.querySelectorAll('.perm-checkbox:not([disabled])');
        const allChecked = Array.from(checkboxes).every(c => c.checked);
        
        checkboxes.forEach(c => {
            c.checked = !allChecked;
            updateStyle(c);
        });
        
        this.innerHTML = allChecked ? 
            '<i class="fa-regular fa-square"></i> Pilih Semua' : 
            '<i class="fa-regular fa-square-check"></i> Batal Pilih Semua';
    });

    document.querySelectorAll('.perm-checkbox').forEach(box => {
        box.addEventListener('change', function() {
            updateStyle(this);
        });
    });

    function updateStyle(checkbox) {
        const label = checkbox.closest('label');
        const labelText = label.querySelector('.perm-label');
        
        if(checkbox.checked) {
            label.classList.add('border-emerald-200', 'bg-emerald-50/30', 'shadow-sm');
            label.classList.remove('border-slate-200/80', 'hover:border-emerald-300', 'hover:bg-slate-50', 'hover:shadow-sm');
            labelText.classList.add('text-emerald-700');
            labelText.classList.remove('text-slate-700', 'group-hover:text-emerald-600');
        } else {
            label.classList.remove('border-emerald-200', 'bg-emerald-50/30', 'shadow-sm');
            label.classList.add('border-slate-200/80', 'hover:border-emerald-300', 'hover:bg-slate-50', 'hover:shadow-sm');
            labelText.classList.remove('text-emerald-700');
            labelText.classList.add('text-slate-700', 'group-hover:text-emerald-600');
        }
    }
</script>
@endsection
