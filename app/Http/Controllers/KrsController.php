<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\TahunAkademik;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function currentMahasiswa(): ?Mahasiswa
    {
        return Mahasiswa::where('email', auth()->user()->email)->first();
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $tahunAktif = TahunAkademik::active();

        // MAHASISWA: Pengisian & Status KRS
        if ($user->isMahasiswa()) {
            $mahasiswa = $this->currentMahasiswa();
            if (! $mahasiswa) {
                return view('krs.mahasiswa', [
                    'mahasiswa' => null,
                    'tahunAktif' => $tahunAktif,
                    'krs' => null,
                    'availableCourses' => collect(),
                    'batasSks' => 24,
                    'riwayatKrs' => collect(),
                ]);
            }

            $krs = $tahunAktif
                ? Krs::firstOrCreate(
                    ['mahasiswa_id' => $mahasiswa->id, 'tahun_akademik_id' => $tahunAktif->id],
                    ['semester' => $mahasiswa->semester_berjalan ?: 1, 'status' => 'draft', 'total_sks' => 0]
                )
                : null;

            if ($krs) {
                $krs->load(['details.mataKuliah.dosen', 'details.jadwal', 'approver']);
            }

            $takenIds = $krs ? $krs->details->pluck('mata_kuliah_id')->toArray() : [];

            $coursesQuery = MataKuliah::with(['dosen', 'jadwals'])
                ->withCount(['krsDetails as pendaftar_count' => function ($q) use ($tahunAktif) {
                    if ($tahunAktif) {
                        $q->whereHas('krs', fn ($k) => $k->where('tahun_akademik_id', $tahunAktif->id));
                    }
                }])
                ->where(function ($q) use ($mahasiswa) {
                    $q->where('prodi', $mahasiswa->jurusan)
                        ->orWhere('prodi', 'Semua Prodi');
                });

            if ($request->filled('q')) {
                $search = $request->q;
                $coursesQuery->where(function ($q) use ($search) {
                    $q->where('kode_mk', 'like', "%{$search}%")
                        ->orWhere('nama_mk', 'like', "%{$search}%");
                });
            }

            if ($request->filled('semester')) {
                $coursesQuery->where('semester', (int) $request->semester);
            }

            $availableCourses = $coursesQuery->orderBy('semester')->orderBy('kode_mk')->get();
            $batasSks = $mahasiswa->batasSks();
            $riwayatKrs = Krs::with('tahunAkademik')
                ->where('mahasiswa_id', $mahasiswa->id)
                ->latest('id')
                ->get();

            return view('krs.mahasiswa', compact(
                'mahasiswa',
                'tahunAktif',
                'krs',
                'availableCourses',
                'takenIds',
                'batasSks',
                'riwayatKrs'
            ));
        }

        // ADMIN / DOSEN PA: Daftar Pengajuan KRS
        $query = Krs::with(['mahasiswa.dosenPa', 'tahunAkademik'])
            ->withCount('details');

        if ($user->isDosen()) {
            $query->whereHas('mahasiswa', fn ($q) => $q->where('dosen_pa_id', $user->id));
        }

        if ($tahunAktif && ! $request->filled('tahun_akademik_id')) {
            $query->where('tahun_akademik_id', $tahunAktif->id);
        } elseif ($request->filled('tahun_akademik_id')) {
            $query->where('tahun_akademik_id', $request->tahun_akademik_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('mahasiswa', fn ($q) =>
                $q->where('nim', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('jurusan', 'like', "%{$search}%")
            );
        }

        $krsList = $query->orderByRaw("CASE status WHEN 'diajukan' THEN 1 WHEN 'draft' THEN 2 WHEN 'ditolak' THEN 3 ELSE 4 END")
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        $tahunAkademiks = TahunAkademik::orderByDesc('kode')->get();

        return view('krs.index', compact('krsList', 'tahunAktif', 'tahunAkademiks'));
    }

    public function addCourse(Request $request)
    {
        abort_unless(auth()->user()->isMahasiswa(), 403);

        $mahasiswa = $this->currentMahasiswa();
        $tahunAktif = TahunAkademik::active();

        if (! $mahasiswa || ! $tahunAktif || ! $tahunAktif->krs_dibuka) {
            return back()->with('error', 'Masa pengisian KRS sedang ditutup atau profil mahasiswa belum terhubung.');
        }

        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'jadwal_id' => 'nullable|exists:jadwals,id',
        ]);

        $krs = Krs::firstOrCreate(
            ['mahasiswa_id' => $mahasiswa->id, 'tahun_akademik_id' => $tahunAktif->id],
            ['semester' => $mahasiswa->semester_berjalan ?: 1, 'status' => 'draft', 'total_sks' => 0]
        );

        if (! in_array($krs->status, ['draft', 'ditolak'], true)) {
            return back()->with('error', 'KRS yang sudah diajukan atau disetujui tidak dapat diubah.');
        }

        if ($krs->details()->where('mata_kuliah_id', $validated['mata_kuliah_id'])->exists()) {
            return back()->with('error', 'Mata kuliah ini sudah ada di KRS Anda.');
        }

        $mk = MataKuliah::with('jadwals')->findOrFail($validated['mata_kuliah_id']);

        // Cek batas SKS
        $currentSks = $krs->recalculateTotalSks();
        $batasSks = $mahasiswa->batasSks();
        if (($currentSks + $mk->sks) > $batasSks) {
            return back()->with('error', "Total SKS melebihi batas maksimal ({$batasSks} SKS).");
        }

        // Cek kuota kelas
        $enrolledCount = KrsDetail::where('mata_kuliah_id', $mk->id)
            ->whereHas('krs', fn ($q) => $q->where('tahun_akademik_id', $tahunAktif->id))
            ->count();
        if ($enrolledCount >= $mk->kuota) {
            return back()->with('error', "Kuota kelas {$mk->nama_mk} sudah penuh ({$mk->kuota} mahasiswa).");
        }

        // Pilih jadwal & cek bentrok dengan jadwal yang sudah diambil
        $jadwal = ! empty($validated['jadwal_id'])
            ? Jadwal::where('id', $validated['jadwal_id'])->where('mata_kuliah_id', $mk->id)->first()
            : $mk->jadwals->first();

        if ($jadwal) {
            $existingDetails = $krs->details()->with(['jadwal', 'mataKuliah'])->get();
            foreach ($existingDetails as $detail) {
                if (! $detail->jadwal) {
                    continue;
                }
                if (
                    $detail->jadwal->hari === $jadwal->hari &&
                    $detail->jadwal->jam_mulai < $jadwal->jam_selesai &&
                    $detail->jadwal->jam_selesai > $jadwal->jam_mulai
                ) {
                    return back()->with(
                        'error',
                        "Jadwal bentrok dengan {$detail->mataKuliah->nama_mk} ({$jadwal->hari}, " .
                        substr($detail->jadwal->jam_mulai, 0, 5) . '-' . substr($detail->jadwal->jam_selesai, 0, 5) . ').'
                    );
                }
            }
        }

        KrsDetail::create([
            'krs_id' => $krs->id,
            'mata_kuliah_id' => $mk->id,
            'jadwal_id' => $jadwal?->id,
        ]);

        if ($krs->status === 'ditolak') {
            $krs->update(['status' => 'draft']);
        }
        $krs->recalculateTotalSks();

        return back()->with('success', "{$mk->kode_mk} - {$mk->nama_mk} ditambahkan ke KRS.");
    }

    public function removeCourse(KrsDetail $krsDetail)
    {
        abort_unless(auth()->user()->isMahasiswa(), 403);

        $mahasiswa = $this->currentMahasiswa();
        $krs = $krsDetail->krs;

        abort_unless($mahasiswa && $krs && $krs->mahasiswa_id === $mahasiswa->id, 403);

        if (! in_array($krs->status, ['draft', 'ditolak'], true)) {
            return back()->with('error', 'KRS yang sudah diajukan atau disetujui tidak dapat diubah.');
        }

        $krsDetail->delete();
        if ($krs->status === 'ditolak') {
            $krs->update(['status' => 'draft']);
        }
        $krs->recalculateTotalSks();

        return back()->with('success', 'Mata kuliah dihapus dari KRS.');
    }

    public function submit()
    {
        abort_unless(auth()->user()->isMahasiswa(), 403);

        $mahasiswa = $this->currentMahasiswa();
        $tahunAktif = TahunAkademik::active();

        if (! $mahasiswa || ! $tahunAktif || ! $tahunAktif->krs_dibuka) {
            return back()->with('error', 'Masa pengisian KRS sedang ditutup.');
        }

        $krs = Krs::where('mahasiswa_id', $mahasiswa->id)
            ->where('tahun_akademik_id', $tahunAktif->id)
            ->firstOrFail();

        if (! in_array($krs->status, ['draft', 'ditolak'], true)) {
            return back()->with('error', 'KRS sudah diajukan.');
        }

        if ($krs->details()->count() === 0) {
            return back()->with('error', 'Pilih minimal 1 mata kuliah sebelum mengajukan KRS.');
        }

        $krs->recalculateTotalSks();
        $krs->update([
            'status' => 'diajukan',
            'submitted_at' => now(),
            'catatan_pa' => null,
        ]);

        return back()->with('success', 'KRS berhasil diajukan ke Dosen Pembimbing Akademik.');
    }

    public function show(Krs $krs)
    {
        $user = auth()->user();
        $krs->load(['mahasiswa.dosenPa', 'tahunAkademik', 'details.mataKuliah.dosen', 'details.jadwal', 'approver']);

        if ($user->isMahasiswa()) {
            $mahasiswa = $this->currentMahasiswa();
            abort_unless($mahasiswa && $krs->mahasiswa_id === $mahasiswa->id, 403);
        } elseif ($user->isDosen()) {
            abort_unless($krs->mahasiswa && $krs->mahasiswa->dosen_pa_id === $user->id, 403);
        } elseif (! $user->isAdmin()) {
            abort(403);
        }

        return view('krs.show', compact('krs'));
    }

    public function approve(Request $request, Krs $krs)
    {
        $user = auth()->user();
        $canApprove = $user->isAdmin() || ($user->isDosen() && $krs->mahasiswa?->dosen_pa_id === $user->id);
        abort_unless($canApprove, 403);

        $krs->recalculateTotalSks();
        $krs->update([
            'status' => 'disetujui',
            'catatan_pa' => $request->input('catatan_pa'),
            'approved_at' => now(),
            'approved_by' => $user->id,
        ]);

        return back()->with('success', "KRS {$krs->mahasiswa->nama} berhasil disetujui.");
    }

    public function reject(Request $request, Krs $krs)
    {
        $user = auth()->user();
        $canReject = $user->isAdmin() || ($user->isDosen() && $krs->mahasiswa?->dosen_pa_id === $user->id);
        abort_unless($canReject, 403);

        $validated = $request->validate([
            'catatan_pa' => 'required|string|max:500',
        ]);

        $krs->update([
            'status' => 'ditolak',
            'catatan_pa' => $validated['catatan_pa'],
            'approved_at' => null,
            'approved_by' => null,
        ]);

        return back()->with('success', "KRS {$krs->mahasiswa->nama} dikembalikan untuk revisi.");
    }

    public function exportPdf(Krs $krs)
    {
        $user = auth()->user();
        $krs->load(['mahasiswa.dosenPa', 'tahunAkademik', 'details.mataKuliah.dosen', 'details.jadwal', 'approver']);

        if ($user->isMahasiswa()) {
            $mahasiswa = $this->currentMahasiswa();
            abort_unless($mahasiswa && $krs->mahasiswa_id === $mahasiswa->id, 403);
        } elseif ($user->isDosen()) {
            abort_unless($krs->mahasiswa && $krs->mahasiswa->dosen_pa_id === $user->id, 403);
        } elseif (! $user->isAdmin()) {
            abort(403);
        }

        $pdf = Pdf::loadView('krs.pdf', compact('krs'));

        return $pdf->download('KRS_' . ($krs->mahasiswa->nim ?? 'mahasiswa') . '.pdf');
    }
}
