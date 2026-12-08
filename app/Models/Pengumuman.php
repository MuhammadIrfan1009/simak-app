<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumumans';

    protected $fillable = [
        'judul',
        'isi',
        'kategori',
        'target_role',
        'is_pinned',
        'published_at',
        'user_id',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeForRole($query, string $role)
    {
        if ($role === 'admin') {
            return $query;
        }

        return $query->whereIn('target_role', ['semua', $role]);
    }
}
