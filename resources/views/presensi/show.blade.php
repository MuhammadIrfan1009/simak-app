@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-page-header title="Detail Presensi" :subtitle="($presensi->mataKuliah->kode_mk ?? '-') . ' - ' . ($presensi->mataKuliah->nama_mk ?? '-')" color="emerald">
            <a href="{{ route('presensi.edit', $presensi) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('presensi.index') }}" class="btn btn-secondary">Kembali</a>
        </x-page-header>

        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        <div class="card">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div><span class="text-xs text-slate-400 font-bold uppercase block">Pertemuan</span><span class="font-bold text-slate-900">Ke-{{ $presensi->pertemuan_ke }}</span></div>
                <div><span class="text-xs text-slate-400 font-bold uppercase block">Tanggal</span><span class="font-bold text-slate-900">{{ $presensi->tanggal->translatedFormat('d F Y') }}</span></div>
                <div><span class="text-xs text-slate-400 font-bold uppercase block">Materi</span><span class="font-bold text-slate-900">{{ $presensi->materi }}</span></div>
            </div>
        </div>

        <div class="card">
            <x-card-header color="emerald" title="Rekap Kehadiran Mahasiswa" :paths="['M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z']" />
            <div class="space-y-2.5">
                @foreach ($presensi->details as $detail)
                    @php
                        $badge = match($detail->status) {
                            'hadir' => 'bg-emerald-50 text-emerald-700',
                            'izin'  => 'bg-blue-50 text-blue-700',
                            'sakit' => 'bg-amber-50 text-amber-700',
                            default => 'bg-rose-50 text-rose-700',
                        };
                    @endphp
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-mono text-slate-500">{{ $detail->mahasiswa->nim ?? '-' }}</p>
                            <p class="text-sm font-bold text-slate-900">{{ $detail->mahasiswa->nama ?? '-' }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $badge }}">{{ $detail->status }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
