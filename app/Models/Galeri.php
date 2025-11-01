<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Galeri extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'galeris';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'ekstrakurikuler_id',
        'kegiatan_id',
        'judul',
        'deskripsi',
        'file_path',
        'file_name',
        'file_size',
        'tipe',
        'uploaded_by',
        'is_featured',
        'view_count',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'file_size' => 'integer',
        'is_featured' => 'boolean',
        'view_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the ekstrakurikuler that owns the galeri.
     */
    public function ekstrakurikuler(): BelongsTo
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekstrakurikuler_id');
    }

    /**
     * Get the kegiatan that owns the galeri.
     */
    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    /**
     * Get the user who uploaded the file.
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Scope untuk filter berdasarkan tipe
     */
    public function scopeByTipe($query, $tipe)
    {
        return $query->where('tipe', $tipe);
    }

    /**
     * Scope untuk foto only
     */
    public function scopeFoto($query)
    {
        return $query->where('tipe', 'foto');
    }

    /**
     * Scope untuk video only
     */
    public function scopeVideo($query)
    {
        return $query->where('tipe', 'video');
    }

    /**
     * Scope untuk featured items
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope untuk filter berdasarkan ekstrakurikuler
     */
    public function scopeByEkstrakurikuler($query, $ekstrakurikulerId)
    {
        return $query->where('ekstrakurikuler_id', $ekstrakurikulerId);
    }

    /**
     * Scope untuk filter berdasarkan kegiatan
     */
    public function scopeByKegiatan($query, $kegiatanId)
    {
        return $query->where('kegiatan_id', $kegiatanId);
    }

    /**
     * Scope untuk galeri terbaru
     */
    public function scopeLatest($query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Scope untuk galeri terpopuler
     */
    public function scopePopular($query, $limit = 10)
    {
        return $query->orderBy('view_count', 'desc')->limit($limit);
    }

    /**
     * Get full URL of the file
     */
    public function getFileUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }

    /**
     * Get thumbnail URL (for video)
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if ($this->tipe === 'video') {
            // Implement video thumbnail logic here
            // For now, return a default video icon
            return asset('images/video-placeholder.png');
        }

        return $this->file_url;
    }

    /**
     * Get human readable file size
     */
    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        
        if ($bytes === 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $power = floor(log($bytes, 1024));
        
        return round($bytes / pow(1024, $power), 2) . ' ' . $units[$power];
    }

    /**
     * Check if file is an image
     */
    public function isImage(): bool
    {
        return $this->tipe === 'foto';
    }

    /**
     * Check if file is a video
     */
    public function isVideo(): bool
    {
        return $this->tipe === 'video';
    }

    /**
     * Increment view count
     */
    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    /**
     * Get icon based on file type
     */
    public function getIconAttribute(): string
    {
        $icons = [
            'foto' => '📷',
            'video' => '🎥',
        ];

        return $icons[$this->tipe] ?? '📄';
    }

    /**
     * Get badge color based on type
     */
    public function getTypeColorAttribute(): string
    {
        $colors = [
            'foto' => 'bg-blue-100 text-blue-800',
            'video' => 'bg-purple-100 text-purple-800',
        ];

        return $colors[$this->tipe] ?? 'bg-gray-100 text-gray-800';
    }

    /**
     * Delete file from storage when model is deleted
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($galeri) {
            if (empty($galeri->uploaded_by)) {
                $galeri->uploaded_by = auth()->id();
            }
        });

        static::deleting(function ($galeri) {
            if (Storage::disk('public')->exists($galeri->file_path)) {
                Storage::disk('public')->delete($galeri->file_path);
            }
        });
    }

    /**
     * Validation rules untuk form
     */
    public static function validationRules($isUpdate = false): array
    {
        $fileRule = $isUpdate ? 'nullable' : 'required';
        
        return [
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
            'kegiatan_id' => 'nullable|exists:kegiatans,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:1000',
            'file' => $fileRule . '|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi|max:20480', // max 20MB
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Get allowed mime types
     */
    public static function getAllowedMimeTypes(): array
    {
        return [
            'foto' => ['jpg', 'jpeg', 'png', 'gif'],
            'video' => ['mp4', 'mov', 'avi'],
        ];
    }

    /**
     * Determine file type from extension
     */
    public static function determineFileType($extension): string
    {
        $photoExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $videoExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];

        if (in_array(strtolower($extension), $photoExtensions)) {
            return 'foto';
        }

        if (in_array(strtolower($extension), $videoExtensions)) {
            return 'video';
        }

        return 'other';
    }
}