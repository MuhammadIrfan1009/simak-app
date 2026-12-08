@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <x-page-header
            title="Persetujuan KRS Mahasiswa"
            :subtitle="auth()->user()->isDosen() ? 'Daftar pengajuan KRS mahasiswa bimbingan PA Anda.' : 'Kelola dan verifikasi KRS mahasiswa.'"
            color="indigo"
            :paths="['M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4']"
        />

        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        <div class="card">
            <form method="GET" action="{{ route('krs.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-5">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari NIM / nama mahasiswa..." class="form-input sm:col-span-2">
                <select name="status" onchange="this.form.submit()" class="form-input">
                    <option value="">Semua Status</option>
                    <option value="diajukan" {{ request('status') === 'diajukan' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak / Revisi</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
            </form>

            <div class="hidden md:block table-container">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Mahasiswa</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Periode</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">MK / SKS</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($krsList as $item)
                            @php
                                $badge = match($item->status) {
                                    'disetujui' => 'bg-emerald-50 text-emerald-700',
                                    'diajukan'  => 'bg-amber-50 text-amber-700',
                                    'ditolak'   => 'bg-rose-50 text-rose-700',
                                    default     => 'bg-slate-100 text-slate-600',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3.5">
                                    <p class="text-sm font-bold text-slate-900">{{ $item->mahasiswa->nama ?? '-' }}</p>
                                    <p class="text-xs text-slate-500 font-mono">{{ $item->mahasiswa->nim ?? '-' }} • {{ $item->mahasiswa->jurusan ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-sm text-slate-600">{{ $item->tahunAkademik->nama ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-center text-sm font-bold text-slate-800">{{ $item->details_count }} MK · {{ $item->total_sks }} SKS</td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $badge }}">{{ $item->status }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('krs.show', $item) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700 hover:bg-indigo-100">Periksa</a>
                                        @if ($item->status !== 'disetujui')
                                            <form action="{{ route('krs.approve', $item) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 cursor-pointer">Setujui</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-6"><x-empty-state text="Belum ada data KRS mahasiswa." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @forelse ($krsList as $item)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2.5">
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <p class="text-xs font-mono text-slate-500">{{ $item->mahasiswa->nim ?? '-' }}</p>
                                <p class="text-sm font-bold text-slate-900">{{ $item->mahasiswa->nama ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $item->details_count }} MK • {{ $item->total_sks }} SKS</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase bg-white border border-slate-200">{{ $item->status }}</span>
                        </div>
                        <div class="flex gap-2 pt-2 border-t border-slate-200/70">
                            <a href="{{ route('krs.show', $item) }}" class="flex-1 text-center py-2 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700">Periksa Detail</a>
                            @if ($item->status !== 'disetujui')
                                <form action="{{ route('krs.approve', $item) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full py-2 rounded-xl text-xs font-bold bg-emerald-600 text-white">Setujui</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <x-empty-state text="Belum ada data KRS mahasiswa." />
                @endforelse
            </div>

            <div class="mt-5">{{ $krsList->links() }}</div>
        </div>
    </div>
</div>
@endsection
