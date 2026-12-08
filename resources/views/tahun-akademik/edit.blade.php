@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-page-header title="Edit Tahun Akademik" subtitle="Perbarui informasi periode akademik." color="indigo">
            <a href="{{ route('tahun-akademik.index') }}" class="btn btn-secondary">Kembali</a>
        </x-page-header>

        <form action="{{ route('tahun-akademik.update', $tahunAkademik) }}" method="POST" class="card space-y-5">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="kode" label="Kode Semester" :value="old('kode', $tahunAkademik->kode)" required />
                <x-form-field name="tahun" label="Tahun Ajaran" :value="old('tahun', $tahunAkademik->tahun)" required />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="nama" label="Nama Periode" :value="old('nama', $tahunAkademik->nama)" required />
                <x-form-field name="semester_tipe" label="Tipe Semester" type="select" :value="old('semester_tipe', $tahunAkademik->semester_tipe)" :options="['Ganjil' => 'Ganjil', 'Genap' => 'Genap', 'Pendek' => 'Pendek']" required />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="tanggal_mulai" label="Tanggal Mulai" type="date" :value="old('tanggal_mulai', $tahunAkademik->tanggal_mulai?->format('Y-m-d'))" />
                <x-form-field name="tanggal_selesai" label="Tanggal Selesai" type="date" :value="old('tanggal_selesai', $tahunAkademik->tanggal_selesai?->format('Y-m-d'))" />
            </div>
            <div class="flex flex-wrap gap-6 pt-2">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-indigo-600" {{ old('is_active', $tahunAkademik->is_active) ? 'checked' : '' }}>
                    Tahun Akademik Aktif
                </label>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" name="krs_dibuka" value="1" class="rounded border-slate-300 text-indigo-600" {{ old('krs_dibuka', $tahunAkademik->krs_dibuka) ? 'checked' : '' }}>
                    Portal KRS Dibuka
                </label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('tahun-akademik.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
