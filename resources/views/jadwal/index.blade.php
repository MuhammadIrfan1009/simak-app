@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Jadwal Perkuliahan"
            subtitle="Jadwal kelas aktif lengkap dengan hari, jam, ruangan, dan pengajar."
            color="indigo"
            :paths="['M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0z']"
        >
            @if (auth()->user()->isAdmin())
                <a href="{{ route('jadwal.create') }}" class="btn btn-primary">+ Tambah Jadwal</a>
            @endif
        </x-page-header>

        @if (session('success'))
            <div class="mb-5"><x-alert type="success" :message="session('success')" /></div>
        @endif

        <div class="card">
            <div class="table-toolbar">
                <form action="{{ route('jadwal.index') }}" method="GET"
                      class="grid grid-cols-1 sm:grid-cols-12 gap-3 w-full" id="jadwalSearchForm">
                    <input type="hidden" name="sort" value="{{ request('sort', 'hari') }}">
                    <input type="hidden" name="direction" value="{{ request('direction', 'asc') }}">

                    <label class="table-control sm:col-span-6">
                        <input type="search" name="q" value="{{ request('q') }}"
                               data-live-search-form="jadwalSearchForm"
                               placeholder="Cari ruangan, mata kuliah, dosen..." class="w-full" />
                    </label>

                    <select name="hari" onchange="this.form.submit()" class="form-input sm:col-span-3">
                        <option value="">Semua Hari</option>
                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $hari)
                            <option value="{{ $hari }}" {{ request('hari') === $hari ? 'selected' : '' }}>{{ $hari }}</option>
                        @endforeach
                    </select>

                    <select name="per_page" onchange="this.form.submit()" class="form-input sm:col-span-3">
                        @foreach ([10, 50, 100] as $n)
                            <option value="{{ $n }}" {{ $perPage == $n ? 'selected' : '' }}>{{ $n }} baris</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="hidden md:block table-container">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Mata Kuliah</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Dosen</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Hari</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jam</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Ruangan / Kelas</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($jadwals as $jadwal)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <p class="text-xs font-mono font-bold text-indigo-600">{{ $jadwal->mataKuliah->kode_mk ?? '-' }}</p>
                                    <p class="text-sm font-bold text-slate-900">{{ $jadwal->mataKuliah->nama_mk ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-sm text-slate-600">{{ $jadwal->mataKuliah->dosen->name ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-sm font-semibold text-slate-800">{{ $jadwal->hari }}</td>
                                <td class="px-5 py-3.5 text-sm font-mono text-slate-700">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                                <td class="px-5 py-3.5 text-sm text-slate-700">{{ $jadwal->ruangan }} (Kls {{ $jadwal->kelas ?? 'A' }})</td>
                                <td class="px-5 py-3.5 text-center">
                                    <x-action-buttons
                                        show-route="jadwal.show" :show-param="$jadwal"
                                        :edit-route="auth()->user()->isAdmin() ? 'jadwal.edit' : null" :edit-param="$jadwal"
                                        :delete-route="auth()->user()->isAdmin() ? 'jadwal.destroy' : null" :delete-param="$jadwal"
                                        delete-confirm="Hapus jadwal ini?"
                                    />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6"><x-empty-state text="Belum ada jadwal perkuliahan." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @forelse ($jadwals as $jadwal)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2.5">
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <p class="text-xs font-mono font-bold text-indigo-600">{{ $jadwal->mataKuliah->kode_mk ?? '-' }} • Kelas {{ $jadwal->kelas ?? 'A' }}</p>
                                <p class="text-base font-bold text-slate-900">{{ $jadwal->mataKuliah->nama_mk ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $jadwal->mataKuliah->dosen->name ?? '-' }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 shrink-0">{{ $jadwal->hari }}</span>
                        </div>
                        <div class="text-xs font-semibold text-slate-700 bg-white px-3 py-2 rounded-xl border border-slate-200/70">
                            {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} • {{ $jadwal->ruangan }}
                        </div>
                        <div class="pt-1">
                            <x-action-buttons
                                show-route="jadwal.show" :show-param="$jadwal"
                                :edit-route="auth()->user()->isAdmin() ? 'jadwal.edit' : null" :edit-param="$jadwal"
                                :delete-route="auth()->user()->isAdmin() ? 'jadwal.destroy' : null" :delete-param="$jadwal"
                                delete-confirm="Hapus jadwal ini?"
                            />
                        </div>
                    </div>
                @empty
                    <x-empty-state text="Belum ada jadwal perkuliahan." />
                @endforelse
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs sm:text-sm text-slate-500">
                    Menampilkan {{ $jadwals->firstItem() ?? 0 }}–{{ $jadwals->lastItem() ?? 0 }} dari {{ $jadwals->total() }} jadwal
                </p>
                <div class="text-sm">{{ $jadwals->appends(request()->query())->links() }}</div>
            </div>
        </div>

    </div>
</div>
@endsection
