@php
    $kpiCards = [
        [
            'label' => 'Total SKS Diampu',
            'value' => "$totalSks SKS",
            'sub'   => 'Beban mengajar aktif',
            'color' => 'indigo',
            'icon'  => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'label' => 'Mata Kuliah Diampu',
            'value' => "$totalMatakuliah MK",
            'sub'   => 'Kelas aktif Anda',
            'color' => 'emerald',
            'icon'  => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ],
        [
            'label' => 'Mahasiswa Diajar',
            'value' => "$totalStudents Mhs",
            'sub'   => 'Mahasiswa unik di kelas',
            'color' => 'violet',
            'icon'  => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'label' => 'KRS Bimbingan',
            'value' => "$pendingKrsPa Ajuan",
            'sub'   => 'Menunggu persetujuan PA',
            'color' => 'amber',
            'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
        ],
    ];

    $gradeLegend = [
        ['label' => 'Grade A / A-', 'key' => 'A', 'dot' => 'bg-emerald-500'],
        ['label' => 'Grade B+ / B / B-', 'key' => 'B', 'dot' => 'bg-blue-500'],
        ['label' => 'Grade C+ / C', 'key' => 'C', 'dot' => 'bg-amber-500'],
        ['label' => 'Grade D', 'key' => 'D', 'dot' => 'bg-orange-500'],
        ['label' => 'Grade E', 'key' => 'E', 'dot' => 'bg-rose-500'],
    ];
@endphp

<div class="py-6 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Portal Dosen"
            :subtitle="'Selamat datang, ' . auth()->user()->name . ($tahunAktif ? ' • TA ' . $tahunAktif->nama : '')"
            color="indigo"
            :paths="['M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM12 14c-4.418 0-8 2.239-8 5v1h16v-1c0-2.761-3.582-5-8-5Z']"
        >
            <a href="{{ route('presensi.create') }}" class="btn btn-secondary">Catat Presensi</a>
            <a href="{{ route('nilai.batch') }}" class="btn btn-primary">Input Nilai Kelas</a>
        </x-page-header>

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6">
            @foreach ($kpiCards as $card)
                <x-kpi-card :card="$card" />
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left 2 cols --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="card">
                    <x-card-header
                        color="indigo"
                        title="Jadwal Mengajar"
                        :paths="['M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z']"
                    >
                        <a href="{{ route('jadwal.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Semua Jadwal</a>
                    </x-card-header>
                    <div class="space-y-3">
                        @forelse ($schedules as $item)
                            <x-schedule-row :item="$item" accent="indigo" />
                        @empty
                            <x-empty-state text="Belum ada jadwal mengajar terdaftar." />
                        @endforelse
                    </div>
                </div>

                <div class="card">
                    <x-card-header
                        color="emerald"
                        title="Mata Kuliah Diampu"
                        :paths="['M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10']"
                    />
                    <div class="hidden sm:block table-container">
                        <table class="w-full">
                            <thead class="bg-slate-50 border-b border-slate-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kode</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Mata Kuliah</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">SKS</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Sem</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($coursesList as $course)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-4 py-3 text-sm font-mono font-bold text-slate-800">{{ $course->kode_mk }}</td>
                                        <td class="px-4 py-3 text-sm font-semibold text-slate-800">{{ $course->nama_mk }}</td>
                                        <td class="px-4 py-3 text-sm text-center font-bold text-indigo-600">{{ $course->sks }}</td>
                                        <td class="px-4 py-3 text-sm text-center text-slate-600">{{ $course->semester }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <a href="{{ route('nilai.batch', ['mata_kuliah_id' => $course->id]) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Nilai</a>
                                            <span class="text-slate-300 mx-1">|</span>
                                            <a href="{{ route('presensi.create', ['mata_kuliah_id' => $course->id]) }}" class="text-xs font-semibold text-emerald-600 hover:underline">Presensi</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-slate-400">Belum ada kelas diampu.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile List --}}
                    <div class="sm:hidden space-y-3">
                        @forelse ($coursesList as $course)
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-mono font-bold text-indigo-600">{{ $course->kode_mk }}</span>
                                    <span class="text-xs font-semibold text-slate-500">{{ $course->sks }} SKS • Sem {{ $course->semester }}</span>
                                </div>
                                <p class="font-bold text-slate-800 text-sm mt-1">{{ $course->nama_mk }}</p>
                                <div class="flex gap-2 mt-3">
                                    <a href="{{ route('nilai.batch', ['mata_kuliah_id' => $course->id]) }}" class="flex-1 text-center py-2 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold">Input Nilai</a>
                                    <a href="{{ route('presensi.create', ['mata_kuliah_id' => $course->id]) }}" class="flex-1 text-center py-2 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold">Presensi</a>
                                </div>
                            </div>
                        @empty
                            <x-empty-state text="Belum ada kelas diampu." />
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Right 1 col --}}
            <div class="space-y-6">
                <div class="card">
                    <x-card-header
                        color="violet"
                        title="Distribusi Nilai"
                        :paths="['M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z', 'M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z']"
                    />
                    <div class="relative min-h-[220px] flex items-center justify-center">
                        <canvas id="chartDosenGrade" class="max-h-[210px]"></canvas>
                    </div>
                    <div class="mt-5 pt-4 border-t border-slate-100 space-y-2">
                        @foreach ($gradeLegend as $item)
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-600">
                                <span class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full {{ $item['dot'] }}"></span>
                                    {{ $item['label'] }}
                                </span>
                                <span class="text-slate-900 font-bold">{{ $gradeDistribution[$item['key']] }} Mhs</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card">
                    <x-card-header
                        color="amber"
                        title="Pengumuman"
                        :paths="['M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z']"
                    />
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
        </div>

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    new Chart(document.getElementById('chartDosenGrade'), {
        type: 'doughnut',
        data: {
            labels: ['Grade A/A-', 'Grade B+/B/B-', 'Grade C+/C', 'Grade D', 'Grade E'],
            datasets: [{
                data: @json(array_values($gradeDistribution)),
                backgroundColor: ['#10B981', '#3B82F6', '#F59E0B', '#F97316', '#EF4444'],
                borderWidth: 2,
                borderColor: '#fff',
                hoverOffset: 4,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: { legend: { display: false } },
        },
    });
});
</script>
@endpush
