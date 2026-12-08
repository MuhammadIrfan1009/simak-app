@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <x-page-header
            title="Kartu Rencana Studi (KRS)"
            :subtitle="$tahunAktif ? 'Periode Aktif: ' . $tahunAktif->nama : 'Belum ada tahun akademik aktif'"
            color="indigo"
            :paths="['M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4']"
        >
            @if ($krs && $krs->details->isNotEmpty())
                <a href="{{ route('krs.pdf', $krs) }}" class="btn btn-secondary">Unduh KRS PDF</a>
            @endif
        </x-page-header>

        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @if (session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif

        @if (!$mahasiswa)
            <div class="card text-center py-10">
                <x-empty-state text="Profil mahasiswa Anda belum terhubung. Hubungi Bagian Akademik." />
            </div>
        @elseif (!$tahunAktif)
            <div class="card text-center py-10">
                <x-empty-state text="Belum ada Tahun Akademik aktif yang dibuka." />
            </div>
        @else
            @php
                $statusBadge = match($krs->status) {
                    'disetujui' => ['label' => 'Disetujui PA', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                    'diajukan'  => ['label' => 'Menunggu Persetujuan PA', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                    'ditolak'   => ['label' => 'Perlu Revisi', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
                    default     => ['label' => 'Draft KRS', 'class' => 'bg-slate-100 text-slate-700 border-slate-200'],
                };
                $editable = $tahunAktif->krs_dibuka && in_array($krs->status, ['draft', 'ditolak'], true);
            @endphp

            {{-- Ringkasan SKS & Status --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-stat-mini label="Total SKS Diambil" :value="$krs->total_sks . ' / ' . $batasSks . ' SKS'" color="indigo" />
                <x-stat-mini label="Jumlah Mata Kuliah" :value="$krs->details->count() . ' MK'" color="emerald" />
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs flex flex-col justify-between">
                    <p class="text-[11px] uppercase tracking-wider font-bold text-slate-400">Status Pengajuan</p>
                    <div class="mt-2 flex items-center justify-between gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                        <span class="text-xs text-slate-500">PA: {{ $mahasiswa->dosenPa->name ?? '-' }}</span>
                    </div>
                </div>
            </div>

            @if ($krs->catatan_pa)
                <x-alert :type="$krs->status === 'ditolak' ? 'warning' : 'info'">
                    <strong>Catatan Dosen PA:</strong> {{ $krs->catatan_pa }}
                </x-alert>
            @endif

            {{-- KRS Terpilih --}}
            <div class="card">
                <x-card-header color="indigo" title="Mata Kuliah dalam KRS Anda" :paths="['M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2']">
                    @if ($editable && $krs->details->isNotEmpty())
                        <form action="{{ route('krs.submit') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-emerald text-xs" onclick="return confirm('Ajukan KRS sekarang ke Dosen PA?')">
                                Ajukan KRS ({{ $krs->total_sks }} SKS)
                            </button>
                        </form>
                    @endif
                </x-card-header>

                {{-- Desktop Table --}}
                <div class="hidden md:block table-container">
                    <table class="w-full">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kode & Mata Kuliah</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">SKS</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Dosen</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jadwal & Ruang</th>
                                @if ($editable)
                                    <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($krs->details as $detail)
                                <tr>
                                    <td class="px-4 py-3.5">
                                        <p class="text-xs font-mono font-bold text-indigo-600">{{ $detail->mataKuliah->kode_mk }}</p>
                                        <p class="text-sm font-bold text-slate-800">{{ $detail->mataKuliah->nama_mk }}</p>
                                    </td>
                                    <td class="px-4 py-3.5 text-center text-sm font-bold">{{ $detail->mataKuliah->sks }}</td>
                                    <td class="px-4 py-3.5 text-sm text-slate-600">{{ $detail->mataKuliah->dosen->name ?? '-' }}</td>
                                    <td class="px-4 py-3.5 text-sm text-slate-600">
                                        @if ($detail->jadwal)
                                            {{ $detail->jadwal->hari }}, {{ substr($detail->jadwal->jam_mulai, 0, 5) }}-{{ substr($detail->jadwal->jam_selesai, 0, 5) }} ({{ $detail->jadwal->ruangan }})
                                        @else
                                            <span class="text-slate-400">Jadwal menyusul</span>
                                        @endif
                                    </td>
                                    @if ($editable)
                                        <td class="px-4 py-3.5 text-center">
                                            <form action="{{ route('krs.remove-course', $detail) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 cursor-pointer">Hapus</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-6"><x-empty-state text="Belum ada mata kuliah dipilih pada KRS ini." /></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="md:hidden space-y-3">
                    @forelse ($krs->details as $detail)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70 space-y-2">
                            <div class="flex justify-between items-start gap-2">
                                <div>
                                    <span class="text-xs font-mono font-bold text-indigo-600">{{ $detail->mataKuliah->kode_mk }} • {{ $detail->mataKuliah->sks }} SKS</span>
                                    <p class="text-sm font-bold text-slate-900">{{ $detail->mataKuliah->nama_mk }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $detail->mataKuliah->dosen->name ?? '-' }}</p>
                                </div>
                                @if ($editable)
                                    <form action="{{ route('krs.remove-course', $detail) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50">Hapus</button>
                                    </form>
                                @endif
                            </div>
                            @if ($detail->jadwal)
                                <p class="text-xs font-medium text-slate-600 bg-white px-2.5 py-1.5 rounded-lg border border-slate-200/60">
                                    {{ $detail->jadwal->hari }}, {{ substr($detail->jadwal->jam_mulai, 0, 5) }}-{{ substr($detail->jadwal->jam_selesai, 0, 5) }} • {{ $detail->jadwal->ruangan }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <x-empty-state text="Belum ada mata kuliah dipilih." />
                    @endforelse
                </div>
            </div>

            {{-- Penawaran Mata Kuliah (Jika Bisa Diedit) --}}
            @if ($editable)
                <div class="card">
                    <x-card-header color="emerald" title="Penawaran Mata Kuliah" :paths="['M12 6v6m0 0v6m0-6h6m-6 0H6']" />

                    <form method="GET" action="{{ route('krs.index') }}" class="flex flex-col sm:flex-row gap-3 mb-5">
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama mata kuliah..." class="form-input flex-1">
                        <select name="semester" onchange="this.form.submit()" class="form-input sm:w-44">
                            <option value="">Semua Semester</option>
                            @for ($s = 1; $s <= 8; $s++)
                                <option value="{{ $s }}" {{ (string) request('semester') === (string) $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                            @endfor
                        </select>
                        <button type="submit" class="btn btn-secondary">Filter</button>
                    </form>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        @forelse ($availableCourses as $mk)
                            @php
                                $alreadyTaken = in_array($mk->id, $takenIds, true);
                                $primaryJadwal = $mk->jadwals->first();
                            @endphp
                            <div class="p-4 rounded-2xl border {{ $alreadyTaken ? 'bg-indigo-50/40 border-indigo-200' : 'bg-slate-50/70 border-slate-200/70' }} flex flex-col justify-between gap-3">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-mono font-bold text-indigo-600">{{ $mk->kode_mk }} • Sem {{ $mk->semester }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-white border border-slate-200 text-slate-700">{{ $mk->sks }} SKS · {{ $mk->jenis }}</span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 mt-1">{{ $mk->nama_mk }}</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Dosen: {{ $mk->dosen->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Jadwal:
                                        @if ($primaryJadwal)
                                            {{ $primaryJadwal->hari }}, {{ substr($primaryJadwal->jam_mulai, 0, 5) }}-{{ substr($primaryJadwal->jam_selesai, 0, 5) }} ({{ $primaryJadwal->ruangan }})
                                        @else
                                            Belum dijadwalkan
                                        @endif
                                    </p>
                                    <p class="text-[11px] text-slate-400 mt-1">Kuota: {{ $mk->pendaftar_count }} / {{ $mk->kuota }}</p>
                                </div>

                                @if ($alreadyTaken)
                                    <span class="w-full text-center py-2 rounded-xl text-xs font-bold bg-indigo-100 text-indigo-700">Sudah Diambil</span>
                                @else
                                    <form action="{{ route('krs.add-course') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="mata_kuliah_id" value="{{ $mk->id }}">
                                        @if ($primaryJadwal)
                                            <input type="hidden" name="jadwal_id" value="{{ $primaryJadwal->id }}">
                                        @endif
                                        <button type="submit" class="w-full btn btn-primary text-xs py-2">+ Ambil Mata Kuliah</button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <div class="md:col-span-2"><x-empty-state text="Tidak ada mata kuliah yang cocok." /></div>
                        @endforelse
                    </div>
                </div>
            @endif
        @endif

    </div>
</div>
@endsection
