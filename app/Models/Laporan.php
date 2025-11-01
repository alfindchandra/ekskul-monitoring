<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Laporan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'laporans';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'kegiatan_id',
        'pembuat_id',
        'isi_laporan',
        'jumlah_hadir',
        'jumlah_izin',
        'jumlah_sakit',
        'jumlah_alpa',
        'kendala',
        'solusi',
        'catatan_tambahan',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'jumlah_hadir' => 'integer',
        'jumlah_izin' => 'integer',
        'jumlah_sakit' => 'integer',
        'jumlah_alpa' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the kegiatan that owns the laporan.
     */
    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    /**
     * Get the user who created the laporan.
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembuat_id');
    }

    /**
     * Scope untuk filter berdasarkan pembuat
     */
    public function scopeByPembuat($query, $userId)
    {
        return $query->where('pembuat_id', $userId);
    }

    /**
     * Scope untuk filter berdasarkan ekstrakurikuler
     */
    public function scopeByEkstrakurikuler($query, $ekstrakurikulerId)
    {
        return $query->whereHas('kegiatan', function (Builder $q) use ($ekstrakurikulerId) {
            $q->where('ekstrakurikuler_id', $ekstrakurikulerId);
        });
    }

    /**
     * Scope untuk laporan bulan ini
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year);
    }

    /**
     * Scope untuk laporan berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Get total peserta (semua status)
     */
    public function getTotalPesertaAttribute(): int
    {
        return $this->jumlah_hadir + 
               $this->jumlah_izin + 
               $this->jumlah_sakit + 
               $this->jumlah_alpa;
    }

    /**
     * Get persentase kehadiran
     */
    public function getPersentaseKehadiranAttribute(): float
    {
        $total = $this->total_peserta;
        
        if ($total === 0) {
            return 0;
        }

        return round(($this->jumlah_hadir / $total) * 100, 2);
    }

    /**
     * Check if laporan has kendala
     */
    public function hasKendala(): bool
    {
        return !empty($this->kendala);
    }

    /**
     * Check if kehadiran is good (>= 75%)
     */
    public function isKehadiranBaik(): bool
    {
        return $this->persentase_kehadiran >= 75;
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        $colors = [
            'draft' => 'bg-gray-100 text-gray-800',
            'submitted' => 'bg-blue-100 text-blue-800',
            'approved' => 'bg-green-100 text-green-800',
            'revised' => 'bg-yellow-100 text-yellow-800',
            'rejected' => 'bg-red-100 text-red-800',
        ];

        return $colors[$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    /**
     * Get summary of attendance
     */
    public function getAttendanceSummaryAttribute(): array
    {
        return [
            'hadir' => $this->jumlah_hadir,
            'izin' => $this->jumlah_izin,
            'sakit' => $this->jumlah_sakit,
            'alpa' => $this->jumlah_alpa,
            'total' => $this->total_peserta,
            'persentase' => $this->persentase_kehadiran,
        ];
    }

    /**
     * Auto-calculate attendance from kegiatan absensi
     */
    public function calculateAttendanceFromAbsensi(): void
    {
        $absensis = $this->kegiatan->absensis;

        $this->jumlah_hadir = $absensis->where('status', 'hadir')->count();
        $this->jumlah_izin = $absensis->where('status', 'izin')->count();
        $this->jumlah_sakit = $absensis->where('status', 'sakit')->count();
        $this->jumlah_alpa = $absensis->where('status', 'alpa')->count();
    }

    /**
     * Validation rules untuk form
     */
    public static function validationRules(): array
    {
        return [
            'kegiatan_id' => 'required|exists:kegiatans,id',
            'isi_laporan' => 'required|string|min:50',
            'jumlah_hadir' => 'required|integer|min:0',
            'jumlah_izin' => 'nullable|integer|min:0',
            'jumlah_sakit' => 'nullable|integer|min:0',
            'jumlah_alpa' => 'nullable|integer|min:0',
            'kendala' => 'nullable|string|max:1000',
            'solusi' => 'nullable|string|max:1000',
            'catatan_tambahan' => 'nullable|string|max:1000',
            'status' => 'nullable|in:draft,submitted,approved,revised,rejected',
        ];
    }

    /**
     * Boot method untuk auto-set pembuat
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($laporan) {
            if (empty($laporan->pembuat_id)) {
                $laporan->pembuat_id = auth()->id();
            }
            
            if (empty($laporan->status)) {
                $laporan->status = 'draft';
            }
        });
    }
}
