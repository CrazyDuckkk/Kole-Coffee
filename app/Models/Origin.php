<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Origin extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'region',
        'altitude',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ── Scope: hanya yang aktif ─────────────────────────────────
    // Pemakaian: Origin::active()->get()
    public function scopeActive(Builder $query)
    {
        return $query->where('is_active', true);
    }

    // ── Relasi ──────────────────────────────────────────────────
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}