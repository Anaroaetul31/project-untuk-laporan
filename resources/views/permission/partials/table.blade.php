@forelse($permissions as $index => $permission)
<tr class="hover:bg-slate-50/50 transition-colors border-b border-slate-50 last:border-0">
    <td class="px-6 py-4 text-slate-800 font-extrabold text-sm">{{ $index + 1 }}</td>
    <td class="px-6 py-4 font-bold text-slate-800 text-sm">
        {{ $permission->name }}
    </td>
    <td class="px-6 py-4">
        @php
            $parts = explode('_', str_replace('-', '_', $permission->name));
            $modul = count($parts) > 1 ? ucfirst($parts[1]) : ucfirst($parts[0]);
        @endphp
        <span class="text-sm font-bold text-slate-800">
            {{ $modul }}
        </span>
    </td>
    <td class="px-6 py-4">
        <span class="text-sm font-bold text-slate-800">
            {{ $permission->guard_name ?? 'web' }}
        </span>
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex items-center justify-center gap-2.5">
            <button type="button" onclick="document.getElementById('editModal-{{ $permission->id }}').classList.remove('hidden')"
                class="w-9 h-9 rounded-[14px] bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200/60 flex items-center justify-center transition-colors shadow-sm cursor-pointer"
                title="Edit Permission">
                <i class="fa-solid fa-pen-to-square text-xs"></i>
            </button>
            
            <form action="{{ route('permission.destroy', $permission->id) }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus permission {{ $permission->name }}?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="w-9 h-9 rounded-[14px] bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200/60 flex items-center justify-center transition-colors shadow-sm cursor-pointer"
                    title="Hapus Permission">
                    <i class="fa-solid fa-trash-can text-xs"></i>
                </button>
            </form>
        </div>
    </td>
</tr>

<!-- Modal is moved outside the table row to avoid nested modal issues during AJAX replacement, wait, actually we can just keep the modals here since they are hidden and will be replaced. Let's just keep the Edit Modal here as it was inside the loop -->
<!-- Edit Modal -->
<div id="editModal-{{ $permission->id }}" class="fixed inset-0 z-[100] bg-slate-900/60 backdrop-blur-sm hidden flex flex-col items-center justify-center p-4 transition-all duration-300 whitespace-normal text-left">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden transform scale-100 transition-all">
        <form action="{{ route('permission.update', $permission->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 leading-tight">Edit Permission</h3>
                        <p class="text-[11px] text-slate-500 font-medium">Ubah nama hak akses</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('editModal-{{ $permission->id }}').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-50 hover:bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <div class="p-6 sm:p-8">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Permission <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ $permission->name }}" required 
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400">
                <div class="mt-4 p-4 bg-sky-50 border border-sky-100 rounded-xl flex gap-3.5 items-start">
                    <i class="fa-solid fa-circle-info text-sky-500 mt-0.5 text-sm"></i>
                    <p class="text-xs text-sky-700 leading-relaxed font-medium">Pastikan nama permission ditulis menggunakan huruf kecil dan garis bawah (underscore) untuk pemisah kata. Contoh: <code class="bg-sky-100 px-1.5 py-0.5 rounded-md text-sky-800 font-bold">tambah_pegawai</code></p>
                </div>
            </div>
            
            <div class="px-6 sm:px-8 py-5 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('editModal-{{ $permission->id }}').classList.add('hidden')" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-800 transition-colors shadow-sm cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 rounded-xl shadow-md shadow-emerald-500/20 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-check"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@empty
<tr>
    <td colspan="5" class="px-5 py-14 text-center">
        <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 border border-slate-200 flex items-center justify-center text-2xl mx-auto mb-3">
            <i class="fa-solid fa-key"></i>
        </div>
        <h4 class="font-heading font-extrabold text-slate-900 text-sm mb-1">Belum Ada Data Permission</h4>
    </td>
</tr>
@endforelse
