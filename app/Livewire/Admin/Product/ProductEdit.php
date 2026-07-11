<?php

namespace App\Livewire\Admin\Product;

use App\Livewire\Concerns\HasProductForm;
use App\Models\Product;
use App\Support\AuditLogger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Edit Produk')]
class ProductEdit extends Component
{
    use HasProductForm;

    public int  $productId  = 0;

    public function mount(int $id): void
    {
        $this->isEditMode = true;
        $product = Product::findOrFail($id);

        $this->productId        = $product->id;
        $this->name             = $product->name;
        $this->slug             = $product->slug;
        $this->sku              = $product->sku              ?? '';
        $this->product_form_id  = $product->product_form_id;
        $this->species_id       = $product->species_id;
        $this->origin_id        = $product->origin_id;
        $this->process_id       = $product->process_id;
        $this->roast_level_id   = $product->roast_level_id;
        $this->price            = (string) $product->price;
        $this->stock            = $product->stock;
        $this->short_description = $product->short_description ?? '';
        $this->description      = $product->description       ?? '';
        $this->is_active        = $product->is_active;
        $this->is_featured      = $product->is_featured;
        $this->published_at     = $product->published_at
                                    ? $product->published_at->format('Y-m-d\TH:i')
                                    : '';
    }

    public function save(): void
    {
        $rules = $this->productRules();

        // Slug unique kecuali milik produk ini sendiri
        $rules['slug'] = [
            'required', 'string', 'max:200', 'alpha_dash',
            Rule::unique('products', 'slug')->ignore($this->productId),
        ];
        $rules['sku'] = [
            'nullable', 'string', 'max:100',
            Rule::unique('products', 'sku')
                ->ignore($this->productId)
                ->whereNotNull('sku'),
        ];

        $data = $this->validate($rules, $this->productMessages());

        if (!$this->getIsRoastedProperty()) {
            $data['roast_level_id'] = null;
        }

        $data['sku']          = $data['sku']          ?: null;
        $data['published_at'] = $data['published_at'] ?: null;
        $data['price']        = (int) $data['price'];
        $data['updated_by']   = Auth::id();

        $product = Product::findOrFail($this->productId);

$oldValues = $product->only([
    'id',
    'name',
    'slug',
    'sku',
    'product_form_id',
    'species_id',
    'origin_id',
    'process_id',
    'roast_level_id',
    'price',
    'stock',
    'is_active',
    'is_featured',
]);

$product->update($data);

$newValues = $product->fresh()->only([
    'id',
    'name',
    'slug',
    'sku',
    'product_form_id',
    'species_id',
    'origin_id',
    'process_id',
    'roast_level_id',
    'price',
    'stock',
    'is_active',
    'is_featured',
]);

AuditLogger::record(
    action: 'update',
    module: 'product',
    description: 'Memperbarui produk: ' . $product->name,
    oldValues: $oldValues,
    newValues: $newValues,
);

        session()->flash('success', 'Produk berhasil diperbarui.');
        $this->redirect(route('admin.products.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.product.product-edit', array_merge(
            $this->getMasterData(),
            ['title' => 'Edit Produk']
        ));
    }
}