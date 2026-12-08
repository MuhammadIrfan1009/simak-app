@props(['label', 'value', 'color' => 'indigo'])

@php
    $colorMap = [
        'indigo'  => ['wrap' => 'border-indigo-100 bg-indigo-50/70', 'label' => 'text-indigo-600', 'val' => 'text-indigo-800'],
        'emerald' => ['wrap' => 'border-emerald-100 bg-emerald-50/70', 'label' => 'text-emerald-600', 'val' => 'text-emerald-800'],
        'rose'    => ['wrap' => 'border-rose-100 bg-rose-50/70', 'label' => 'text-rose-600', 'val' => 'text-rose-800'],
        'blue'    => ['wrap' => 'border-blue-100 bg-blue-50/70', 'label' => 'text-blue-600', 'val' => 'text-blue-800'],
        'amber'   => ['wrap' => 'border-amber-100 bg-amber-50/70', 'label' => 'text-amber-600', 'val' => 'text-amber-800'],
        'orange'  => ['wrap' => 'border-orange-100 bg-orange-50/70', 'label' => 'text-orange-600', 'val' => 'text-orange-800'],
        'violet'  => ['wrap' => 'border-violet-100 bg-violet-50/70', 'label' => 'text-violet-600', 'val' => 'text-violet-800'],
    ];
    $c = $colorMap[$color] ?? $colorMap['indigo'];
@endphp

<div class="rounded-2xl border {{ $c['wrap'] }} p-4 shadow-xs">
    <p class="text-[11px] uppercase tracking-wider font-bold {{ $c['label'] }}">{{ $label }}</p>
    <p class="mt-1.5 text-2xl sm:text-3xl font-extrabold {{ $c['val'] }}">{{ $value }}</p>
</div>
