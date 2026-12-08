@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <x-page-header title="Catat Presensi Kelas" subtitle="Pilih mata kuliah lalu tandai kehadiran mahasiswa." color="emerald">
            <a href="{{ route('presensi.index') }}" class="btn btn-secondary">Kembali</a>
        </x-page-header>

        @if ($errors->any())
            <x-alert type="error">
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </x-alert>
        @endif

        <div class="card">
            <form method="GET" action="{{ route('presensi.create') }}" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                <div class="flex-1">
                    <label class="form-label">Pilih Mata Kuliah</label>
                    <select name="mata_kuliah_id" onchange="this.form.submit()" class="form-input">
                        @foreach ($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}" {{ $selectedMk?->id === $mk->id ? 'selected' : '' }}>
                                {{ $mk->kode_mk }} - {{ $mk->nama_mk }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">Muat Mahasiswa</button>
            </form>
        </div>

        @if ($selectedMk)
            <form action="{{ route('presensi.store') }}" method="POST" class="card space-y-6">
                @csrf
                <input type="hidden" name="mata_kuliah_id" value="{{ $selectedMk->id }}">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <x-form-field name="pertemuan_ke" label="Pertemuan Ke" type="number" min="1" max="32" :value="old('pertemuan_ke', $nextPertemuan)" required />
                    <x-form-field name="tanggal" label="Tanggal Perkuliahan" type="date" :value="old('tanggal', now()->toDateString())" required />
                </div>

                <x-form-field name="materi" label="Topik / Materi Pertemuan" :value="old('materi')" placeholder="Contoh: Pengenalan Model & Migrasi" required />
                <x-form-field name="catatan" label="Catatan Perkuliahan (opsional)" type="textarea" :rows="2" :value="old('catatan')" />

                <div class="space-y-3 pt-3 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-800">Daftar Kehadiran Mahasiswa ({{ $mahasiswas->count() }})</h3>
                        <button type="button" onclick="document.querySelectorAll('select[data-presensi-select]').forEach(s => s.value = 'hadir')" class="text-xs font-semibold text-emerald-600 hover:underline cursor-pointer">
                            Tandai Semua Hadir
                        </button>
                    </div>

                    <div class="space-y-2.5">
                        @forelse ($mahasiswas as $mhs)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-mono text-slate-500">{{ $mhs->nim }}</p>
                                    <p class="text-sm font-bold text-slate-900">{{ $mhs->nama }}</p>
                                </div>
                                <select name="status[{{ $mhs->id }}]" data-presensi-select class="form-input sm:w-44">
                                    @foreach (['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'] as $val => $lbl)
                                        <option value="{{ $val }}" {{ old("status.{$mhs->id}", 'hadir') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @empty
                            <x-empty-state text="Belum ada mahasiswa terdaftar pada kelas ini." />
                        @endforelse
                    </div>
                </div>

                @if ($mahasiswas->isNotEmpty())
                    <div class="flex gap-3 pt-2">
                        <button type="submit" class="btn btn-primary">Simpan Presensi</button>
                        <a href="{{ route('presensi.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                @endif
            </form>
        @else
            <div class="card"><x-empty-state text="Belum ada mata kuliah tersedia." /></div>
        @endif
    </div>
</div>
@endsection
