@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-page-header title="Detail Dosen" subtitle="Profil pengajar dan mata kuliah yang diampu." color="indigo">
            <a href="{{ route('dosen.edit', $dosen) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kembali</a>
        </x-page-header>

        <div class="card">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div><dt class="text-xs font-bold uppercase text-slate-400">NIDN</dt><dd class="mt-1 font-mono font-bold text-slate-900">{{ $dosen->nidn }}</dd></div>
                <div><dt class="text-xs font-bold uppercase text-slate-400">Nama</dt><dd class="mt-1 font-bold text-slate-900">{{ $dosen->nama }}</dd></div>
                <div><dt class="text-xs font-bold uppercase text-slate-400">Email</dt><dd class="mt-1 text-slate-700">{{ $dosen->email }}</dd></div>
                <div><dt class="text-xs font-bold uppercase text-slate-400">Program Studi</dt><dd class="mt-1 text-slate-700">{{ $dosen->prodi }}</dd></div>
                <div><dt class="text-xs font-bold uppercase text-slate-400">Jabatan</dt><dd class="mt-1 text-slate-700">{{ $dosen->jabatan ?? '—' }}</dd></div>
                <div><dt class="text-xs font-bold uppercase text-slate-400">No. Telepon</dt><dd class="mt-1 text-slate-700">{{ $dosen->no_telepon ?? '—' }}</dd></div>
            </dl>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="card">
                <x-card-header color="emerald" title="Mata Kuliah Diampu" :paths="['M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253']" />
                <div class="space-y-2.5">
                    @forelse ($dosen->mataKuliahs as $mk)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60 flex justify-between items-center">
                            <div>
                                <p class="text-xs font-mono font-bold text-indigo-600">{{ $mk->kode_mk }}</p>
                                <p class="text-sm font-bold text-slate-800">{{ $mk->nama_mk }}</p>
                            </div>
                            <span class="text-xs font-bold text-slate-600">{{ $mk->sks }} SKS</span>
                        </div>
                    @empty
                        <x-empty-state text="Belum ada mata kuliah diampu." />
                    @endforelse
                </div>
            </div>

            <div class="card">
                <x-card-header color="indigo" title="Mahasiswa Bimbingan PA" :paths="['M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z']" />
                <div class="space-y-2.5">
                    @forelse ($dosen->mahasiswaBimbingan as $mhs)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/60 flex justify-between items-center">
                            <div>
                                <p class="text-xs font-mono text-slate-500">{{ $mhs->nim }}</p>
                                <p class="text-sm font-bold text-slate-800">{{ $mhs->nama }}</p>
                            </div>
                            <span class="text-xs font-semibold text-indigo-600">{{ $mhs->jurusan }}</span>
                        </div>
                    @empty
                        <x-empty-state text="Belum ada mahasiswa bimbingan PA." />
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
