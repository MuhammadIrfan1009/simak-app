<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\Presensi;
use App\Models\PresensiDetail;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tahun Akademik
        TahunAkademik::updateOrCreate(
            ['kode' => '20242'],
            [
                'nama' => '2024/2025 Genap',
                'tahun' => '2024/2025',
                'semester_tipe' => 'Genap',
                'is_active' => false,
                'krs_dibuka' => false,
                'tanggal_mulai' => '2025-02-01',
                'tanggal_selesai' => '2025-06-30',
            ]
        );

        $taAktif = TahunAkademik::updateOrCreate(
            ['kode' => '20251'],
            [
                'nama' => '2025/2026 Ganjil',
                'tahun' => '2025/2026',
                'semester_tipe' => 'Ganjil',
                'is_active' => true,
                'krs_dibuka' => true,
                'tanggal_mulai' => '2025-09-01',
                'tanggal_selesai' => '2026-01-31',
            ]
        );

        // 2. Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@simak.com'],
            [
                'name' => 'Admin Akademik',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        // 3. Dosen Users & Profiles
        $dosenList = [
            ['name' => 'Dr. Budi Santoso', 'email' => 'budi@simak.com', 'nidn' => '0012088501', 'prodi' => 'Informatika', 'jabatan' => 'Lektor Kepala', 'no_telepon' => '081234560001'],
            ['name' => 'Prof. Ani Wijaya', 'email' => 'ani@simak.com', 'nidn' => '0005047802', 'prodi' => 'Sistem Informasi', 'jabatan' => 'Guru Besar', 'no_telepon' => '081234560002'],
            ['name' => 'Hendra Wijaya, M.T.', 'email' => 'hendra@simak.com', 'nidn' => '0019118803', 'prodi' => 'Teknik Komputer', 'jabatan' => 'Lektor', 'no_telepon' => '081234560003'],
            ['name' => 'Rina Lestari, M.Kom.', 'email' => 'rina@simak.com', 'nidn' => '0024029104', 'prodi' => 'Informatika', 'jabatan' => 'Asisten Ahli', 'no_telepon' => '081234560004'],
        ];

        $dosenUserIds = [];
        foreach ($dosenList as $d) {
            $user = User::updateOrCreate(
                ['email' => $d['email']],
                [
                    'name' => $d['name'],
                    'password' => bcrypt('password'),
                    'role' => 'dosen',
                ]
            );
            $dosenUserIds[] = $user->id;

            Dosen::updateOrCreate(
                ['email' => $d['email']],
                [
                    'user_id' => $user->id,
                    'nidn' => $d['nidn'],
                    'nama' => $d['name'],
                    'prodi' => $d['prodi'],
                    'jabatan' => $d['jabatan'],
                    'no_telepon' => $d['no_telepon'],
                    'status' => 'aktif',
                ]
            );
        }

        // 4. Mahasiswa Demo + Factory Mahasiswa
        $demoMhs = Mahasiswa::updateOrCreate(
            ['nim' => '09031282429001'],
            [
                'nama' => 'Ahmad Fauzan Pratama',
                'email' => 'fauzan@simak.com',
                'jurusan' => 'Informatika',
                'angkatan' => '2024',
                'status' => 'aktif',
                'semester_berjalan' => 3,
                'dosen_pa_id' => $dosenUserIds[0],
                'alamat' => 'Jl. Raya Palembang - Prabumulih KM 32, Indralaya',
                'no_telepon' => '081278901234',
            ]
        );

        User::updateOrCreate(
            ['email' => $demoMhs->email],
            [
                'name' => $demoMhs->nama,
                'password' => bcrypt('password'),
                'role' => 'mahasiswa',
            ]
        );

        if (Mahasiswa::count() < 15) {
            $mahasiswas = Mahasiswa::factory(25)->create();
        } else {
            $mahasiswas = Mahasiswa::all();
        }

        foreach ($mahasiswas as $mhs) {
            if (! $mhs->dosen_pa_id) {
                $mhs->update([
                    'dosen_pa_id' => $dosenUserIds[array_rand($dosenUserIds)],
                    'semester_berjalan' => $mhs->semester_berjalan ?: rand(1, 6),
                ]);
            }

            User::updateOrCreate(
                ['email' => $mhs->email],
                [
                    'name' => $mhs->nama,
                    'password' => bcrypt('password'),
                    'role' => 'mahasiswa',
                ]
            );
        }

        $allMahasiswas = Mahasiswa::all();

        // 5. Mata Kuliah
        $matkuls = [
            ['nama_mk' => 'Algoritma dan Pemrograman', 'kode_mk' => 'IF101', 'sks' => 3, 'semester' => 1, 'prodi' => 'Informatika', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Basis Data', 'kode_mk' => 'IF102', 'sks' => 3, 'semester' => 2, 'prodi' => 'Informatika', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Web Development', 'kode_mk' => 'IF103', 'sks' => 3, 'semester' => 3, 'prodi' => 'Informatika', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Jaringan Komputer', 'kode_mk' => 'IF104', 'sks' => 3, 'semester' => 3, 'prodi' => 'Informatika', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Sistem Operasi', 'kode_mk' => 'IF105', 'sks' => 3, 'semester' => 4, 'prodi' => 'Informatika', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Pemrograman Lanjut', 'kode_mk' => 'IF106', 'sks' => 3, 'semester' => 2, 'prodi' => 'Informatika', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Struktur Data', 'kode_mk' => 'IF201', 'sks' => 3, 'semester' => 2, 'prodi' => 'Informatika', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Rekayasa Perangkat Lunak', 'kode_mk' => 'IF202', 'sks' => 3, 'semester' => 4, 'prodi' => 'Informatika', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Kecerdasan Buatan', 'kode_mk' => 'IF203', 'sks' => 3, 'semester' => 5, 'prodi' => 'Informatika', 'jenis' => 'Pilihan'],
            ['nama_mk' => 'Pemrograman Mobile', 'kode_mk' => 'IF204', 'sks' => 3, 'semester' => 5, 'prodi' => 'Informatika', 'jenis' => 'Pilihan'],
            ['nama_mk' => 'Keamanan Informasi', 'kode_mk' => 'IF205', 'sks' => 3, 'semester' => 6, 'prodi' => 'Informatika', 'jenis' => 'Pilihan'],
            ['nama_mk' => 'Analisis dan Desain Sistem', 'kode_mk' => 'SI101', 'sks' => 3, 'semester' => 3, 'prodi' => 'Sistem Informasi', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Manajemen Proyek TI', 'kode_mk' => 'SI102', 'sks' => 3, 'semester' => 5, 'prodi' => 'Sistem Informasi', 'jenis' => 'Wajib'],
            ['nama_mk' => 'E-Business', 'kode_mk' => 'SI103', 'sks' => 3, 'semester' => 4, 'prodi' => 'Sistem Informasi', 'jenis' => 'Pilihan'],
            ['nama_mk' => 'Arsitektur Enterprise', 'kode_mk' => 'SI104', 'sks' => 3, 'semester' => 6, 'prodi' => 'Sistem Informasi', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Interaksi Manusia dan Komputer', 'kode_mk' => 'TK101', 'sks' => 3, 'semester' => 3, 'prodi' => 'Semua Prodi', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Sistem Tertanam', 'kode_mk' => 'TK102', 'sks' => 4, 'semester' => 5, 'prodi' => 'Teknik Komputer', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Pengantar Teknologi Informasi', 'kode_mk' => 'KU101', 'sks' => 2, 'semester' => 1, 'prodi' => 'Semua Prodi', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Etika Profesi', 'kode_mk' => 'KU102', 'sks' => 2, 'semester' => 4, 'prodi' => 'Semua Prodi', 'jenis' => 'Wajib'],
            ['nama_mk' => 'Kalkulus', 'kode_mk' => 'KU103', 'sks' => 3, 'semester' => 1, 'prodi' => 'Semua Prodi', 'jenis' => 'Wajib'],
        ];

        foreach ($matkuls as $index => $mk) {
            MataKuliah::updateOrCreate(
                ['kode_mk' => $mk['kode_mk']],
                array_merge($mk, [
                    'kuota' => 40,
                    'user_id' => $dosenUserIds[$index % count($dosenUserIds)],
                ])
            );
        }

        $allMataKuliahs = MataKuliah::all();

        // 6. Jadwal (non-conflicting slots)
        Jadwal::query()->delete();
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $ruangans = ['Ruang A101', 'Ruang A102', 'Ruang B201', 'Lab Komputer 1'];
        $waktuOptions = [
            ['08:00:00', '10:30:00'],
            ['10:40:00', '13:10:00'],
            ['13:30:00', '16:00:00'],
        ];

        $slotIndex = 0;
        foreach ($allMataKuliahs as $mk) {
            $hari = $hariList[$slotIndex % count($hariList)];
            $waktu = $waktuOptions[intdiv($slotIndex, count($hariList)) % count($waktuOptions)];
            $ruangan = $ruangans[intdiv($slotIndex, count($hariList) * count($waktuOptions)) % count($ruangans)];

            Jadwal::create([
                'mata_kuliah_id' => $mk->id,
                'hari' => $hari,
                'jam_mulai' => $waktu[0],
                'jam_selesai' => $waktu[1],
                'ruangan' => $ruangan,
                'kelas' => 'A',
                'tahun_akademik_id' => $taAktif->id,
            ]);
            $slotIndex++;
        }

        // 7. Reset & Seed Nilai, KRS, Presensi
        Nilai::query()->delete();
        Krs::query()->delete();
        Presensi::query()->delete();

        $allJadwals = Jadwal::all()->keyBy('mata_kuliah_id');

        foreach ($allMahasiswas as $mhs) {
            // Historical grades (semester 1 & 2)
            $pastCourses = $allMataKuliahs->whereIn('semester', [1, 2])->take(4);
            foreach ($pastCourses as $mk) {
                $t = rand(72, 98);
                $u1 = rand(70, 96);
                $u2 = rand(68, 98);
                $akhir = Nilai::hitungNilaiAkhir($t, $u1, $u2);
                $grade = Nilai::nilaiKeGrade($akhir);

                Nilai::updateOrCreate(
                    [
                        'mahasiswa_id' => $mhs->id,
                        'mata_kuliah_id' => $mk->id,
                        'semester' => $mk->semester,
                    ],
                    [
                        'tahun_akademik' => '2024/2025 Genap',
                        'nilai_tugas' => $t,
                        'nilai_uts' => $u1,
                        'nilai_uas' => $u2,
                        'nilai_akhir' => $akhir,
                        'grade' => $grade,
                        'indeks' => Nilai::gradeToIndeks($grade),
                    ]
                );
            }

            // Active KRS for 2025/2026 Ganjil
            $currentCourses = $allMataKuliahs->where('semester', 3)->take(3);
            if ($currentCourses->isNotEmpty()) {
                $status = ($mhs->id === $demoMhs->id) ? 'disetujui' : (rand(0, 4) === 0 ? 'diajukan' : 'disetujui');
                $krs = Krs::create([
                    'mahasiswa_id' => $mhs->id,
                    'tahun_akademik_id' => $taAktif->id,
                    'semester' => $mhs->semester_berjalan ?: 3,
                    'status' => $status,
                    'total_sks' => $currentCourses->sum('sks'),
                    'submitted_at' => now()->subDays(rand(2, 10)),
                    'approved_at' => $status === 'disetujui' ? now()->subDays(1) : null,
                    'approved_by' => $status === 'disetujui' ? ($mhs->dosen_pa_id ?? $admin->id) : null,
                ]);

                foreach ($currentCourses as $mk) {
                    KrsDetail::create([
                        'krs_id' => $krs->id,
                        'mata_kuliah_id' => $mk->id,
                        'jadwal_id' => $allJadwals[$mk->id]->id ?? null,
                    ]);

                    // Some courses already have initial grades entered
                    if ($status === 'disetujui') {
                        $t = rand(70, 96);
                        $u1 = rand(65, 95);
                        $u2 = rand(65, 95);
                        $akhir = Nilai::hitungNilaiAkhir($t, $u1, $u2);
                        $grade = Nilai::nilaiKeGrade($akhir);

                        Nilai::updateOrCreate(
                            [
                                'mahasiswa_id' => $mhs->id,
                                'mata_kuliah_id' => $mk->id,
                                'semester' => $mk->semester,
                            ],
                            [
                                'tahun_akademik' => $taAktif->nama,
                                'nilai_tugas' => $t,
                                'nilai_uts' => $u1,
                                'nilai_uas' => $u2,
                                'nilai_akhir' => $akhir,
                                'grade' => $grade,
                                'indeks' => Nilai::gradeToIndeks($grade),
                            ]
                        );
                    }
                }
            }
        }

        // 8. Seed sample Presensi for semester 3 courses
        $sampleMks = $allMataKuliahs->where('semester', 3)->take(2);
        foreach ($sampleMks as $mk) {
            $enrolledIds = KrsDetail::where('mata_kuliah_id', $mk->id)
                ->whereHas('krs', fn ($q) => $q->where('tahun_akademik_id', $taAktif->id)->where('status', 'disetujui'))
                ->with('krs')
                ->get()
                ->pluck('krs.mahasiswa_id')
                ->unique();

            for ($p = 1; $p <= 3; $p++) {
                $presensi = Presensi::create([
                    'mata_kuliah_id' => $mk->id,
                    'jadwal_id' => $allJadwals[$mk->id]->id ?? null,
                    'tahun_akademik_id' => $taAktif->id,
                    'pertemuan_ke' => $p,
                    'tanggal' => now()->subWeeks(4 - $p)->toDateString(),
                    'materi' => "Pertemuan {$p}: Pembahasan Materi {$mk->nama_mk}",
                    'created_by' => $mk->user_id,
                ]);

                foreach ($enrolledIds as $mhsId) {
                    PresensiDetail::create([
                        'presensi_id' => $presensi->id,
                        'mahasiswa_id' => $mhsId,
                        'status' => rand(1, 10) === 1 ? 'izin' : 'hadir',
                    ]);
                }
            }
        }

        // 9. Pengumuman Akademik
        Pengumuman::query()->delete();
        Pengumuman::create([
            'judul' => 'Pengisian KRS Semester Ganjil 2025/2026 Dibuka',
            'isi' => 'Mahasiswa diharapkan segera menyusun Kartu Rencana Studi (KRS) melalui menu KRS dan mengajukan persetujuan kepada Dosen Pembimbing Akademik sebelum batas akhir masa pengisian.',
            'kategori' => 'krs',
            'target_role' => 'semua',
            'is_pinned' => true,
            'published_at' => now()->subDays(2),
            'user_id' => $admin->id,
        ]);
        Pengumuman::create([
            'judul' => 'Batas Kehadiran Minimum Perkuliahan 75%',
            'isi' => 'Sesuai peraturan akademik, mahasiswa wajib memenuhi kehadiran minimal 75% dari total pertemuan untuk dapat mengikuti Ujian Akhir Semester (UAS). Pantau persentase kehadiran Anda di menu Presensi.',
            'kategori' => 'akademik',
            'target_role' => 'mahasiswa',
            'is_pinned' => false,
            'published_at' => now()->subDay(),
            'user_id' => $admin->id,
        ]);
        Pengumuman::create([
            'judul' => 'Jadwal Penginputan Nilai Tugas, UTS, dan UAS',
            'isi' => 'Bapak/Ibu Dosen pengampu mata kuliah dapat melakukan penginputan nilai secara satuan maupun per kelas melalui menu Input Nilai.',
            'kategori' => 'ujian',
            'target_role' => 'dosen',
            'is_pinned' => false,
            'published_at' => now(),
            'user_id' => $admin->id,
        ]);
    }
}
