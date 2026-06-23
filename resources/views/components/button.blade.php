@props([
    'variant' => 'primary',
    'href' => null,
    'icon' => null,
    'iconPosition' => 'left',
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-xl text-sm font-semibold tracking-wide transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 active:scale-[0.98] disabled:opacity-50 disabled:pointer-events-none px-4.5 py-2.5';
    
    $variants = [
        'primary' => 'bg-green-600 hover:bg-green-700 text-white shadow-sm shadow-green-600/10 focus:ring-green-500 border border-transparent',
        'secondary' => 'bg-green-100 hover:bg-green-200 text-green-800 focus:ring-green-300 border border-transparent',
        'outline' => 'border border-gray-200 hover:bg-slate-50 text-gray-700 focus:ring-slate-300',
        'danger' => 'bg-rose-600 hover:bg-rose-700 text-white shadow-sm shadow-rose-600/10 focus:ring-rose-500 border border-transparent',
        'text' => 'text-gray-600 hover:text-gray-900 hover:bg-slate-50 border border-transparent',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && $iconPosition === 'left')
            <i data-lucide="{{ $icon }}" class="h-4 w-4 shrink-0"></i>
        @endif
        <span>{{ $slot }}</span>
        @if ($icon && $iconPosition === 'right')
            <i data-lucide="{{ $icon }}" class="h-4 w-4 shrink-0"></i>
        @endif
    </a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>
        @if ($icon && $iconPosition === 'left')
            <i data-lucide="{{ $icon }}" class="h-4 w-4 shrink-0"></i>
        @endif
        <span>{{ $slot }}</span>
        @if ($icon && $iconPosition === 'right')
            <i data-lucide="{{ $icon }}" class="h-4 w-4 shrink-0"></i>
        @endif
    </button>
@endif
