<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductForm extends Model
{
    protected $fillable = ['name', 'slug'];

    // ── Konstanta untuk dipakai di kode tanpa magic string ──────
    // Gunakan: ProductForm::ROASTED di mana saja
    const ROASTED = 'roasted-beans';
    const GREEN   = 'green-beans';

    // ── Relasi ──────────────────────────────────────────────────
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // ── Helper: cek apakah ini Roasted Beans ───────────────────
    public function isRoasted(): bool
    {
        return $this->slug === self::ROASTED;
    }
}