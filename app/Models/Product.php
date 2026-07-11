<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\StockMovement;

class Product extends Model
{
    use Sluggable, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'sku',
        'short_description', 'description',
        'product_form_id', 'species_id', 'origin_id', 'process_id', 'roast_level_id',
        'price', 'price_per_kg', 'stock', 'weight_per_unit',
        'is_active', 'is_featured', 'published_at',
        'flavor_notes', 'meta_title', 'meta_description',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'price_per_kg' => 'decimal:2',
        'stock' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    // ── Sluggable ───────────────────────────────────────────────
    public function sluggable(): array
    {
        return [
            'slug' => ['source' => 'name', 'onUpdate' => false],
        ];
    }

    // ── Relasi ──────────────────────────────────────────────────
    public function productForm(): BelongsTo  { return $this->belongsTo(ProductForm::class); }
    public function species(): BelongsTo      { return $this->belongsTo(Species::class); }
    public function origin(): BelongsTo       { return $this->belongsTo(Origin::class); }
    public function process(): BelongsTo      { return $this->belongsTo(Process::class); }
    public function roastLevel(): BelongsTo   { return $this->belongsTo(RoastLevel::class); }
    public function images(): HasMany         { return $this->hasMany(ProductImage::class)->orderBy('sort_order'); }
    public function creator(): BelongsTo      { return $this->belongsTo(User::class, 'created_by'); }
    public function updater(): BelongsTo      { return $this->belongsTo(User::class, 'updated_by'); }
    public function stockMovements(): HasMany { return $this->hasMany(StockMovement::class)->latest(); }

    // ── Scopes ──────────────────────────────────────────────────
    public function scopeActive(Builder $q)              { return $q->where('is_active', true); }
    public function scopeFeatured(Builder $q)            { return $q->where('is_featured', true); }
    public function scopeOfForm(Builder $q, string $slug){ return $q->whereHas('productForm', fn($q) => $q->where('slug', $slug)); }

    // ── Accessors ───────────────────────────────────────────────
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getStockStatusAttribute(): string
    {
        if ((float) $this->stock <= 0) {
            return 'habis';
        }

        if ((float) $this->stock < 10) {
            return 'terbatas';
        }

        return 'tersedia';
    }

    public function getMainImageAttribute(): ?ProductImage
    {
        return $this->images->firstWhere('is_primary', true) ?? $this->images->first();
    }

    public function getStockStatusLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'habis' => 'Habis',
            'terbatas' => 'Terbatas',
            default => 'Tersedia',
        };
    }

    public function getStockStatusBadgeAttribute(): string
    {
        return match ($this->stock_status) {
            'habis' => 'badge badge-danger',
            'terbatas' => 'badge badge-warning',
            default => 'badge badge-success',
        };
    }

    public function getFormattedStockAttribute(): string
    {
        return number_format((float) $this->stock, 2, ',', '.') . ' kg';
    }

    // ── Bisnis ──────────────────────────────────────────────────
    public function isRoasted(): bool { return $this->productForm?->slug === ProductForm::ROASTED; }
    public function isGreen(): bool   { return $this->productForm?->slug === ProductForm::GREEN; }
}