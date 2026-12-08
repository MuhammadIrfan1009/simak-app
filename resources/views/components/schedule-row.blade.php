@props(['item', 'accent' => 'indigo', 'showDosen' => false])

@php
    $accentMap = [
        'indigo'  => ['border' => 'hover:border-indigo-200', 'badge' => 'bg-indigo-50 text-indigo-600 border-indigo-100'],
        'emerald' => ['border' => 'hover:border-emerald-200', 'badge' => 'bg-emerald-50 text-emerald-600 border-emerald-100'],
        'violet'  => ['border' => 'hover:border-violet-200', 'badge' => 'bg-violet-50 text-violet-600 border-violet-100'],
    ];
    $a = $accentMap[$accent] ?? $accentMap['indigo'];
@endphp

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-slate-50/80 border border-slate-200/60 rounded-2xl {{ $a['border'] }} transition-colors">
    <div class="flex items-start gap-3 min-w-0">
        <div class="h-10 w-10 shrink-0 rounded-xl border {{ $a['badge'] }} flex flex-col items-center justify-center font-bold font-mono text-xs">
            <span>{{ $item->mataKuliah->sks ?? '-' }}</span>
            <span class="text-[8px] uppercase leading-none opacity-75">SKS</span>
        </div>
        <div class="min-w-0">
            <p class="font-bold text-slate-800 text-sm sm:text-base leading-snug">{{ $item->mataKuliah->nama_mk ?? '-' }}</p>
            <p class="text-xs text-slate-500 mt-1 font-medium">
                {{ $item->mataKuliah->kode_mk ?? '-' }}
                @if (!empty($item->kelas)) • Kelas {{ $item->kelas }} @endif
                • {{ $item->ruangan }}
            </p>
            @if ($showDosen)
                <p class="text-xs text-slate-400 font-medium mt-0.5 truncate">Dosen: {{ $item->mataKuliah->dosen->name ?? 'Staf Pengajar' }}</p>
            @endif
        </div>
    </div>
    <div class="flex items-center gap-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 px-3 py-2 rounded-xl shadow-xs self-start sm:self-auto shrink-0">
        <span class="inline-flex items-center gap-1 text-indigo-600">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 19h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1Z"/>
            </svg>
            {{ $item->hari }}
        </span>
        <span class="text-slate-300">|</span>
        <span class="inline-flex items-center gap-1 font-mono">
            {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}
        </span>
    </div>
</div>
