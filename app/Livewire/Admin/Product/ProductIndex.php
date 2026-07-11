<?php

namespace App\Livewire\Admin\Product;

use App\Models\Product;
use App\Models\ProductForm;
use App\Support\AuditLogger;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Katalog Produk')]
class ProductIndex extends Component
{
    use WithPagination;

    public string $search      = '';
    public string $filterForm  = '';   // filter: green-beans / roasted-beans
    public string $filterStatus = '';  // filter: active / inactive

    // Reset ke halaman 1 saat filter berubah
    public function updatedSearch(): void    { $this->resetPage(); }
    public function updatedFilterForm(): void  { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }

    public function toggleActive(int $id): void
{
    $product = Product::findOrFail($id);

    $oldValues = [
        'id' => $product->id,
        'name' => $product->name,
        'is_active' => $product->is_active,
    ];

    $product->update([
        'is_active' => ! $product->is_active,
    ]);

    $newProduct = $product->fresh();

    AuditLogger::record(
        action: 'update',
        module: 'product',
        description: 'Mengubah status produk: ' . $newProduct->name,
        oldValues: $oldValues,
        newValues: [
            'id' => $newProduct->id,
            'name' => $newProduct->name,
            'is_active' => $newProduct->is_active,
        ],
    );

    $this->dispatch('notify', [
        'type'    => 'success',
        'message' => 'Status produk berhasil diubah.',
    ]);
}

    public function delete(int $id): void
{
    $product = Product::findOrFail($id);

    $oldValues = $product->only([
        'id',
        'name',
        'slug',
        'sku',
        'price',
        'stock',
        'is_active',
    ]);

    $product->delete(); // soft delete

    AuditLogger::record(
        action: 'delete',
        module: 'product',
        description: 'Menghapus produk: ' . $product->name,
        oldValues: $oldValues,
    );

    $this->dispatch('notify', [
        'type'    => 'success',
        'message' => 'Produk berhasil dihapus.',
    ]);
}

    public function render()
    {
        $products = Product::with(['productForm', 'origin', 'species'])
            ->when($this->search, fn($q) =>
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('sku', 'like', "%{$this->search}%")
            )
            ->when($this->filterForm, fn($q) =>
                $q->whereHas('productForm', fn($q) =>
                    $q->where('slug', $this->filterForm)
                )
            )
            ->when($this->filterStatus === 'active',   fn($q) => $q->where('is_active', true))
            ->when($this->filterStatus === 'inactive', fn($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(15);

        return view('livewire.admin.product.product-index', [
            'products'     => $products,
            'productForms' => ProductForm::orderBy('name')->get(),
            'title'        => 'Katalog Produk',
        ]);
    }
}