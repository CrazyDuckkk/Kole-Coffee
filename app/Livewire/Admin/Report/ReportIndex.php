<?php

namespace App\Livewire\Admin\Report;

use App\Models\Blog;
use App\Models\Product;
use App\Models\StockMovement;
use App\Exports\Reports\OperationalReportExport;
use App\Exports\Reports\ProductReportExport;
use App\Exports\Reports\StockReportExport;
use App\Support\AuditLogger;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;

#[Layout('layouts.admin')]
#[Title('Laporan Internal')]
class ReportIndex extends Component
{
    use WithPagination;

    public string $startDate = '';
    public string $endDate = '';

    public string $productSearch = '';
    public string $productStatus = '';
    public string $productStockStatus = '';

    public string $stockSearch = '';
    public string $stockStatus = '';

    public string $blogSearch = '';
    public string $blogStatus = '';

    public function updatedStartDate(): void
    {
        $this->resetAllPages();
    }

    public function updatedEndDate(): void
    {
        $this->resetAllPages();
    }

    public function updatedProductSearch(): void
    {
        $this->resetPage('productsPage');
    }

    public function updatedProductStatus(): void
    {
        $this->resetPage('productsPage');
    }

    public function updatedProductStockStatus(): void
    {
        $this->resetPage('productsPage');
    }

    public function updatedStockSearch(): void
    {
        $this->resetPage('stockProductsPage');
        $this->resetPage('stockMovementsPage');
    }

    public function updatedStockStatus(): void
    {
        $this->resetPage('stockProductsPage');
        $this->resetPage('stockMovementsPage');
    }

    public function updatedBlogSearch(): void
    {
        $this->resetPage('blogsPage');
    }

    public function updatedBlogStatus(): void
    {
        $this->resetPage('blogsPage');
    }

    public function resetFilters(): void
    {
        $this->startDate = '';
        $this->endDate = '';

        $this->productSearch = '';
        $this->productStatus = '';
        $this->productStockStatus = '';

        $this->stockSearch = '';
        $this->stockStatus = '';

        $this->blogSearch = '';
        $this->blogStatus = '';

        $this->resetAllPages();
    }

    private function resetAllPages(): void
    {
        $this->resetPage('productsPage');
        $this->resetPage('stockProductsPage');
        $this->resetPage('stockMovementsPage');
        $this->resetPage('blogsPage');
    }

    private function applyPeriod(Builder $query): Builder
    {
        return $query
            ->when($this->startDate !== '', function (Builder $query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate !== '', function (Builder $query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            });
    }

    private function applyProductStatus(Builder $query, string $status): Builder
    {
        return $query
            ->when($status === 'active', function (Builder $query) {
                $query->where('is_active', true);
            })
            ->when($status === 'inactive', function (Builder $query) {
                $query->where('is_active', false);
            });
    }

    private function applyStockStatus(Builder $query, string $status): Builder
    {
        return $query
            ->when($status === 'available', function (Builder $query) {
                $query->where('stock', '>=', 10);
            })
            ->when($status === 'low', function (Builder $query) {
                $query->where('stock', '>', 0)
                    ->where('stock', '<', 10);
            })
            ->when($status === 'empty', function (Builder $query) {
                $query->where('stock', '<=', 0);
            });
    }

    public function render()
    {
        $productStats = [
            'total' => Product::query()->count(),
            'active' => Product::query()->where('is_active', true)->count(),
            'inactive' => Product::query()->where('is_active', false)->count(),
            'low_stock' => Product::query()
                ->where('stock', '>', 0)
                ->where('stock', '<', 10)
                ->count(),
            'empty_stock' => Product::query()
                ->where('stock', '<=', 0)
                ->count(),
        ];

        $blogStats = [
            'total' => Blog::query()->count(),
            'published' => Blog::query()->where('is_published', true)->count(),
            'draft' => Blog::query()->where('is_published', false)->count(),
        ];

        $stockMovementSummaryQuery = $this->applyPeriod(
            StockMovement::query()
        );

        $stockStats = [
            'total_stock' => Product::query()->sum('stock'),
            'stock_in' => (clone $stockMovementSummaryQuery)
                ->where('type', StockMovement::TYPE_IN)
                ->sum('quantity'),
            'stock_out' => (clone $stockMovementSummaryQuery)
                ->where('type', StockMovement::TYPE_OUT)
                ->sum('quantity'),
            'adjustments' => (clone $stockMovementSummaryQuery)
                ->where('type', StockMovement::TYPE_ADJUSTMENT)
                ->count(),
        ];

        $productsQuery = Product::query()
            ->with(['productForm', 'origin', 'species'])
            ->when($this->productSearch !== '', function (Builder $query) {
                $query->where(function (Builder $subQuery) {
                    $subQuery
                        ->where('name', 'like', '%' . $this->productSearch . '%')
                        ->orWhere('sku', 'like', '%' . $this->productSearch . '%');
                });
            });

        $productsQuery = $this->applyPeriod($productsQuery);
        $productsQuery = $this->applyProductStatus($productsQuery, $this->productStatus);
        $productsQuery = $this->applyStockStatus($productsQuery, $this->productStockStatus);

        $products = $productsQuery
            ->latest()
            ->paginate(8, ['*'], 'productsPage');

        $stockProductsQuery = Product::query()
            ->with(['productForm', 'origin'])
            ->when($this->stockSearch !== '', function (Builder $query) {
                $query->where(function (Builder $subQuery) {
                    $subQuery
                        ->where('name', 'like', '%' . $this->stockSearch . '%')
                        ->orWhere('sku', 'like', '%' . $this->stockSearch . '%');
                });
            });

        $stockProductsQuery = $this->applyStockStatus($stockProductsQuery, $this->stockStatus);

        $stockProducts = $stockProductsQuery
            ->orderBy('stock')
            ->paginate(8, ['*'], 'stockProductsPage');

        $stockMovementsQuery = StockMovement::query()
            ->with(['product', 'user'])
            ->when($this->stockSearch !== '', function (Builder $query) {
                $query->whereHas('product', function (Builder $productQuery) {
                    $productQuery
                        ->where('name', 'like', '%' . $this->stockSearch . '%')
                        ->orWhere('sku', 'like', '%' . $this->stockSearch . '%');
                });
            })
            ->when($this->stockStatus !== '', function (Builder $query) {
                $query->whereHas('product', function (Builder $productQuery) {
                    $this->applyStockStatus($productQuery, $this->stockStatus);
                });
            });

        $stockMovementsQuery = $this->applyPeriod($stockMovementsQuery);

        $stockMovements = $stockMovementsQuery
            ->latest()
            ->paginate(8, ['*'], 'stockMovementsPage');

        $blogsQuery = Blog::query()
            ->with('author')
            ->when($this->blogSearch !== '', function (Builder $query) {
                $query->where(function (Builder $subQuery) {
                    $subQuery
                        ->where('title', 'like', '%' . $this->blogSearch . '%')
                        ->orWhere('excerpt', 'like', '%' . $this->blogSearch . '%');
                });
            })
            ->when($this->blogStatus === 'published', function (Builder $query) {
                $query->where('is_published', true);
            })
            ->when($this->blogStatus === 'draft', function (Builder $query) {
                $query->where('is_published', false);
            });

        $blogsQuery = $this->applyPeriod($blogsQuery);

        $blogs = $blogsQuery
            ->latest()
            ->paginate(8, ['*'], 'blogsPage');

        return view('livewire.admin.report.report-index', [
            'productStats' => $productStats,
            'blogStats' => $blogStats,
            'stockStats' => $stockStats,
            'products' => $products,
            'stockProducts' => $stockProducts,
            'stockMovements' => $stockMovements,
            'blogs' => $blogs,
            'title' => 'Laporan Internal',
        ]);
    }

    private function currentExportFilters(): array
{
    return [
        'startDate' => $this->startDate,
        'endDate' => $this->endDate,

        'productSearch' => $this->productSearch,
        'productStatus' => $this->productStatus,
        'productStockStatus' => $this->productStockStatus,

        'stockSearch' => $this->stockSearch,
        'stockStatus' => $this->stockStatus,

        'blogSearch' => $this->blogSearch,
        'blogStatus' => $this->blogStatus,
    ];
}

private function exportExtension(string $format): string
{
    return in_array($format, ['xlsx', 'csv'], true)
        ? $format
        : 'xlsx';
}

private function exportWriterType(string $extension): string
{
    return $extension === 'csv'
        ? ExcelFormat::CSV
        : ExcelFormat::XLSX;
}

private function exportFilename(string $prefix, string $extension): string
{
    return $prefix . '-' . now()->format('Ymd-His') . '.' . $extension;
}

private function hasInvalidPeriod(): bool
{
    if ($this->startDate === '' || $this->endDate === '') {
        return false;
    }

    if ($this->endDate < $this->startDate) {
        $this->addError('endDate', 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');

        return true;
    }

    return false;
}

public function exportProducts(string $format = 'xlsx')
{
    if ($this->hasInvalidPeriod()) {
        return null;
    }

    $extension = $this->exportExtension($format);

    AuditLogger::record(
        action: 'export',
        module: 'report',
        description: 'Export laporan produk.',
        newValues: [
            'type' => 'product_report',
            'format' => $extension,
            'filters' => $this->currentExportFilters(),
        ],
    );

    return Excel::download(
        new ProductReportExport($this->currentExportFilters()),
        $this->exportFilename('laporan-produk-kole-coffee', $extension),
        $this->exportWriterType($extension)
    );
}

public function exportStock(string $format = 'xlsx')
{
    if ($this->hasInvalidPeriod()) {
        return null;
    }

    $extension = $this->exportExtension($format);

    AuditLogger::record(
        action: 'export',
        module: 'report',
        description: 'Export laporan stok.',
        newValues: [
            'type' => 'stock_report',
            'format' => $extension,
            'filters' => $this->currentExportFilters(),
        ],
    );

    return Excel::download(
        new StockReportExport($this->currentExportFilters()),
        $this->exportFilename('laporan-stok-kole-coffee', $extension),
        $this->exportWriterType($extension)
    );
}

public function exportOperational(string $format = 'xlsx')
{
    if ($this->hasInvalidPeriod()) {
        return null;
    }

    $extension = $this->exportExtension($format);

    AuditLogger::record(
        action: 'export',
        module: 'report',
        description: 'Export laporan operasional sederhana.',
        newValues: [
            'type' => 'operational_report',
            'format' => $extension,
            'filters' => $this->currentExportFilters(),
        ],
    );

    return Excel::download(
        new OperationalReportExport($this->currentExportFilters()),
        $this->exportFilename('laporan-operasional-kole-coffee', $extension),
        $this->exportWriterType($extension)
    );
}

}