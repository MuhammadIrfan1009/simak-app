@props([
    'title',
    'subtitle' => null,
    'paths'    => null,
    'color'    => 'indigo',
])

@php
    $colorMap = [
        'indigo'  => 'bg-indigo-50 text-indigo-600 border-indigo-100',
        'emerald' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
        'violet'  => 'bg-violet-50 text-violet-600 border-violet-100',
        'amber'   => 'bg-amber-50 text-amber-600 border-amber-100',
        'rose'    => 'bg-rose-50 text-rose-600 border-rose-100',
    ];
    $iconClass = $colorMap[$color] ?? $colorMap['indigo'];
@endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="flex items-start sm:items-center gap-3 min-w-0">
        @if ($paths)
            <span class="p-2.5 rounded-xl border shrink-0 {{ $iconClass }}">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    @foreach ($paths as $d)
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $d }}" />
                    @endforeach
                </svg>
            </span>
        @endif
        <div class="min-w-0">
            <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">{{ $title }}</h1>
            @if ($subtitle)
                <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ $subtitle }}</p>
            @endif
        </div>
    </div>

    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
