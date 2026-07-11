<?php

namespace App\Livewire\Admin\Product;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use League\Flysystem\UnableToRetrieveMetadata;

#[Layout('layouts.admin')]
#[Title('Gambar Produk')]
class ProductImages extends Component
{
    use WithFileUploads;

    public int $productId = 0;

    public array $uploads = [];
    public array $altTexts = [];
    public array $sortOrders = [];

    public function mount(int $id): void
    {
        $this->productId = $id;

        Product::findOrFail($this->productId);

        $this->loadImageInputs();
    }

    public function uploadImages(): void
{
    try {
        $this->validate([
            'uploads' => ['required', 'array', 'min:1', 'max:10'],
            'uploads.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'uploads.required' => 'Pilih minimal satu gambar produk.',
            'uploads.*.file' => 'File upload tidak valid.',
            'uploads.*.image' => 'File harus berupa gambar.',
            'uploads.*.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'uploads.*.max' => 'Ukuran maksimal setiap gambar adalah 2MB.',
        ]);
    } catch (UnableToRetrieveMetadata $exception) {
        $this->reset('uploads');

        $this->addError(
            'uploads',
            'File upload sementara tidak terbaca. Silakan refresh halaman, pilih ulang gambar, lalu upload lagi.'
        );

        return;
    }

    $product = Product::findOrFail($this->productId);

    $lastSortOrder = ProductImage::where('product_id', $product->id)->max('sort_order') ?? 0;

    $hasPrimary = ProductImage::where('product_id', $product->id)
        ->where('is_primary', true)
        ->exists();

    foreach ($this->uploads as $index => $upload) {
        $path = $upload->store("products/{$product->id}", 'public');

        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => $path,
            'alt_text' => $product->name,
            'sort_order' => $lastSortOrder + $index + 1,
            'is_primary' => ! $hasPrimary && $index === 0,
        ]);
    }

    $this->reset('uploads');
    $this->loadImageInputs();

    $this->dispatch('notify', [
        'type' => 'success',
        'message' => 'Gambar produk berhasil diupload.',
    ]);
}

    public function updateImageMeta(int $imageId): void
    {
        $image = ProductImage::where('product_id', $this->productId)->findOrFail($imageId);

        $data = [
            'alt_text' => $this->altTexts[$imageId] ?? '',
            'sort_order' => $this->sortOrders[$imageId] ?? 0,
        ];

        Validator::make($data, [
            'alt_text' => ['nullable', 'string', 'max:150'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:255'],
        ])->validate();

        $image->update([
            'alt_text' => $data['alt_text'] ?: null,
            'sort_order' => (int) $data['sort_order'],
        ]);

        $this->loadImageInputs();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Informasi gambar berhasil diperbarui.',
        ]);
    }

    public function setPrimary(int $imageId): void
    {
        DB::transaction(function () use ($imageId) {
            $image = ProductImage::where('product_id', $this->productId)->findOrFail($imageId);

            ProductImage::where('product_id', $this->productId)->update([
                'is_primary' => false,
            ]);

            $image->update([
                'is_primary' => true,
            ]);
        });

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Gambar utama berhasil diubah.',
        ]);
    }

    public function moveUp(int $imageId): void
    {
        $current = ProductImage::where('product_id', $this->productId)->findOrFail($imageId);

        $previous = ProductImage::where('product_id', $this->productId)
            ->where('sort_order', '<', $current->sort_order)
            ->orderByDesc('sort_order')
            ->first();

        if (! $previous) {
            return;
        }

        $this->swapSortOrder($current, $previous);
    }

    public function moveDown(int $imageId): void
    {
        $current = ProductImage::where('product_id', $this->productId)->findOrFail($imageId);

        $next = ProductImage::where('product_id', $this->productId)
            ->where('sort_order', '>', $current->sort_order)
            ->orderBy('sort_order')
            ->first();

        if (! $next) {
            return;
        }

        $this->swapSortOrder($current, $next);
    }

    public function deleteImage(int $imageId): void
    {
        $image = ProductImage::where('product_id', $this->productId)->findOrFail($imageId);

        $wasPrimary = $image->is_primary;

        Storage::disk('public')->delete($image->image_path);

        $image->delete();

        if ($wasPrimary) {
            $nextImage = ProductImage::where('product_id', $this->productId)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->first();

            if ($nextImage) {
                $nextImage->update([
                    'is_primary' => true,
                ]);
            }
        }

        $this->loadImageInputs();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Gambar produk berhasil dihapus.',
        ]);
    }

    private function swapSortOrder(ProductImage $first, ProductImage $second): void
    {
        DB::transaction(function () use ($first, $second) {
            $firstSortOrder = $first->sort_order;

            $first->update([
                'sort_order' => $second->sort_order,
            ]);

            $second->update([
                'sort_order' => $firstSortOrder,
            ]);
        });

        $this->loadImageInputs();
    }

    private function loadImageInputs(): void
    {
        $images = ProductImage::where('product_id', $this->productId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $this->altTexts = $images
            ->pluck('alt_text', 'id')
            ->map(fn ($value) => $value ?? '')
            ->toArray();

        $this->sortOrders = $images
            ->pluck('sort_order', 'id')
            ->toArray();
    }

    public function render()
    {
        $product = Product::with([
            'images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
        ])->findOrFail($this->productId);

        return view('livewire.admin.product.product-images', [
            'product' => $product,
            'images' => $product->images,
            'title' => 'Gambar Produk',
        ]);
    }
}