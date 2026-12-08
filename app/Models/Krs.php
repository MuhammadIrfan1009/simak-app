<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    use HasFactory;

    protected $table = 'krs';

    protected $fillable = [
        'mahasiswa_id',
        'tahun_akademik_id',
        'semester',
        'status',
        'total_sks',
        'catatan_pa',
        'submitted_at',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class);
    }

    public function details()
    {
        return $this->hasMany(KrsDetail::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function recalculateTotalSks(): int
    {
        $total = $this->details()->with('mataKuliah')->get()
            ->sum(fn ($detail) => (int) ($detail->mataKuliah->sks ?? 0));

        $this->update(['total_sks' => $total]);

        return $total;
    }
}
