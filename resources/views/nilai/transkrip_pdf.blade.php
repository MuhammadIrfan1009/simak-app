<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip Akademik — {{ $mahasiswa->nama }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #1e293b; padding: 16px; }
        .header { text-align: center; border-bottom: 3px solid #0F172A; padding-bottom: 12px; margin-bottom: 16px; }
        .header h1 { font-size: 16px; color: #0F172A; margin-bottom: 3px; }
        .header p { font-size: 11px; color: #64748b; }
        .info { width: 100%; margin-bottom: 14px; }
        .info td { padding: 3px 4px; }
        table.transkrip { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        table.transkrip th, table.transkrip td { padding: 6px; border: 1px solid #cbd5e1; }
        table.transkrip th { background-color: #1E293B; color: #fff; font-size: 10px; text-transform: uppercase; }
        .center { text-align: center; }
        .summary { background-color: #f8fafc; border: 1px solid #cbd5e1; padding: 12px 14px; margin-bottom: 24px; }
        .summary p { margin: 4px 0; }
        .sign { width: 100%; margin-top: 24px; font-size: 11px; }
        .sign td { width: 50%; vertical-align: top; }
    </style>
</head>
<body>
    <div class="header">
        <h1>TRANSKRIP NILAI AKADEMIK</h1>
        <p>Sistem Informasi Manajemen Akademik (SIMAK)</p>
    </div>

    <table class="info">
        <tr>
            <td><strong>Nama:</strong> {{ $mahasiswa->nama }}</td>
            <td><strong>NIM:</strong> {{ $mahasiswa->nim }}</td>
        </tr>
        <tr>
            <td><strong>Program Studi:</strong> {{ $mahasiswa->jurusan }}</td>
            <td><strong>Angkatan:</strong> {{ $mahasiswa->angkatan }}</td>
        </tr>
        <tr>
            <td><strong>Dosen PA:</strong> {{ $mahasiswa->dosenPa->name ?? '-' }}</td>
            <td><strong>Status:</strong> {{ strtoupper($mahasiswa->status ?? 'aktif') }}</td>
        </tr>
    </table>

    <table class="transkrip">
        <thead>
            <tr>
                <th class="center">No</th>
                <th class="center">Sem</th>
                <th>Kode</th>
                <th>Mata Kuliah</th>
                <th class="center">SKS</th>
                <th class="center">Nilai</th>
                <th class="center">Grade</th>
                <th class="center">Indeks</th>
                <th class="center">Mutu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($nilais as $i => $nilai)
                @php
                    $sks = $nilai->mataKuliah->sks ?? 0;
                    $mutu = ($nilai->indeks ?? 0) * $sks;
                @endphp
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td class="center">{{ $nilai->semester }}</td>
                    <td>{{ $nilai->mataKuliah->kode_mk ?? '-' }}</td>
                    <td>{{ $nilai->mataKuliah->nama_mk ?? '-' }}</td>
                    <td class="center">{{ $sks }}</td>
                    <td class="center">{{ number_format($nilai->nilai_akhir, 2) }}</td>
                    <td class="center"><strong>{{ $nilai->grade }}</strong></td>
                    <td class="center">{{ number_format($nilai->indeks ?? 0, 2) }}</td>
                    <td class="center">{{ number_format($mutu, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="center">Belum ada riwayat nilai akademik.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <p><strong>Total SKS Ditempuh:</strong> {{ $totalSks }} SKS</p>
        <p><strong>Total Bobot Mutu:</strong> {{ number_format($totalBobot, 2) }}</p>
        <p><strong>Indeks Prestasi Kumulatif (IPK):</strong> {{ number_format($ipk, 2) }}</p>
        <p><strong>Predikat:</strong> {{ $predikat }}</p>
    </div>

    <table class="sign">
        <tr>
            <td></td>
            <td class="center">
                {{ now()->translatedFormat('d F Y') }}<br>
                Bagian Administrasi Akademik<br><br><br><br>
                <strong>SIMAK Portal Akademik</strong>
            </td>
        </tr>
    </table>
</body>
</html>
