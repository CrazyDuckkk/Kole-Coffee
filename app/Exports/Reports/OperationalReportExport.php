<?php

namespace App\Exports\Reports;

use App\Exports\Reports\Concerns\AppliesReportFilters;
use App\Models\Blog;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OperationalReportExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    use AppliesReportFilters;

    public function __construct(
        protected array $filters = []
    ) {}

    public function collection(): Collection
    {
        $productQuery = $this->applyCreatedAtPeriod(Product::query());
        $blogQuery = $this->applyCreatedAtPeriod(Blog::query());
        $stockMovementQuery = $this->applyStockMovementPeriod(StockMovement::query());

        $startDate = $this->filterValue('startDate') ?: '-';
        $endDate = $this->filterValue('endDate') ?: '-';

        return collect([
            ['Filter', 'Tanggal Mulai', $startDate, ''],
            ['Filter', 'Tanggal Selesai', $endDate, ''],

            ['Produk', 'Total Produk', (clone $productQuery)->count(), 'produk'],
            ['Produk', 'Produk Aktif', (clone $productQuery)->where('is_active', true)->count(), 'produk'],
            ['Produk', 'Produk Nonaktif', (clone $productQuery)->where('is_active', false)->count(), 'produk'],
            ['Produk', 'Stok Menipis', Product::query()->where('stock', '>', 0)->where('stock', '<', 10)->count(), 'produk'],
            ['Produk', 'Stok Habis', Product::query()->where('stock', '<=', 0)->count(), 'produk'],

            ['Stok', 'Total Stok Saat Ini', (float) Product::query()->sum('stock'), 'kg'],
            ['Stok', 'Stok Masuk Periode', (float) (clone $stockMovementQuery)->where('type', StockMovement::TYPE_IN)->sum('quantity'), 'kg'],
            ['Stok', 'Stok Keluar Periode', (float) (clone $stockMovementQuery)->where('type', StockMovement::TYPE_OUT)->sum('quantity'), 'kg'],
            ['Stok', 'Adjustment Periode', (clone $stockMovementQuery)->where('type', StockMovement::TYPE_ADJUSTMENT)->count(), 'kali'],

            ['Konten', 'Total Artikel', (clone $blogQuery)->count(), 'artikel'],
            ['Konten', 'Artikel Published', (clone $blogQuery)->where('is_published', true)->count(), 'artikel'],
            ['Konten', 'Artikel Draft', (clone $blogQuery)->where('is_published', false)->count(), 'artikel'],
        ]);
    }

    public function headings(): array
    {
        return [
            'Kategori',
            'Metrik',
            'Nilai',
            'Satuan',
        ];
    }

    private function applyStockMovementPeriod(Builder $query): Builder
    {
        $startDate = $this->filterValue('startDate');
        $endDate = $this->filterValue('endDate');

        return $query
            ->when($startDate !== '', function (Builder $query) use ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($endDate !== '', function (Builder $query) use ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            });
    }
}