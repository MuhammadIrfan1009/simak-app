<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAkademik extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'tahun',
        'semester_tipe',
        'is_active',
        'krs_dibuka',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'krs_dibuka' => 'boolean',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public static function active(): ?self
    {
        return static::where('is_active', true)->latest('id')->first()
            ?? static::latest('id')->first();
    }

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }

    public function presensis()
    {
        return $this->hasMany(Presensi::class);
    }
}
