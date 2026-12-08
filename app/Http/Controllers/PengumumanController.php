<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $query = Pengumuman::with('author')
            ->forRole(auth()->user()->role)
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->latest('id');

        $pengumumans = $query->paginate(10);

        return view('pengumuman.index', compact('pengumumans'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('pengumuman.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'isi' => 'required|string',
            'kategori' => 'required|in:akademik,krs,ujian,umum',
            'target_role' => 'required|in:semua,mahasiswa,dosen',
            'is_pinned' => 'nullable|boolean',
        ]);

        Pengumuman::create([
            ...$validated,
            'is_pinned' => $request->boolean('is_pinned'),
            'published_at' => now(),
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'isi' => 'required|string',
            'kategori' => 'required|in:akademik,krs,ujian,umum',
            'target_role' => 'required|in:semua,mahasiswa,dosen',
            'is_pinned' => 'nullable|boolean',
        ]);

        $pengumuman->update([
            ...$validated,
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $pengumuman->delete();

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
