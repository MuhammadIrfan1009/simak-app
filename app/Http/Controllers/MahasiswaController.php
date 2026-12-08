<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function currentMahasiswa(): ?Mahasiswa
    {
        return Mahasiswa::where('email', auth()->user()->email)->first();
    }

    private function mahasiswaIsTaughtByCurrentDosen(Mahasiswa $mahasiswa): bool
    {
        $teachesViaNilai = $mahasiswa->nilais()
            ->whereHas('mataKuliah', fn ($query) => $query->where('user_id', auth()->id()))
            ->exists();

        $teachesViaKrs = $mahasiswa->krs()
            ->where('status', 'disetujui')
            ->whereHas('details.mataKuliah', fn ($query) => $query->where('user_id', auth()->id()))
            ->exists();

        $isDosenPa = $mahasiswa->dosen_pa_id === auth()->id();

        return $teachesViaNilai || $teachesViaKrs || $isDosenPa;
    }

    public function index(Request $request)
    {
        $query = Mahasiswa::with('dosenPa');
        $perPage = in_array((int) $request->get('per_page', 10), [10, 50, 100], true) ? (int) $request->get('per_page', 10) : 10;
        $sortBy = in_array($request->get('sort'), ['nim', 'nama', 'email', 'jurusan', 'angkatan', 'status'], true) ? $request->get('sort') : 'nama';
        $sortDirection = $request->get('direction') === 'desc' ? 'desc' : 'asc';

        if (auth()->user()->isDosen()) {
            $query->where(function ($q) {
                $q->where('dosen_pa_id', auth()->id())
                    ->orWhereHas('nilais.mataKuliah', fn ($sub) => $sub->where('user_id', auth()->id()))
                    ->orWhereHas('krs', fn ($sub) => $sub->where('status', 'disetujui')
                        ->whereHas('details.mataKuliah', fn ($mk) => $mk->where('user_id', auth()->id())));
            });
        } elseif (auth()->user()->isMahasiswa()) {
            $current = $this->currentMahasiswa();
            if (! $current) {
                abort(403, 'Mahasiswa tidak ditemukan.');
            }
            $query->where('id', $current->id);
        }

        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('nim', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('jurusan', 'like', "%{$search}%");
            });
        }

        $mahasiswas = $query->orderBy($sortBy, $sortDirection)->paginate($perPage)->withQueryString();

        return view('mahasiswa.index', compact('mahasiswas', 'perPage', 'sortBy', 'sortDirection'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $dosens = User::where('role', 'dosen')->orderBy('name')->get();

        return view('mahasiswa.create', compact('dosens'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'nim' => 'required|string|max:30|unique:mahasiswas,nim',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:mahasiswas,email',
            'jurusan' => 'required|in:Informatika,Sistem Informasi,Teknik Komputer',
            'angkatan' => 'required|string|max:10',
            'status' => 'nullable|in:aktif,cuti,lulus,nonaktif',
            'semester_berjalan' => 'nullable|integer|min:1|max:14',
            'dosen_pa_id' => 'nullable|exists:users,id',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
        ]);

        DB::transaction(function () use ($validated, $request) {
            Mahasiswa::create([
                'nim' => $validated['nim'],
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'jurusan' => $validated['jurusan'],
                'angkatan' => $validated['angkatan'],
                'status' => $validated['status'] ?? 'aktif',
                'semester_berjalan' => $validated['semester_berjalan'] ?? 1,
                'dosen_pa_id' => $validated['dosen_pa_id'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'no_telepon' => $validated['no_telepon'] ?? null,
            ]);

            if ($request->boolean('buat_akun', true) && ! User::where('email', $validated['email'])->exists()) {
                User::create([
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                    'password' => Hash::make(! empty($validated['password']) ? $validated['password'] : 'password'),
                    'role' => 'mahasiswa',
                ]);
            }
        });

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    public function show(Request $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('dosenPa');

        if (auth()->user()->isDosen()) {
            if (! $this->mahasiswaIsTaughtByCurrentDosen($mahasiswa)) {
                abort(403, 'Unauthorized');
            }

            $mahasiswa->load(['nilais' => fn ($query) => $query->whereHas('mataKuliah', fn ($q) => $q->where('user_id', auth()->id()))->with('mataKuliah')]);
        } elseif (auth()->user()->isMahasiswa()) {
            $current = $this->currentMahasiswa();
            if (! $current || $current->id !== $mahasiswa->id) {
                abort(403, 'Unauthorized');
            }

            $mahasiswa->load('nilais.mataKuliah');
        } else {
            $mahasiswa->load('nilais.mataKuliah');
        }

        $selectedSemester = $request->input('semester');
        $filteredNilais = $mahasiswa->nilais
            ->when($selectedSemester !== null && $selectedSemester !== '', fn ($collection) => $collection->where('semester', (int) $selectedSemester));

        $semesterSummaries = $filteredNilais
            ->groupBy('semester')
            ->map(function ($items, $semester) {
                $totalSks = $items->sum(fn ($item) => (int) ($item->mataKuliah->sks ?? 0));
                $totalBobot = $items->sum(fn ($item) => ($item->indeks ?? 0) * ($item->mataKuliah->sks ?? 0));
                $ip = $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0.00;

                return [
                    'semester' => (int) $semester,
                    'items' => $items->sortBy('mataKuliah.nama_mk'),
                    'totalSks' => $totalSks,
                    'totalBobot' => $totalBobot,
                    'ip' => $ip,
                    'progress' => $totalSks > 0 ? min(100, (float) ($ip / 4) * 100) : 0,
                ];
            })
            ->sortBy('semester')
            ->values();

        $totalSksAll = $mahasiswa->nilais->sum(fn ($item) => (int) ($item->mataKuliah->sks ?? 0));
        $totalBobotAll = $mahasiswa->nilais->sum(fn ($item) => ($item->indeks ?? 0) * ($item->mataKuliah->sks ?? 0));
        $ipk = $totalSksAll > 0 ? round($totalBobotAll / $totalSksAll, 2) : 0.00;

        $availableSemesters = $mahasiswa->nilais
            ->pluck('semester')
            ->filter(fn ($semester) => is_numeric($semester))
            ->unique()
            ->sort()
            ->values();

        return view('mahasiswa.show', compact('mahasiswa', 'semesterSummaries', 'ipk', 'totalSksAll', 'availableSemesters', 'selectedSemester'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $dosens = User::where('role', 'dosen')->orderBy('name')->get();

        return view('mahasiswa.edit', compact('mahasiswa', 'dosens'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'nim' => 'required|string|max:30|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:mahasiswas,email,' . $mahasiswa->id,
            'jurusan' => 'required|in:Informatika,Sistem Informasi,Teknik Komputer',
            'angkatan' => 'required|string|max:10',
            'status' => 'nullable|in:aktif,cuti,lulus,nonaktif',
            'semester_berjalan' => 'nullable|integer|min:1|max:14',
            'dosen_pa_id' => 'nullable|exists:users,id',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:30',
        ]);

        $oldEmail = $mahasiswa->email;
        $mahasiswa->update([
            ...$validated,
            'status' => $validated['status'] ?? $mahasiswa->status ?? 'aktif',
            'semester_berjalan' => $validated['semester_berjalan'] ?? $mahasiswa->semester_berjalan ?? 1,
        ]);

        $linkedUser = User::where('email', $oldEmail)->where('role', 'mahasiswa')->first();
        if ($linkedUser) {
            $linkedUser->update([
                'name' => $validated['nama'],
                'email' => $validated['email'],
            ]);
        }

        return redirect()->route('mahasiswa.show', $mahasiswa)
            ->with('success', 'Mahasiswa berhasil diperbarui');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $mahasiswa->forceDelete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil dihapus');
    }
}
