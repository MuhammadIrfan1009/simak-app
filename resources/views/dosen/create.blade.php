@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-page-header title="Tambah Dosen" subtitle="Otomatis membuat akun login dosen di SIMAK." color="indigo">
            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kembali</a>
        </x-page-header>

        <form action="{{ route('dosen.store') }}" method="POST" class="card space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="nidn" label="NIDN" :value="old('nidn')" placeholder="0012088501" required />
                <x-form-field name="prodi" label="Program Studi" type="select" :value="old('prodi')" :options="['Informatika' => 'Informatika', 'Sistem Informasi' => 'Sistem Informasi', 'Teknik Komputer' => 'Teknik Komputer']" required />
            </div>
            <x-form-field name="nama" label="Nama Lengkap & Gelar" :value="old('nama')" placeholder="Dr. Budi Santoso, M.Kom." required />
            <x-form-field name="email" label="Email Login" type="email" :value="old('email')" placeholder="dosen@kampus.ac.id" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="jabatan" label="Jabatan Akademik" :value="old('jabatan')" placeholder="Lektor / Asisten Ahli" />
                <x-form-field name="no_telepon" label="No. Telepon" type="tel" :value="old('no_telepon')" placeholder="08xx xxxx xxxx" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="status" label="Status" type="select" :value="old('status', 'aktif')" :options="['aktif' => 'Aktif', 'cuti' => 'Cuti', 'nonaktif' => 'Nonaktif']" required />
                <x-form-field name="password" label="Kata Sandi Awal (opsional)" type="password" placeholder="Default: password" />
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Dosen</button>
                <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
