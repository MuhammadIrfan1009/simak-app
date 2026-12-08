@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Tahun Akademik"
            subtitle="Atur semester aktif dan jadwal pembukaan KRS."
            color="indigo"
            :paths="['M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z']"
        >
            <a href="{{ route('tahun-akademik.create') }}" class="btn btn-primary">+ Tambah Tahun Akademik</a>
        </x-page-header>

        @if (session('success'))
            <div class="mb-5"><x-alert type="success" :message="session('success')" /></div>
        @endif
        @if (session('error'))
            <div class="mb-5"><x-alert type="error" :message="session('error')" /></div>
        @endif

        <div class="card">
            <div class="hidden md:block table-container">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kode</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tahun Akademik</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase">Status</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase">Portal KRS</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($tahunAkademiks as $ta)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4 text-sm font-mono font-bold text-slate-800">{{ $ta->kode }}</td>
                                <td class="px-5 py-4">
                                    <p class="text-sm font-bold text-slate-900">{{ $ta->nama }}</p>
                                    <p class="text-xs text-slate-500">Semester {{ $ta->semester_tipe }}</p>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if ($ta->is_active)
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                    @else
                                        <form action="{{ route('tahun-akademik.activate', $ta) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 cursor-pointer">Aktifkan</button>
                                        </form>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <form action="{{ route('tahun-akademik.toggle-krs', $ta) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-bold cursor-pointer {{ $ta->krs_dibuka ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $ta->krs_dibuka ? 'KRS Dibuka' : 'KRS Ditutup' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <x-action-buttons
                                        edit-route="tahun-akademik.edit" :edit-param="$ta"
                                        delete-route="tahun-akademik.destroy" :delete-param="$ta"
                                        delete-confirm="Hapus tahun akademik {{ $ta->nama }}?"
                                    />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-6"><x-empty-state text="Belum ada data tahun akademik." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="md:hidden space-y-3">
                @forelse ($tahunAkademiks as $ta)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="text-xs font-mono font-bold text-indigo-600">{{ $ta->kode }}</span>
                                <h3 class="text-base font-bold text-slate-900">{{ $ta->nama }}</h3>
                            </div>
                            @if ($ta->is_active)
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @if (!$ta->is_active)
                                <form action="{{ route('tahun-akademik.activate', $ta) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700">Jadikan Aktif</button>
                                </form>
                            @endif
                            <form action="{{ route('tahun-akademik.toggle-krs', $ta) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-2 rounded-xl text-xs font-semibold {{ $ta->krs_dibuka ? 'bg-indigo-50 text-indigo-700' : 'bg-white border border-slate-200 text-slate-600' }}">
                                    {{ $ta->krs_dibuka ? 'KRS Dibuka' : 'KRS Ditutup' }}
                                </button>
                            </form>
                        </div>
                        <div class="pt-2 border-t border-slate-200/70">
                            <x-action-buttons
                                edit-route="tahun-akademik.edit" :edit-param="$ta"
                                delete-route="tahun-akademik.destroy" :delete-param="$ta"
                                delete-confirm="Hapus tahun akademik {{ $ta->nama }}?"
                            />
                        </div>
                    </div>
                @empty
                    <x-empty-state text="Belum ada data tahun akademik." />
                @endforelse
            </div>

            <div class="mt-5">{{ $tahunAkademiks->links() }}</div>
        </div>
    </div>
</div>
@endsection
