<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditTrail extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'login' => 'Login',
            'logout' => 'Logout',
            'create' => 'Tambah',
            'update' => 'Edit',
            'delete' => 'Hapus',
            'stock_update' => 'Update Stok',
            'export' => 'Export',
            default => ucfirst($this->action),
        };
    }

    public function getModuleLabelAttribute(): string
    {
        return match ($this->module) {
            'auth' => 'Auth',
            'product' => 'Produk',
            'stock' => 'Stok',
            'blog' => 'Blog',
            'testimonial' => 'Testimoni',
            'report' => 'Laporan',
            default => ucfirst($this->module),
        };
    }

    public function getBadgeClassAttribute(): string
    {
        return match ($this->action) {
            'login' => 'badge badge-success',
            'logout' => 'badge badge-info',
            'create' => 'badge badge-success',
            'update' => 'badge badge-warning',
            'delete' => 'badge badge-danger',
            'stock_update' => 'badge badge-warning',
            'export' => 'badge badge-info',
            default => 'badge badge-info',
        };
    }
}