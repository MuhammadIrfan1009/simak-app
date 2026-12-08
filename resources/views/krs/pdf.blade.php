<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KRS — {{ $krs->mahasiswa->nama ?? 'Mahasiswa' }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #4F46E5; padding-bottom: 12px; margin-bottom: 18px; }
        .header h1 { font-size: 16px; color: #4F46E5; margin: 0 0 4px; }
        .meta { width: 100%; margin-bottom: 16px; }
        .meta td { padding: 3px 4px; font-size: 11px; }
        table.krs { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.krs th, table.krs td { border: 1px solid #cbd5e1; padding: 7px 8px; font-size: 11px; }
        table.krs th { background: #4F46E5; color: #fff; text-align: left; }
        .center { text-align: center; }
        .footer { margin-top: 30px; width: 100%; }
        .footer td { width: 50%; text-align: center; font-size: 11px; vertical-align: top; }
    </style>
</head>
<body>
    <div class="header">
        <h1>KARTU RENCANA STUDI (KRS)</h1>
        <p>{{ $krs->tahunAkademik->nama ?? '-' }}</p>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Nama Mahasiswa:</strong> {{ $krs->mahasiswa->nama ?? '-' }}</td>
            <td><strong>NIM:</strong> {{ $krs->mahasiswa->nim ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Program Studi:</strong> {{ $krs->mahasiswa->jurusan ?? '-' }}</td>
            <td><strong>Status KRS:</strong> {{ strtoupper($krs->status) }}</td>
        </tr>
        <tr>
            <td><strong>Dosen PA:</strong> {{ $krs->mahasiswa->dosenPa->name ?? '-' }}</td>
            <td><strong>Total SKS:</strong> {{ $krs->total_sks }} SKS</td>
        </tr>
    </table>

    <table class="krs">
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Kode</th>
                <th>Mata Kuliah</th>
                <th class="center">SKS</th>
                <th>Dosen Pengampu</th>
                <th>Jadwal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($krs->details as $i => $detail)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $detail->mataKuliah->kode_mk ?? '-' }}</td>
                    <td>{{ $detail->mataKuliah->nama_mk ?? '-' }}</td>
                    <td class="center">{{ $detail->mataKuliah->sks ?? 0 }}</td>
                    <td>{{ $detail->mataKuliah->dosen->name ?? '-' }}</td>
                    <td>
                        @if ($detail->jadwal)
                            {{ $detail->jadwal->hari }}, {{ substr($detail->jadwal->jam_mulai, 0, 5) }}-{{ substr($detail->jadwal->jam_selesai, 0, 5) }} ({{ $detail->jadwal->ruangan }})
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="footer">
        <tr>
            <td>
                Mengetahui,<br>Dosen Pembimbing Akademik<br><br><br><br>
                <strong>{{ $krs->approver->name ?? $krs->mahasiswa->dosenPa->name ?? '........................' }}</strong>
            </td>
            <td>
                Dicetak {{ now()->translatedFormat('d F Y') }}<br>Mahasiswa<br><br><br><br>
                <strong>{{ $krs->mahasiswa->nama ?? '-' }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>
