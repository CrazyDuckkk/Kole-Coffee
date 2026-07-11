<?php

namespace App\Exports\Reports;

use App\Exports\Reports\Concerns\AppliesReportFilters;
use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use AppliesReportFilters;

    public function __construct(
        protected array $filters = []
    ) {}

    public function collection(): Collection
    {
        $query = Product::query()
            ->with(['productForm', 'origin']);

        $query = $this->applyProductSearch($query, $this->filterValue('stockSearch'));
        $query = $this->applyStockStatus($query, $this->filterValue('stockStatus'));

        return $query
            ->orderBy('stock')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama Produk',
            'SKU',
            'Bentuk Produk',
            'Origin',
            'Stok Saat Ini',
            'Status Stok',
            'Status Produk',
            'Terakhir Diubah',
        ];
    }

    public function map($product): array
    {
        return [
            $product->name,
            $product->sku ?: '-',
            $product->productForm?->name ?? '-',
            $product->origin?->name ?? '-',
            (float) $product->stock,
            $this->stockStatusLabel((float) $product->stock),
            $product->is_active ? 'Aktif' : 'Nonaktif',
            $product->updated_at?->format('Y-m-d H:i:s') ?? '-',
        ];
    }
}