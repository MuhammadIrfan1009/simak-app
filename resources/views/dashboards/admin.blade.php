@php
    $medalColors = ['text-amber-500', 'text-slate-400', 'text-amber-700'];

    $gradeBadge = [
        'A' => 'badge-grade-a', 'A-' => 'badge-grade-a',
        'B+' => 'badge-grade-b', 'B' => 'badge-grade-b', 'B-' => 'badge-grade-b',
        'C+' => 'badge-grade-c', 'C' => 'badge-grade-c',
        'D'  => 'badge-grade-d',
    ];

    $kpiCards = [
        [
            'label' => 'Mahasiswa Aktif',
            'value' => $totalMahasiswa,
            'sub'   => 'Terdaftar di sistem',
            'color' => 'indigo',
            'icon'  => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
        ],
        [
            'label' => 'Dosen Pengajar',
            'value' => $totalDosen,
            'sub'   => 'Tenaga pengajar aktif',
            'color' => 'blue',
            'icon'  => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
        ],
        [
            'label' => 'Mata Kuliah',
            'value' => $totalMataKuliah,
            'sub'   => 'Kurikulum tersedia',
            'color' => 'emerald',
            'icon'  => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ],
        [
            'label' => 'KRS Menunggu',
            'value' => $pendingKrsCount,
            'sub'   => 'Perlu verifikasi KRS',
            'color' => 'amber',
            'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
        ],
    ];

    $chartCards = [
        [
            'id'    => 'chartDistribusi',
            'color' => 'indigo',
            'title' => 'Distribusi Grade Nilai',
            'paths' => [
                'M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z',
                'M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z',
            ],
        ],
        [
            'id'    => 'chartJurusan',
            'color' => 'emerald',
            'title' => 'Rata-rata Nilai per Prodi',
            'paths' => [
                'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
            ],
        ],
    ];
@endphp

<div class="py-6 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Dashboard Administrator"
            subtitle="Ringkasan operasional akademik SIMAK"
            color="indigo"
            :paths="['M9 17v-2m3 2v-4m3 2v-6m-9 9h12']"
        >
            @if ($tahunAktif)
                <a href="{{ route('tahun-akademik.index') }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
                    <span>TA {{ $tahunAktif->nama }}</span>
                    <span class="px-1.5 py-0.5 rounded-md {{ $tahunAktif->krs_dibuka ? 'bg-emerald-500 text-white' : 'bg-slate-300 text-slate-700' }}">
                        KRS {{ $tahunAktif->krs_dibuka ? 'ON' : 'OFF' }}
                    </span>
                </a>
            @endif
            <a href="{{ route('krs.index') }}" class="btn btn-primary text-xs">
                Verifikasi KRS ({{ $pendingKrsCount }})
            </a>
        </x-page-header>

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6">
            @foreach ($kpiCards as $card)
                <x-kpi-card :card="$card" />
            @endforeach
        </div>

        {{-- Quick Shortcuts (Mobile & Desktop) --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
            <a href="{{ route('mahasiswa.create') }}" class="card p-3.5 flex items-center gap-3 hover:border-indigo-300 transition">
                <span class="p-2 rounded-xl bg-indigo-50 text-indigo-600">+</span>
                <span class="text-xs sm:text-sm font-bold text-slate-700">Tambah Mahasiswa</span>
            </a>
            <a href="{{ route('dosen.create') }}" class="card p-3.5 flex items-center gap-3 hover:border-blue-300 transition">
                <span class="p-2 rounded-xl bg-blue-50 text-blue-600">+</span>
                <span class="text-xs sm:text-sm font-bold text-slate-700">Tambah Dosen</span>
            </a>
            <a href="{{ route('jadwal.create') }}" class="card p-3.5 flex items-center gap-3 hover:border-emerald-300 transition">
                <span class="p-2 rounded-xl bg-emerald-50 text-emerald-600">+</span>
                <span class="text-xs sm:text-sm font-bold text-slate-700">Atur Jadwal</span>
            </a>
            <a href="{{ route('pengumuman.create') }}" class="card p-3.5 flex items-center gap-3 hover:border-amber-300 transition">
                <span class="p-2 rounded-xl bg-amber-50 text-amber-600">+</span>
                <span class="text-xs sm:text-sm font-bold text-slate-700">Buat Pengumuman</span>
            </a>
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            @foreach ($chartCards as $chart)
                <div class="card">
                    <x-card-header :color="$chart['color']" :title="$chart['title']" :paths="$chart['paths']" />
                    <div class="relative min-h-[250px] flex items-center justify-center">
                        <canvas id="{{ $chart['id'] }}" class="max-h-[240px]"></canvas>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Top 5 Mahasiswa --}}
            <div class="card">
                <x-card-header
                    color="amber"
                    title="Top 5 Nilai Tertinggi"
                    :paths="['M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z']"
                />

                <div class="space-y-3">
                    @forelse ($topMahasiswa as $index => $item)
                        @php $grade = strtoupper($item->grade) @endphp
                        <div class="flex items-center justify-between gap-3 p-3.5 bg-slate-50 border border-slate-200/60 rounded-2xl">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="h-9 w-9 shrink-0 rounded-xl bg-white border border-slate-200 flex items-center justify-center shadow-xs">
                                    <span class="text-sm font-extrabold {{ $medalColors[$index] ?? 'text-indigo-500' }}">
                                        #{{ $index + 1 }}
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800 text-sm truncate">{{ $item->mahasiswa->nama ?? '-' }}</p>
                                    <p class="text-xs text-slate-500 truncate">
                                        {{ $item->mahasiswa->nim ?? '-' }} • {{ $item->mataKuliah->nama_mk ?? '-' }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-base font-extrabold text-indigo-600">{{ number_format($item->nilai_akhir, 2) }}</p>
                                <span class="inline-flex items-center {{ $gradeBadge[$grade] ?? 'badge-grade-e' }}">{{ $item->grade }}</span>
                            </div>
                        </div>
                    @empty
                        <x-empty-state text="Belum ada data prestasi mahasiswa terisi." />
                    @endforelse
                </div>
            </div>

            {{-- Pengumuman Terbaru --}}
            <div class="card">
                <x-card-header
                    color="indigo"
                    title="Pengumuman Akademik"
                    :paths="['M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z']"
                >
                    <a href="{{ route('pengumuman.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Kelola</a>
                </x-card-header>

                <div class="space-y-3">
                    @forelse ($pengumumans as $info)
                        <div class="p-3.5 rounded-2xl border {{ $info->is_pinned ? 'bg-indigo-50/50 border-indigo-200/70' : 'bg-slate-50 border-slate-200/60' }}">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600">
                                    {{ $info->kategori }}
                                </span>
                                <span class="text-[11px] text-slate-400">{{ $info->published_at?->diffForHumans() }}</span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-800">{{ $info->judul }}</h3>
                            <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $info->isi }}</p>
                        </div>
                    @empty
                        <x-empty-state text="Belum ada pengumuman." />
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tickFont = (size, weight, color = '#64748B') => ({
        font: { family: 'Inter', size, weight },
        color,
    });

    new Chart(document.getElementById('chartDistribusi'), {
        type: 'doughnut',
        data: {
            labels: ['Grade A/A-', 'Grade B+/B/B-', 'Grade C+/C', 'Grade D', 'Grade E'],
            datasets: [{
                data: @json(array_values($nilaiDistribusi)),
                backgroundColor: ['#10B981', '#3B82F6', '#F59E0B', '#F97316', '#EF4444'],
                borderWidth: 2,
                borderColor: '#fff',
                hoverOffset: 4,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { ...tickFont(11, '500'), color: '#475569', usePointStyle: true, padding: 14 },
                },
            },
        },
    });

    const ctx = document.getElementById('chartJurusan').getContext('2d');
    const grad = ctx.createLinearGradient(0, 0, 400, 0);
    grad.addColorStop(0, '#4F46E5');
    grad.addColorStop(1, '#3B82F6');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($nilaiPerJurusan->pluck('jurusan')),
            datasets: [{
                label: 'Rata-rata Nilai',
                data: @json($nilaiPerJurusan->pluck('rata_rata')),
                backgroundColor: grad,
                borderRadius: 10,
                borderSkipped: false,
                barThickness: 24,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: {
                x: { max: 100, grid: { color: '#F1F5F9' }, ticks: tickFont(10, '500') },
                y: { grid: { display: false }, ticks: tickFont(11, '600', '#334155') },
            },
        },
    });
});
</script>
@endpush
