<?php

namespace App\Exports\Reports\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait AppliesReportFilters
{
    protected function filterValue(string $key): string
    {
        return trim((string) ($this->filters[$key] ?? ''));
    }

    protected function applyCreatedAtPeriod(Builder $query): Builder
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

    protected function applyProductSearch(Builder $query, string $search): Builder
    {
        return $query->when($search !== '', function (Builder $query) use ($search) {
            $query->where(function (Builder $subQuery) use ($search) {
                $subQuery
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%');
            });
        });
    }

    protected function applyProductStatus(Builder $query, string $status): Builder
    {
        return $query
            ->when($status === 'active', function (Builder $query) {
                $query->where('is_active', true);
            })
            ->when($status === 'inactive', function (Builder $query) {
                $query->where('is_active', false);
            });
    }

    protected function applyStockStatus(Builder $query, string $status): Builder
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

    protected function stockStatusLabel(float $stock): string
    {
        if ($stock <= 0) {
            return 'Stok Habis';
        }

        if ($stock < 10) {
            return 'Stok Menipis';
        }

        return 'Tersedia';
    }
}