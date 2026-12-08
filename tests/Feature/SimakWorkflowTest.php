<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimakWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_does_not_recommend_admin_email(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertDontSee('admin@simak');
        $response->assertDontSee('gmail');
    }

    public function test_jadwal_rejects_room_and_lecturer_conflicts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $dosen1 = User::factory()->create(['role' => 'dosen']);
        $dosen2 = User::factory()->create(['role' => 'dosen']);

        $mk1 = MataKuliah::create([
            'kode_mk' => 'IF101', 'nama_mk' => 'Algoritma', 'sks' => 3, 'semester' => 1, 'user_id' => $dosen1->id,
        ]);
        $mk2 = MataKuliah::create([
            'kode_mk' => 'IF102', 'nama_mk' => 'Basis Data', 'sks' => 3, 'semester' => 2, 'user_id' => $dosen2->id,
        ]);
        $mk3 = MataKuliah::create([
            'kode_mk' => 'IF103', 'nama_mk' => 'Web Dev', 'sks' => 3, 'semester' => 3, 'user_id' => $dosen1->id,
        ]);

        Jadwal::create([
            'mata_kuliah_id' => $mk1->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:00',
            'ruangan' => 'Ruang A101',
        ]);

        // Room conflict
        $resRoom = $this->actingAs($admin)->post(route('jadwal.store'), [
            'mata_kuliah_id' => $mk2->id,
            'hari' => 'Senin',
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'ruangan' => 'Ruang A101',
        ]);
        $resRoom->assertSessionHasErrors('ruangan');

        // Dosen conflict in different room
        $resDosen = $this->actingAs($admin)->post(route('jadwal.store'), [
            'mata_kuliah_id' => $mk3->id,
            'hari' => 'Senin',
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'ruangan' => 'Ruang B202',
        ]);
        $resDosen->assertSessionHasErrors('jam_mulai');
    }

    public function test_krs_workflow_conflict_check_and_approval(): void
    {
        $ta = TahunAkademik::create([
            'kode' => '20251', 'nama' => '2025/2026 Ganjil', 'tahun' => '2025/2026',
            'semester_tipe' => 'Ganjil', 'is_active' => true, 'krs_dibuka' => true,
        ]);
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mhsUser = User::factory()->create(['role' => 'mahasiswa', 'email' => 'mhs@kampus.ac.id']);
        $mhs = Mahasiswa::create([
            'nim' => '0901', 'nama' => 'Siti', 'email' => 'mhs@kampus.ac.id',
            'jurusan' => 'Informatika', 'angkatan' => '2024', 'dosen_pa_id' => $dosen->id,
        ]);

        $mk1 = MataKuliah::create(['kode_mk' => 'IF101', 'nama_mk' => 'MK 1', 'sks' => 3, 'semester' => 1, 'prodi' => 'Informatika', 'user_id' => $dosen->id]);
        $mk2 = MataKuliah::create(['kode_mk' => 'IF102', 'nama_mk' => 'MK 2', 'sks' => 3, 'semester' => 1, 'prodi' => 'Informatika', 'user_id' => $dosen->id]);

        $j1 = Jadwal::create(['mata_kuliah_id' => $mk1->id, 'hari' => 'Selasa', 'jam_mulai' => '08:00', 'jam_selesai' => '10:00', 'ruangan' => 'R1']);
        $j2 = Jadwal::create(['mata_kuliah_id' => $mk2->id, 'hari' => 'Selasa', 'jam_mulai' => '09:00', 'jam_selesai' => '11:00', 'ruangan' => 'R2']);

        // Add MK 1
        $this->actingAs($mhsUser)->post(route('krs.add-course'), ['mata_kuliah_id' => $mk1->id, 'jadwal_id' => $j1->id])
            ->assertSessionHas('success');

        // MK 2 conflicts in schedule
        $this->actingAs($mhsUser)->post(route('krs.add-course'), ['mata_kuliah_id' => $mk2->id, 'jadwal_id' => $j2->id])
            ->assertSessionHas('error');

        // Submit KRS
        $this->actingAs($mhsUser)->post(route('krs.submit'))->assertSessionHas('success');
        $krs = Krs::first();
        $this->assertSame('diajukan', $krs->status);

        // Dosen PA approves
        $this->actingAs($dosen)->post(route('krs.approve', $krs))->assertSessionHas('success');
        $this->assertSame('disetujui', $krs->fresh()->status);
    }

    public function test_dosen_presensi_and_batch_nilai_workflow(): void
    {
        $ta = TahunAkademik::create([
            'kode' => '20251', 'nama' => '2025/2026 Ganjil', 'tahun' => '2025/2026',
            'semester_tipe' => 'Ganjil', 'is_active' => true, 'krs_dibuka' => true,
        ]);
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mhsUser = User::factory()->create(['role' => 'mahasiswa', 'email' => 'bima@kampus.ac.id']);
        $mhs = Mahasiswa::create([
            'nim' => '0902', 'nama' => 'Bima', 'email' => 'bima@kampus.ac.id',
            'jurusan' => 'Informatika', 'angkatan' => '2024',
        ]);
        $mk = MataKuliah::create(['kode_mk' => 'IF201', 'nama_mk' => 'Struktur Data', 'sks' => 3, 'semester' => 2, 'user_id' => $dosen->id]);

        $this->actingAs($dosen)->post(route('presensi.store'), [
            'mata_kuliah_id' => $mk->id,
            'pertemuan_ke' => 1,
            'tanggal' => now()->toDateString(),
            'materi' => 'Array & Linked List',
            'status' => [$mhs->id => 'hadir'],
        ])->assertRedirect();

        $this->actingAs($mhsUser)->get(route('presensi.index'))
            ->assertOk()
            ->assertSee('100%');

        $this->actingAs($dosen)->post(route('nilai.batch-store'), [
            'mata_kuliah_id' => $mk->id,
            'semester' => 2,
            'tahun_akademik' => $ta->nama,
            'entries' => [
                $mhs->id => ['nilai_tugas' => 90, 'nilai_uts' => 85, 'nilai_uas' => 92],
            ],
        ])->assertRedirect(route('nilai.index'));

        $nilai = Nilai::where('mahasiswa_id', $mhs->id)->first();
        $this->assertNotNull($nilai);
        $this->assertSame('A', $nilai->grade);

        // Mahasiswa KHS & Transkrip
        $this->actingAs($mhsUser)->get(route('nilai.rekap'))->assertOk()->assertSee('Struktur Data');
    }

    public function test_admin_can_create_dosen_with_login_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('dosen.store'), [
            'nidn' => '0099887766',
            'nama' => 'Dr. Citra Dewi',
            'email' => 'citra@kampus.ac.id',
            'prodi' => 'Informatika',
            'status' => 'aktif',
        ])->assertRedirect(route('dosen.index'));

        $this->assertDatabaseHas('dosens', ['nidn' => '0099887766', 'email' => 'citra@kampus.ac.id']);
        $this->assertDatabaseHas('users', ['email' => 'citra@kampus.ac.id', 'role' => 'dosen']);
    }
}
