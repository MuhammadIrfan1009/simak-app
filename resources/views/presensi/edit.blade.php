@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-page-header title="Edit Presensi" :subtitle="($presensi->mataKuliah->nama_mk ?? '-') . ' • Pertemuan ' . $presensi->pertemuan_ke" color="emerald">
            <a href="{{ route('presensi.show', $presensi) }}" class="btn btn-secondary">Kembali</a>
        </x-page-header>

        <form action="{{ route('presensi.update', $presensi) }}" method="POST" class="card space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form-field name="tanggal" label="Tanggal" type="date" :value="old('tanggal', $presensi->tanggal->format('Y-m-d'))" required />
                <x-form-field name="materi" label="Topik / Materi" :value="old('materi', $presensi->materi)" required />
            </div>
            <x-form-field name="catatan" label="Catatan" type="textarea" :rows="2" :value="old('catatan', $presensi->catatan)" />

            <div class="space-y-2.5 pt-3 border-t border-slate-100">
                <h3 class="text-sm font-bold text-slate-800">Status Kehadiran</h3>
                @foreach ($presensi->details as $detail)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-mono text-slate-500">{{ $detail->mahasiswa->nim ?? '-' }}</p>
                            <p class="text-sm font-bold text-slate-900">{{ $detail->mahasiswa->nama ?? '-' }}</p>
                        </div>
                        <select name="status[{{ $detail->mahasiswa_id }}]" class="form-input sm:w-44">
                            @foreach (['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old("status.{$detail->mahasiswa_id}", $detail->status) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('presensi.show', $presensi) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
