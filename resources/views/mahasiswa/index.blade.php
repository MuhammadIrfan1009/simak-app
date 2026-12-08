@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Data Mahasiswa"
            subtitle="Cari dan kelola data mahasiswa terdaftar."
            :paths="['M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z']"
        >
            @if (auth()->user()->isAdmin())
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">+ Tambah Mahasiswa</a>
            @endif
        </x-page-header>

        @if (session('success'))
            <div class="mb-5"><x-alert type="success" :message="session('success')" /></div>
        @endif

        <div class="card">
            <div class="table-toolbar">
                <form action="{{ route('mahasiswa.index') }}" method="GET"
                      class="grid grid-cols-1 sm:grid-cols-12 gap-3 w-full" id="mahasiswaSearchForm">
                    <input type="hidden" name="sort" value="{{ request('sort', 'nama') }}">
                    <input type="hidden" name="direction" value="{{ request('direction', 'asc') }}">

                    <label class="table-control sm:col-span-5">
                        <input type="search" name="q" value="{{ request('q') }}"
                               data-live-search-form="mahasiswaSearchForm"
                               placeholder="Cari NIM, nama, email..." class="w-full" />
                    </label>

                    <select name="jurusan" onchange="this.form.submit()" class="form-input sm:col-span-3">
                        <option value="">Semua Prodi</option>
                        @foreach (['Informatika', 'Sistem Informasi', 'Teknik Komputer'] as $prodi)
                            <option value="{{ $prodi }}" {{ request('jurusan') === $prodi ? 'selected' : '' }}>{{ $prodi }}</option>
                        @endforeach
                    </select>

                    <select name="status" onchange="this.form.submit()" class="form-input sm:col-span-2">
                        <option value="">Semua Status</option>
                        @foreach (['aktif', 'cuti', 'lulus', 'nonaktif'] as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>

                    <select name="per_page" onchange="this.form.submit()" class="form-input sm:col-span-2">
                        @foreach ([10, 50, 100] as $n)
                            <option value="{{ $n }}" {{ $perPage == $n ? 'selected' : '' }}>{{ $n }} baris</option>
                        @endforeach
                    </select>
                </form>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block table-container">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            @foreach ([
                                'nim'      => 'NIM',
                                'nama'     => 'Nama & Email',
                                'jurusan'  => 'Prodi',
                                'angkatan' => 'Angkatan',
                                'status'   => 'Status',
                            ] as $col => $label)
                                @php
                                    $dir = (request('sort') === $col && request('direction') === 'asc') ? 'desc' : 'asc';
                                    $url = request()->fullUrlWithQuery(['sort' => $col, 'direction' => $dir]);
                                @endphp
                                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">
                                    <a class="inline-flex items-center gap-1 hover:text-indigo-700" href="{{ $url }}">
                                        {{ $label }}
                                        @if (request('sort') === $col)
                                            {{ request('direction') === 'asc' ? '↑' : '↓' }}
                                        @endif
                                    </a>
                                </th>
                            @endforeach
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($mahasiswas as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 text-sm font-mono font-bold text-slate-800">{{ $item->nim }}</td>
                                <td class="px-5 py-3.5">
                                    <p class="text-sm font-bold text-slate-900">{{ $item->nama }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->email }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $item->jurusan }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-sm text-slate-600">{{ $item->angkatan }} (Sem {{ $item->semester_berjalan ?? 1 }})</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ ($item->status ?? 'aktif') === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $item->status ?? 'aktif' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <x-action-buttons
                                        show-route="mahasiswa.show" :show-param="$item"
                                        :edit-route="auth()->user()->isAdmin() ? 'mahasiswa.edit' : null" :edit-param="$item"
                                        :delete-route="auth()->user()->isAdmin() ? 'mahasiswa.destroy' : null" :delete-param="$item"
                                        delete-confirm="Yakin ingin menghapus mahasiswa {{ $item->nama }}?"
                                    />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6"><x-empty-state text="Belum ada data mahasiswa yang ditemukan." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List --}}
            <div class="md:hidden space-y-3">
                @forelse ($mahasiswas as $item)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-mono font-bold text-indigo-600">{{ $item->nim }}</p>
                                <p class="text-base font-bold text-slate-900 truncate">{{ $item->nama }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $item->email }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ ($item->status ?? 'aktif') === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} shrink-0">
                                {{ $item->status ?? 'aktif' }}
                            </span>
                        </div>
                        <div class="flex flex-wrap gap-2 text-xs text-slate-600">
                            <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 font-semibold">{{ $item->jurusan }}</span>
                            <span>Angkatan {{ $item->angkatan }} • Sem {{ $item->semester_berjalan ?? 1 }}</span>
                        </div>
                        <div class="pt-2 border-t border-slate-200/70">
                            <x-action-buttons
                                show-route="mahasiswa.show" :show-param="$item"
                                :edit-route="auth()->user()->isAdmin() ? 'mahasiswa.edit' : null" :edit-param="$item"
                                :delete-route="auth()->user()->isAdmin() ? 'mahasiswa.destroy' : null" :delete-param="$item"
                                delete-confirm="Yakin ingin menghapus mahasiswa {{ $item->nama }}?"
                            />
                        </div>
                    </div>
                @empty
                    <x-empty-state text="Belum ada data mahasiswa yang ditemukan." />
                @endforelse
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs sm:text-sm text-slate-500">
                    Menampilkan {{ $mahasiswas->firstItem() ?? 0 }}–{{ $mahasiswas->lastItem() ?? 0 }} dari {{ $mahasiswas->total() }} mahasiswa
                </p>
                <div class="text-sm">{{ $mahasiswas->appends(request()->query())->links() }}</div>
            </div>
        </div>

    </div>
</div>
@endsection
