@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <x-page-header
            title="Detail KRS Mahasiswa"
            :subtitle="($krs->mahasiswa->nama ?? '-') . ' (' . ($krs->mahasiswa->nim ?? '-') . ')'"
            color="indigo"
        >
            <a href="{{ route('krs.pdf', $krs) }}" class="btn btn-secondary">Unduh PDF</a>
            <a href="{{ route('krs.index') }}" class="btn btn-secondary">Kembali</a>
        </x-page-header>

        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        <div class="card">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div><span class="text-xs text-slate-400 uppercase font-bold block">Periode</span><span class="font-bold text-slate-800">{{ $krs->tahunAkademik->nama ?? '-' }}</span></div>
                <div><span class="text-xs text-slate-400 uppercase font-bold block">Prodi</span><span class="font-bold text-slate-800">{{ $krs->mahasiswa->jurusan ?? '-' }}</span></div>
                <div><span class="text-xs text-slate-400 uppercase font-bold block">Total SKS</span><span class="font-bold text-indigo-600">{{ $krs->total_sks }} SKS</span></div>
                <div><span class="text-xs text-slate-400 uppercase font-bold block">Status</span><span class="font-bold uppercase text-slate-800">{{ $krs->status }}</span></div>
            </div>
        </div>

        <div class="card">
            <x-card-header color="indigo" title="Daftar Mata Kuliah Diambil" :paths="['M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2']" />
            <div class="space-y-3">
                @forelse ($krs->details as $detail)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-mono font-bold text-indigo-600">{{ $detail->mataKuliah->kode_mk }} • {{ $detail->mataKuliah->sks }} SKS</p>
                            <p class="text-sm font-bold text-slate-900">{{ $detail->mataKuliah->nama_mk }}</p>
                            <p class="text-xs text-slate-500">Dosen: {{ $detail->mataKuliah->dosen->name ?? '-' }}</p>
                        </div>
                        @if ($detail->jadwal)
                            <span class="text-xs font-semibold text-slate-600 bg-white px-3 py-1.5 rounded-lg border border-slate-200 self-start sm:self-auto">
                                {{ $detail->jadwal->hari }}, {{ substr($detail->jadwal->jam_mulai, 0, 5) }}-{{ substr($detail->jadwal->jam_selesai, 0, 5) }} • {{ $detail->jadwal->ruangan }}
                            </span>
                        @endif
                    </div>
                @empty
                    <x-empty-state text="Tidak ada mata kuliah." />
                @endforelse
            </div>
        </div>

        @if (!auth()->user()->isMahasiswa())
            <div class="card space-y-4">
                <h3 class="text-base font-bold text-slate-900">Keputusan Persetujuan PA</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <form action="{{ route('krs.approve', $krs) }}" method="POST" class="space-y-3 p-4 rounded-xl bg-emerald-50/50 border border-emerald-200/70">
                        @csrf
                        <label class="block text-xs font-bold text-emerald-800 uppercase">Setujui KRS</label>
                        <input type="text" name="catatan_pa" placeholder="Catatan persetujuan (opsional)" class="form-input bg-white">
                        <button type="submit" class="w-full btn btn-emerald">Setujui KRS</button>
                    </form>

                    <form action="{{ route('krs.reject', $krs) }}" method="POST" class="space-y-3 p-4 rounded-xl bg-rose-50/50 border border-rose-200/70">
                        @csrf
                        <label class="block text-xs font-bold text-rose-800 uppercase">Kembalikan untuk Revisi</label>
                        <input type="text" name="catatan_pa" placeholder="Alasan / catatan revisi (wajib)" required class="form-input bg-white">
                        <button type="submit" class="w-full btn btn-danger">Tolak / Minta Revisi</button>
                    </form>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
