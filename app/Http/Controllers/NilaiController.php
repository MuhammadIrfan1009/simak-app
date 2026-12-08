<?php

namespace App\Http\Controllers;

use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\TahunAkademik;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function currentMahasiswa(): ?Mahasiswa
    {
        return Mahasiswa::where('email', auth()->user()->email)->first();
    }

    private function currentUserCanManageNilai(Nilai $nilai): bool
    {
        return auth()->user()->isDosen() && $nilai->mataKuliah && $nilai->mataKuliah->user_id === auth()->id();
    }

    public function index(Request $request)
    {
        $query = Nilai::with(['mahasiswa', 'mataKuliah.dosen']);
        $perPage = in_array((int) $request->get('per_page', 15), [10, 50, 100], true) ? (int) $request->get('per_page', 15) : 15;

        if (auth()->user()->isDosen()) {
            $query->whereHas('mataKuliah', fn ($subQuery) => $subQuery->where('user_id', auth()->id()));
        } elseif (auth()->user()->isMahasiswa()) {
            $mahasiswa = $this->currentMahasiswa();
            if (! $mahasiswa) {
                abort(403, 'Mahasiswa tidak ditemukan.');
            }
            $query->where('mahasiswa_id', $mahasiswa->id);
        }

        if ($request->filled('mata_kuliah_id')) {
            $query->where('mata_kuliah_id', $request->mata_kuliah_id);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($subQuery) use ($search) {
                $subQuery->whereHas('mahasiswa', fn ($q) =>
                    $q->where('nim', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                )->orWhereHas('mataKuliah', fn ($q) =>
                    $q->where('kode_mk', 'like', "%{$search}%")
                        ->orWhere('nama_mk', 'like', "%{$search}%")
                        ->orWhereHas('dosen', fn ($dosen) => $dosen->where('name', 'like', "%{$search}%"))
                );
            });
        }

        $nilais = $query->latest()->paginate($perPage)->withQueryString();
        $mataKuliahs = auth()->user()->isDosen()
            ? MataKuliah::where('user_id', auth()->id())->orderBy('kode_mk')->get()
            : MataKuliah::orderBy('kode_mk')->get();

        return view('nilai.index', compact('nilais', 'perPage', 'mataKuliahs'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isDosen(), 403);

        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        $mataKuliahs = MataKuliah::where('user_id', auth()->id())->with('dosen')->orderBy('kode_mk')->get();
        $namaDosen = auth()->user()->name;
        $tahunAktif = TahunAkademik::active();

        return view('nilai.create', compact('mahasiswas', 'mataKuliahs', 'namaDosen', 'tahunAktif'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isDosen(), 403);

        $validated = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'semester' => 'required|integer|min:1|max:14',
            'tahun_akademik' => 'required|string|max:50',
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        $mataKuliah = MataKuliah::where('id', $validated['mata_kuliah_id'])
            ->where('user_id', auth()->id())
            ->first();

        abort_unless($mataKuliah, 403);

        $alreadyExists = Nilai::where('mahasiswa_id', $validated['mahasiswa_id'])
            ->where('mata_kuliah_id', $validated['mata_kuliah_id'])
            ->where('semester', $validated['semester'])
            ->exists();

        if ($alreadyExists) {
            return back()->withInput()->withErrors([
                'mahasiswa_id' => 'Nilai mahasiswa untuk mata kuliah dan semester tersebut sudah tercatat. Silakan edit nilai yang ada.',
            ]);
        }

        $nilaiAkhir = Nilai::hitungNilaiAkhir(
            $validated['nilai_tugas'],
            $validated['nilai_uts'],
            $validated['nilai_uas']
        );

        $grade = Nilai::nilaiKeGrade($nilaiAkhir);
        $indeks = Nilai::gradeToIndeks($grade);

        Nilai::create([
            ...$validated,
            'nilai_akhir' => $nilaiAkhir,
            'grade' => $grade,
            'indeks' => $indeks,
        ]);

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Data nilai berhasil ditambahkan.');
    }

    /**
     * Input nilai massal per mata kuliah untuk Dosen.
     */
    public function batchForm(Request $request)
    {
        abort_unless(auth()->user()->isDosen(), 403);

        $mataKuliahs = MataKuliah::where('user_id', auth()->id())->orderBy('kode_mk')->get();
        $selectedMk = $request->filled('mata_kuliah_id')
            ? $mataKuliahs->firstWhere('id', (int) $request->mata_kuliah_id)
            : $mataKuliahs->first();

        $tahunAktif = TahunAkademik::active();
        $rows = collect();

        if ($selectedMk) {
            $krsIds = KrsDetail::where('mata_kuliah_id', $selectedMk->id)
                ->whereHas('krs', fn ($q) => $q->where('status', 'disetujui'))
                ->with('krs')
                ->get()
                ->pluck('krs.mahasiswa_id');

            $existingNilais = Nilai::where('mata_kuliah_id', $selectedMk->id)
                ->get()
                ->keyBy('mahasiswa_id');

            $studentIds = $krsIds->merge($existingNilais->keys())->unique()->filter()->values();
            $students = Mahasiswa::whereIn('id', $studentIds)->orderBy('nim')->get();

            $rows = $students->map(fn ($mhs) => [
                'mahasiswa' => $mhs,
                'nilai' => $existingNilais->get($mhs->id),
            ]);
        }

        return view('nilai.batch', compact('mataKuliahs', 'selectedMk', 'tahunAktif', 'rows'));
    }

    public function batchStore(Request $request)
    {
        abort_unless(auth()->user()->isDosen(), 403);

        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'semester' => 'required|integer|min:1|max:14',
            'tahun_akademik' => 'required|string|max:50',
            'entries' => 'required|array|min:1',
            'entries.*.nilai_tugas' => 'nullable|numeric|min:0|max:100',
            'entries.*.nilai_uts' => 'nullable|numeric|min:0|max:100',
            'entries.*.nilai_uas' => 'nullable|numeric|min:0|max:100',
        ]);

        $mk = MataKuliah::where('id', $validated['mata_kuliah_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $savedCount = 0;
        foreach ($validated['entries'] as $mahasiswaId => $scores) {
            if (
                ! isset($scores['nilai_tugas']) || $scores['nilai_tugas'] === '' ||
                ! isset($scores['nilai_uts']) || $scores['nilai_uts'] === '' ||
                ! isset($scores['nilai_uas']) || $scores['nilai_uas'] === ''
            ) {
                continue;
            }

            $akhir = Nilai::hitungNilaiAkhir(
                (float) $scores['nilai_tugas'],
                (float) $scores['nilai_uts'],
                (float) $scores['nilai_uas']
            );
            $grade = Nilai::nilaiKeGrade($akhir);

            Nilai::updateOrCreate(
                [
                    'mahasiswa_id' => (int) $mahasiswaId,
                    'mata_kuliah_id' => $mk->id,
                    'semester' => (int) $validated['semester'],
                ],
                [
                    'tahun_akademik' => $validated['tahun_akademik'],
                    'nilai_tugas' => $scores['nilai_tugas'],
                    'nilai_uts' => $scores['nilai_uts'],
                    'nilai_uas' => $scores['nilai_uas'],
                    'nilai_akhir' => $akhir,
                    'grade' => $grade,
                    'indeks' => Nilai::gradeToIndeks($grade),
                ]
            );
            $savedCount++;
        }

        return redirect()->route('nilai.index')->with('success', "{$savedCount} data nilai berhasil disimpan.");
    }

    public function show(Nilai $nilai)
    {
        $nilai->load('mahasiswa', 'mataKuliah.dosen');

        if (auth()->user()->isAdmin()) {
            return view('nilai.show', compact('nilai'));
        }

        if (auth()->user()->isDosen() && $this->currentUserCanManageNilai($nilai)) {
            return view('nilai.show', compact('nilai'));
        }

        if (auth()->user()->isMahasiswa()) {
            $mahasiswa = $this->currentMahasiswa();
            if ($mahasiswa && $nilai->mahasiswa_id === $mahasiswa->id) {
                return view('nilai.show', compact('nilai'));
            }
        }

        abort(403, 'Unauthorized');
    }

    public function edit(Nilai $nilai)
    {
        abort_unless($this->currentUserCanManageNilai($nilai), 403);

        $mataKuliahs = MataKuliah::where('user_id', auth()->id())->with('dosen')->get();

        return view('nilai.edit', compact('nilai', 'mataKuliahs'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        abort_unless($this->currentUserCanManageNilai($nilai), 403);

        $validated = $request->validate([
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        $nilaiAkhir = Nilai::hitungNilaiAkhir(
            $validated['nilai_tugas'],
            $validated['nilai_uts'],
            $validated['nilai_uas']
        );

        $grade = Nilai::nilaiKeGrade($nilaiAkhir);
        $indeks = Nilai::gradeToIndeks($grade);

        $nilai->update([
            ...$validated,
            'nilai_akhir' => $nilaiAkhir,
            'grade' => $grade,
            'indeks' => $indeks,
        ]);

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Data nilai berhasil diperbarui.');
    }

    public function destroy(Nilai $nilai)
    {
        abort_unless($this->currentUserCanManageNilai($nilai), 403);

        $nilai->delete();

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Data nilai berhasil dihapus.');
    }

    public function rekapNilai(Request $request)
    {
        $user = auth()->user();

        if ($user->isMahasiswa()) {
            $mahasiswa = $this->currentMahasiswa();
            if (! $mahasiswa) {
                abort(403, 'Mahasiswa tidak ditemukan.');
            }

            $availableSemesters = $mahasiswa->nilais()
                ->pluck('semester')
                ->filter(fn ($s) => is_numeric($s))
                ->unique()
                ->sort()
                ->values();

            $selectedSemester = $request->filled('semester')
                ? (int) $request->semester
                : ($availableSemesters->last() ?? 1);

            $request->merge([
                'mahasiswa_id' => $mahasiswa->id,
                'semester' => $selectedSemester,
            ]);

            $nilais = $mahasiswa->nilais()
                ->where('semester', $selectedSemester)
                ->with('mataKuliah.dosen')
                ->get();

            $totalBobot = $nilais->sum(fn ($n) => ($n->indeks ?? 0) * ($n->mataKuliah->sks ?? 0));
            $totalSks = $nilais->sum(fn ($n) => $n->mataKuliah->sks ?? 0);
            $ip = $totalSks ? round($totalBobot / $totalSks, 2) : 0.00;

            $allNilais = $mahasiswa->nilais()->with('mataKuliah')->get();
            $totalBobotAll = $allNilais->sum(fn ($n) => ($n->indeks ?? 0) * ($n->mataKuliah->sks ?? 0));
            $totalSksAll = $allNilais->sum(fn ($n) => $n->mataKuliah->sks ?? 0);
            $ipk = $totalSksAll ? round($totalBobotAll / $totalSksAll, 2) : 0.00;

            return view('nilai.rekap', compact(
                'mahasiswa',
                'nilais',
                'ip',
                'totalSks',
                'ipk',
                'totalSksAll',
                'request',
                'availableSemesters'
            ));
        }

        $mahasiswasQuery = Mahasiswa::orderBy('nama');
        if ($user->isDosen()) {
            $mahasiswasQuery->where(function ($q) use ($user) {
                $q->where('dosen_pa_id', $user->id)
                    ->orWhereHas('nilais.mataKuliah', fn ($sub) => $sub->where('user_id', $user->id));
            });
        }
        $mahasiswas = $mahasiswasQuery->get();

        if (! $request->filled('mahasiswa_id') || ! $request->filled('semester')) {
            return view('nilai.rekap_form', compact('mahasiswas'));
        }

        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'semester' => 'required|integer|min:1|max:14',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($request->mahasiswa_id);

        if ($user->isDosen()) {
            $hasAccess = $mahasiswa->dosen_pa_id === $user->id ||
                $mahasiswa->nilais()->whereHas('mataKuliah', fn ($query) => $query->where('user_id', $user->id))->exists();

            abort_unless($hasAccess, 403);
        }

        $nilais = $mahasiswa->nilais()
            ->where('semester', $request->semester)
            ->when($user->isDosen() && $mahasiswa->dosen_pa_id !== $user->id, fn ($query) =>
                $query->whereHas('mataKuliah', fn ($subQuery) => $subQuery->where('user_id', $user->id))
            )
            ->with('mataKuliah.dosen')
            ->get();

        $totalBobot = $nilais->sum(fn ($n) => ($n->indeks ?? 0) * ($n->mataKuliah->sks ?? 0));
        $totalSks = $nilais->sum(fn ($n) => $n->mataKuliah->sks ?? 0);
        $ip = $totalSks ? round($totalBobot / $totalSks, 2) : 0.00;

        $allNilais = $mahasiswa->nilais()
            ->when($user->isDosen() && $mahasiswa->dosen_pa_id !== $user->id, fn ($query) =>
                $query->whereHas('mataKuliah', fn ($subQuery) => $subQuery->where('user_id', $user->id))
            )
            ->with('mataKuliah')
            ->get();

        $totalBobotAll = $allNilais->sum(fn ($n) => ($n->indeks ?? 0) * ($n->mataKuliah->sks ?? 0));
        $totalSksAll = $allNilais->sum(fn ($n) => $n->mataKuliah->sks ?? 0);
        $ipk = $totalSksAll ? round($totalBobotAll / $totalSksAll, 2) : 0.00;

        $availableSemesters = $allNilais->pluck('semester')->filter()->unique()->sort()->values();

        return view(
            'nilai.rekap',
            compact('mahasiswa', 'nilais', 'ip', 'totalSks', 'ipk', 'totalSksAll', 'request', 'availableSemesters')
        );
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'semester' => 'required|integer',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($request->mahasiswa_id);

        if (auth()->user()->isDosen()) {
            $hasAccess = $mahasiswa->dosen_pa_id === auth()->id() ||
                $mahasiswa->nilais()->whereHas('mataKuliah', fn ($query) => $query->where('user_id', auth()->id()))->exists();

            abort_unless($hasAccess, 403);
        }

        if (auth()->user()->isMahasiswa()) {
            $current = $this->currentMahasiswa();
            if (! $current || $current->id !== $mahasiswa->id) {
                abort(403, 'Unauthorized');
            }
        }

        $nilais = $mahasiswa->nilais()
            ->where('semester', $request->semester)
            ->when(auth()->user()->isDosen() && $mahasiswa->dosen_pa_id !== auth()->id(), fn ($query) =>
                $query->whereHas('mataKuliah', fn ($subQuery) => $subQuery->where('user_id', auth()->id()))
            )
            ->with('mataKuliah')
            ->get();

        $totalBobot = $nilais->sum(fn ($n) => ($n->indeks ?? 0) * ($n->mataKuliah->sks ?? 0));
        $totalSks = $nilais->sum(fn ($n) => $n->mataKuliah->sks ?? 0);
        $ip = $totalSks ? round($totalBobot / $totalSks, 2) : 0.00;
        $semester = $request->semester;

        $pdf = Pdf::loadView(
            'nilai.pdf',
            compact('mahasiswa', 'nilais', 'ip', 'totalSks', 'semester')
        );

        return $pdf->download('KHS_Semester_' . $semester . '_' . $mahasiswa->nim . '.pdf');
    }

    public function transkripPdf(Request $request)
    {
        $mahasiswaId = auth()->user()->isMahasiswa()
            ? $this->currentMahasiswa()?->id
            : $request->input('mahasiswa_id');

        abort_unless($mahasiswaId, 403);
        $mahasiswa = Mahasiswa::with('dosenPa')->findOrFail($mahasiswaId);

        if (auth()->user()->isDosen()) {
            $hasAccess = $mahasiswa->dosen_pa_id === auth()->id() ||
                $mahasiswa->nilais()->whereHas('mataKuliah', fn ($q) => $q->where('user_id', auth()->id()))->exists();
            abort_unless($hasAccess, 403);
        }

        $nilais = $mahasiswa->nilais()
            ->with('mataKuliah')
            ->orderBy('semester')
            ->get();

        $totalBobot = $nilais->sum(fn ($n) => ($n->indeks ?? 0) * ($n->mataKuliah->sks ?? 0));
        $totalSks = $nilais->sum(fn ($n) => $n->mataKuliah->sks ?? 0);
        $ipk = $totalSks ? round($totalBobot / $totalSks, 2) : 0.00;
        $predikat = Nilai::predikatIpk($ipk);

        $pdf = Pdf::loadView(
            'nilai.transkrip_pdf',
            compact('mahasiswa', 'nilais', 'ipk', 'totalSks', 'totalBobot', 'predikat')
        );

        return $pdf->download('Transkrip_Akademik_' . $mahasiswa->nim . '.pdf');
    }
}
