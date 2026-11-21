<div class="flex flex-col gap-6">
    @if(auth()->user()->can('create-dokumenpelanggan'))
    <div class="flex justify-end">
        <button type="button" onclick="openModal('modalUploadDokumen')"
            class="px-6 py-2.5 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-xl shadow-md transition-all inline-flex items-center gap-2 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Upload Dokumen
        </button>
    </div>
    @endif

    @php
        $statusBadge = [
            'draft' => ['class' => 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300 ring-1 ring-yellow-300/30 dark:ring-yellow-600/30', 'icon' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'label' => 'Draft'],
            'disetujui' => ['class' => 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 ring-1 ring-green-300/30 dark:ring-green-600/30', 'icon' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'label' => 'Disetujui'],
            'revisi' => ['class' => 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 ring-1 ring-red-300/30 dark:ring-red-600/30', 'icon' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>', 'label' => 'Revisi'],
        ];
        $allDocs = $dokumenGrouped->flatten();
        $statusCounts = [
            '' => $allDocs->count(),
            'draft' => $allDocs->where('status', 'draft')->count(),
            'disetujui' => $allDocs->where('status', 'disetujui')->count(),
            'revisi' => $allDocs->where('status', 'revisi')->count(),
        ];
        $filterChips = [
            '' => ['label' => 'Semua', 'color' => 'bg-primary-100 dark:bg-primary-800 text-primary-700 dark:text-primary-300'],
            'draft' => ['label' => 'Draft', 'color' => 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300'],
            'disetujui' => ['label' => 'Disetujui', 'color' => 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300'],
            'revisi' => ['label' => 'Revisi', 'color' => 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300'],
        ];
    @endphp

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-4">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white shrink-0">Daftar Dokumen</h3>
            <div class="flex flex-wrap gap-1.5 sm:justify-end" id="filterStatusChips">
                @foreach($filterChips as $val => $chip)
                    <button type="button" onclick="filterByStatus('{{ $val }}')" data-filter="{{ $val }}"
                        class="filter-chip px-3 py-1.5 text-[12px] font-bold rounded-lg transition-all cursor-pointer {{ $val === '' ? 'ring-2 ring-accent shadow-sm' : '' }} {{ $chip['color'] }}">
                        {{ $chip['label'] }}
                        <span class="ml-1.5 opacity-70 filter-count">({{ $statusCounts[$val] }})</span>
                    </button>
                @endforeach
            </div>
        </div>

        @php $docIndex = 0; $totalDocs = $allDocs->count(); @endphp
        @forelse($dokumenGrouped as $jenis => $dokumenList)
            <div class="dokumen-group mb-6 last:mb-0" data-jenis="{{ $jenis }}">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <h4 class="text-[15px] font-bold text-primary-900 dark:text-white">{{ $jenis }}</h4>
                    <span class="px-2 py-0.5 text-[11px] font-semibold bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-full">{{ $dokumenList->count() }} dokumen</span>
                </div>

                <div class="grid grid-cols-1 gap-3">
                    @foreach($dokumenList as $dokumen)
                        @php $st = $statusBadge[$dokumen->status] ?? ['class' => 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 ring-1 ring-gray-300/30', 'icon' => '', 'label' => $dokumen->status]; @endphp
                        <div class="dokumen-card flex items-start gap-4 p-4 bg-primary-50/50 dark:bg-primary-950/50 rounded-xl border border-primary-100 dark:border-primary-800" data-status="{{ $dokumen->status }}" data-id="{{ $dokumen->id }}" data-doc-index="{{ $docIndex }}">
                            {{-- File Preview --}}
                            <div class="shrink-0">
                                @php
                                    $ext = $dokumen->file ? strtolower(pathinfo($dokumen->file, PATHINFO_EXTENSION)) : null;
                                    $isImage = $ext && in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    $url = $dokumen->file ? asset('storage/' . $dokumen->file) : null;
                                @endphp
                                @if($isImage && $url)
                                    <a href="{{ $url }}" target="_blank" onclick="event.preventDefault(); previewImage('{{ $url }}', '{{ e(basename($dokumen->file)) }}')" class="block w-16 h-16 rounded-xl overflow-hidden border border-primary-100 dark:border-primary-800 hover:border-accent transition-all duration-200 cursor-pointer group relative">
                                        <img src="{{ $url }}" alt="{{ $dokumen->jenis_dokumen }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200" loading="lazy">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-200 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-200 drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                        </div>
                                    </a>
                                @elseif($url)
                                    @php
                                        $isPdf = $ext === 'pdf';
                                        $isDoc = in_array($ext, ['doc', 'docx']);
                                        $iconColor = $isPdf ? 'text-red-500 bg-red-50 dark:bg-red-900/20 ring-1 ring-red-200/50 dark:ring-red-700/50' : ($isDoc ? 'text-blue-500 bg-blue-50 dark:bg-blue-900/20 ring-1 ring-blue-200/50 dark:ring-blue-700/50' : 'text-gray-500 bg-gray-50 dark:bg-gray-800 ring-1 ring-gray-200/50 dark:ring-gray-700/50');
                                    @endphp
                                    <a href="{{ $url }}" target="_blank" class="block w-16 h-16 rounded-xl {{ $iconColor }} flex items-center justify-center hover:opacity-80 transition-opacity" title="Download {{ basename($dokumen->file) }}">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    </a>
                                @else
                                    <div class="w-16 h-16 rounded-xl bg-gray-50 dark:bg-gray-800 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    </div>
                                @endif
                            </div>

                            {{-- Info & Actions --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h4 class="text-sm font-bold text-primary-900 dark:text-white">{{ $dokumen->jenis_dokumen }}</h4>
                                        @if($dokumen->nomor_dokumen)
                                            <p class="text-xs text-primary-500 dark:text-primary-400 mt-0.5">No: {{ $dokumen->nomor_dokumen }}</p>
                                        @endif
                                    </div>
                                    <span class="doc-status-badge inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold rounded-lg shrink-0 {!! $st['class'] !!}">
                                        {!! $st['icon'] !!}
                                        <span>{{ $st['label'] }}</span>
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1.5 text-xs text-primary-500 dark:text-primary-400">
                                    @if($dokumen->tanggal_dokumen)
                                        <span>{{ \Carbon\Carbon::parse($dokumen->tanggal_dokumen)->translatedFormat('d F Y') }}</span>
                                        <span class="text-primary-300 dark:text-primary-600">·</span>
                                    @endif
                                    <span>Upload: {{ optional($dokumen->creator)->name ?? '-' }}</span>
                                </div>
                                @if($dokumen->keterangan)
                                    <p class="text-xs text-primary-600 dark:text-primary-400 mt-1.5 italic">{{ $dokumen->keterangan }}</p>
                                @endif

                                @if($dokumen->status === 'revisi' && $dokumen->catatan_revisi)
                                    <div class="doc-catatan-revisi flex items-start gap-2 mt-2 p-2.5 bg-red-50/80 dark:bg-red-900/10 rounded-lg border border-red-100 dark:border-red-900/30">
                                        <svg class="w-4 h-4 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                                        <div>
                                            <p class="text-[11px] font-bold text-red-600 dark:text-red-400 uppercase tracking-wide">Catatan Revisi</p>
                                            <p class="text-xs text-red-700 dark:text-red-300 mt-0.5">{{ $dokumen->catatan_revisi }}</p>
                                        </div>
                                    </div>
                                @endif

                                {{-- Actions --}}
                                <div class="flex items-center gap-1 mt-3 pt-3 border-t border-primary-100 dark:border-primary-800 flex-wrap">
                                    @if($dokumen->created_by === auth()->id() && in_array($dokumen->status, ['draft', 'revisi']))
                                        <button type="button" onclick="editDokumen({{ $dokumen->id }})" title="Edit" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-lg transition-colors cursor-pointer text-[12px] font-semibold">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span>Edit</span>
                                        </button>
                                    @endif
                                    @if(auth()->user()->can('delete-dokumenpelanggan') && $dokumen->created_by === auth()->id() && $dokumen->status !== 'disetujui')
                                        <button type="button" onclick="hapusDokumen({{ $dokumen->id }})" title="Hapus" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/30 rounded-lg transition-colors cursor-pointer text-[12px] font-semibold">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    @endif
                                    @can('update-dokumenpelanggan')
                                        @if($dokumen->status === 'draft')
                                            <button type="button" onclick="openModalAksi({{ $dokumen->id }})" title="Aksi" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-accent bg-accent/10 hover:bg-accent/20 rounded-lg transition-colors cursor-pointer text-[12px] font-semibold">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span>Aksi</span>
                                            </button>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                        @php $docIndex++; @endphp
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-10">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-primary-100 dark:bg-primary-800 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-1">Belum Ada Dokumen</h3>
                <p class="text-sm text-primary-500 dark:text-primary-400">Belum ada dokumen yang diupload untuk pelanggan ini.</p>
            </div>
        @endforelse
        <div id="showMoreWrapper" class="mt-4">
            <button type="button" onclick="showMoreDocs()" id="showMoreBtn" class="w-full py-3 text-[14px] font-bold text-accent hover:text-accent/80 bg-accent/5 hover:bg-accent/10 rounded-xl border-2 border-dashed border-accent/30 hover:border-accent/50 transition-all cursor-pointer inline-flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                Lihat <span id="showMoreCount">{{ $totalDocs - 10 }}</span> lainnya...
            </button>
        </div>
    </div>
</div>

<div id="imagePreviewModalTab" class="fixed inset-0 z-[9999] items-center justify-center hidden" role="dialog">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closePreviewTab()"></div>
    <div class="relative max-w-4xl w-full mx-4">
        <button onclick="closePreviewTab()" class="absolute -top-12 right-0 text-white/70 hover:text-white transition-colors cursor-pointer z-10">
            <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <img id="previewImageTab" src="" alt="Preview" class="w-full max-h-[85vh] object-contain rounded-xl shadow-2xl">
    </div>
</div>

<style>
    #imagePreviewModalTab { animation: tabLightboxIn 0.2s ease-out; }
    @keyframes tabLightboxIn { from { opacity: 0; } to { opacity: 1; } }
</style>

<x-modal id="modalUploadDokumen" title="Upload Dokumen Baru">
    <form id="formUploadDokumen" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <input type="hidden" name="pelanggan_id" value="{{ $pelanggan->id }}">

        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Jenis Dokumen <span class="text-red-500">*</span></label>
            <input type="text" name="jenis_dokumen" id="mdl_jenis_dokumen" required
                class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]"
                placeholder="Contoh: Akta Perusahaan, NPWP, SIUP">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nomor Dokumen</label>
                <input type="text" name="nomor_dokumen" id="mdl_nomor_dokumen"
                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]"
                    placeholder="Nomor dokumen">
            </div>
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Tanggal</label>
                <input type="date" name="tanggal_dokumen" id="mdl_tanggal_dokumen"
                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
            </div>
        </div>

        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">File <span class="text-red-500">*</span></label>
            <input type="file" name="file[]" id="mdl_file" multiple required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[13px] file:font-bold file:bg-accent file:text-white hover:file:bg-opacity-90 cursor-pointer">
            <p class="text-[11px] text-primary-400 mt-1">Format: PDF, JPG, PNG, DOC, DOCX. Maks: 5 MB per file</p>
        </div>

        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Keterangan</label>
            <textarea name="keterangan" id="mdl_keterangan" rows="2"
                class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] resize-none"
                placeholder="Opsional"></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalUploadDokumen')"
            class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer">
            Batal
        </button>
        <button type="button" onclick="submitUploadDokumen()"
            class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">
            Upload
        </button>
    </x-slot>
</x-modal>

<x-modal id="modalEditDokumen" title="Edit Dokumen">
    <form id="formEditDokumen" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <input type="hidden" name="id" id="mdl_edit_id">

        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Jenis Dokumen <span class="text-red-500">*</span></label>
            <input type="text" name="jenis_dokumen" id="mdl_edit_jenis_dokumen" required
                class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]"
                placeholder="Contoh: Akta Perusahaan, NPWP, SIUP">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nomor Dokumen</label>
                <input type="text" name="nomor_dokumen" id="mdl_edit_nomor_dokumen"
                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]"
                    placeholder="Nomor dokumen">
            </div>
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Tanggal</label>
                <input type="date" name="tanggal_dokumen" id="mdl_edit_tanggal_dokumen"
                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
            </div>
        </div>

        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">File <span class="text-primary-400 font-normal">(kosongkan jika tidak diganti)</span></label>
            <input type="file" name="file" id="mdl_edit_file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[13px] file:font-bold file:bg-accent file:text-white hover:file:bg-opacity-90 cursor-pointer">
            <p class="text-[11px] text-primary-400 mt-1">Format: PDF, JPG, PNG, DOC, DOCX. Maks: 5 MB</p>
        </div>

        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Keterangan</label>
            <textarea name="keterangan" id="mdl_edit_keterangan" rows="2"
                class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] resize-none"
                placeholder="Opsional"></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalEditDokumen')"
            class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer">
            Batal
        </button>
        <button type="button" onclick="submitEditDokumen()"
            class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">
            Simpan
        </button>
    </x-slot>
</x-modal>
<x-modal id="modalAksiDokumen" title="Pilih Aksi">
    <input type="hidden" id="mdl_aksi_id">
    <div class="flex flex-col gap-3 py-4">
        <p class="text-sm text-primary-600 dark:text-primary-400 text-center">Pilih aksi untuk dokumen ini:</p>
        <div class="flex gap-3 mt-2">
            <button type="button" onclick="aksiSetujui()" class="px-4 py-2 text-[14px] font-bold text-white bg-green-500 hover:bg-green-600 rounded-lg shadow-md transition-colors cursor-pointer">
                ✓ Setujui
            </button>
            <button type="button" onclick="aksiRevisi()" class="px-4 py-2 text-[14px] font-bold text-white bg-yellow-500 hover:bg-yellow-600 rounded-lg shadow-md transition-colors cursor-pointer">
                ✎ Revisi
            </button>
        </div>
    </div>
</x-modal>