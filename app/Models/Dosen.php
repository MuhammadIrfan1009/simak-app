<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nidn',
        'nama',
        'email',
        'prodi',
        'jabatan',
        'no_telepon',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mataKuliahs()
    {
        return $this->hasMany(MataKuliah::class, 'user_id', 'user_id');
    }

    public function mahasiswaBimbingan()
    {
        return $this->hasMany(Mahasiswa::class, 'dosen_pa_id', 'user_id');
    }
}
