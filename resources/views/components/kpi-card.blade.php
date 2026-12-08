@props(['card'])

@php
    $colorMap = [
        'indigo'  => ['card' => 'hover:shadow-indigo-100/50', 'val' => 'group-hover:text-indigo-600', 'icon' => 'bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600'],
        'emerald' => ['card' => 'hover:shadow-emerald-100/50', 'val' => 'group-hover:text-emerald-600', 'icon' => 'bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600'],
        'violet'  => ['card' => 'hover:shadow-violet-100/50', 'val' => 'group-hover:text-violet-600', 'icon' => 'bg-violet-50 text-violet-600 group-hover:bg-violet-600'],
        'amber'   => ['card' => 'hover:shadow-amber-100/50', 'val' => 'group-hover:text-amber-600', 'icon' => 'bg-amber-50 text-amber-600 group-hover:bg-amber-600'],
        'rose'    => ['card' => 'hover:shadow-rose-100/50', 'val' => 'group-hover:text-rose-600', 'icon' => 'bg-rose-50 text-rose-600 group-hover:bg-rose-600'],
        'blue'    => ['card' => 'hover:shadow-blue-100/50', 'val' => 'group-hover:text-blue-600', 'icon' => 'bg-blue-50 text-blue-600 group-hover:bg-blue-600'],
    ];
    $c = $colorMap[$card['color'] ?? 'indigo'] ?? $colorMap['indigo'];
@endphp

<div class="card hover:shadow-lg {{ $c['card'] }} transition-all duration-200 group">
    <div class="flex items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">{{ $card['label'] }}</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5 tracking-tight {{ $c['val'] }} transition-colors">{{ $card['value'] }}</p>
            @if (!empty($card['badge']))
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold mt-2 border uppercase tracking-wider {{ $card['badge']['class'] }}">
                    {{ $card['badge']['text'] }}
                </span>
            @elseif (!empty($card['sub']))
                <p class="text-xs text-slate-400 mt-1 font-medium truncate">{{ $card['sub'] }}</p>
            @endif
        </div>
        <div class="{{ $c['icon'] }} p-3.5 rounded-2xl shrink-0 group-hover:text-white transition-all duration-200">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
            </svg>
        </div>
    </div>
</div>
