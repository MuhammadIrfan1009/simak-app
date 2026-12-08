<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function currentMahasiswa(): ?Mahasiswa
    {
        return Mahasiswa::where('email', auth()->user()->email)->first();
    }

    private function currentUserCanViewJadwal(Jadwal $jadwal): bool
    {
        if (auth()->user()->isAdmin()) {
            return true;
        }

        if (auth()->user()->isDosen()) {
            return $jadwal->mataKuliah && $jadwal->mataKuliah->user_id === auth()->id();
        }

        if (auth()->user()->isMahasiswa()) {
            $mahasiswa = $this->currentMahasiswa();
            if (! $mahasiswa) {
                return false;
            }

            $inNilai = $jadwal->mataKuliah->nilais()->where('mahasiswa_id', $mahasiswa->id)->exists();
            $inKrs = KrsDetail::where('mata_kuliah_id', $jadwal->mata_kuliah_id)
                ->whereHas('krs', fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id)->where('status', 'disetujui'))
                ->exists();

            return $inNilai || $inKrs;
        }

        return false;
    }

    public function index(Request $request)
    {
        $query = Jadwal::with(['mataKuliah.dosen', 'tahunAkademik']);
        $perPage = in_array((int) $request->get('per_page', 10), [10, 50, 100], true) ? (int) $request->get('per_page', 10) : 10;
        $sortBy = in_array($request->get('sort'), ['hari', 'ruangan', 'jam_mulai', 'jam_selesai'], true) ? $request->get('sort') : 'hari';
        $sortDirection = $request->get('direction') === 'desc' ? 'desc' : 'asc';

        if (auth()->user()->isDosen()) {
            $query->whereHas('mataKuliah', fn ($subQuery) => $subQuery->where('user_id', auth()->id()));
        } elseif (auth()->user()->isMahasiswa()) {
            $mahasiswa = $this->currentMahasiswa();
            if (! $mahasiswa) {
                abort(403, 'Mahasiswa tidak ditemukan.');
            }

            $query->where(function ($sub) use ($mahasiswa) {
                $sub->whereHas('mataKuliah.nilais', fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id))
                    ->orWhereHas('mataKuliah.krsDetails.krs', fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id)->where('status', 'disetujui'));
            });
        }

        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('hari', 'like', "%{$search}%")
                    ->orWhere('ruangan', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhereHas('mataKuliah', fn ($builder) =>
                        $builder->where('kode_mk', 'like', "%{$search}%")
                            ->orWhere('nama_mk', 'like', "%{$search}%")
                            ->orWhereHas('dosen', fn ($dosen) => $dosen->where('name', 'like', "%{$search}%"))
                    );
            });
        }

        $jadwals = $query->orderBy($sortBy, $sortDirection)->orderBy('jam_mulai')->paginate($perPage)->withQueryString();

        return view('jadwal.index', compact('jadwals', 'perPage', 'sortBy', 'sortDirection'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $mataKuliahs = MataKuliah::with('dosen')->orderBy('kode_mk')->get();
        $tahunAkademiks = TahunAkademik::orderByDesc('kode')->get();

        return view('jadwal.create', compact('mataKuliahs', 'tahunAkademiks'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'required|string|max:100',
            'kelas' => 'nullable|string|max:10',
            'tahun_akademik_id' => 'nullable|exists:tahun_akademiks,id',
        ]);

        $conflicts = Jadwal::findConflicts(
            $validated['hari'],
            $validated['jam_mulai'],
            $validated['jam_selesai'],
            $validated['ruangan'],
            (int) $validated['mata_kuliah_id']
        );

        if ($conflicts['room']) {
            $c = $conflicts['room'];
            return back()->withInput()->withErrors([
                'ruangan' => "Ruangan {$c->ruangan} sudah dipakai {$c->mataKuliah->nama_mk} pada {$c->hari} (" . substr($c->jam_mulai, 0, 5) . '-' . substr($c->jam_selesai, 0, 5) . ').',
            ]);
        }

        if ($conflicts['dosen']) {
            $c = $conflicts['dosen'];
            return back()->withInput()->withErrors([
                'jam_mulai' => "Dosen pengampu bentrok dengan kelas {$c->mataKuliah->nama_mk} pada {$c->hari} (" . substr($c->jam_mulai, 0, 5) . '-' . substr($c->jam_selesai, 0, 5) . ').',
            ]);
        }

        Jadwal::create([
            ...$validated,
            'kelas' => $validated['kelas'] ?? 'A',
            'tahun_akademik_id' => $validated['tahun_akademik_id'] ?? TahunAkademik::active()?->id,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function show(Jadwal $jadwal)
    {
        $jadwal->load(['mataKuliah.dosen', 'tahunAkademik']);

        if (! $this->currentUserCanViewJadwal($jadwal)) {
            abort(403, 'Unauthorized');
        }

        return view('jadwal.show', compact('jadwal'));
    }

    public function edit(Jadwal $jadwal)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $mataKuliahs = MataKuliah::with('dosen')->orderBy('kode_mk')->get();
        $tahunAkademiks = TahunAkademik::orderByDesc('kode')->get();

        return view('jadwal.edit', compact('jadwal', 'mataKuliahs', 'tahunAkademiks'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'required|string|max:100',
            'kelas' => 'nullable|string|max:10',
            'tahun_akademik_id' => 'nullable|exists:tahun_akademiks,id',
        ]);

        $conflicts = Jadwal::findConflicts(
            $validated['hari'],
            $validated['jam_mulai'],
            $validated['jam_selesai'],
            $validated['ruangan'],
            (int) $validated['mata_kuliah_id'],
            $jadwal->id
        );

        if ($conflicts['room']) {
            $c = $conflicts['room'];
            return back()->withInput()->withErrors([
                'ruangan' => "Ruangan {$c->ruangan} sudah dipakai {$c->mataKuliah->nama_mk} pada {$c->hari} (" . substr($c->jam_mulai, 0, 5) . '-' . substr($c->jam_selesai, 0, 5) . ').',
            ]);
        }

        if ($conflicts['dosen']) {
            $c = $conflicts['dosen'];
            return back()->withInput()->withErrors([
                'jam_mulai' => "Dosen pengampu bentrok dengan kelas {$c->mataKuliah->nama_mk} pada {$c->hari} (" . substr($c->jam_mulai, 0, 5) . '-' . substr($c->jam_selesai, 0, 5) . ').',
            ]);
        }

        $jadwal->update([
            ...$validated,
            'kelas' => $validated['kelas'] ?? $jadwal->kelas ?? 'A',
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui');
    }

    public function destroy(Jadwal $jadwal)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $jadwal->forceDelete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus');
    }
}
