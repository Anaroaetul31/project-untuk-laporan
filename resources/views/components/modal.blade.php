@props(['id', 'title', 'maxWidth' => 'sm:max-w-lg'])


{{-- 
    CONTOH PEMANGGILAN DASAR MODAL GLOBAL ( x-modal ):
    <x-modal id="modalSaya" title="Judul Modal" maxWidth="sm:max-w-md">
        <p>Ini adalah isi konten body modal...</p>
        
        <x-slot name="footer">
            <button onclick="closeModal('modalSaya')">Batal</button>
            <button>Simpan</button>
        </x-slot>
    </x-modal>
--}}

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-primary-900/60 dark:bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeModal('{{ $id }}')"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            
            <div class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-primary-900 text-left shadow-2xl transition-all w-full {{ $maxWidth }} border border-primary-100 dark:border-primary-800 opacity-0 scale-95 duration-300 flex flex-col max-h-[90vh]" id="{{ $id }}-panel">
                
                <div class="px-6 py-4 border-b border-primary-50 dark:border-primary-800 flex justify-between items-center shrink-0">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white" id="modal-title">{{ $title }}</h3>
                    <button type="button" onclick="closeModal('{{ $id }}')" class="text-primary-400 hover:text-primary-900 dark:hover:text-white transition-colors cursor-pointer">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="px-6 py-5 overflow-y-auto flex-1">
                    {{ $slot }}
                </div>

                @if (isset($footer))
                <div class="px-6 py-4 bg-primary-50/50 dark:bg-primary-950/50 border-t border-primary-50 dark:border-primary-800 flex flex-col-reverse sm:flex-row justify-end gap-3 shrink-0">
                    {{ $footer }}
                </div>
                @endif
            </div>

        </div>
    </div>
</div>