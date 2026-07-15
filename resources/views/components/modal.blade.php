@props(['id', 'title', 'maxWidth' => '680px'])

<div id="{{ $id }}" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" aria-labelledby="{{ $id }}-title" role="dialog" aria-modal="true">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-primary-950/50 dark:bg-black/70 backdrop-blur-sm" onclick="closeModal('{{ $id }}')"></div>

    {{-- Panel --}}
    <div
        id="{{ $id }}-panel"
        style="max-width: {{ $maxWidth }}; width: min(100%, {{ $maxWidth }});"
        class="relative z-10 rounded-2xl bg-white dark:bg-primary-900 shadow-2xl border border-primary-100 dark:border-primary-800 flex flex-col max-h-[80vh] opacity-0 scale-95 transition-all duration-200 ease-out"
    >
        {{-- Header --}}
        <div class="flex items-center justify-between px-5 py-4 border-b border-primary-100 dark:border-primary-800 shrink-0">
            <h3 class="text-[15px] font-bold text-primary-900 dark:text-white tracking-tight" id="{{ $id }}-title">{{ $title }}</h3>
            <button
                type="button"
                onclick="closeModal('{{ $id }}')"
                class="w-7 h-7 flex items-center justify-center rounded-lg text-primary-400 hover:text-primary-900 dark:hover:text-white hover:bg-primary-100 dark:hover:bg-primary-800 transition-all cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div class="px-5 py-5 overflow-y-auto flex-1">
            {{ $slot }}
        </div>

        {{-- Footer --}}
        @if (isset($footer) || (isset($slots) && $slots->has('footer')))
        <div class="px-5 py-4 bg-primary-50/80 dark:bg-primary-950/60 border-t border-primary-100 dark:border-primary-800 flex flex-row items-center justify-end gap-3 shrink-0 rounded-b-2xl">
            {{ $footer ?? $slots->footer }}
        </div>
        @endif
    </div>
</div>
