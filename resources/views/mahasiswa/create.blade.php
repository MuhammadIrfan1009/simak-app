@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Tambah Mahasiswa"
            subtitle="Isi data mahasiswa baru dan buat akun portalnya."
            :paths="['M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z']"
        >
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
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

        <form action="{{ route('mahasiswa.store') }}" method="POST" class="card space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="nim" label="NIM" :value="old('nim')" placeholder="09031282429001" required />
                <x-form-field name="angkatan" label="Angkatan" :value="old('angkatan', date('Y'))" placeholder="2025" required />
            </div>

            <x-form-field name="nama" label="Nama Lengkap" :value="old('nama')" placeholder="Nama lengkap mahasiswa" required />
            <x-form-field name="email" label="Email Kampus / Login" type="email" :value="old('email')" placeholder="mahasiswa@kampus.ac.id" required />

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <x-form-field name="jurusan" label="Program Studi" type="select" :value="old('jurusan')" required
                    :options="['Informatika' => 'Informatika', 'Sistem Informasi' => 'Sistem Informasi', 'Teknik Komputer' => 'Teknik Komputer']" />
                <x-form-field name="semester_berjalan" label="Semester Berjalan" type="number" min="1" max="14" :value="old('semester_berjalan', 1)" required />
                <x-form-field name="status" label="Status" type="select" :value="old('status', 'aktif')" required
                    :options="['aktif' => 'Aktif', 'cuti' => 'Cuti', 'lulus' => 'Lulus', 'nonaktif' => 'Nonaktif']" />
            </div>

            <x-form-field name="dosen_pa_id" label="Dosen Pembimbing Akademik (PA)" type="select" :value="old('dosen_pa_id')"
                :options="$dosens->mapWithKeys(fn($d) => [$d->id => $d->name])->all()" />

            <x-form-field name="alamat" label="Alamat" type="textarea" :value="old('alamat')" placeholder="Alamat lengkap" :rows="3" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="no_telepon" label="No. Telepon" type="tel" :value="old('no_telepon')" placeholder="08xx xxxx xxxx" />
                <x-form-field name="password" label="Kata Sandi Awal (opsional)" type="password" placeholder="Default: password" />
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="buat_akun" value="1" class="rounded border-slate-300 text-indigo-600" checked>
                Otomatis buatkan akun login mahasiswa untuk email ini
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>

    </div>
</div>
@endsection
