@props([
    'title' => '',
    'subtitle' => '',
    'badge' => ''
])

<!-- Clean Header Banner (Exact font style from Daftar Barang) -->
<div class="bg-white rounded-2xl p-6 mb-6 shadow-sm border border-slate-200/80 relative overflow-hidden">
    <!-- Subtle Background Glow -->
    <div class="absolute -right-8 -bottom-8 w-60 h-60 rounded-full bg-emerald-500/5 blur-2xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-[11px] font-semibold uppercase tracking-wider mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>{{ $badge ?: 'LOGISTIK & PENGADAAN' }}</span>
            </div>
            <h1 class="font-heading font-bold text-2xl sm:text-3xl text-slate-900 tracking-tight">
                {{ $title }}
            </h1>
            @if($subtitle)
                <p class="text-slate-500 text-xs sm:text-sm font-medium mt-1">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        @if(isset($actions))
            <div class="flex items-center gap-3 shrink-0 pt-2 sm:pt-0">
                {{ $actions }}
            </div>
        @endif
    </div>
</div>
