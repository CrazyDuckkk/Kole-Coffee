<?php

namespace App\Livewire\Public\Product;

use App\Models\Origin;
use App\Models\Process;
use App\Models\Product;
use App\Models\ProductForm;
use App\Models\RoastLevel;
use App\Models\Species;
use App\Support\WhatsappHelper;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;


#[Layout('layouts.public')]
#[Title('Katalog Produk — KOLE Coffee Roastery')]
class ProductCatalog extends Component
{
    use WithPagination;

    public string $search = '';

    public string $productFormId = '';
    public string $speciesId = '';
    public string $originId = '';
    public string $processId = '';
    public string $roastLevelId = '';

    public int $perPage = 9;

    protected array $queryString = [
        'search' => ['except' => ''],
        'productFormId' => ['except' => ''],
        'speciesId' => ['except' => ''],
        'originId' => ['except' => ''],
        'processId' => ['except' => ''],
        'roastLevelId' => ['except' => ''],
    ];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedProductFormId(): void
    {
        $this->resetPage();
    }

    public function updatedSpeciesId(): void
    {
        $this->resetPage();
    }

    public function updatedOriginId(): void
    {
        $this->resetPage();
    }

    public function updatedProcessId(): void
    {
        $this->resetPage();
    }

    public function updatedRoastLevelId(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset([
            'search',
            'productFormId',
            'speciesId',
            'originId',
            'processId',
            'roastLevelId',
        ]);

        $this->resetPage();
    }

    public function getWhatsappUrl(Product $product): string
{
    return WhatsappHelper::url(
        WhatsappHelper::productMessage($product)
    );
}

    public function render()
    {
        $products = Product::query()
            ->with([
                'productForm',
                'species',
                'origin',
                'process',
                'roastLevel',
                'images' => fn ($query) => $query
                    ->orderByDesc('is_primary')
                    ->orderBy('sort_order')
                    ->orderBy('id'),
            ])
            ->active()
            ->when($this->search !== '', function ($query) {
                $keyword = '%' . trim($this->search) . '%';

                $query->where(function ($query) use ($keyword) {
                    $query->where('name', 'like', $keyword)
                        ->orWhere('sku', 'like', $keyword)
                        ->orWhere('short_description', 'like', $keyword)
                        ->orWhere('description', 'like', $keyword)
                        ->orWhereHas('productForm', fn ($query) => $query->where('name', 'like', $keyword))
                        ->orWhereHas('species', fn ($query) => $query->where('name', 'like', $keyword))
                        ->orWhereHas('origin', fn ($query) => $query->where('name', 'like', $keyword))
                        ->orWhereHas('process', fn ($query) => $query->where('name', 'like', $keyword))
                        ->orWhereHas('roastLevel', fn ($query) => $query->where('name', 'like', $keyword));
                });
            })
            ->when($this->productFormId !== '', fn ($query) => $query->where('product_form_id', $this->productFormId))
            ->when($this->speciesId !== '', fn ($query) => $query->where('species_id', $this->speciesId))
            ->when($this->originId !== '', fn ($query) => $query->where('origin_id', $this->originId))
            ->when($this->processId !== '', fn ($query) => $query->where('process_id', $this->processId))
            ->when($this->roastLevelId !== '', fn ($query) => $query->where('roast_level_id', $this->roastLevelId))
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.public.product.product-catalog', [
            'products' => $products,
            'productForms' => ProductForm::orderBy('name')->get(),
            'speciesOptions' => Species::active()->orderBy('name')->get(),
            'originOptions' => Origin::active()->orderBy('name')->get(),
            'processOptions' => Process::active()->orderBy('name')->get(),
            'roastLevelOptions' => RoastLevel::active()->get(),
        ]);
    }
}