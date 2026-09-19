@forelse($gudangs as $g)
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md transition-all duration-200 p-6 flex flex-col justify-between group">
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="px-3 py-1 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/70 font-mono text-xs font-bold">
                    {{ $g->kode_gudang }}
                </span>
                <div class="flex items-center gap-1.5">
                    @can('kelola_gudang')
                    <button type="button" onclick="openModalEditGudang({{ json_encode($g) }})" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Edit Data Gudang">
                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                    </button>
                    <form action="{{ route('gudang.destroy', $g->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus gudang {{ $g->nama_gudang }}? Seluruh alokasi stok di gudang ini akan ikut terhapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Hapus Gudang">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>

            <h3 class="font-heading font-extrabold text-slate-900 text-lg mb-1 group-hover:text-emerald-600 transition-colors">
                {{ $g->nama_gudang }}
            </h3>
            <p class="text-xs text-slate-500 font-medium line-clamp-2 mb-4">
                <i class="fa-solid fa-location-dot text-slate-400 me-1.5"></i>
                {{ $g->alamat_lokasi ?: 'Alamat belum diatur' }}
            </p>

            <!-- Mini Stat inside Gudang Card -->
            <div class="grid grid-cols-2 gap-3 bg-slate-50/80 rounded-xl p-3 border border-slate-100 mb-4">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Stok</span>
                    <span class="font-heading font-extrabold text-slate-900 text-sm">
                        {{ number_format($g->barangs->sum('pivot.stok'), 0, ',', '.') }} Unit
                    </span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Nilai</span>
                    <span class="font-heading font-extrabold text-emerald-700 text-sm">
                        Rp {{ number_format($g->barangs->sum(fn($b) => $b->pivot->stok * $b->pivot->harga_beli), 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
            <a href="{{ route('gudang.show', $g->id) }}" class="w-full py-2.5 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 transition-all shadow-xs cursor-pointer">
                <i class="fa-solid fa-boxes-stacked text-xs"></i> Kelola Barang & Stok Gudang
            </a>
        </div>
    </div>
@empty
    <div class="col-span-full bg-white rounded-2xl border border-slate-200/80 shadow-xs p-12 text-center">
        <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/80 flex items-center justify-center mx-auto text-2xl mb-3">
            <i class="fa-solid fa-warehouse"></i>
        </div>
        <h3 class="font-heading font-extrabold text-slate-900 text-base mb-1">Belum Ada Gudang Terdaftar</h3>
        <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">Tidak ditemukan lokasi gudang yang cocok dengan kriteria pencarian atau filter Anda.</p>
        @can('kelola_gudang')
        <button type="button" onclick="openModalTambahGudang()" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl inline-flex items-center gap-2 transition-all shadow-xs cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Gudang Baru
        </button>
        @endcan
    </div>
@endforelse
