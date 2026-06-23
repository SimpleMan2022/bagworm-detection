@props([
    'title' => null,
    'subtitle' => null,
    'footer' => null,
    'action' => null,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-gray-100 shadow-sm shadow-slate-100/40 overflow-hidden']) }}>
    @if($title || isset($header))
        <div class="px-6 py-5 border-b border-gray-50 flex items-center justify-between gap-4">
            @if(isset($header))
                {{ $header }}
            @else
                <div>
                    <h3 class="text-base font-bold text-gray-900 leading-6">{{ $title }}</h3>
                    @if($subtitle)
                        <p class="mt-1 text-xs text-gray-400 font-medium tracking-wide">{{ $subtitle }}</p>
                    @endif
                </div>
                @if($action)
                    <div class="flex items-center gap-2">
                        {{ $action }}
                    </div>
                @endif
            @endif
        </div>
    @endif

    <div class="p-6">
        {{ $slot }}
    </div>

    @if($footer)
        <div class="px-6 py-4 bg-slate-50/50 border-t border-gray-50 flex items-center justify-end gap-3">
            {{ $footer }}
        </div>
    @endif
</div>
