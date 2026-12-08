<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'sks',
        'semester',
        'prodi',
        'jenis',
        'kuota',
        'deskripsi',
        'user_id',
    ];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    public function krsDetails()
    {
        return $this->hasMany(KrsDetail::class);
    }

    public function presensis()
    {
        return $this->hasMany(Presensi::class);
    }
}
