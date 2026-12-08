@props(['color' => 'indigo', 'title', 'paths' => []])

@php
    $colorMap = [
        'indigo'  => 'bg-indigo-50 text-indigo-600',
        'emerald' => 'bg-emerald-50 text-emerald-600',
        'violet'  => 'bg-violet-50 text-violet-600',
        'amber'   => 'bg-amber-50 text-amber-600',
        'rose'    => 'bg-rose-50 text-rose-600',
        'blue'    => 'bg-blue-50 text-blue-600',
    ];
    $badgeClass = $colorMap[$color] ?? $colorMap['indigo'];
@endphp

<div class="flex items-center justify-between gap-3 mb-5 border-b border-slate-100 pb-3.5">
    <div class="flex items-center gap-2.5 min-w-0">
        @if (!empty($paths))
            <span class="p-2 rounded-xl shrink-0 {{ $badgeClass }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    @foreach ($paths as $d)
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $d }}" />
                    @endforeach
                </svg>
            </span>
        @endif
        <h2 class="text-base sm:text-lg font-bold text-slate-800 truncate">{{ $title }}</h2>
    </div>
    @if ($slot->isNotEmpty())
        <div class="shrink-0">{{ $slot }}</div>
    @endif
</div>
