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
#[Title('Tambah Produk')]
class ProductCreate extends Component
{
    use HasProductForm;

    // Dipakai trait HasProductForm untuk matikan auto-slug saat edit
    public bool $isEditMode = false;

    public function save(): void
    {
        $rules = $this->productRules();

        // Slug harus unique di tabel products
        $rules['slug'] = [
            'required', 'string', 'max:200', 'alpha_dash',
            Rule::unique('products', 'slug'),
        ];
        $rules['sku'] = [
            'nullable', 'string', 'max:100',
            Rule::unique('products', 'sku')->whereNotNull('sku'),
        ];

        $data = $this->validate($rules, $this->productMessages());

        // Paksa roast_level null jika Green Beans
        if (!$this->getIsRoastedProperty()) {
            $data['roast_level_id'] = null;
        }

        // Bersihkan nilai kosong
        $data['sku']          = $data['sku']          ?: null;
        $data['published_at'] = $data['published_at'] ?: null;
        $data['price']        = (int) $data['price'];

        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        $product = Product::create($data);

AuditLogger::record(
    action: 'create',
    module: 'product',
    description: 'Menambahkan produk: ' . $product->name,
    newValues: $product->only([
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
    ]),
);

        session()->flash('success', 'Produk berhasil ditambahkan.');
        $this->redirect(route('admin.products.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.product.product-create', array_merge(
            $this->getMasterData(),
            ['title' => 'Tambah Produk']
        ));
    }
}