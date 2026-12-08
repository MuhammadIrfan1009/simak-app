<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mahasiswa extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nim',
        'nama',
        'email',
        'jurusan',
        'angkatan',
        'status',
        'semester_berjalan',
        'dosen_pa_id',
        'alamat',
        'no_telepon',
    ];

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }

    public function dosenPa()
    {
        return $this->belongsTo(User::class, 'dosen_pa_id');
    }

    public function presensiDetails()
    {
        return $this->hasMany(PresensiDetail::class);
    }

    public function rataRataNilai()
    {
        return $this->nilais()->avg('nilai_akhir');
    }

    public function hitungIpk(): float
    {
        $nilais = $this->relationLoaded('nilais')
            ? $this->nilais
            : $this->nilais()->with('mataKuliah')->get();

        $totalSks = $nilais->sum(fn ($n) => (int) ($n->mataKuliah->sks ?? 0));
        if ($totalSks === 0) {
            return 0.00;
        }

        $totalBobot = $nilais->sum(fn ($n) => (float) ($n->indeks ?? 0) * (int) ($n->mataKuliah->sks ?? 0));

        return round($totalBobot / $totalSks, 2);
    }

    /**
     * Batas maksimal SKS berdasarkan IPK/aturan akademik SIMAK standar.
     */
    public function batasSks(): int
    {
        $ipk = $this->hitungIpk();
        if ($this->nilais()->count() === 0) {
            return 22; // Mahasiswa baru / semester awal
        }

        return match (true) {
            $ipk >= 3.00 => 24,
            $ipk >= 2.50 => 21,
            $ipk >= 2.00 => 18,
            default => 15,
        };
    }
}
