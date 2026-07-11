<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoastLevel extends Model
{
    protected $fillable = ['name', 'slug', 'level_order', 'description', 'is_active'];

    protected $casts = [
        'level_order' => 'integer',
        'is_active'   => 'boolean',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('ordered', fn($q) => $q->orderBy('level_order'));
    }

    public function scopeActive(Builder $query)
    {
        return $query->where('is_active', true);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}