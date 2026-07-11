<?php

namespace App\Livewire\Public\Product;

use App\Models\Product;
use App\Models\ProductImage;
use App\Support\WhatsappHelper;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Detail Produk — KOLE Coffee Roastery')]
class ProductDetail extends Component
{
    public int $productId = 0;
    public ?int $selectedImageId = null;

    public function mount(string $slug): void
    {
        $product = Product::query()
            ->with([
                'images' => fn ($query) => $query
                    ->orderByDesc('is_primary')
                    ->orderBy('sort_order')
                    ->orderBy('id'),
            ])
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        $this->productId = $product->id;
        $this->selectedImageId = $product->main_image?->id;
    }

    public function selectImage(int $imageId): void
    {
        $exists = ProductImage::query()
            ->where('product_id', $this->productId)
            ->where('id', $imageId)
            ->exists();

        if (! $exists) {
            return;
        }

        $this->selectedImageId = $imageId;
    }

    public function getWhatsappUrl(Product $product): string
{
    return WhatsappHelper::url(
        WhatsappHelper::productMessage($product)
    );
}

    public function render()
    {
        $product = Product::query()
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
            ->where('id', $this->productId)
            ->firstOrFail();

        $selectedImage = $this->selectedImageId
            ? $product->images->firstWhere('id', $this->selectedImageId)
            : $product->main_image;

        $selectedImage ??= $product->main_image;

        $relatedProducts = Product::query()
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
            ->where('id', '!=', $product->id)
            ->where(function (Builder $query) use ($product) {
                if ($product->species_id) {
                    $query->orWhere('species_id', $product->species_id);
                }

                if ($product->origin_id) {
                    $query->orWhere('origin_id', $product->origin_id);
                }

                if ($product->process_id) {
                    $query->orWhere('process_id', $product->process_id);
                }
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->limit(3)
            ->get();

        return view('livewire.public.product.product-detail', [
            'product' => $product,
            'selectedImage' => $selectedImage,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}