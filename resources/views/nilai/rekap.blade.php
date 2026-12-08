@extends('layouts.app')

@section('title', 'KHS & Transkrip Akademik - SIMAK')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <x-page-header
            title="Kartu Hasil Studi (KHS)"
            subtitle="Semester {{ $request->semester }} · {{ $mahasiswa->nama }}"
            color="indigo"
            :paths="['M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6Zm3 3h10M7 12h6M7 15h4']"
        >
            @if (!auth()->user()->isMahasiswa())
                <a href="{{ route('nilai.rekap') }}" class="btn btn-secondary">Ganti Mahasiswa</a>
            @endif
            <a href="{{ route('nilai.export-pdf', ['mahasiswa_id' => $mahasiswa->id, 'semester' => $request->semester]) }}"
               class="btn btn-primary">Unduh KHS PDF</a>
            <a href="{{ route('nilai.transkrip-pdf', ['mahasiswa_id' => $mahasiswa->id]) }}"
               class="btn btn-secondary">Transkrip Lengkap PDF</a>
        </x-page-header>

        {{-- Profil Mahasiswa & Switcher Semester --}}
        <div class="card space-y-5">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase block">Nama Lengkap</span>
                    <span class="text-sm sm:text-base font-bold text-slate-900 block mt-0.5">{{ $mahasiswa->nama }}</span>
                </div>
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase block">NIM</span>
                    <span class="text-sm sm:text-base font-bold font-mono text-slate-900 block mt-0.5">{{ $mahasiswa->nim }}</span>
                </div>
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase block">Program Studi</span>
                    <span class="text-sm sm:text-base font-bold text-slate-900 block mt-0.5">{{ $mahasiswa->jurusan }}</span>
                </div>
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase block">Angkatan</span>
                    <span class="text-sm sm:text-base font-bold text-slate-900 block mt-0.5">{{ $mahasiswa->angkatan }}</span>
                </div>
            </div>

            @if (isset($availableSemesters) && $availableSemesters->isNotEmpty())
                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-slate-500 uppercase mr-1">Semester:</span>
                    @foreach ($availableSemesters as $sem)
                        <a href="{{ route('nilai.rekap', ['mahasiswa_id' => $mahasiswa->id, 'semester' => $sem]) }}"
                           class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ (int) $request->semester === (int) $sem ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Sem {{ $sem }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- KPI Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-mini label="SKS Sem {{ $request->semester }}" :value="$totalSks . ' SKS'" color="indigo" />
            <x-stat-mini label="IP Semester (IPS)" :value="number_format($ip, 2)" color="blue" />
            <x-stat-mini label="SKS Kumulatif" :value="$totalSksAll . ' SKS'" color="emerald" />
            <x-stat-mini label="IP Kumulatif (IPK)" :value="number_format($ipk, 2)" color="rose" />
        </div>

        {{-- Tabel Nilai --}}
        <div class="card">
            <x-card-header color="indigo" title="Rincian Mata Kuliah & Nilai" :paths="['M3 5h18M7 9h10M7 13h6']" />

            <div class="hidden md:block table-container">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            @foreach (['Mata Kuliah', 'SKS', 'Tugas (20%)', 'UTS (30%)', 'UAS (50%)', 'Akhir', 'Grade', 'Indeks'] as $col)
                                <th class="px-4 py-3 text-xs font-bold text-slate-500 uppercase {{ $col === 'Mata Kuliah' ? 'text-left' : 'text-center' }}">
                                    {{ $col }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse ($nilais as $nilai)
                            @php
                                $grade = strtoupper($nilai->grade);
                                $badgeClass = match(true) {
                                    in_array($grade, ['A', 'A-']) => 'badge-grade-a',
                                    in_array($grade, ['B+', 'B', 'B-']) => 'badge-grade-b',
                                    in_array($grade, ['C+', 'C']) => 'badge-grade-c',
                                    $grade === 'D' => 'badge-grade-d',
                                    default => 'badge-grade-e',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3.5">
                                    <p class="font-bold text-slate-900 text-sm">{{ $nilai->mataKuliah->nama_mk }}</p>
                                    <p class="text-xs font-mono text-slate-500">{{ $nilai->mataKuliah->kode_mk }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-center text-sm font-bold text-slate-800">{{ $nilai->mataKuliah->sks }}</td>
                                <td class="px-4 py-3.5 text-center text-sm text-slate-600">{{ number_format($nilai->nilai_tugas, 1) }}</td>
                                <td class="px-4 py-3.5 text-center text-sm text-slate-600">{{ number_format($nilai->nilai_uts, 1) }}</td>
                                <td class="px-4 py-3.5 text-center text-sm text-slate-600">{{ number_format($nilai->nilai_uas, 1) }}</td>
                                <td class="px-4 py-3.5 text-center text-sm font-bold text-indigo-700">{{ number_format($nilai->nilai_akhir, 2) }}</td>
                                <td class="px-4 py-3.5 text-center"><span class="{{ $badgeClass }}">{{ $nilai->grade }}</span></td>
                                <td class="px-4 py-3.5 text-center text-sm font-extrabold text-slate-700">{{ number_format($nilai->indeks ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="p-6"><x-empty-state text="Belum ada data nilai untuk semester ini." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @forelse ($nilais as $nilai)
                    @php
                        $grade = strtoupper($nilai->grade);
                        $badgeClass = match(true) {
                            in_array($grade, ['A', 'A-']) => 'badge-grade-a',
                            in_array($grade, ['B+', 'B', 'B-']) => 'badge-grade-b',
                            in_array($grade, ['C+', 'C']) => 'badge-grade-c',
                            $grade === 'D' => 'badge-grade-d',
                            default => 'badge-grade-e',
                        };
                    @endphp
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2.5">
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <p class="text-xs font-mono font-bold text-indigo-600">{{ $nilai->mataKuliah->kode_mk }} • {{ $nilai->mataKuliah->sks }} SKS</p>
                                <p class="text-sm font-bold text-slate-900">{{ $nilai->mataKuliah->nama_mk }}</p>
                            </div>
                            <span class="{{ $badgeClass }}">{{ $nilai->grade }}</span>
                        </div>
                        <div class="grid grid-cols-4 gap-2 text-center text-xs bg-white p-2.5 rounded-xl border border-slate-200/60">
                            <div><span class="text-slate-400 block">Tugas</span><strong>{{ number_format($nilai->nilai_tugas, 0) }}</strong></div>
                            <div><span class="text-slate-400 block">UTS</span><strong>{{ number_format($nilai->nilai_uts, 0) }}</strong></div>
                            <div><span class="text-slate-400 block">UAS</span><strong>{{ number_format($nilai->nilai_uas, 0) }}</strong></div>
                            <div><span class="text-slate-400 block">Akhir</span><strong class="text-indigo-600">{{ number_format($nilai->nilai_akhir, 1) }}</strong></div>
                        </div>
                    </div>
                @empty
                    <x-empty-state text="Belum ada data nilai untuk semester ini." />
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
