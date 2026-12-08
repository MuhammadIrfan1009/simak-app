@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Data Dosen"
            subtitle="Kelola profil dosen dan akun pengajar SIMAK."
            color="indigo"
            :paths="['M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z']"
        >
            <a href="{{ route('dosen.create') }}" class="btn btn-primary">+ Tambah Dosen</a>
        </x-page-header>

        @if (session('success'))
            <div class="mb-5"><x-alert type="success" :message="session('success')" /></div>
        @endif

        <div class="card">
            <div class="table-toolbar">
                <form action="{{ route('dosen.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full" id="dosenSearchForm">
                    <label class="table-control flex-1">
                        <input type="search" name="q" value="{{ request('q') }}"
                               data-live-search-form="dosenSearchForm"
                               placeholder="Cari NIDN, nama, email, prodi..." class="w-full" />
                    </label>
                    <button type="submit" class="btn btn-secondary sm:w-auto">Cari</button>
                </form>
            </div>

            <div class="hidden md:block table-container">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">NIDN</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Nama & Email</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Prodi / Jabatan</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase">MK</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase">Status</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($dosens as $dosen)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4 text-sm font-mono font-bold text-slate-800">{{ $dosen->nidn }}</td>
                                <td class="px-5 py-4">
                                    <p class="text-sm font-bold text-slate-900">{{ $dosen->nama }}</p>
                                    <p class="text-xs text-slate-500">{{ $dosen->email }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $dosen->prodi }}</span>
                                    @if ($dosen->jabatan)
                                        <p class="text-xs text-slate-500 mt-1">{{ $dosen->jabatan }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-center text-sm font-bold text-slate-700">{{ $dosen->mata_kuliahs_count }}</td>
                                <td class="px-5 py-4 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $dosen->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $dosen->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <x-action-buttons
                                        show-route="dosen.show" :show-param="$dosen"
                                        edit-route="dosen.edit" :edit-param="$dosen"
                                        delete-route="dosen.destroy" :delete-param="$dosen"
                                        delete-confirm="Hapus dosen {{ $dosen->nama }} beserta akun loginnya?"
                                    />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6"><x-empty-state text="Belum ada data dosen." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @forelse ($dosens as $dosen)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-mono font-bold text-indigo-600">NIDN {{ $dosen->nidn }}</p>
                                <p class="text-base font-bold text-slate-900 truncate">{{ $dosen->nama }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $dosen->email }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $dosen->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $dosen->status }}</span>
                        </div>
                        <div class="flex flex-wrap gap-2 text-xs text-slate-600">
                            <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 font-semibold">{{ $dosen->prodi }}</span>
                            <span>• {{ $dosen->mata_kuliahs_count }} Mata Kuliah</span>
                        </div>
                        <div class="pt-2 border-t border-slate-200/70">
                            <x-action-buttons
                                show-route="dosen.show" :show-param="$dosen"
                                edit-route="dosen.edit" :edit-param="$dosen"
                                delete-route="dosen.destroy" :delete-param="$dosen"
                                delete-confirm="Hapus dosen {{ $dosen->nama }}?"
                            />
                        </div>
                    </div>
                @empty
                    <x-empty-state text="Belum ada data dosen." />
                @endforelse
            </div>

            <div class="mt-5">{{ $dosens->links() }}</div>
        </div>
    </div>
</div>
@endsection
