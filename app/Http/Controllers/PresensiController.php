<?php

namespace App\Http\Controllers;

use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\Presensi;
use App\Models\PresensiDetail;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresensiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function currentMahasiswa(): ?Mahasiswa
    {
        return Mahasiswa::where('email', auth()->user()->email)->first();
    }

    private function enrolledMahasiswas(MataKuliah $mk, ?TahunAkademik $tahunAktif)
    {
        $krsIds = KrsDetail::where('mata_kuliah_id', $mk->id)
            ->whereHas('krs', function ($q) use ($tahunAktif) {
                $q->where('status', 'disetujui');
                if ($tahunAktif) {
                    $q->where('tahun_akademik_id', $tahunAktif->id);
                }
            })
            ->with('krs')
            ->get()
            ->pluck('krs.mahasiswa_id');

        $nilaiIds = Nilai::where('mata_kuliah_id', $mk->id)->pluck('mahasiswa_id');
        $ids = $krsIds->merge($nilaiIds)->unique()->filter()->values();

        if ($ids->isEmpty()) {
            return Mahasiswa::orderBy('nama')->get();
        }

        return Mahasiswa::whereIn('id', $ids)->orderBy('nama')->get();
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $tahunAktif = TahunAkademik::active();

        // MAHASISWA: Rekap Kehadiran per Mata Kuliah
        if ($user->isMahasiswa()) {
            $mahasiswa = $this->currentMahasiswa();
            if (! $mahasiswa) {
                return view('presensi.mahasiswa', [
                    'mahasiswa' => null,
                    'rekapCourses' => collect(),
                ]);
            }

            $krsCourseIds = KrsDetail::whereHas('krs', fn ($q) =>
                $q->where('mahasiswa_id', $mahasiswa->id)->where('status', 'disetujui')
            )->pluck('mata_kuliah_id');

            $presensiCourseIds = Presensi::whereHas('details', fn ($q) =>
                $q->where('mahasiswa_id', $mahasiswa->id)
            )->pluck('mata_kuliah_id');

            $courseIds = $krsCourseIds->merge($presensiCourseIds)->unique();
            $courses = MataKuliah::with('dosen')->whereIn('id', $courseIds)->orderBy('kode_mk')->get();

            $rekapCourses = $courses->map(function ($mk) use ($mahasiswa) {
                $sessions = Presensi::where('mata_kuliah_id', $mk->id)
                    ->with(['details' => fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id)])
                    ->orderBy('pertemuan_ke')
                    ->get();

                $total = $sessions->count();
                $hadir = 0;
                $izin = 0;
                $sakit = 0;
                $alpa = 0;

                foreach ($sessions as $session) {
                    $st = $session->details->first()?->status;
                    match ($st) {
                        'hadir' => $hadir++,
                        'izin' => $izin++,
                        'sakit' => $sakit++,
                        'alpa' => $alpa++,
                        default => null,
                    };
                }

                $counted = $hadir + $izin + $sakit + $alpa;
                $persen = $counted > 0 ? round((($hadir + $izin + $sakit) / $counted) * 100) : 100;

                return [
                    'mataKuliah' => $mk,
                    'total' => $total,
                    'hadir' => $hadir,
                    'izin' => $izin,
                    'sakit' => $sakit,
                    'alpa' => $alpa,
                    'persen' => $persen,
                    'sessions' => $sessions,
                ];
            });

            return view('presensi.mahasiswa', compact('mahasiswa', 'rekapCourses', 'tahunAktif'));
        }

        // DOSEN / ADMIN: Daftar Pertemuan Presensi
        $query = Presensi::with(['mataKuliah.dosen', 'tahunAkademik'])
            ->withCount([
                'details as hadir_count' => fn ($q) => $q->where('status', 'hadir'),
                'details as total_count',
            ]);

        if ($user->isDosen()) {
            $query->whereHas('mataKuliah', fn ($q) => $q->where('user_id', $user->id));
        }

        if ($request->filled('mata_kuliah_id')) {
            $query->where('mata_kuliah_id', $request->mata_kuliah_id);
        }

        $presensis = $query->orderByDesc('tanggal')->orderByDesc('pertemuan_ke')->paginate(12)->withQueryString();

        $mataKuliahs = $user->isDosen()
            ? MataKuliah::where('user_id', $user->id)->orderBy('kode_mk')->get()
            : MataKuliah::orderBy('kode_mk')->get();

        return view('presensi.index', compact('presensis', 'mataKuliahs', 'tahunAktif'));
    }

    public function create(Request $request)
    {
        abort_unless(auth()->user()->isDosen() || auth()->user()->isAdmin(), 403);

        $user = auth()->user();
        $tahunAktif = TahunAkademik::active();
        $mataKuliahs = $user->isDosen()
            ? MataKuliah::where('user_id', $user->id)->with('jadwals')->orderBy('kode_mk')->get()
            : MataKuliah::with('jadwals')->orderBy('kode_mk')->get();

        $selectedMk = $request->filled('mata_kuliah_id')
            ? $mataKuliahs->firstWhere('id', (int) $request->mata_kuliah_id)
            : $mataKuliahs->first();

        $mahasiswas = $selectedMk ? $this->enrolledMahasiswas($selectedMk, $tahunAktif) : collect();
        $nextPertemuan = $selectedMk
            ? ((int) Presensi::where('mata_kuliah_id', $selectedMk->id)->max('pertemuan_ke') + 1)
            : 1;

        return view('presensi.create', compact('mataKuliahs', 'selectedMk', 'mahasiswas', 'nextPertemuan', 'tahunAktif'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isDosen() || auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'pertemuan_ke' => 'required|integer|min:1|max:32',
            'tanggal' => 'required|date',
            'materi' => 'required|string|max:255',
            'catatan' => 'nullable|string',
            'status' => 'required|array|min:1',
            'status.*' => 'required|in:hadir,izin,sakit,alpa',
        ]);

        $mk = MataKuliah::findOrFail($validated['mata_kuliah_id']);
        if (auth()->user()->isDosen() && $mk->user_id !== auth()->id()) {
            abort(403);
        }

        $tahunAktif = TahunAkademik::active();
        $exists = Presensi::where('mata_kuliah_id', $mk->id)
            ->where('pertemuan_ke', $validated['pertemuan_ke'])
            ->where('tahun_akademik_id', $tahunAktif?->id)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'pertemuan_ke' => "Presensi pertemuan ke-{$validated['pertemuan_ke']} untuk mata kuliah ini sudah tercatat.",
            ]);
        }

        $presensi = DB::transaction(function () use ($validated, $mk, $tahunAktif) {
            $p = Presensi::create([
                'mata_kuliah_id' => $mk->id,
                'jadwal_id' => $mk->jadwals()->first()?->id,
                'tahun_akademik_id' => $tahunAktif?->id,
                'pertemuan_ke' => $validated['pertemuan_ke'],
                'tanggal' => $validated['tanggal'],
                'materi' => $validated['materi'],
                'catatan' => $validated['catatan'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($validated['status'] as $mhsId => $st) {
                PresensiDetail::create([
                    'presensi_id' => $p->id,
                    'mahasiswa_id' => (int) $mhsId,
                    'status' => $st,
                ]);
            }

            return $p;
        });

        return redirect()->route('presensi.show', $presensi)->with('success', 'Presensi pertemuan berhasil disimpan.');
    }

    public function show(Presensi $presensi)
    {
        $user = auth()->user();
        $presensi->load(['mataKuliah.dosen', 'tahunAkademik', 'details.mahasiswa']);

        if ($user->isDosen()) {
            abort_unless($presensi->mataKuliah && $presensi->mataKuliah->user_id === $user->id, 403);
        } elseif (! $user->isAdmin()) {
            abort(403);
        }

        return view('presensi.show', compact('presensi'));
    }

    public function edit(Presensi $presensi)
    {
        $user = auth()->user();
        $presensi->load(['mataKuliah', 'details.mahasiswa']);

        if ($user->isDosen()) {
            abort_unless($presensi->mataKuliah && $presensi->mataKuliah->user_id === $user->id, 403);
        } elseif (! $user->isAdmin()) {
            abort(403);
        }

        return view('presensi.edit', compact('presensi'));
    }

    public function update(Request $request, Presensi $presensi)
    {
        $user = auth()->user();
        if ($user->isDosen()) {
            abort_unless($presensi->mataKuliah && $presensi->mataKuliah->user_id === $user->id, 403);
        } elseif (! $user->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'materi' => 'required|string|max:255',
            'catatan' => 'nullable|string',
            'status' => 'required|array|min:1',
            'status.*' => 'required|in:hadir,izin,sakit,alpa',
        ]);

        DB::transaction(function () use ($validated, $presensi) {
            $presensi->update([
                'tanggal' => $validated['tanggal'],
                'materi' => $validated['materi'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($validated['status'] as $mhsId => $st) {
                PresensiDetail::updateOrCreate(
                    ['presensi_id' => $presensi->id, 'mahasiswa_id' => (int) $mhsId],
                    ['status' => $st]
                );
            }
        });

        return redirect()->route('presensi.show', $presensi)->with('success', 'Presensi berhasil diperbarui.');
    }

    public function destroy(Presensi $presensi)
    {
        $user = auth()->user();
        if ($user->isDosen()) {
            abort_unless($presensi->mataKuliah && $presensi->mataKuliah->user_id === $user->id, 403);
        } elseif (! $user->isAdmin()) {
            abort(403);
        }

        $presensi->delete();

        return redirect()->route('presensi.index')->with('success', 'Data presensi berhasil dihapus.');
    }
}
