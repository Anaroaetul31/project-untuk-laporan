@forelse($roles as $index => $role)
<tr class="hover:bg-slate-50/50 transition-colors border-b border-slate-50 last:border-0">
    <td class="px-6 py-4 text-slate-800 font-extrabold text-sm">{{ $index + 1 }}</td>
    <td class="px-6 py-4 font-bold text-slate-800 text-sm">
        {{ $role->name }}
    </td>
    <td class="px-6 py-4">
        @if($role->name === 'Super Admin')
            <span class="inline-flex items-center px-3 py-1 bg-emerald-50 text-emerald-700 rounded-lg text-xs font-bold">
                All Access
            </span>
        @else
            <span class="inline-flex items-center px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold">
                {{ $role->permissions->count() }} Permission
            </span>
        @endif
    </td>
    <td class="px-6 py-4">
        <span class="text-sm font-bold text-slate-800">
            {{ $role->guard_name }}
        </span>
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex items-center justify-center gap-2.5">
            <a href="{{ route('jabatan.edit', $role->id) }}"
                class="w-9 h-9 rounded-[14px] bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200/60 flex items-center justify-center transition-colors shadow-sm"
                title="Edit Jabatan">
                <i class="fa-solid fa-pen-to-square text-xs"></i>
            </a>
            
            @if($role->name !== 'Super Admin')
                @if($role->users_count > 0)
                    <div class="w-9 h-9 rounded-[14px] bg-slate-50 text-slate-400 border border-slate-200/60 flex items-center justify-center cursor-not-allowed" title="Jabatan sedang digunakan oleh pegawai dan tidak dapat dihapus">
                        <i class="fa-solid fa-trash-can text-xs"></i>
                    </div>
                @else
                    <form action="{{ route('jabatan.destroy', $role->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus jabatan {{ $role->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-9 h-9 rounded-[14px] bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200/60 flex items-center justify-center transition-colors shadow-sm"
                            title="Hapus Jabatan">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                    </form>
                @endif
            @else
                <div class="w-9 h-9 rounded-[14px] bg-slate-50 text-slate-400 border border-slate-200/60 flex items-center justify-center cursor-not-allowed" title="Super Admin tidak dapat dihapus">
                    <i class="fa-solid fa-trash-can text-xs"></i>
                </div>
            @endif
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" class="px-5 py-14 text-center">
        <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 border border-slate-200 flex items-center justify-center text-2xl mx-auto mb-3">
            <i class="fa-solid fa-users-slash"></i>
        </div>
        <h4 class="font-heading font-extrabold text-slate-900 text-sm mb-1">Belum Ada Data Jabatan</h4>
    </td>
</tr>
@endforelse
