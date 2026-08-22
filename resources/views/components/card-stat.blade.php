@props([
    'title' => '',
    'value' => '0',
    'icon' => 'fa-boxes-stacked',
    'type' => 'brand',
    'badge' => null,
    'subtext' => null
])

@php
    $iconTheme = match($type) {
        'bahaya' => 'bg-rose-50 text-rose-600 border-rose-200/80',
        'info' => 'bg-sky-50 text-sky-600 border-sky-200/80',
        'peringatan' => 'bg-amber-50 text-amber-600 border-amber-200/70',
        'sukses' => 'bg-indigo-50 text-indigo-600 border-indigo-200/70',
        default => 'bg-emerald-50 text-emerald-600 border-emerald-200/80',
    };
    
    $isCurrency = str_starts_with($value, 'Rp ');
    $formattedVal = $isCurrency ? substr($value, 3) : $value;
@endphp

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-card transition-all duration-300 p-5 flex flex-col justify-between h-full group hover:-translate-y-0.5">
    <!-- Header Row -->
    <div class="flex items-center justify-between gap-2 mb-2">
        <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider leading-tight">{{ $title }}</span>
        <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ $iconTheme }} border shrink-0 transition-transform duration-300 group-hover:scale-105">
            <i class="fa-solid {{ $icon }} text-sm font-bold"></i>
        </div>
    </div>

    <!-- Main Metric Number Row -->
    <div class="my-1 overflow-hidden">
        <div class="flex items-baseline gap-1 whitespace-nowrap overflow-hidden">
            @if($isCurrency)
                <span class="text-xs font-semibold text-slate-400 shrink-0">Rp</span>
                <span class="text-xl sm:text-2xl font-heading font-bold text-slate-900 tracking-tight truncate">{{ $formattedVal }}</span>
            @else
                <span class="text-xl sm:text-2xl font-heading font-bold text-slate-900 tracking-tight truncate">{{ $formattedVal }}</span>
            @endif
        </div>
        @if($subtext)
            <span class="text-[10px] text-slate-400 font-normal block mt-0.5">{{ $subtext }}</span>
        @endif
    </div>
</div>
