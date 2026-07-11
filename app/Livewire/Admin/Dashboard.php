<?php

namespace App\Livewire\Admin;

use App\Models\Blog;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Dashboard Admin')]
class Dashboard extends Component
{
    public function stockStatusLabel(Product $product): string
    {
        $stock = (float) $product->stock;

        if ($stock <= 0) {
            return 'Habis';
        }

        if ($stock < 10) {
            return 'Menipis';
        }

        return 'Tersedia';
    }

    public function stockStatusBadge(Product $product): string
    {
        $stock = (float) $product->stock;

        if ($stock <= 0) {
            return 'badge badge-danger';
        }

        if ($stock < 10) {
            return 'badge badge-warning';
        }

        return 'badge badge-success';
    }

    public function render()
    {
        $stats = [
            'active_products' => Product::query()
                ->where('is_active', true)
                ->count(),

            'inactive_products' => Product::query()
                ->where('is_active', false)
                ->count(),

            'low_stock_products' => Product::query()
                ->where('stock', '>', 0)
                ->where('stock', '<', 10)
                ->count(),

            'blogs' => Blog::query()
                ->count(),

            'testimonials' => Testimonial::query()
                ->count(),
        ];

        $latestProducts = Product::query()
            ->with(['productForm', 'origin'])
            ->latest()
            ->limit(5)
            ->get();

        $latestBlogs = Blog::query()
            ->with('author')
            ->latest()
            ->limit(5)
            ->get();

        return view('livewire.admin.dashboard', [
            'title' => 'Dashboard Admin',
            'adminName' => Auth::user()?->name ?? 'Admin',
            'stats' => $stats,
            'latestProducts' => $latestProducts,
            'latestBlogs' => $latestBlogs,
            'activities' => $this->latestAuditActivities(),
        ]);
    }

    private function latestAuditActivities(): Collection
    {
        if (Schema::hasTable('audit_trails')) {
            return $this->readGenericAuditTable('audit_trails');
        }

        if (Schema::hasTable('activity_log')) {
            return $this->readGenericAuditTable('activity_log');
        }

        return collect();
    }

    private function readGenericAuditTable(string $table): Collection
    {
        $orderColumn = Schema::hasColumn($table, 'created_at')
            ? 'created_at'
            : 'id';

        return DB::table($table)
            ->orderByDesc($orderColumn)
            ->limit(5)
            ->get()
            ->map(function ($activity) {
                $description = data_get($activity, 'description')
                    ?? data_get($activity, 'action')
                    ?? data_get($activity, 'event')
                    ?? 'Aktivitas tercatat';

                $subject = data_get($activity, 'subject_type')
                    ?? data_get($activity, 'auditable_type')
                    ?? data_get($activity, 'model')
                    ?? null;

                $userName = data_get($activity, 'user_name')
                    ?? data_get($activity, 'causer_name')
                    ?? null;

                $userId = data_get($activity, 'user_id')
                    ?? data_get($activity, 'causer_id')
                    ?? null;

                if (! $userName && $userId) {
                    $userName = 'User #' . $userId;
                }

                return [
                    'description' => $description,
                    'subject' => $subject,
                    'user' => $userName ?: 'System',
                    'time' => $this->formatActivityTime(data_get($activity, 'created_at')),
                ];
            });
    }

    private function formatActivityTime(mixed $createdAt): string
    {
        if (! $createdAt) {
            return '-';
        }

        try {
            return now()->parse($createdAt)->diffForHumans();
        } catch (\Throwable) {
            return '-';
        }
    }
}