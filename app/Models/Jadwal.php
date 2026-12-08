<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $fillable = [
        'mata_kuliah_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruangan',
        'kelas',
        'tahun_akademik_id',
    ];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class);
    }

    /**
     * Cek apakah jadwal bentrok dengan ruangan atau jadwal dosen pada hari dan jam yang sama.
     */
    public static function findConflicts(
        string $hari,
        string $jamMulai,
        string $jamSelesai,
        string $ruangan,
        int $mataKuliahId,
        ?int $ignoreJadwalId = null
    ): array {
        $start = strlen($jamMulai) === 5 ? $jamMulai . ':00' : $jamMulai;
        $end = strlen($jamSelesai) === 5 ? $jamSelesai . ':00' : $jamSelesai;

        $mk = MataKuliah::find($mataKuliahId);
        $dosenId = $mk?->user_id;

        $baseQuery = static::with('mataKuliah.dosen')
            ->where('hari', $hari)
            ->when($ignoreJadwalId, fn ($q) => $q->where('id', '!=', $ignoreJadwalId))
            ->where('jam_mulai', '<', $end)
            ->where('jam_selesai', '>', $start);

        $roomConflict = (clone $baseQuery)
            ->whereRaw('LOWER(ruangan) = ?', [strtolower(trim($ruangan))])
            ->first();

        $dosenConflict = $dosenId
            ? (clone $baseQuery)
                ->whereHas('mataKuliah', fn ($q) => $q->where('user_id', $dosenId))
                ->first()
            : null;

        return [
            'room' => $roomConflict,
            'dosen' => $dosenConflict,
        ];
    }
}
