<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    public const TYPE_IN = 'in';
    public const TYPE_OUT = 'out';
    public const TYPE_ADJUSTMENT = 'adjustment';

    protected $fillable = [
        'product_id',
        'user_id',
        'type',
        'quantity',
        'stock_before',
        'stock_after',
        'note',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'stock_before' => 'decimal:2',
        'stock_after' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_IN => 'Stok Masuk',
            self::TYPE_OUT => 'Stok Keluar',
            self::TYPE_ADJUSTMENT => 'Adjustment',
            default => 'Tidak Diketahui',
        };
    }

    public function getBadgeClassAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_IN => 'badge badge-success',
            self::TYPE_OUT => 'badge badge-danger',
            self::TYPE_ADJUSTMENT => 'badge badge-warning',
            default => 'badge badge-info',
        };
    }

    public function getQuantityLabelAttribute(): string
    {
        $quantity = (float) $this->quantity;

        if ($this->type === self::TYPE_ADJUSTMENT && $quantity > 0) {
            return '+' . number_format($quantity, 2, ',', '.') . ' kg';
        }

        return number_format($quantity, 2, ',', '.') . ' kg';
    }
}