@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Edit Nilai"
            subtitle="Perbarui nilai tugas, UTS, atau UAS mahasiswa."
            color="amber"
            :paths="['m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-3.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125']"
        >
            <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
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

        <form action="{{ route('nilai.update', $nilai) }}" method="POST" class="card space-y-5">
            @csrf
            @method('PUT')

            <x-form-field name="_mahasiswa" label="Mahasiswa" :value="($nilai->mahasiswa->nim ?? '-') . ' - ' . ($nilai->mahasiswa->nama ?? '-')" readonly />
            <x-form-field name="_mk" label="Mata Kuliah" :value="($nilai->mataKuliah->kode_mk ?? '-') . ' - ' . ($nilai->mataKuliah->nama_mk ?? '-')" readonly />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="_semester" label="Semester" :value="$nilai->semester" readonly />
                <x-form-field name="_tahun_akademik" label="Tahun Akademik" :value="$nilai->tahun_akademik" readonly />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-3 border-t border-slate-100">
                <x-form-field name="nilai_tugas" label="Nilai Tugas (20%)" type="number" min="0" max="100" step="0.01" :value="old('nilai_tugas', $nilai->nilai_tugas)" required />
                <x-form-field name="nilai_uts" label="Nilai UTS (30%)" type="number" min="0" max="100" step="0.01" :value="old('nilai_uts', $nilai->nilai_uts)" required />
                <x-form-field name="nilai_uas" label="Nilai UAS (50%)" type="number" min="0" max="100" step="0.01" :value="old('nilai_uas', $nilai->nilai_uas)" required />
            </div>

            @include('nilai._grade-preview')

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
@include('nilai._grade-script')
@endpush
@endsection
