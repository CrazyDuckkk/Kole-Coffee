<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Blog extends Model
{
    use Sluggable;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'is_published',
        'published_at',
        'created_by',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    // ── Sluggable: auto-generate dari title ──────────────────────
    public function sluggable(): array
    {
        return [
            'slug' => ['source' => 'title', 'onUpdate' => false],
        ];
    }

    // ── Relasi ───────────────────────────────────────────────────
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Scopes ───────────────────────────────────────────────────

    // Hanya artikel yang sudah dipublish dan waktunya sudah lewat
    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)
                 ->where(function (Builder $q) {
                     $q->whereNull('published_at')
                       ->orWhere('published_at', '<=', now());
                 });
    }

    // ── Accessors ────────────────────────────────────────────────

    // URL gambar featured — fallback ke placeholder jika kosong
    public function getFeaturedImageUrlAttribute(): string
    {
        if ($this->featured_image && Storage::disk('public')->exists($this->featured_image)) {
            return asset('storage/' . $this->featured_image);
        }

        return asset('images/blog-placeholder.jpg');
    }

    // Format tanggal tampil: "02 Mei 2026"
    public function getFormattedDateAttribute(): string
    {
        $date = $this->published_at ?? $this->created_at;
        return $date->translatedFormat('d F Y');
    }

    // Estimasi waktu baca berdasarkan panjang content
    public function getReadingTimeAttribute(): string
    {
        $words   = str_word_count(strip_tags($this->content ?? ''));
        $minutes = max(1, (int) ceil($words / 200));
        return $minutes . ' menit baca';
    }
}