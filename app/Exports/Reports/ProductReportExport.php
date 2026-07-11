<?php

namespace App\Exports\Reports;

use App\Exports\Reports\Concerns\AppliesReportFilters;
use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    use AppliesReportFilters;

    public function __construct(
        protected array $filters = []
    ) {}

    public function collection(): Collection
    {
        $query = Product::query()
            ->with(['productForm', 'species', 'origin']);

        $query = $this->applyProductSearch($query, $this->filterValue('productSearch'));
        $query = $this->applyProductStatus($query, $this->filterValue('productStatus'));
        $query = $this->applyStockStatus($query, $this->filterValue('productStockStatus'));
        $query = $this->applyCreatedAtPeriod($query);

        return $query
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama Produk',
            'SKU',
            'Bentuk Produk',
            'Species',
            'Origin',
            'Harga',
            'Stok',
            'Status Stok',
            'Status Produk',
            'Tanggal Dibuat',
            'Terakhir Diubah',
        ];
    }

    public function map($product): array
    {
        return [
            $product->name,
            $product->sku ?: '-',
            $product->productForm?->name ?? '-',
            $product->species?->name ?? '-',
            $product->origin?->name ?? '-',
            (float) $product->price,
            (float) $product->stock,
            $this->stockStatusLabel((float) $product->stock),
            $product->is_active ? 'Aktif' : 'Nonaktif',
            $product->created_at?->format('Y-m-d H:i:s') ?? '-',
            $product->updated_at?->format('Y-m-d H:i:s') ?? '-',
        ];
    }
}