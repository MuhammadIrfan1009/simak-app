@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Daftar Nilai Mahasiswa"
            subtitle="Kelola nilai tugas, UTS, UAS, serta grade dan bobot SKS."
            color="indigo"
            :paths="['M11 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-5m-7-7 7 7m-7-7h7']"
        >
            @if (auth()->user()->isDosen())
                <a href="{{ route('nilai.batch') }}" class="btn btn-secondary">Input Per Kelas</a>
                <a href="{{ route('nilai.create') }}" class="btn btn-primary">+ Input Satuan</a>
            @endif
        </x-page-header>

        @if (session('success'))
            <div class="mb-5"><x-alert type="success" :message="session('success')" /></div>
        @endif

        <div class="card">
            <div class="table-toolbar">
                <form action="{{ route('nilai.index') }}" method="GET"
                      class="grid grid-cols-1 sm:grid-cols-12 gap-3 w-full" id="nilaiSearchForm">
                    <label class="table-control sm:col-span-5">
                        <input type="search" name="q" value="{{ request('q') }}"
                               data-live-search-form="nilaiSearchForm"
                               placeholder="Cari NIM, mahasiswa, mata kuliah..." class="w-full" />
                    </label>

                    <select name="mata_kuliah_id" onchange="this.form.submit()" class="form-input sm:col-span-5">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach ($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}" {{ (string) request('mata_kuliah_id') === (string) $mk->id ? 'selected' : '' }}>
                                {{ $mk->kode_mk }} - {{ $mk->nama_mk }}
                            </option>
                        @endforeach
                    </select>

                    <select name="per_page" onchange="this.form.submit()" class="form-input sm:col-span-2">
                        @foreach ([10, 50, 100] as $n)
                            <option value="{{ $n }}" {{ $perPage == $n ? 'selected' : '' }}>{{ $n }} baris</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="hidden md:block table-container">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Mahasiswa</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Mata Kuliah</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Sem</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Akhir</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Grade</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Indeks</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse ($nilais as $nilai)
                            @php
                                $g = strtoupper($nilai->grade);
                                $badgeClass = match(true) {
                                    in_array($g, ['A', 'A-']) => 'badge-grade-a',
                                    in_array($g, ['B+', 'B', 'B-']) => 'badge-grade-b',
                                    in_array($g, ['C+', 'C']) => 'badge-grade-c',
                                    $g === 'D' => 'badge-grade-d',
                                    default => 'badge-grade-e',
                                };
                                $canManage = auth()->user()->isDosen() && $nilai->mataKuliah && $nilai->mataKuliah->user_id === auth()->id();
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3.5">
                                    <p class="text-xs font-mono text-slate-500">{{ $nilai->mahasiswa->nim ?? '-' }}</p>
                                    <p class="text-sm font-bold text-slate-900">{{ $nilai->mahasiswa->nama ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="text-xs font-mono font-bold text-indigo-600">{{ $nilai->mataKuliah->kode_mk ?? '-' }}</p>
                                    <p class="text-sm font-semibold text-slate-800">{{ $nilai->mataKuliah->nama_mk ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-center text-sm text-slate-600">{{ $nilai->semester }}</td>
                                <td class="px-4 py-3.5 text-center text-sm font-bold text-indigo-600">{{ number_format($nilai->nilai_akhir, 2) }}</td>
                                <td class="px-4 py-3.5 text-center"><span class="{{ $badgeClass }}">{{ $nilai->grade }}</span></td>
                                <td class="px-4 py-3.5 text-center text-sm font-bold text-slate-700">{{ number_format($nilai->indeks ?? 0, 2) }}</td>
                                <td class="px-4 py-3.5 text-center">
                                    <x-action-buttons
                                        show-route="nilai.show" :show-param="$nilai"
                                        :edit-route="$canManage ? 'nilai.edit' : null" :edit-param="$nilai"
                                        :delete-route="$canManage ? 'nilai.destroy' : null" :delete-param="$nilai"
                                        delete-confirm="Hapus nilai ini?"
                                    />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-6"><x-empty-state text="Belum ada data nilai." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @forelse ($nilais as $nilai)
                    @php
                        $g = strtoupper($nilai->grade);
                        $badgeClass = match(true) {
                            in_array($g, ['A', 'A-']) => 'badge-grade-a',
                            in_array($g, ['B+', 'B', 'B-']) => 'badge-grade-b',
                            in_array($g, ['C+', 'C']) => 'badge-grade-c',
                            $g === 'D' => 'badge-grade-d',
                            default => 'badge-grade-e',
                        };
                        $canManage = auth()->user()->isDosen() && $nilai->mataKuliah && $nilai->mataKuliah->user_id === auth()->id();
                    @endphp
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2.5">
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <p class="text-xs font-mono text-slate-500">{{ $nilai->mahasiswa->nim ?? '-' }}</p>
                                <p class="text-sm font-bold text-slate-900">{{ $nilai->mahasiswa->nama ?? '-' }}</p>
                                <p class="text-xs text-indigo-600 font-semibold mt-0.5">{{ $nilai->mataKuliah->kode_mk ?? '-' }} - {{ $nilai->mataKuliah->nama_mk ?? '-' }}</p>
                            </div>
                            <span class="{{ $badgeClass }} shrink-0">{{ $nilai->grade }} ({{ number_format($nilai->nilai_akhir, 1) }})</span>
                        </div>
                        <div class="pt-2 border-t border-slate-200/70">
                            <x-action-buttons
                                show-route="nilai.show" :show-param="$nilai"
                                :edit-route="$canManage ? 'nilai.edit' : null" :edit-param="$nilai"
                                :delete-route="$canManage ? 'nilai.destroy' : null" :delete-param="$nilai"
                                delete-confirm="Hapus nilai ini?"
                            />
                        </div>
                    </div>
                @empty
                    <x-empty-state text="Belum ada data nilai." />
                @endforelse
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs sm:text-sm text-slate-500">
                    Menampilkan {{ $nilais->firstItem() ?? 0 }}–{{ $nilais->lastItem() ?? 0 }} dari {{ $nilais->total() }} nilai
                </p>
                <div class="text-sm">{{ $nilais->appends(request()->query())->links() }}</div>
            </div>
        </div>

    </div>
</div>
@endsection
