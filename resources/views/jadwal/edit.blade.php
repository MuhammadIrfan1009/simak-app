@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Edit Jadwal Kuliah"
            subtitle="Sistem otomatis memeriksa bentrok ruangan dan jadwal dosen."
            color="amber"
            :paths="['m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-3.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z']"
        >
            <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Kembali</a>
        </x-page-header>

        @if ($errors->any())
            <div class="mb-5">
                <x-alert type="error">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </x-alert>
            </div>
        @endif

        <form action="{{ route('jadwal.update', $jadwal) }}" method="POST" class="card space-y-5">
            @csrf
            @method('PUT')

            <x-form-field
                name="mata_kuliah_id"
                label="Mata Kuliah"
                type="select"
                :value="old('mata_kuliah_id', $jadwal->mata_kuliah_id)"
                :options="$mataKuliahs->mapWithKeys(fn($mk) => [$mk->id => $mk->kode_mk . ' - ' . $mk->nama_mk . ' (' . ($mk->dosen->name ?? '-') . ')'])->toArray()"
                required
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field
                    name="hari"
                    label="Hari"
                    type="select"
                    :value="old('hari', $jadwal->hari)"
                    :options="['Senin' => 'Senin', 'Selasa' => 'Selasa', 'Rabu' => 'Rabu', 'Kamis' => 'Kamis', 'Jumat' => 'Jumat']"
                    required
                />
                <x-form-field name="kelas" label="Kelas" :value="old('kelas', $jadwal->kelas ?? 'A')" required />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="jam_mulai" label="Jam Mulai" type="time" :value="old('jam_mulai', substr($jadwal->jam_mulai, 0, 5))" required />
                <x-form-field name="jam_selesai" label="Jam Selesai" type="time" :value="old('jam_selesai', substr($jadwal->jam_selesai, 0, 5))" required />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="ruangan" label="Ruangan" :value="old('ruangan', $jadwal->ruangan)" required />
                <x-form-field
                    name="tahun_akademik_id"
                    label="Tahun Akademik"
                    type="select"
                    :value="old('tahun_akademik_id', $jadwal->tahun_akademik_id)"
                    :options="$tahunAkademiks->mapWithKeys(fn($ta) => [$ta->id => $ta->nama])->toArray()"
                />
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('jadwal.show', $jadwal) }}" class="btn btn-secondary">Lihat Detail</a>
            </div>
        </form>

    </div>
</div>
@endsection
