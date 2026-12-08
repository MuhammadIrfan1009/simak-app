@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <x-page-header
            title="Input Nilai Per Kelas"
            subtitle="Isi nilai tugas, UTS, dan UAS seluruh mahasiswa dalam satu mata kuliah sekaligus."
            color="indigo"
            :paths="['M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z']"
        >
            <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Daftar Nilai</a>
        </x-page-header>

        @if ($errors->any())
            <x-alert type="error">
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </x-alert>
        @endif

        <div class="card">
            <form method="GET" action="{{ route('nilai.batch') }}" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                <div class="flex-1">
                    <label class="form-label">Pilih Mata Kuliah</label>
                    <select name="mata_kuliah_id" onchange="this.form.submit()" class="form-input">
                        @foreach ($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}" {{ $selectedMk?->id === $mk->id ? 'selected' : '' }}>
                                {{ $mk->kode_mk }} - {{ $mk->nama_mk }} (Sem {{ $mk->semester }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">Muat Kelas</button>
            </form>
        </div>

        @if ($selectedMk)
            <form action="{{ route('nilai.batch-store') }}" method="POST" class="card space-y-5">
                @csrf
                <input type="hidden" name="mata_kuliah_id" value="{{ $selectedMk->id }}">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-field name="semester" label="Semester" type="number" min="1" max="14" :value="old('semester', $selectedMk->semester)" required />
                    <x-form-field name="tahun_akademik" label="Tahun Akademik" :value="old('tahun_akademik', $tahunAktif?->nama ?? '2025/2026 Ganjil')" required />
                </div>

                @if ($rows->isEmpty())
                    <x-empty-state text="Belum ada mahasiswa dengan KRS disetujui atau nilai pada mata kuliah ini." />
                @else
                    <div class="hidden md:block table-container">
                        <table class="w-full">
                            <thead class="bg-slate-50 border-b border-slate-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Mahasiswa</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase w-32">Tugas (20%)</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase w-32">UTS (30%)</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase w-32">UAS (50%)</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($rows as $row)
                                    @php $mhs = $row['mahasiswa']; $n = $row['nilai']; @endphp
                                    <tr>
                                        <td class="px-4 py-3">
                                            <p class="text-xs font-mono text-slate-500">{{ $mhs->nim }}</p>
                                            <p class="text-sm font-bold text-slate-900">{{ $mhs->nama }}</p>
                                        </td>
                                        <td class="px-3 py-2">
                                            <input type="number" min="0" max="100" step="0.01"
                                                   name="entries[{{ $mhs->id }}][nilai_tugas]"
                                                   value="{{ old("entries.{$mhs->id}.nilai_tugas", $n?->nilai_tugas) }}"
                                                   placeholder="0-100" class="form-input text-center">
                                        </td>
                                        <td class="px-3 py-2">
                                            <input type="number" min="0" max="100" step="0.01"
                                                   name="entries[{{ $mhs->id }}][nilai_uts]"
                                                   value="{{ old("entries.{$mhs->id}.nilai_uts", $n?->nilai_uts) }}"
                                                   placeholder="0-100" class="form-input text-center">
                                        </td>
                                        <td class="px-3 py-2">
                                            <input type="number" min="0" max="100" step="0.01"
                                                   name="entries[{{ $mhs->id }}][nilai_uas]"
                                                   value="{{ old("entries.{$mhs->id}.nilai_uas", $n?->nilai_uas) }}"
                                                   placeholder="0-100" class="form-input text-center">
                                        </td>
                                        <td class="px-4 py-3 text-center text-xs font-bold">
                                            @if ($n)
                                                <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700">{{ $n->grade }} ({{ number_format($n->nilai_akhir, 1) }})</span>
                                            @else
                                                <span class="text-slate-400">Belum diisi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden space-y-3">
                        @foreach ($rows as $row)
                            @php $mhs = $row['mahasiswa']; $n = $row['nilai']; @endphp
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-3">
                                <div class="flex justify-between items-start gap-2">
                                    <div>
                                        <p class="text-xs font-mono text-slate-500">{{ $mhs->nim }}</p>
                                        <p class="text-sm font-bold text-slate-900">{{ $mhs->nama }}</p>
                                    </div>
                                    @if ($n)
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">{{ $n->grade }}</span>
                                    @endif
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <div>
                                        <label class="text-[11px] font-bold text-slate-500 block mb-1">Tugas</label>
                                        <input type="number" min="0" max="100" step="0.01" name="entries[{{ $mhs->id }}][nilai_tugas]" value="{{ old("entries.{$mhs->id}.nilai_tugas", $n?->nilai_tugas) }}" class="form-input text-center">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-bold text-slate-500 block mb-1">UTS</label>
                                        <input type="number" min="0" max="100" step="0.01" name="entries[{{ $mhs->id }}][nilai_uts]" value="{{ old("entries.{$mhs->id}.nilai_uts", $n?->nilai_uts) }}" class="form-input text-center">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-bold text-slate-500 block mb-1">UAS</label>
                                        <input type="number" min="0" max="100" step="0.01" name="entries[{{ $mhs->id }}][nilai_uas]" value="{{ old("entries.{$mhs->id}.nilai_uas", $n?->nilai_uas) }}" class="form-input text-center">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit" class="btn btn-primary">Simpan Semua Nilai</button>
                    </div>
                @endif
            </form>
        @endif
    </div>
</div>
@endsection
