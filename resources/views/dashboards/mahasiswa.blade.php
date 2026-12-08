@php
    $ipkLabel = match(true) {
        $ipk >= 3.51 => ['text' => 'Dengan Pujian (Cum Laude)', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
        $ipk >= 3.00 => ['text' => 'Sangat Memuaskan',          'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        default      => ['text' => 'Memuaskan',                  'class' => 'bg-slate-100 text-slate-700 border-slate-200'],
    };

    $krsStatusText = match($krsAktif?->status) {
        'disetujui' => 'Disetujui (' . $krsAktif->total_sks . ' SKS)',
        'diajukan'  => 'Menunggu PA (' . $krsAktif->total_sks . ' SKS)',
        'ditolak'   => 'Perlu Revisi',
        'draft'     => 'Draft (' . $krsAktif->total_sks . ' SKS)',
        default     => 'Belum Diisi',
    };

    $kpiCards = [
        [
            'label' => 'IPK Kumulatif',
            'value' => number_format($ipk, 2),
            'sub'   => null,
            'badge' => $ipkLabel,
            'color' => 'indigo',
            'icon'  => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z',
        ],
        [
            'label' => 'Total SKS Lulus',
            'value' => "$totalSks SKS",
            'sub'   => "$activeCoursesCount mata kuliah aktif",
            'badge' => null,
            'color' => 'emerald',
            'icon'  => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ],
        [
            'label' => 'Status KRS Aktif',
            'value' => $krsStatusText,
            'sub'   => $tahunAktif?->nama ?? 'Semester Berjalan',
            'badge' => null,
            'color' => 'violet',
            'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
        ],
        [
            'label' => 'Kehadiran',
            'value' => $attendanceRate !== null ? "{$attendanceRate}%" : '—',
            'sub'   => $attendanceRate !== null && $attendanceRate < 75 ? 'Perlu ditingkatkan (<75%)' : 'Syarat minimal UAS 75%',
            'badge' => null,
            'color' => $attendanceRate !== null && $attendanceRate < 75 ? 'rose' : 'blue',
            'icon'  => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    ];

    $gradeBadge = [
        'A' => 'badge-grade-a', 'A-' => 'badge-grade-a',
        'B+' => 'badge-grade-b', 'B' => 'badge-grade-b', 'B-' => 'badge-grade-b',
        'C+' => 'badge-grade-c', 'C' => 'badge-grade-c',
        'D'  => 'badge-grade-d',
    ];
@endphp

@if (!$mahasiswa)
    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4">
            <div class="card border-dashed border-slate-300 text-center py-12">
                <div class="h-16 w-16 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-4 border border-amber-200">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Profil Mahasiswa Belum Terhubung</h1>
                <p class="text-sm text-slate-500 mt-2 max-w-md mx-auto">
                    Email akun Anda (<span class="font-semibold text-slate-700">{{ auth()->user()->email }}</span>) belum terhubung dengan data mahasiswa aktif di sistem. Hubungi Bagian Akademik untuk sinkronisasi NIM Anda.
                </p>
            </div>
        </div>
    </div>
@else
<div class="py-6 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Portal Mahasiswa"
            :subtitle="'Selamat datang, ' . $mahasiswa->nama . ' (' . $mahasiswa->nim . ')'"
            color="indigo"
            :paths="['M12 14l9-5-9-5-9 5 9 5z', 'M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z']"
        >
            <a href="{{ route('krs.index') }}" class="btn btn-secondary">Isi / Cek KRS</a>
            <a href="{{ route('nilai.rekap') }}" class="btn btn-primary">Lihat KHS & Transkrip</a>
        </x-page-header>

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6">
            @foreach ($kpiCards as $card)
                <x-kpi-card :card="$card" />
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left: Profil Akademik + Pengumuman --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="card">
                    <x-card-header
                        color="indigo"
                        title="Profil Akademik"
                        :paths="['M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z']"
                    />

                    <div class="space-y-3.5 text-sm">
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-400 font-medium">NIM</span>
                            <span class="font-bold font-mono text-slate-800">{{ $mahasiswa->nim }}</span>
                        </div>
                        <div class="flex justify-between gap-2 items-center">
                            <span class="text-slate-400 font-medium">Program Studi</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">{{ $mahasiswa->jurusan }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-400 font-medium">Angkatan / Sem</span>
                            <span class="font-semibold text-slate-700">{{ $mahasiswa->angkatan }} / Sem {{ $mahasiswa->semester_berjalan }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-400 font-medium">Status</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-emerald-50 text-emerald-700">{{ $mahasiswa->status }}</span>
                        </div>
                        <div class="pt-3 border-t border-slate-100">
                            <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Dosen Pembimbing Akademik</p>
                            <p class="font-semibold text-slate-800 mt-0.5">{{ $mahasiswa->dosenPa->name ?? 'Belum ditentukan' }}</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <x-card-header
                        color="amber"
                        title="Pengumuman"
                        :paths="['M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z']"
                    >
                        <a href="{{ route('pengumuman.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Semua</a>
                    </x-card-header>
                    <div class="space-y-3">
                        @forelse ($pengumumans as $info)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60">
                                <p class="text-xs font-bold text-slate-800">{{ $info->judul }}</p>
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $info->isi }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-4">Belum ada pengumuman.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Right: Jadwal & Nilai --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="card">
                    <x-card-header
                        color="emerald"
                        title="Jadwal Kuliah Aktif"
                        :paths="['M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z']"
                    >
                        <a href="{{ route('jadwal.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline">Lihat Jadwal</a>
                    </x-card-header>
                    <div class="space-y-3">
                        @forelse ($schedules as $item)
                            <x-schedule-row :item="$item" accent="emerald" :show-dosen="true" />
                        @empty
                            <x-empty-state text="Belum ada jadwal kuliah aktif. Pastikan KRS Anda sudah disetujui." />
                        @endforelse
                    </div>
                </div>

                <div class="card">
                    <x-card-header
                        color="violet"
                        title="Nilai Terbaru"
                        :paths="['M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z']"
                    >
                        <a href="{{ route('nilai.rekap') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Buka KHS</a>
                    </x-card-header>

                    {{-- Desktop Table --}}
                    <div class="hidden sm:block table-container">
                        <table class="w-full">
                            <thead class="bg-slate-50 border-b border-slate-100">
                                <tr>
                                    @foreach (['Mata Kuliah', 'Tugas', 'UTS', 'UAS', 'Akhir', 'Grade'] as $i => $th)
                                        <th class="px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wider {{ $i === 0 ? 'text-left' : 'text-center' }}">
                                            {{ $th }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($recentGrades as $nilai)
                                    @php $grade = strtoupper($nilai->grade) @endphp
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-4 py-3">
                                            <p class="text-sm font-semibold text-slate-800">{{ $nilai->mataKuliah->nama_mk }}</p>
                                            <p class="text-[11px] text-slate-500">{{ $nilai->mataKuliah->kode_mk }} • Sem {{ $nilai->semester }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-center text-slate-600">{{ number_format($nilai->nilai_tugas, 1) }}</td>
                                        <td class="px-4 py-3 text-sm text-center text-slate-600">{{ number_format($nilai->nilai_uts, 1) }}</td>
                                        <td class="px-4 py-3 text-sm text-center text-slate-600">{{ number_format($nilai->nilai_uas, 1) }}</td>
                                        <td class="px-4 py-3 text-sm text-center font-bold text-indigo-600">{{ number_format($nilai->nilai_akhir, 2) }}</td>
                                        <td class="px-4 py-3 text-sm text-center">
                                            <span class="inline-flex items-center {{ $gradeBadge[$grade] ?? 'badge-grade-e' }}">{{ $nilai->grade }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400">Belum ada nilai yang diinputkan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile Cards --}}
                    <div class="sm:hidden space-y-3">
                        @forelse ($recentGrades as $nilai)
                            @php $grade = strtoupper($nilai->grade) @endphp
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="text-xs font-mono font-bold text-slate-500">{{ $nilai->mataKuliah->kode_mk }} • Sem {{ $nilai->semester }}</p>
                                        <p class="text-sm font-bold text-slate-800">{{ $nilai->mataKuliah->nama_mk }}</p>
                                    </div>
                                    <span class="{{ $gradeBadge[$grade] ?? 'badge-grade-e' }}">{{ $nilai->grade }}</span>
                                </div>
                                <div class="grid grid-cols-4 gap-2 mt-3 pt-2.5 border-t border-slate-200/60 text-center text-xs">
                                    <div><span class="text-slate-400 block">Tugas</span><span class="font-semibold">{{ number_format($nilai->nilai_tugas, 0) }}</span></div>
                                    <div><span class="text-slate-400 block">UTS</span><span class="font-semibold">{{ number_format($nilai->nilai_uts, 0) }}</span></div>
                                    <div><span class="text-slate-400 block">UAS</span><span class="font-semibold">{{ number_format($nilai->nilai_uas, 0) }}</span></div>
                                    <div><span class="text-slate-400 block">Akhir</span><span class="font-bold text-indigo-600">{{ number_format($nilai->nilai_akhir, 1) }}</span></div>
                                </div>
                            </div>
                        @empty
                            <x-empty-state text="Belum ada nilai yang diinputkan." />
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
