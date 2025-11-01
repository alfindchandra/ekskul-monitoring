<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ekstrakurikuler extends Model
{
    protected $fillable = [
        'nama', 'deskripsi', 'pembina_id', 'kategori', 'jadwal', 'tempat', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function pembina(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembina_id');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(Anggota::class);
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    public function kegiatans(): HasMany
    {
        return $this->hasMany(Kegiatan::class);
    }

    public function galeris(): HasMany
    {
        return $this->hasMany(Galeri::class);
    }

    public function anggotaAktif()
    {
        return $this->anggota()->where('status', 'aktif');
    }
}