{{--
    COMPONENT: product-card
    Props: $product (App\Models\Product dengan relasi images, productForm, origin)
--}}
@props(['product'])

@php
    $mainImage = $product->main_image;
    $imageUrl  = $mainImage ? asset('storage/' . $mainImage->image_path) : null;
@endphp

<a href="{{ route('products.show', $product->slug) }}"
   wire:navigate
   class="card-product group">

    {{-- Gambar --}}
    <div class="relative overflow-hidden bg-cream-100" style="aspect-ratio: 4/3;">
        @if($imageUrl)
            <img src="{{ $imageUrl }}"
                 alt="{{ $mainImage->alt }}"
                 class="card-product-image group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center bg-kole-50">
                <svg class="w-12 h-12 text-kole-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif

        {{-- Badge form: Roasted / Green --}}
        @if($product->productForm)
            <span class="absolute top-3 left-3 text-xs font-bold px-2.5 py-1 rounded-full
                         {{ $product->productForm->slug === 'roasted-beans'
                            ? 'bg-coffee-800 text-cream-100'
                            : 'bg-kole-100 text-kole-800' }}">
                {{ $product->productForm->name }}
            </span>
        @endif

        {{-- Badge featured --}}
        @if($product->is_featured)
            <span class="absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-full
                         bg-kole-400 text-white">
                ★ Unggulan
            </span>
        @endif
    </div>

    {{-- Body --}}
    <div class="card-product-body">
        <p class="card-product-category">
            {{ $product->origin?->name ?? '' }}
            @if($product->origin && $product->species) · @endif
            {{ $product->species?->name ?? '' }}
        </p>
        <h3 class="card-product-name group-hover:text-kole-700 transition-colors">
            {{ $product->name }}
        </h3>
        @if($product->short_description)
            <p class="card-product-desc line-clamp-2">{{ $product->short_description }}</p>
        @endif

        {{-- Flavor notes sebagai tag --}}
        @if($product->flavor_notes)
            <div class="flex flex-wrap gap-1.5 mt-1">
                @foreach(explode(',', $product->flavor_notes) as $note)
                    <span class="text-xs px-2 py-0.5 bg-kole-50 text-kole-700 rounded-full border border-kole-100">
                        {{ trim($note) }}
                    </span>
                @endforeach
            </div>
        @endif

        <p class="card-product-price">{{ $product->formatted_price }}</p>
    </div>

    {{-- Footer card --}}
    <div class="card-product-footer">
        <span class="text-xs text-stone-400">
            @if($product->stock_status === 'habis')
                <span class="text-red-500 font-medium">Stok Habis</span>
            @elseif($product->stock_status === 'menipis')
                <span class="text-amber-600 font-medium">Stok Menipis</span>
            @else
                <span class="text-green-600 font-medium">Tersedia</span>
            @endif
        </span>
        <span class="text-xs font-semibold text-kole-700 group-hover:underline">
            Lihat Detail →
        </span>
    </div>

</a>