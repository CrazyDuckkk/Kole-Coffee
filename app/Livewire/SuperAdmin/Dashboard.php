<?php

namespace App\Livewire\SuperAdmin;

use App\Models\AuditTrail;
use App\Models\Blog;
use App\Models\Product;
use App\Models\ProductForm;
use App\Models\Species;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Dashboard Owner')]
class Dashboard extends Component
{
    // ── Helper: buat array 6 bulan terakhir ────────────────────
    // Return: ['2025-12' => 'Des 2025', '2026-01' => 'Jan 2026', ...]
    private function monthKeys(int $months = 6): array
    {
        $keys = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i)->startOfMonth();
            $keys[$date->format('Y-m')] = $date->translatedFormat('M Y');
        }

        return $keys;
    }

    // ── Chart 1: Jumlah produk per Product Form ─────────────────
    private function productFormChart(): array
    {
        $rows = ProductForm::query()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return [
            'labels' => $rows->pluck('name')->values()->all(),
            'series' => $rows->pluck('products_count')
                ->map(fn($v) => (int) $v)
                ->values()
                ->all(),
        ];
    }

    // ── Chart 2: Jumlah produk per Species ──────────────────────
    private function speciesChart(): array
    {
        $rows = Species::query()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return [
            'labels' => $rows->pluck('name')->values()->all(),
            'series' => $rows->pluck('products_count')
                ->map(fn($v) => (int) $v)
                ->values()
                ->all(),
        ];
    }

    // ── Chart 3: Status stok (Tersedia / Menipis / Habis) ───────
    private function stockStatusChart(): array
    {
        $available = Product::query()->where('stock', '>=', 10)->count();
        $low       = Product::query()->where('stock', '>', 0)->where('stock', '<', 10)->count();
        $empty     = Product::query()->where('stock', '<=', 0)->count();

        return [
            'labels' => ['Tersedia', 'Stok Menipis', 'Stok Habis'],
            'series' => [(int) $available, (int) $low, (int) $empty],
        ];
    }

    // ── Chart 4: Artikel blog per bulan (6 bulan terakhir) ──────
    private function blogMonthlyChart(): array
    {
        $months    = $this->monthKeys(6);
        $startDate = Carbon::createFromFormat('Y-m', array_key_first($months))->startOfMonth();

        $rows = Blog::query()
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month_key")
            ->selectRaw('COUNT(*) as total')
            ->where('created_at', '>=', $startDate)
            ->groupBy('month_key')
            ->orderBy('month_key')
            ->pluck('total', 'month_key');

        return [
            'labels' => array_values($months),
            'series' => collect(array_keys($months))
                ->map(fn(string $k) => (int) ($rows[$k] ?? 0))
                ->values()
                ->all(),
        ];
    }

    // ── Chart 5: Aktivitas admin per bulan (audit_trails) ───────
    // Aman walau tabel belum ada — cek Schema terlebih dahulu
    private function adminActivityChart(): array
    {
        $months = $this->monthKeys(6);

        // Guard: tabel belum ada atau model belum dibuat
        if (! class_exists(AuditTrail::class) || ! Schema::hasTable('audit_trails')) {
            return [
                'labels'    => array_values($months),
                'series'    => array_fill(0, count($months), 0),
                'available' => false,
            ];
        }

        $startDate = Carbon::createFromFormat('Y-m', array_key_first($months))->startOfMonth();

        $rows = AuditTrail::query()
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month_key")
            ->selectRaw('COUNT(*) as total')
            ->where('created_at', '>=', $startDate)
            ->groupBy('month_key')
            ->orderBy('month_key')
            ->pluck('total', 'month_key');

        return [
            'labels'    => array_values($months),
            'series'    => collect(array_keys($months))
                ->map(fn(string $k) => (int) ($rows[$k] ?? 0))
                ->values()
                ->all(),
            'available' => true,
        ];
    }

    // ── Render ──────────────────────────────────────────────────
    public function render()
    {
        $activityData = $this->adminActivityChart();

        $chartData = [
            'productForms'          => $this->productFormChart(),
            'species'               => $this->speciesChart(),
            'stockStatus'           => $this->stockStatusChart(),
            'blogsMonthly'          => $this->blogMonthlyChart(),
            'adminActivitiesMonthly'=> $activityData,
        ];

        $summary = [
            'totalProducts'    => Product::count(),
            'activeProducts'   => Product::where('is_active', true)->count(),
            'lowStockProducts' => Product::where('stock', '>', 0)->where('stock', '<', 10)->count(),
            'emptyProducts'    => Product::where('stock', '<=', 0)->count(),
            'totalBlogs'       => Blog::count(),
            'totalProductForms'=> ProductForm::count(),
            'totalSpecies'     => Species::count(),
            // Key ini dipakai di blade untuk tampilkan/sembunyikan warning
            'auditTrailReady'  => $activityData['available'],
        ];

        return view('livewire.super-admin.dashboard', [
            'chartData' => $chartData,
            'summary'   => $summary,
        ]);
    }
}