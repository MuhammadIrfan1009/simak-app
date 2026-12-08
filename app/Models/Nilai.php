<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $fillable = [
        'mahasiswa_id',
        'mata_kuliah_id',
        'semester',
        'tahun_akademik',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'grade',
        'indeks',
    ];

    protected $casts = [
        'nilai_tugas' => 'decimal:2',
        'nilai_uts' => 'decimal:2',
        'nilai_uas' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public static function hitungNilaiAkhir($tugas, $uts, $uas): float
    {
        return (0.20 * $tugas) + (0.30 * $uts) + (0.50 * $uas);
    }

    public static function nilaiKeGrade($nilai): string
    {
        return match (true) {
            $nilai >= 86.00 => 'A',
            $nilai >= 80.00 => 'A-',
            $nilai >= 75.00 => 'B+',
            $nilai >= 70.00 => 'B',
            $nilai >= 65.00 => 'B-',
            $nilai >= 60.00 => 'C+',
            $nilai >= 56.00 => 'C',
            $nilai >= 41.00 => 'D',
            default => 'E',
        };
    }

    public static function gradeToIndeks($grade): float
    {
        return match (strtoupper(trim($grade))) {
            'A' => 4.00,
            'A-' => 3.70,
            'B+' => 3.30,
            'B' => 3.00,
            'B-' => 2.70,
            'C+' => 2.30,
            'C' => 2.00,
            'D' => 1.00,
            default => 0.00,
        };
    }

    public static function predikatIpk(float $ipk): string
    {
        return match (true) {
            $ipk >= 3.51 => 'Dengan Pujian (Cum Laude)',
            $ipk >= 3.01 => 'Sangat Memuaskan',
            $ipk >= 2.76 => 'Memuaskan',
            $ipk >= 2.00 => 'Cukup',
            default => 'Perlu Pembinaan',
        };
    }
}
