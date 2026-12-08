<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KHS — {{ $mahasiswa->nama }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #1e293b; padding: 16px; }
        .header { text-align: center; border-bottom: 3px solid #4F46E5; padding-bottom: 12px; margin-bottom: 18px; }
        .header h1 { font-size: 16px; color: #4F46E5; margin-bottom: 3px; }
        .header p { font-size: 11px; color: #64748b; }
        .info { width: 100%; margin-bottom: 16px; }
        .info td { padding: 3px 4px; }
        table.nilai { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        table.nilai th, table.nilai td { padding: 7px 6px; border: 1px solid #cbd5e1; }
        table.nilai th { background-color: #4F46E5; color: #fff; font-size: 10px; text-transform: uppercase; }
        td.center { text-align: center; }
        .summary { background-color: #f8fafc; border: 1px solid #cbd5e1; padding: 10px 14px; margin-bottom: 24px; }
        .summary p { margin: 4px 0; }
        .footer { text-align: right; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>KARTU HASIL STUDI (KHS)</h1>
        <p>Sistem Informasi Manajemen Akademik (SIMAK) · Semester {{ $semester ?? '-' }}</p>
    </div>

    <table class="info">
        <tr>
            <td><strong>Nama Mahasiswa:</strong> {{ $mahasiswa->nama }}</td>
            <td><strong>NIM:</strong> {{ $mahasiswa->nim }}</td>
        </tr>
        <tr>
            <td><strong>Program Studi:</strong> {{ $mahasiswa->jurusan }}</td>
            <td><strong>Angkatan:</strong> {{ $mahasiswa->angkatan }}</td>
        </tr>
    </table>

    <table class="nilai">
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th class="center">SKS</th>
                <th class="center">Tugas</th>
                <th class="center">UTS</th>
                <th class="center">UAS</th>
                <th class="center">Akhir</th>
                <th class="center">Grade</th>
                <th class="center">Indeks</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($nilais as $i => $nilai)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $nilai->mataKuliah->kode_mk ?? '-' }}</td>
                    <td>{{ $nilai->mataKuliah->nama_mk ?? '-' }}</td>
                    <td class="center">{{ $nilai->mataKuliah->sks ?? 0 }}</td>
                    <td class="center">{{ number_format($nilai->nilai_tugas, 1) }}</td>
                    <td class="center">{{ number_format($nilai->nilai_uts, 1) }}</td>
                    <td class="center">{{ number_format($nilai->nilai_uas, 1) }}</td>
                    <td class="center"><strong>{{ number_format($nilai->nilai_akhir, 2) }}</strong></td>
                    <td class="center"><strong>{{ $nilai->grade }}</strong></td>
                    <td class="center">{{ number_format($nilai->indeks ?? 0, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="10" class="center">Belum ada data nilai pada semester ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <p><strong>Total SKS Semester:</strong> {{ $totalSks ?? 0 }} SKS</p>
        <p><strong>Indeks Prestasi Semester (IPS):</strong> {{ number_format($ip ?? 0, 2) }}</p>
    </div>

    <div class="footer">
        <p>Dicetak oleh SIMAK pada {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>
</body>
</html>
