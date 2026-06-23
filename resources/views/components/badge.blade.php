@props([
    'variant' => 'neutral',
])

@php
    $baseClasses = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border tracking-wide uppercase';
    
    $variants = [
        'success' => 'bg-green-50 text-green-700 border-green-200/60',
        'warning' => 'bg-amber-50 text-amber-700 border-amber-200/60',
        'danger' => 'bg-rose-50 text-rose-700 border-rose-200/60',
        'info' => 'bg-blue-50 text-blue-700 border-blue-200/60',
        'neutral' => 'bg-gray-50 text-gray-700 border-gray-200/60',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['neutral']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
