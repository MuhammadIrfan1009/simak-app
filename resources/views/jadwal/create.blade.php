@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Tambah Jadwal Kuliah"
            subtitle="Sistem otomatis memeriksa bentrok ruangan dan jadwal dosen."
            color="indigo"
            :paths="['M12 5v14M5 12h14']"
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

        <form action="{{ route('jadwal.store') }}" method="POST" class="card space-y-5">
            @csrf

            <x-form-field
                name="mata_kuliah_id"
                label="Mata Kuliah"
                type="select"
                :value="old('mata_kuliah_id')"
                :options="$mataKuliahs->mapWithKeys(fn($mk) => [$mk->id => $mk->kode_mk . ' - ' . $mk->nama_mk . ' (' . ($mk->dosen->name ?? '-') . ')'])->toArray()"
                required
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field
                    name="hari"
                    label="Hari"
                    type="select"
                    :value="old('hari')"
                    :options="['Senin' => 'Senin', 'Selasa' => 'Selasa', 'Rabu' => 'Rabu', 'Kamis' => 'Kamis', 'Jumat' => 'Jumat']"
                    required
                />
                <x-form-field name="kelas" label="Kelas" :value="old('kelas', 'A')" placeholder="A" required />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="jam_mulai" label="Jam Mulai" type="time" :value="old('jam_mulai')" required />
                <x-form-field name="jam_selesai" label="Jam Selesai" type="time" :value="old('jam_selesai')" required />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="ruangan" label="Ruangan" :value="old('ruangan')" placeholder="Contoh: Ruang A101" required />
                <x-form-field
                    name="tahun_akademik_id"
                    label="Tahun Akademik"
                    type="select"
                    :value="old('tahun_akademik_id', $tahunAkademiks->firstWhere('is_active', true)?->id)"
                    :options="$tahunAkademiks->mapWithKeys(fn($ta) => [$ta->id => $ta->nama])->toArray()"
                />
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>

    </div>
</div>
@endsection
