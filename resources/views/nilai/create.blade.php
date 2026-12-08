@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <x-page-header
            title="Input Nilai Mahasiswa"
            subtitle="Pilih mahasiswa dan mata kuliah, nilai akhir & grade dihitung otomatis."
            color="indigo"
            :paths="['M11 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-5m-7-7 7 7m-7-7h7']"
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

        <form action="{{ route('nilai.store') }}" method="POST" class="card space-y-6" id="nilaiForm">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="mahasiswa_id" class="form-label">Mahasiswa <span class="text-rose-500">*</span></label>
                    <select id="mahasiswa_id" name="mahasiswa_id" class="form-input" required>
                        <option value="">-- Pilih Mahasiswa --</option>
                        @foreach ($mahasiswas as $m)
                            <option value="{{ $m->id }}" {{ (string) old('mahasiswa_id') === (string) $m->id ? 'selected' : '' }}>
                                {{ $m->nim }} - {{ $m->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="mata_kuliah_id" class="form-label">Mata Kuliah <span class="text-rose-500">*</span></label>
                    <select id="mata_kuliah_id" name="mata_kuliah_id" class="form-input" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach ($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}"
                                    data-dosen="{{ $mk->dosen->name ?? $namaDosen }}"
                                    data-semester="{{ $mk->semester }}"
                                    {{ (string) old('mata_kuliah_id') === (string) $mk->id ? 'selected' : '' }}>
                                {{ $mk->kode_mk }} - {{ $mk->nama_mk }} (Sem {{ $mk->semester }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <x-form-field name="_dosen_pengampu" label="Dosen Pengampu" :value="$namaDosen" readonly />
                <x-form-field name="semester" label="Semester" type="number" min="1" max="14" :value="old('semester', 1)" required />
                <x-form-field name="tahun_akademik" label="Tahun Akademik" :value="old('tahun_akademik', $tahunAktif?->nama ?? '2025/2026 Ganjil')" required />
            </div>

            <div class="pt-5 border-t border-slate-100">
                <x-card-header color="emerald" title="Komponen Nilai" :paths="['M3 5h18M7 9h10M7 13h6']" />

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <x-form-field name="nilai_tugas" label="Nilai Tugas (20%)" type="number" min="0" max="100" step="0.01" :value="old('nilai_tugas')" required />
                    <x-form-field name="nilai_uts" label="Nilai UTS (30%)" type="number" min="0" max="100" step="0.01" :value="old('nilai_uts')" required />
                    <x-form-field name="nilai_uas" label="Nilai UAS (50%)" type="number" min="0" max="100" step="0.01" :value="old('nilai_uas')" required />
                </div>

                @include('nilai._grade-preview')
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
@include('nilai._grade-script')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const mkSelect = document.getElementById('mata_kuliah_id');
    const semesterInput = document.getElementById('semester');
    const dosenInput = document.getElementById('_dosen_pengampu');

    function syncMkMeta() {
        const opt = mkSelect.options[mkSelect.selectedIndex];
        if (!opt || !opt.value) return;
        if (opt.dataset.semester) semesterInput.value = opt.dataset.semester;
        if (opt.dataset.dosen) dosenInput.value = opt.dataset.dosen;
    }

    mkSelect?.addEventListener('change', syncMkMeta);
});
</script>
@endpush
@endsection
