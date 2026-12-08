@extends('layouts.app')

@section('title', 'Cari Rekap KHS - SIMAK')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600 shadow-xs">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6Zm3 3h10M7 12h6M7 15h4"/>
                </svg>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Rekap Nilai & KHS</h1>
            <p class="text-sm text-slate-500 mt-1.5">Pilih mahasiswa dan semester untuk melihat Kartu Hasil Studi & cetak PDF.</p>
        </div>

        <div class="card">
            <form action="{{ route('nilai.rekap') }}" method="GET" class="space-y-5">
                <div>
                    <label for="mahasiswa_filter" class="form-label">Filter Daftar Mahasiswa (opsional)</label>
                    <input type="search" id="mahasiswa_filter" placeholder="Ketik NIM atau nama untuk menyaring..." class="form-input mb-2">

                    <label for="mahasiswa_id" class="form-label">Mahasiswa <span class="text-rose-500">*</span></label>
                    <select name="mahasiswa_id" id="mahasiswa_id" class="form-input" required>
                        <option value="">-- Pilih Mahasiswa --</option>
                        @foreach($mahasiswas as $mhs)
                            <option value="{{ $mhs->id }}" {{ (string) old('mahasiswa_id') === (string) $mhs->id ? 'selected' : '' }}>
                                {{ $mhs->nim }} - {{ $mhs->nama }} ({{ $mhs->jurusan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="semester" class="form-label">Semester <span class="text-rose-500">*</span></label>
                    <select name="semester" id="semester" class="form-input" required>
                        @for($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ (string) old('semester', 1) === (string) $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <button type="submit" class="w-full btn btn-primary py-3">Tampilkan KHS Mahasiswa</button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterInput = document.getElementById('mahasiswa_filter');
    const selectEl = document.getElementById('mahasiswa_id');
    const allOptions = Array.from(selectEl.options);

    filterInput?.addEventListener('input', () => {
        const q = filterInput.value.trim().toLowerCase();
        allOptions.forEach((opt, idx) => {
            if (idx === 0) return;
            opt.hidden = q !== '' && !opt.text.toLowerCase().includes(q);
        });
    });
});
</script>
@endpush
@endsection
