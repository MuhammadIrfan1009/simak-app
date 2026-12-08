@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-page-header
            title="Rekap Kehadiran Saya"
            subtitle="Syarat minimal kehadiran untuk mengikuti UAS adalah 75%."
            color="emerald"
            :paths="['M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z']"
        />

        @if (!$mahasiswa)
            <div class="card"><x-empty-state text="Profil mahasiswa belum terhubung." /></div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse ($rekapCourses as $item)
                    @php $aman = $item['persen'] >= 75; @endphp
                    <div class="card space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-mono font-bold text-indigo-600">{{ $item['mataKuliah']->kode_mk }}</p>
                                <h3 class="text-base font-bold text-slate-900">{{ $item['mataKuliah']->nama_mk }}</h3>
                                <p class="text-xs text-slate-500">{{ $item['mataKuliah']->dosen->name ?? '-' }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $aman ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                {{ $item['persen'] }}%
                            </span>
                        </div>

                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full {{ $aman ? 'bg-emerald-500' : 'bg-rose-500' }}" style="width: {{ $item['persen'] }}%"></div>
                        </div>

                        <div class="grid grid-cols-4 gap-2 text-center text-xs bg-slate-50 p-2.5 rounded-xl border border-slate-200/60">
                            <div><span class="text-slate-400 block">Hadir</span><strong class="text-emerald-600">{{ $item['hadir'] }}</strong></div>
                            <div><span class="text-slate-400 block">Izin</span><strong class="text-blue-600">{{ $item['izin'] }}</strong></div>
                            <div><span class="text-slate-400 block">Sakit</span><strong class="text-amber-600">{{ $item['sakit'] }}</strong></div>
                            <div><span class="text-slate-400 block">Alpa</span><strong class="text-rose-600">{{ $item['alpa'] }}</strong></div>
                        </div>
                    </div>
                @empty
                    <div class="md:col-span-2 card"><x-empty-state text="Belum ada catatan presensi kuliah." /></div>
                @endforelse
            </div>
        @endif
    </div>
</div>
@endsection
