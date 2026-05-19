@props(['type' => 'primary'])

@php
    $classes = [
        'success' => 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400',
        'danger'  => 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400',
        'primary' => 'bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200',
        'outline' => 'border border-primary-200 dark:border-primary-700 text-primary-600 dark:text-primary-400',
    ];
    $colorClass = $classes[$type] ?? $classes['primary'];
@endphp

<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-md {{ $colorClass }}">
    {{ $slot }}
</span>