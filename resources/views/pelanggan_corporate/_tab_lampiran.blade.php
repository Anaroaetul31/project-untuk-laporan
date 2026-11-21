@php
    $isImageFile = function ($path) {
        return in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    };
@endphp
<div class="flex flex-col gap-6">
    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Form Order</h3>
        @if($form_orders->isEmpty())
        <p class="text-[13px] text-primary-400">Belum ada file form order.</p>
        @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            @foreach($form_orders as $file)
            @if($isImageFile($file->path_file))
            <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="group block rounded-lg border border-primary-100 dark:border-primary-800 overflow-hidden hover:border-accent transition-colors">
                <div class="aspect-square bg-primary-50 dark:bg-primary-950 overflow-hidden">
                    <img src="{{ asset('storage/' . $file->path_file) }}" alt="{{ $file->nama_file }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                </div>
                <p class="text-[12px] font-medium text-primary-900 dark:text-white truncate px-2 py-1.5">{{ $file->nama_file }}</p>
            </a>
            @else
            <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="flex items-center gap-3 p-3 rounded-lg border border-primary-100 dark:border-primary-800 hover:bg-primary-50 dark:hover:bg-primary-950 transition-colors">
                <svg class="w-5 h-5 text-primary-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span class="text-[13px] font-medium text-primary-900 dark:text-white truncate">{{ $file->nama_file }}</span>
            </a>
            @endif
            @endforeach
        </div>
        @endif
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Lampiran</h3>
        @if($lampiran_groups->isEmpty())
        <p class="text-[13px] text-primary-400">Belum ada lampiran.</p>
        @else
        <div class="flex flex-col gap-4">
            @foreach($lampiran_groups as $nama_lampiran => $files)
            <div>
                <h4 class="text-sm font-bold text-primary-700 dark:text-primary-300 mb-2">{{ $nama_lampiran }}</h4>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    @foreach($files as $file)
                    @if($isImageFile($file->path_file))
                    <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="group block rounded-lg border border-primary-100 dark:border-primary-800 overflow-hidden hover:border-accent transition-colors">
                        <div class="aspect-square bg-primary-50 dark:bg-primary-950 overflow-hidden">
                            <img src="{{ asset('storage/' . $file->path_file) }}" alt="{{ basename($file->path_file) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <p class="text-[12px] font-medium text-primary-900 dark:text-white truncate px-2 py-1.5">{{ basename($file->path_file) }}</p>
                    </a>
                    @else
                    <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="flex items-center gap-3 p-3 rounded-lg border border-primary-100 dark:border-primary-800 hover:bg-primary-50 dark:hover:bg-primary-950 transition-colors">
                        <svg class="w-5 h-5 text-primary-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="text-[13px] font-medium text-primary-900 dark:text-white truncate">{{ basename($file->path_file) }}</span>
                    </a>
                    @endif
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
