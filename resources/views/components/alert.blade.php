@props([
    'type' => 'info',
    'title' => null,
    'dismissible' => true,
])

@php
    $themes = [
        'success' => [
            'bg' => 'bg-green-50/80',
            'border' => 'border-green-100',
            'text' => 'text-green-800',
            'icon' => 'check-circle-2',
            'iconColor' => 'text-green-600',
            'closeHover' => 'hover:bg-green-100/50',
        ],
        'warning' => [
            'bg' => 'bg-amber-50/80',
            'border' => 'border-amber-100',
            'text' => 'text-amber-800',
            'icon' => 'alert-triangle',
            'iconColor' => 'text-amber-600',
            'closeHover' => 'hover:bg-amber-100/50',
        ],
        'danger' => [
            'bg' => 'bg-rose-50/80',
            'border' => 'border-rose-100',
            'text' => 'text-rose-800',
            'icon' => 'x-circle',
            'iconColor' => 'text-rose-600',
            'closeHover' => 'hover:bg-rose-100/50',
        ],
        'info' => [
            'bg' => 'bg-blue-50/80',
            'border' => 'border-blue-100',
            'text' => 'text-blue-800',
            'icon' => 'info',
            'iconColor' => 'text-blue-600',
            'closeHover' => 'hover:bg-blue-100/50',
        ],
    ];

    $theme = $themes[$type] ?? $themes['info'];
@endphp

<div x-data="{ show: true }" 
     x-show="show" 
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 scale-100"
     x-transition:leave-end="opacity-0 scale-95"
     {{ $attributes->merge(['class' => 'flex gap-3 rounded-2xl border p-4.5 ' . $theme['bg'] . ' ' . $theme['border'] . ' ' . $theme['text']]) }}
     style="display: flex;">
    
    <!-- Icon -->
    <div class="flex-shrink-0">
        <i data-lucide="{{ $theme['icon'] }}" class="h-5 w-5 {{ $theme['iconColor'] }}"></i>
    </div>

    <!-- Content -->
    <div class="flex-1 min-w-0">
        @if ($title)
            <h4 class="text-sm font-bold leading-5 mb-0.5">{{ $title }}</h4>
        @endif
        <div class="text-sm font-medium leading-relaxed opacity-95">
            {{ $slot }}
        </div>
    </div>

    <!-- Dismiss Button -->
    @if ($dismissible)
        <div class="flex-shrink-0">
            <button type="button" @click="show = false" class="-m-1.5 p-1.5 rounded-xl transition duration-150 inline-flex items-center {{ $theme['closeHover'] }}">
                <span class="sr-only">Dismiss</span>
                <i data-lucide="x" class="h-4.5 w-4.5"></i>
            </button>
        </div>
    @endif
</div>
