@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-page-header title="Buat Pengumuman" subtitle="Publikasikan informasi akademik terbaru." color="amber">
            <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary">Kembali</a>
        </x-page-header>

        <form action="{{ route('pengumuman.store') }}" method="POST" class="card space-y-5">
            @csrf
            <x-form-field name="judul" label="Judul Pengumuman" :value="old('judul')" placeholder="Contoh: Jadwal Pengisian KRS Semester Ganjil" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="kategori" label="Kategori" type="select" :value="old('kategori', 'akademik')" :options="['akademik' => 'Akademik', 'krs' => 'KRS', 'ujian' => 'Ujian', 'umum' => 'Umum']" required />
                <x-form-field name="target_role" label="Target Pengguna" type="select" :value="old('target_role', 'semua')" :options="['semua' => 'Semua Pengguna', 'mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen']" required />
            </div>
            <x-form-field name="isi" label="Isi Pengumuman" type="textarea" :rows="5" :value="old('isi')" placeholder="Tulis isi pengumuman lengkap..." required />
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_pinned" value="1" class="rounded border-slate-300 text-indigo-600" {{ old('is_pinned') ? 'checked' : '' }}>
                Sematkan di bagian atas
            </label>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Publikasikan</button>
                <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
