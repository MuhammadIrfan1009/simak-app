<?php

namespace App\Http\Controllers;

use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class TahunAkademikController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        $tahunAkademiks = TahunAkademik::orderByDesc('kode')->paginate(10);

        return view('tahun-akademik.index', compact('tahunAkademiks'));
    }

    public function create()
    {
        return view('tahun-akademik.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:tahun_akademiks,kode',
            'nama' => 'required|string|max:100',
            'tahun' => 'required|string|max:20',
            'semester_tipe' => 'required|in:Ganjil,Genap,Pendek',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'krs_dibuka' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            TahunAkademik::query()->update(['is_active' => false]);
        }

        TahunAkademik::create([
            ...$validated,
            'is_active' => $isActive,
            'krs_dibuka' => $request->boolean('krs_dibuka'),
        ]);

        return redirect()->route('tahun-akademik.index')->with('success', 'Tahun Akademik berhasil ditambahkan.');
    }

    public function edit(TahunAkademik $tahunAkademik)
    {
        return view('tahun-akademik.edit', compact('tahunAkademik'));
    }

    public function update(Request $request, TahunAkademik $tahunAkademik)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:tahun_akademiks,kode,' . $tahunAkademik->id,
            'nama' => 'required|string|max:100',
            'tahun' => 'required|string|max:20',
            'semester_tipe' => 'required|in:Ganjil,Genap,Pendek',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            TahunAkademik::where('id', '!=', $tahunAkademik->id)->update(['is_active' => false]);
        }

        $tahunAkademik->update([
            ...$validated,
            'is_active' => $isActive,
            'krs_dibuka' => $request->boolean('krs_dibuka'),
        ]);

        return redirect()->route('tahun-akademik.index')->with('success', 'Tahun Akademik berhasil diperbarui.');
    }

    public function activate(TahunAkademik $tahunAkademik)
    {
        TahunAkademik::query()->update(['is_active' => false]);
        $tahunAkademik->update(['is_active' => true]);

        return redirect()->route('tahun-akademik.index')
            ->with('success', "Tahun Akademik {$tahunAkademik->nama} diaktifkan.");
    }

    public function toggleKrs(TahunAkademik $tahunAkademik)
    {
        $tahunAkademik->update(['krs_dibuka' => ! $tahunAkademik->krs_dibuka]);
        $label = $tahunAkademik->krs_dibuka ? 'dibuka' : 'ditutup';

        return redirect()->route('tahun-akademik.index')
            ->with('success', "Pengisian KRS untuk {$tahunAkademik->nama} {$label}.");
    }

    public function destroy(TahunAkademik $tahunAkademik)
    {
        if ($tahunAkademik->is_active) {
            return redirect()->route('tahun-akademik.index')
                ->with('error', 'Tahun Akademik yang sedang aktif tidak dapat dihapus.');
        }

        $tahunAkademik->delete();

        return redirect()->route('tahun-akademik.index')->with('success', 'Tahun Akademik berhasil dihapus.');
    }
}
