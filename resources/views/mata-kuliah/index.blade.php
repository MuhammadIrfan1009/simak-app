@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Data Mata Kuliah"
            subtitle="Daftar mata kuliah kurikulum, SKS, prodi, dan dosen pengampu."
            :paths="['M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253']"
        >
            @if (auth()->user()->isAdmin())
                <a href="{{ route('mata-kuliah.create') }}" class="btn btn-primary">+ Tambah Mata Kuliah</a>
            @endif
        </x-page-header>

        @if (session('success'))
            <div class="mb-5"><x-alert type="success" :message="session('success')" /></div>
        @endif

        <div class="card">
            <div class="table-toolbar">
                <form action="{{ route('mata-kuliah.index') }}" method="GET"
                      class="grid grid-cols-1 sm:grid-cols-12 gap-3 w-full" id="mataKuliahSearchForm">
                    <input type="hidden" name="sort" value="{{ request('sort', 'nama_mk') }}">
                    <input type="hidden" name="direction" value="{{ request('direction', 'asc') }}">

                    <label class="table-control sm:col-span-5">
                        <input type="search" name="q" value="{{ request('q') }}"
                               data-live-search-form="mataKuliahSearchForm"
                               placeholder="Cari kode, nama MK, atau dosen..." class="w-full" />
                    </label>

                    <select name="prodi" onchange="this.form.submit()" class="form-input sm:col-span-3">
                        <option value="">Semua Prodi</option>
                        @foreach (['Informatika', 'Sistem Informasi', 'Teknik Komputer', 'Semua Prodi'] as $p)
                            <option value="{{ $p }}" {{ request('prodi') === $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>

                    <select name="semester" onchange="this.form.submit()" class="form-input sm:col-span-2">
                        <option value="">Semua Sem</option>
                        @for ($s = 1; $s <= 8; $s++)
                            <option value="{{ $s }}" {{ (string) request('semester') === (string) $s ? 'selected' : '' }}>Sem {{ $s }}</option>
                        @endfor
                    </select>

                    <select name="per_page" onchange="this.form.submit()" class="form-input sm:col-span-2">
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
                            @foreach ([
                                'kode_mk'  => 'Kode MK',
                                'nama_mk'  => 'Mata Kuliah',
                                'sks'      => 'SKS',
                                'semester' => 'Sem',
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
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Prodi & Jenis</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Dosen</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($mataKuliahs as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 text-sm font-mono font-bold text-indigo-600">{{ $item->kode_mk }}</td>
                                <td class="px-5 py-3.5 text-sm font-bold text-slate-900">{{ $item->nama_mk }}</td>
                                <td class="px-5 py-3.5 text-sm font-bold text-slate-700">{{ $item->sks }}</td>
                                <td class="px-5 py-3.5 text-sm text-slate-600">{{ $item->semester }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $item->prodi ?? 'Semua Prodi' }}</span>
                                    <span class="text-[11px] text-slate-500 ml-1">{{ $item->jenis ?? 'Wajib' }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-sm text-slate-600">{{ $item->dosen->name ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    <x-action-buttons
                                        show-route="mata-kuliah.show" :show-param="$item"
                                        :edit-route="auth()->user()->isAdmin() ? 'mata-kuliah.edit' : null" :edit-param="$item"
                                        :delete-route="auth()->user()->isAdmin() ? 'mata-kuliah.destroy' : null" :delete-param="$item"
                                        delete-confirm="Hapus mata kuliah {{ $item->nama_mk }}?"
                                    />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-6"><x-empty-state text="Belum ada data mata kuliah." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @forelse ($mataKuliahs as $item)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="text-xs font-mono font-bold text-indigo-600">{{ $item->kode_mk }} • Sem {{ $item->semester }}</span>
                                <p class="text-base font-bold text-slate-900">{{ $item->nama_mk }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $item->dosen->name ?? '—' }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 shrink-0">{{ $item->sks }} SKS</span>
                        </div>
                        <div class="flex flex-wrap gap-2 text-xs text-slate-600">
                            <span class="px-2 py-0.5 rounded-full bg-white border border-slate-200">{{ $item->prodi ?? 'Semua Prodi' }}</span>
                            <span>{{ $item->jenis ?? 'Wajib' }}</span>
                        </div>
                        <div class="pt-2 border-t border-slate-200/70">
                            <x-action-buttons
                                show-route="mata-kuliah.show" :show-param="$item"
                                :edit-route="auth()->user()->isAdmin() ? 'mata-kuliah.edit' : null" :edit-param="$item"
                                :delete-route="auth()->user()->isAdmin() ? 'mata-kuliah.destroy' : null" :delete-param="$item"
                                delete-confirm="Hapus mata kuliah {{ $item->nama_mk }}?"
                            />
                        </div>
                    </div>
                @empty
                    <x-empty-state text="Belum ada data mata kuliah." />
                @endforelse
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs sm:text-sm text-slate-500">
                    Menampilkan {{ $mataKuliahs->firstItem() ?? 0 }}–{{ $mataKuliahs->lastItem() ?? 0 }} dari {{ $mataKuliahs->total() }} mata kuliah
                </p>
                <div class="text-sm">{{ $mataKuliahs->appends(request()->query())->links() }}</div>
            </div>
        </div>

    </div>
</div>
@endsection
