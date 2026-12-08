<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DosenController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(Request $request)
    {
        $query = Dosen::with('user')->withCount('mataKuliahs');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($sub) use ($search) {
                $sub->where('nidn', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('prodi', 'like', "%{$search}%");
            });
        }

        $dosens = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn' => 'required|string|max:30|unique:dosens,nidn',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:dosens,email|unique:users,email',
            'prodi' => 'required|in:Informatika,Sistem Informasi,Teknik Komputer',
            'jabatan' => 'nullable|string|max:100',
            'no_telepon' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,cuti,nonaktif',
            'password' => 'nullable|string|min:6',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make(! empty($validated['password']) ? $validated['password'] : 'password'),
                'role' => 'dosen',
            ]);

            Dosen::create([
                'user_id' => $user->id,
                'nidn' => $validated['nidn'],
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'prodi' => $validated['prodi'],
                'jabatan' => $validated['jabatan'] ?? null,
                'no_telepon' => $validated['no_telepon'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()->route('dosen.index')->with('success', 'Dosen dan akun login berhasil ditambahkan.');
    }

    public function show(Dosen $dosen)
    {
        $dosen->load(['user', 'mataKuliahs.jadwals', 'mahasiswaBimbingan']);

        return view('dosen.show', compact('dosen'));
    }

    public function edit(Dosen $dosen)
    {
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nidn' => 'required|string|max:30|unique:dosens,nidn,' . $dosen->id,
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:dosens,email,' . $dosen->id . '|unique:users,email,' . ($dosen->user_id ?? 'NULL'),
            'prodi' => 'required|in:Informatika,Sistem Informasi,Teknik Komputer',
            'jabatan' => 'nullable|string|max:100',
            'no_telepon' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,cuti,nonaktif',
        ]);

        DB::transaction(function () use ($validated, $dosen) {
            $dosen->update($validated);

            if ($dosen->user) {
                $dosen->user->update([
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                ]);
            }
        });

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        DB::transaction(function () use ($dosen) {
            $user = $dosen->user;
            $dosen->delete();
            if ($user) {
                $user->delete();
            }
        });

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus.');
    }
}
