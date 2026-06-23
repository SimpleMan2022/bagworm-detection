@props([
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => 'h-4 w-4 border-2',
        'md' => 'h-6 w-6 border-[3px]',
        'lg' => 'h-10 w-10 border-4',
    ];

    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<div {{ $attributes->merge(['class' => 'animate-spin rounded-full border-slate-100 border-t-green-600 ' . $sizeClass]) }} role="status">
    <span class="sr-only">Loading...</span>
</div>
