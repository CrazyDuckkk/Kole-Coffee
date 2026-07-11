<?php

namespace Database\Seeders;

use App\Models\Origin;
use App\Models\Process;
use App\Models\Product;
use App\Models\ProductForm;
use App\Models\ProductImage;
use App\Models\RoastLevel;
use App\Models\Species;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@kolecoffee.com')->first()
            ?? User::where('email', 'owner@kolecoffee.com')->first();

        $greenBeans = ProductForm::where('slug', 'green-beans')->firstOrFail();
        $roastedBeans = ProductForm::where('slug', 'roasted-beans')->firstOrFail();

        $arabica = Species::where('slug', 'arabica')->firstOrFail();
        $robusta = Species::where('slug', 'robusta')->firstOrFail();

        $origins = Origin::query()->get()->keyBy('slug');
        $processes = Process::query()->get()->keyBy('slug');
        $roastLevels = RoastLevel::query()->get()->keyBy('slug');

        $products = [
            [
                'name' => 'Java Preanger Washed Arabica',
                'sku' => 'KOLE-RB-001',
                'product_form_id' => $roastedBeans->id,
                'species_id' => $arabica->id,
                'origin_id' => $origins['java-preanger-jawa-barat']->id,
                'process_id' => $processes['washed']->id,
                'roast_level_id' => $roastLevels['medium']->id,
                'price' => 85000,
                'price_per_kg' => 340000,
                'stock' => 12.50,
                'weight_per_unit' => '250g',
                'is_active' => true,
                'is_featured' => true,
                'flavor_notes' => 'Caramel, citrus, milk chocolate',
                'short_description' => 'Roasted beans Arabica Jawa Barat dengan karakter clean, manis, dan seimbang.',
            ],
            [
                'name' => 'Gayo Natural Arabica',
                'sku' => 'KOLE-RB-002',
                'product_form_id' => $roastedBeans->id,
                'species_id' => $arabica->id,
                'origin_id' => $origins['gayo-aceh']->id,
                'process_id' => $processes['natural']->id,
                'roast_level_id' => $roastLevels['light']->id,
                'price' => 98000,
                'price_per_kg' => 392000,
                'stock' => 8.00,
                'weight_per_unit' => '250g',
                'is_active' => true,
                'is_featured' => true,
                'flavor_notes' => 'Berry, winey, tropical fruit',
                'short_description' => 'Kopi Gayo natural dengan aroma fruity intens dan acidity cerah.',
            ],
            [
                'name' => 'Toraja Wet-Hulled Arabica',
                'sku' => 'KOLE-RB-003',
                'product_form_id' => $roastedBeans->id,
                'species_id' => $arabica->id,
                'origin_id' => $origins['toraja-sulawesi-selatan']->id,
                'process_id' => $processes['wet-hulled']->id,
                'roast_level_id' => $roastLevels['medium-dark']->id,
                'price' => 92000,
                'price_per_kg' => 368000,
                'stock' => 4.50,
                'weight_per_unit' => '250g',
                'is_active' => true,
                'is_featured' => false,
                'flavor_notes' => 'Dark chocolate, herbal, earthy',
                'short_description' => 'Roasted beans Toraja dengan body tebal dan karakter earthy khas Sulawesi.',
            ],
            [
                'name' => 'Kintamani Natural Arabica',
                'sku' => 'KOLE-RB-004',
                'product_form_id' => $roastedBeans->id,
                'species_id' => $arabica->id,
                'origin_id' => $origins['kintamani-bali']->id,
                'process_id' => $processes['natural']->id,
                'roast_level_id' => $roastLevels['medium']->id,
                'price' => 88000,
                'price_per_kg' => 352000,
                'stock' => 0.00,
                'weight_per_unit' => '250g',
                'is_active' => true,
                'is_featured' => false,
                'flavor_notes' => 'Orange, floral, brown sugar',
                'short_description' => 'Kopi Bali Kintamani dengan nuansa citrus segar dan aroma floral ringan.',
            ],
            [
                'name' => 'Mandheling Espresso Roast',
                'sku' => 'KOLE-RB-005',
                'product_form_id' => $roastedBeans->id,
                'species_id' => $arabica->id,
                'origin_id' => $origins['mandheling-sumatera-utara']->id,
                'process_id' => $processes['wet-hulled']->id,
                'roast_level_id' => $roastLevels['dark']->id,
                'price' => 87000,
                'price_per_kg' => 348000,
                'stock' => 20.00,
                'weight_per_unit' => '250g',
                'is_active' => true,
                'is_featured' => true,
                'flavor_notes' => 'Dark chocolate, tobacco, bold body',
                'short_description' => 'Dark roast untuk espresso dengan body tebal dan rasa kuat.',
            ],
            [
                'name' => 'Sidikalang Robusta Honey',
                'sku' => 'KOLE-RB-006',
                'product_form_id' => $roastedBeans->id,
                'species_id' => $robusta->id,
                'origin_id' => $origins['mandheling-sumatera-utara']->id,
                'process_id' => $processes['honey']->id,
                'roast_level_id' => $roastLevels['medium-dark']->id,
                'price' => 75000,
                'price_per_kg' => 150000,
                'stock' => 15.00,
                'weight_per_unit' => '500g',
                'is_active' => true,
                'is_featured' => false,
                'flavor_notes' => 'Brown sugar, nutty, bold',
                'short_description' => 'Robusta honey dengan rasa bold, manis, dan cocok untuk kopi susu.',
            ],
            [
                'name' => 'Java Preanger Washed Green Beans',
                'sku' => 'KOLE-GB-001',
                'product_form_id' => $greenBeans->id,
                'species_id' => $arabica->id,
                'origin_id' => $origins['java-preanger-jawa-barat']->id,
                'process_id' => $processes['washed']->id,
                'roast_level_id' => null,
                'price' => 155000,
                'price_per_kg' => 155000,
                'stock' => 25.00,
                'weight_per_unit' => '1kg',
                'is_active' => true,
                'is_featured' => false,
                'flavor_notes' => 'Clean, nutty, citrus',
                'short_description' => 'Green beans Java Preanger washed untuk kebutuhan roasting.',
            ],
            [
                'name' => 'Gayo Natural Green Beans',
                'sku' => 'KOLE-GB-002',
                'product_form_id' => $greenBeans->id,
                'species_id' => $arabica->id,
                'origin_id' => $origins['gayo-aceh']->id,
                'process_id' => $processes['natural']->id,
                'roast_level_id' => null,
                'price' => 170000,
                'price_per_kg' => 170000,
                'stock' => 30.00,
                'weight_per_unit' => '1kg',
                'is_active' => true,
                'is_featured' => true,
                'flavor_notes' => 'Fruity, winey, sweet',
                'short_description' => 'Green beans Gayo natural dengan potensi rasa fruity dan aroma fermentasi.',
            ],
        ];

        foreach ($products as $productData) {
    $baseSlug = Str::slug($productData['name']);

    $product = Product::withTrashed()
        ->where('sku', $productData['sku'])
        ->first();

    if (! $product) {
        $product = Product::withTrashed()
            ->where('slug', $baseSlug)
            ->first();
    }

    $safeSlug = $this->makeUniqueSlug($baseSlug, $product?->id);

    $data = array_merge($productData, [
        'slug' => $safeSlug,
        'description' => $this->makeDescription(
            $productData['name'],
            $productData['short_description'],
            $productData['flavor_notes']
        ),
        'meta_title' => $productData['name'] . ' | KOLE Coffee Roastery',
        'meta_description' => $productData['short_description'],
        'published_at' => now(),
        'created_by' => $admin?->id,
        'updated_by' => $admin?->id,
        'deleted_at' => null,
    ]);

    if ($product) {
        $product->update($data);

        if ($product->trashed()) {
            $product->restore();
        }
    } else {
        $product = Product::create($data);
    }

    $this->seedProductImages($product);
}
    }

    private function makeUniqueSlug(string $baseSlug, ?int $ignoreProductId = null): string
    {
        $slug = $baseSlug;
        $counter = 2;

        while (
            Product::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreProductId, function ($query) use ($ignoreProductId) {
                    $query->where('id', '!=', $ignoreProductId);
                })
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function makeDescription(string $name, string $shortDescription, string $flavorNotes): string
    {
        return "{$name} adalah produk pilihan KOLE Coffee Roastery. {$shortDescription} "
            . "Produk ini cocok untuk kebutuhan seduh harian, eksplorasi rasa, maupun kebutuhan coffee shop. "
            . "Catatan rasa utama: {$flavorNotes}.";
    }

    private function seedProductImages(Product $product): void
    {
        $baseSlug = Str::slug($product->sku);

        $images = [
            [
                'path' => "products/dummy/{$baseSlug}-main.svg",
                'label' => $product->name,
                'sort_order' => 1,
                'is_primary' => true,
            ],
            [
                'path' => "products/dummy/{$baseSlug}-detail.svg",
                'label' => 'Detail ' . $product->name,
                'sort_order' => 2,
                'is_primary' => false,
            ],
        ];

        foreach ($images as $image) {
            Storage::disk('public')->put(
                $image['path'],
                $this->dummySvg($image['label'], $product->productForm?->name ?? 'KOLE Coffee')
            );

            ProductImage::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'sort_order' => $image['sort_order'],
                ],
                [
                    'image_path' => $image['path'],
                    'alt_text' => $image['label'],
                    'is_primary' => $image['is_primary'],
                ]
            );
        }
    }

    private function dummySvg(string $title, string $subtitle): string
    {
        $title = e($title);
        $subtitle = e($subtitle);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="900" viewBox="0 0 1200 900">
    <rect width="1200" height="900" fill="#2B1A12"/>
    <circle cx="980" cy="170" r="180" fill="#C89B63" opacity="0.25"/>
    <circle cx="180" cy="740" r="240" fill="#8B5E34" opacity="0.35"/>
    <rect x="120" y="150" width="960" height="600" rx="48" fill="#F7EFE5"/>
    <text x="600" y="395" text-anchor="middle" font-family="Arial, sans-serif" font-size="54" font-weight="700" fill="#2B1A12">{$title}</text>
    <text x="600" y="470" text-anchor="middle" font-family="Arial, sans-serif" font-size="32" fill="#7A5230">{$subtitle}</text>
    <text x="600" y="555" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" fill="#A47148">KOLE Coffee Roastery</text>
</svg>
SVG;
    }
}