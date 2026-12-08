@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <x-page-header
            title="Detail Mahasiswa"
            subtitle="Data lengkap dan riwayat nilai akademik mahasiswa."
            :paths="['M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z']"
        >
            <a href="{{ route('nilai.transkrip-pdf', ['mahasiswa_id' => $mahasiswa->id]) }}" class="btn btn-secondary">Transkrip PDF</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn btn-primary">Edit</a>
            @endif
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
        </x-page-header>

        <div class="card">
            <x-card-header
                color="indigo"
                title="Informasi Akademik"
                :paths="['M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z']"
            />
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4">
                @foreach ([
                    'NIM'               => $mahasiswa->nim,
                    'Nama'              => $mahasiswa->nama,
                    'Email'             => $mahasiswa->email,
                    'Program Studi'     => $mahasiswa->jurusan,
                    'Angkatan / Sem'    => $mahasiswa->angkatan . ' • Semester ' . ($mahasiswa->semester_berjalan ?? 1),
                    'Status'            => strtoupper($mahasiswa->status ?? 'aktif'),
                    'Dosen PA'          => $mahasiswa->dosenPa->name ?? 'Belum ditentukan',
                    'Telepon'           => $mahasiswa->no_telepon ?? '—',
                ] as $fieldLabel => $fieldValue)
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $fieldLabel }}</dt>
                        <dd class="mt-1 text-sm sm:text-base font-semibold text-slate-800">{{ $fieldValue }}</dd>
                    </div>
                @endforeach
                <div class="sm:col-span-2">
                    <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Alamat</dt>
                    <dd class="mt-1 text-sm sm:text-base font-semibold text-slate-800">{{ $mahasiswa->alamat ?? '—' }}</dd>
                </div>
            </dl>
        </div>

        <div class="card">
            <x-card-header
                color="emerald"
                title="Nilai Per Semester"
                :paths="['M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z']"
            />

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
                <p class="text-xs sm:text-sm text-slate-500">Pilih semester untuk menyaring transkrip.</p>
                <form method="GET" action="{{ route('mahasiswa.show', $mahasiswa) }}" class="flex items-center gap-2">
                    <select id="semester" name="semester" onchange="this.form.submit()" class="form-input sm:w-48">
                        <option value="" {{ ($selectedSemester === null || $selectedSemester === '') ? 'selected' : '' }}>Lihat Semua</option>
                        @foreach ($availableSemesters as $semester)
                            <option value="{{ $semester }}" {{ (string) $selectedSemester === (string) $semester ? 'selected' : '' }}>
                                Semester {{ $semester }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            @if ($mahasiswa->nilais->isEmpty())
                <x-alert type="warning" message="Belum ada data nilai untuk mahasiswa ini." />
            @else
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <x-stat-mini label="Total Semester" :value="$semesterSummaries->count()" color="indigo" />
                    <x-stat-mini label="Total SKS" :value="$totalSksAll . ' SKS'" color="emerald" />
                    <x-stat-mini label="IPK Kumulatif" :value="number_format($ipk, 2)" color="rose" />
                </div>

                <div class="space-y-5">
                    @foreach ($semesterSummaries as $summary)
                        <article class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
                            <div class="border-b border-slate-100 px-4 sm:px-5 py-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between bg-slate-50/50">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Semester {{ $summary['semester'] }}</p>
                                    <h3 class="text-lg font-extrabold text-slate-900">IP Semester: {{ number_format($summary['ip'], 2) }}</h3>
                                    <p class="text-xs text-slate-500">{{ $summary['totalSks'] }} SKS • {{ $summary['items']->count() }} mata kuliah</p>
                                </div>
                                <div class="w-full sm:w-56">
                                    <div class="flex justify-between text-xs text-slate-500 mb-1">
                                        <span>Progress IP</span>
                                        <span class="font-bold">{{ number_format($summary['ip'], 2) }}/4.00</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-slate-200 overflow-hidden">
                                        <div class="h-full rounded-full bg-indigo-600" style="width: {{ number_format($summary['progress'], 2) }}%"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 sm:p-5 space-y-2.5">
                                @foreach ($summary['items'] as $nilai)
                                    @php
                                        $g = strtoupper($nilai->grade);
                                        $badgeClass = match (true) {
                                            in_array($g, ['A', 'A-']) => 'badge-grade-a',
                                            in_array($g, ['B+', 'B', 'B-']) => 'badge-grade-b',
                                            in_array($g, ['C+', 'C']) => 'badge-grade-c',
                                            $g === 'D' => 'badge-grade-d',
                                            default => 'badge-grade-e',
                                        };
                                    @endphp
                                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-800 truncate">{{ $nilai->mataKuliah->nama_mk ?? '—' }}</p>
                                            <p class="text-xs text-slate-500">{{ $nilai->mataKuliah->sks ?? 0 }} SKS • Nilai {{ number_format($nilai->nilai_akhir, 2) }} • Indeks {{ number_format($nilai->indeks ?? 0, 2) }}</p>
                                        </div>
                                        <span class="{{ $badgeClass }} shrink-0">{{ $nilai->grade }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
