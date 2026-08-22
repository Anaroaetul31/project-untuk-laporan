@props([
    'type' => 'emerald'
])

@php
    $classMap = [
        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
        'amber' => 'bg-amber-50 text-amber-700 border-amber-200/80',
        'rose' => 'bg-rose-50 text-rose-700 border-rose-200/80',
        'slate' => 'bg-slate-100 text-slate-700 border-slate-200/80',
        'indigo' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
        'violet' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
    ];
    $classes = $classMap[$type] ?? $classMap['emerald'];
@endphp

<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold border shadow-2xs transition-all {{ $classes }}">
    {{ $slot }}
</span>
