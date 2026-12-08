<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\PresensiDetail;
use App\Models\TahunAkademik;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        $tahunAktif = TahunAkademik::active();
        $pengumumans = Pengumuman::forRole($user->role)
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->latest('id')
            ->limit(4)
            ->get();

        // 1. ADMIN DASHBOARD
        if ($user->isAdmin()) {
            $totalMahasiswa = Mahasiswa::count();
            $totalDosen = Dosen::count();
            $totalMataKuliah = MataKuliah::count();
            $totalNilai = Nilai::count();
            $pendingKrsCount = Krs::where('status', 'diajukan')->count();

            $nilaiDistribusi = [
                'A' => Nilai::whereIn('grade', ['A', 'A-'])->count(),
                'B' => Nilai::whereIn('grade', ['B+', 'B', 'B-'])->count(),
                'C' => Nilai::whereIn('grade', ['C+', 'C'])->count(),
                'D' => Nilai::where('grade', 'D')->count(),
                'E' => Nilai::where('grade', 'E')->count(),
            ];

            $nilaiPerJurusan = DB::table('nilais')
                ->join('mahasiswas', 'nilais.mahasiswa_id', '=', 'mahasiswas.id')
                ->whereNull('mahasiswas.deleted_at')
                ->groupBy('mahasiswas.jurusan')
                ->selectRaw('mahasiswas.jurusan, ROUND(AVG(nilais.nilai_akhir), 2) as rata_rata')
                ->get();

            $topMahasiswa = Nilai::with(['mahasiswa', 'mataKuliah'])
                ->whereHas('mahasiswa')
                ->orderByDesc('nilai_akhir')
                ->limit(5)
                ->get();

            return view('dashboard', compact(
                'tahunAktif',
                'pengumumans',
                'totalMahasiswa',
                'totalDosen',
                'totalMataKuliah',
                'totalNilai',
                'pendingKrsCount',
                'nilaiDistribusi',
                'nilaiPerJurusan',
                'topMahasiswa'
            ));
        }

        // 2. DOSEN DASHBOARD
        if ($user->isDosen()) {
            $courses = MataKuliah::where('user_id', $user->id)->get();
            $courseIds = $courses->pluck('id')->toArray();

            $totalSks = $courses->sum('sks');
            $totalMatakuliah = $courses->count();

            $enrolledFromKrs = KrsDetail::whereIn('mata_kuliah_id', $courseIds)
                ->whereHas('krs', fn ($q) => $q->where('status', 'disetujui'))
                ->join('krs', 'krs_details.krs_id', '=', 'krs.id')
                ->pluck('krs.mahasiswa_id');

            $enrolledFromNilai = Nilai::whereIn('mata_kuliah_id', $courseIds)->pluck('mahasiswa_id');
            $totalStudents = $enrolledFromKrs->merge($enrolledFromNilai)->unique()->count();

            $pendingKrsPa = Krs::where('status', 'diajukan')
                ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_pa_id', $user->id))
                ->count();

            $schedules = Jadwal::whereIn('mata_kuliah_id', $courseIds)
                ->with('mataKuliah')
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->get();

            $gradeDistribution = [
                'A' => Nilai::whereIn('mata_kuliah_id', $courseIds)->whereIn('grade', ['A', 'A-'])->count(),
                'B' => Nilai::whereIn('mata_kuliah_id', $courseIds)->whereIn('grade', ['B+', 'B', 'B-'])->count(),
                'C' => Nilai::whereIn('mata_kuliah_id', $courseIds)->whereIn('grade', ['C+', 'C'])->count(),
                'D' => Nilai::whereIn('mata_kuliah_id', $courseIds)->where('grade', 'D')->count(),
                'E' => Nilai::whereIn('mata_kuliah_id', $courseIds)->where('grade', 'E')->count(),
            ];

            $coursesList = DB::table('mata_kuliahs')
                ->where('mata_kuliahs.user_id', $user->id)
                ->leftJoin('nilais', 'mata_kuliahs.id', '=', 'nilais.mata_kuliah_id')
                ->groupBy('mata_kuliahs.id', 'mata_kuliahs.nama_mk', 'mata_kuliahs.kode_mk', 'mata_kuliahs.sks', 'mata_kuliahs.semester')
                ->selectRaw('mata_kuliahs.id, mata_kuliahs.nama_mk, mata_kuliahs.kode_mk, mata_kuliahs.sks, mata_kuliahs.semester, COUNT(DISTINCT nilais.mahasiswa_id) as student_count')
                ->get();

            return view('dashboard', compact(
                'tahunAktif',
                'pengumumans',
                'totalSks',
                'totalMatakuliah',
                'totalStudents',
                'pendingKrsPa',
                'schedules',
                'gradeDistribution',
                'coursesList'
            ));
        }

        // 3. MAHASISWA DASHBOARD
        if ($user->isMahasiswa()) {
            $mahasiswa = Mahasiswa::with('dosenPa')->where('email', $user->email)->first();

            if (! $mahasiswa) {
                return view('dashboard', [
                    'tahunAktif' => $tahunAktif,
                    'pengumumans' => $pengumumans,
                    'mahasiswa' => null,
                    'ipk' => 0.00,
                    'totalSks' => 0,
                    'activeCoursesCount' => 0,
                    'krsAktif' => null,
                    'attendanceRate' => null,
                    'schedules' => collect(),
                    'recentGrades' => collect(),
                ]);
            }

            $nilais = Nilai::where('mahasiswa_id', $mahasiswa->id)
                ->with(['mataKuliah.dosen'])
                ->get();

            $totalSks = $nilais->sum(fn ($n) => (int) ($n->mataKuliah->sks ?? 0));
            $totalBobot = $nilais->sum(fn ($n) => (float) ($n->indeks ?? 0) * (int) ($n->mataKuliah->sks ?? 0));
            $ipk = $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0.00;

            $krsAktif = $tahunAktif
                ? Krs::with('details.mataKuliah')->where('mahasiswa_id', $mahasiswa->id)
                    ->where('tahun_akademik_id', $tahunAktif->id)
                    ->first()
                : null;

            $krsCourseIds = $krsAktif && $krsAktif->status === 'disetujui'
                ? $krsAktif->details->pluck('mata_kuliah_id')->toArray()
                : [];

            $nilaiCourseIds = $nilais->pluck('mata_kuliah_id')->toArray();
            $enrolledCourseIds = ! empty($krsCourseIds) ? $krsCourseIds : $nilaiCourseIds;
            $activeCoursesCount = count(array_unique($enrolledCourseIds));

            $schedules = Jadwal::whereIn('mata_kuliah_id', $enrolledCourseIds)
                ->with('mataKuliah.dosen')
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->get();

            $recentGrades = Nilai::where('mahasiswa_id', $mahasiswa->id)
                ->with('mataKuliah')
                ->latest()
                ->limit(5)
                ->get();

            $totalPresensi = PresensiDetail::where('mahasiswa_id', $mahasiswa->id)->count();
            $hadirCount = PresensiDetail::where('mahasiswa_id', $mahasiswa->id)
                ->whereIn('status', ['hadir', 'izin', 'sakit'])
                ->count();
            $attendanceRate = $totalPresensi > 0 ? round(($hadirCount / $totalPresensi) * 100) : null;

            return view('dashboard', compact(
                'tahunAktif',
                'pengumumans',
                'mahasiswa',
                'ipk',
                'totalSks',
                'activeCoursesCount',
                'krsAktif',
                'attendanceRate',
                'schedules',
                'recentGrades'
            ));
        }

        abort(403, 'User role not defined.');
    }
}
