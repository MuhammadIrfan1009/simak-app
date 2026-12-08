@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <x-page-header
            title="Presensi Perkuliahan"
            subtitle="Kelola kehadiran mahasiswa per pertemuan kelas."
            color="emerald"
            :paths="['M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z']"
        >
            <a href="{{ route('presensi.create') }}" class="btn btn-primary">+ Catat Presensi</a>
        </x-page-header>

        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        <div class="card">
            <form method="GET" action="{{ route('presensi.index') }}" class="flex flex-col sm:flex-row gap-3 mb-5">
                <select name="mata_kuliah_id" onchange="this.form.submit()" class="form-input flex-1">
                    <option value="">Semua Mata Kuliah</option>
                    @foreach ($mataKuliahs as $mk)
                        <option value="{{ $mk->id }}" {{ (string) request('mata_kuliah_id') === (string) $mk->id ? 'selected' : '' }}>
                            {{ $mk->kode_mk }} - {{ $mk->nama_mk }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
            </form>

            <div class="hidden md:block table-container">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Pertemuan</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Mata Kuliah</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Materi</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Hadir</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($presensis as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">Ke-{{ $item->pertemuan_ke }}</span>
                                    <p class="text-xs text-slate-500 mt-1">{{ $item->tanggal->translatedFormat('d M Y') }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="text-xs font-mono font-bold text-slate-500">{{ $item->mataKuliah->kode_mk ?? '-' }}</p>
                                    <p class="text-sm font-bold text-slate-900">{{ $item->mataKuliah->nama_mk ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-sm text-slate-600">{{ $item->materi }}</td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700">
                                        {{ $item->hadir_count }} / {{ $item->total_count }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <x-action-buttons
                                        show-route="presensi.show" :show-param="$item"
                                        edit-route="presensi.edit" :edit-param="$item"
                                        delete-route="presensi.destroy" :delete-param="$item"
                                        delete-confirm="Hapus data presensi pertemuan ke-{{ $item->pertemuan_ke }}?"
                                    />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-6"><x-empty-state text="Belum ada catatan presensi." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @forelse ($presensis as $item)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2.5">
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <span class="text-xs font-bold text-indigo-600">Pertemuan {{ $item->pertemuan_ke }} • {{ $item->tanggal->translatedFormat('d M Y') }}</span>
                                <p class="text-sm font-bold text-slate-900 mt-0.5">{{ $item->mataKuliah->nama_mk ?? '-' }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $item->materi }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 shrink-0">
                                {{ $item->hadir_count }}/{{ $item->total_count }}
                            </span>
                        </div>
                        <div class="pt-2 border-t border-slate-200/70">
                            <x-action-buttons
                                show-route="presensi.show" :show-param="$item"
                                edit-route="presensi.edit" :edit-param="$item"
                                delete-route="presensi.destroy" :delete-param="$item"
                                delete-confirm="Hapus presensi ini?"
                            />
                        </div>
                    </div>
                @empty
                    <x-empty-state text="Belum ada catatan presensi." />
                @endforelse
            </div>

            <div class="mt-5">{{ $presensis->links() }}</div>
        </div>
    </div>
</div>
@endsection
