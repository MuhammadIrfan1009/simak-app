<?php

namespace App\Http\Controllers;

use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataKuliahController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function currentMahasiswa(): ?Mahasiswa
    {
        return Mahasiswa::where('email', auth()->user()->email)->first();
    }

    private function currentUserCanViewMataKuliah(MataKuliah $mataKuliah): bool
    {
        if (auth()->user()->isAdmin()) {
            return true;
        }

        if (auth()->user()->isDosen()) {
            return $mataKuliah->user_id === auth()->id();
        }

        if (auth()->user()->isMahasiswa()) {
            $mahasiswa = $this->currentMahasiswa();
            if (! $mahasiswa) {
                return false;
            }

            $inNilai = $mataKuliah->nilais()->where('mahasiswa_id', $mahasiswa->id)->exists();
            $inKrs = KrsDetail::where('mata_kuliah_id', $mataKuliah->id)
                ->whereHas('krs', fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id))
                ->exists();

            return $inNilai || $inKrs;
        }

        return false;
    }

    public function index(Request $request)
    {
        $query = MataKuliah::with('dosen');
        $perPage = in_array((int) $request->get('per_page', 10), [10, 50, 100], true) ? (int) $request->get('per_page', 10) : 10;
        $sortBy = in_array($request->get('sort'), ['kode_mk', 'nama_mk', 'sks', 'semester', 'prodi', 'user_id'], true) ? $request->get('sort') : 'nama_mk';
        $sortDirection = $request->get('direction') === 'desc' ? 'desc' : 'asc';

        if (auth()->user()->isDosen()) {
            $query->where('user_id', auth()->id());
        } elseif (auth()->user()->isMahasiswa()) {
            $mahasiswa = $this->currentMahasiswa();
            if (! $mahasiswa) {
                abort(403, 'Mahasiswa tidak ditemukan.');
            }

            $query->where(function ($sub) use ($mahasiswa) {
                $sub->whereHas('nilais', fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id))
                    ->orWhereHas('krsDetails.krs', fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id));
            });
        }

        if ($request->filled('prodi')) {
            $query->where('prodi', $request->prodi);
        }

        if ($request->filled('semester')) {
            $query->where('semester', (int) $request->semester);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('kode_mk', 'like', "%{$search}%")
                    ->orWhere('nama_mk', 'like', "%{$search}%")
                    ->orWhere('semester', 'like', "%{$search}%")
                    ->orWhere('prodi', 'like', "%{$search}%")
                    ->orWhereHas('dosen', fn ($builder) => $builder->where('name', 'like', "%{$search}%"));
            });
        }

        $mataKuliahs = $query->orderBy($sortBy, $sortDirection)->paginate($perPage)->withQueryString();

        return view('mata-kuliah.index', compact('mataKuliahs', 'perPage', 'sortBy', 'sortDirection'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $dosens = User::where('role', 'dosen')->orderBy('name')->get();

        return view('mata-kuliah.create', compact('dosens'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'kode_mk' => 'required|string|max:20|unique:mata_kuliahs,kode_mk',
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'prodi' => 'nullable|string|max:100',
            'jenis' => 'nullable|in:Wajib,Pilihan',
            'kuota' => 'nullable|integer|min:5|max:200',
            'deskripsi' => 'nullable|string',
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', 'dosen')],
        ]);

        MataKuliah::create([
            ...$validated,
            'prodi' => $validated['prodi'] ?? 'Semua Prodi',
            'jenis' => $validated['jenis'] ?? 'Wajib',
            'kuota' => $validated['kuota'] ?? 40,
        ]);

        return redirect()->route('mata-kuliah.index')->with('success', 'Mata Kuliah berhasil ditambahkan');
    }

    public function show(MataKuliah $mataKuliah)
    {
        if (! $this->currentUserCanViewMataKuliah($mataKuliah)) {
            abort(403, 'Unauthorized');
        }

        if (auth()->user()->isMahasiswa()) {
            $currentMahasiswa = $this->currentMahasiswa();
            $mataKuliah->load([
                'dosen',
                'jadwals',
                'nilais' => fn ($query) => $query->where('mahasiswa_id', $currentMahasiswa?->id)->with('mahasiswa'),
            ]);
        } else {
            $mataKuliah->load('dosen', 'jadwals', 'nilais.mahasiswa');
        }

        return view('mata-kuliah.show', compact('mataKuliah'));
    }

    public function edit(MataKuliah $mataKuliah)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $dosens = User::where('role', 'dosen')->orderBy('name')->get();

        return view('mata-kuliah.edit', compact('mataKuliah', 'dosens'));
    }

    public function update(Request $request, MataKuliah $mataKuliah)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'kode_mk' => 'required|string|max:20|unique:mata_kuliahs,kode_mk,' . $mataKuliah->id,
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'prodi' => 'nullable|string|max:100',
            'jenis' => 'nullable|in:Wajib,Pilihan',
            'kuota' => 'nullable|integer|min:5|max:200',
            'deskripsi' => 'nullable|string',
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', 'dosen')],
        ]);

        $mataKuliah->update([
            ...$validated,
            'prodi' => $validated['prodi'] ?? $mataKuliah->prodi ?? 'Semua Prodi',
            'jenis' => $validated['jenis'] ?? $mataKuliah->jenis ?? 'Wajib',
            'kuota' => $validated['kuota'] ?? $mataKuliah->kuota ?? 40,
        ]);

        return redirect()->route('mata-kuliah.index')->with('success', 'Mata Kuliah berhasil diperbarui');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $mataKuliah->forceDelete();

        return redirect()->route('mata-kuliah.index')->with('success', 'Mata Kuliah berhasil dihapus');
    }
}
