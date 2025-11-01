<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'jadwals';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'ekstrakurikuler_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'tempat',
        'keterangan',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the ekstrakurikuler that owns the jadwal.
     */
    public function ekstrakurikuler(): BelongsTo
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekstrakurikuler_id');
    }

    /**
     * Scope untuk jadwal yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk filter berdasarkan hari
     */
    public function scopeByDay($query, $hari)
    {
        return $query->where('hari', $hari);
    }

    /**
     * Scope untuk jadwal hari ini
     */
    public function scopeToday($query)
    {
        $hariIni = now()->locale('id')->dayName;
        return $query->where('hari', $hariIni)->where('is_active', true);
    }

    /**
     * Get formatted time range
     */
    public function getTimeRangeAttribute(): string
    {
        return $this->jam_mulai->format('H:i') . ' - ' . $this->jam_selesai->format('H:i');
    }

    /**
     * Get duration in minutes
     */
    public function getDurationAttribute(): int
    {
        return $this->jam_mulai->diffInMinutes($this->jam_selesai);
    }

    /**
     * Check if jadwal is currently active (hari dan waktu sesuai)
     */
    public function isCurrentlyActive(): bool
    {
        $now = now();
        $hariIni = $now->locale('id')->dayName;
        
        if ($this->hari !== $hariIni || !$this->is_active) {
            return false;
        }

        $currentTime = $now->format('H:i');
        $startTime = $this->jam_mulai->format('H:i');
        $endTime = $this->jam_selesai->format('H:i');

        return $currentTime >= $startTime && $currentTime <= $endTime;
    }

    /**
     * Get badge color based on day
     */
    public function getDayColorAttribute(): string
    {
        $colors = [
            'Senin' => 'bg-red-100 text-red-800',
            'Selasa' => 'bg-orange-100 text-orange-800',
            'Rabu' => 'bg-yellow-100 text-yellow-800',
            'Kamis' => 'bg-green-100 text-green-800',
            'Jumat' => 'bg-blue-100 text-blue-800',
            'Sabtu' => 'bg-indigo-100 text-indigo-800',
            'Minggu' => 'bg-purple-100 text-purple-800',
        ];

        return $colors[$this->hari] ?? 'bg-gray-100 text-gray-800';
    }

    /**
     * Validation rules untuk form
     */
    public static function validationRules(): array
    {
        return [
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'tempat' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ];
    }
}