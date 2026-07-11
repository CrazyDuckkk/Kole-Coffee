<div class="bg-cream-50 min-h-screen">
    @php
        $stockStatusClass = match ($product->stock_status) {
            'tersedia' => 'badge-success',
            'menipis' => 'badge-warning',
            default => 'badge-danger',
        };

        $stockStatusLabel = match ($product->stock_status) {
            'tersedia' => 'Tersedia',
            'menipis' => 'Stok Menipis',
            default => 'Habis',
        };
    @endphp

    {{-- Header --}}
    <section class="pt-28 pb-8 bg-linear-to-b from-cream-100 to-cream-50">
        <div class="container-public">
            <div class="flex flex-wrap items-center gap-2 text-sm text-stone-500 mb-5">
                <a href="{{ route('home') }}" wire:navigate class="hover:text-kole-700">
                    Home
                </a>

                <span>/</span>

                <a href="{{ route('products.index') }}" wire:navigate class="hover:text-kole-700">
                    Katalog Produk
                </a>

                <span>/</span>

                <span class="text-stone-700 font-medium">
                    {{ $product->name }}
                </span>
            </div>

            <p class="section-eyebrow">Product Detail</p>
            <h1 class="section-title mt-3">
                {{ $product->name }}
            </h1>
        </div>
    </section>

    {{-- Product Detail --}}
    <section class="pb-16">
        <div class="container-public">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
                {{-- Gallery --}}
                <div class="space-y-4">
                    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm">
                        @if($selectedImage)
                            <img
                                src="{{ $selectedImage->url }}"
                                alt="{{ $selectedImage->alt }}"
                                class="w-full aspect-4/3 object-cover bg-cream-100"
                            >
                        @else
                            <div class="w-full aspect-4/3 bg-cream-100 flex items-center justify-center">
                                <div class="text-center px-6">
                                    <div class="w-16 h-16 mx-auto rounded-full bg-kole-100 flex items-center justify-center mb-3">
                                        <svg class="w-8 h-8 text-kole-700" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M2 19h18v2H2v-2zm2-3h14l1.5-9H2.5L4 16zm9-13a1 1 0 011 1v1h3v2h-1.07A5.003 5.003 0 0113 11V9h-2v2a5.003 5.003 0 01-3.93-4H6V5h3V4a1 1 0 011-1h3z"/>
                                        </svg>
                                    </div>

                                    <p class="text-sm font-medium text-stone-500">
                                        Gambar produk belum tersedia
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if($product->images->isNotEmpty())
                        <div class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-6 gap-3">
                            @foreach($product->images as $image)
                                <button
                                    type="button"
                                    wire:click="selectImage({{ $image->id }})"
                                    class="rounded-xl overflow-hidden border transition bg-white
                                           {{ $selectedImage?->id === $image->id ? 'border-kole-700 ring-2 ring-kole-200' : 'border-stone-200 hover:border-kole-400' }}"
                                >
                                    <img
                                        src="{{ $image->url }}"
                                        alt="{{ $image->alt }}"
                                        class="w-full aspect-square object-cover"
                                    >
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Info Produk --}}
                <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 lg:p-8">
                    <div class="flex flex-wrap gap-2 mb-5">
                        @if($product->productForm)
                            <span class="badge badge-kole">
                                {{ $product->productForm->name }}
                            </span>
                        @endif

                        <span class="badge {{ $stockStatusClass }}">
                            {{ $stockStatusLabel }}
                        </span>
                    </div>

                    <h2 class="font-display text-3xl font-bold text-stone-900 leading-tight">
                        {{ $product->name }}
                    </h2>

                    <div class="mt-4">
                        <p class="text-2xl font-bold text-kole-700">
                            {{ $product->formatted_price }}

                            @if($product->weight_per_unit)
                                <span class="text-sm font-medium text-stone-400">
                                    / {{ $product->weight_per_unit }}
                                </span>
                            @endif
                        </p>
                    </div>

                    @if($product->short_description)
                        <p class="mt-5 text-stone-600 leading-relaxed">
                            {{ $product->short_description }}
                        </p>
                    @endif

                    {{-- Metadata --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-7">
                        <div class="rounded-xl bg-cream-50 border border-stone-100 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Species</p>
                            <p class="mt-1 font-semibold text-stone-800">
                                {{ $product->species?->name ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-cream-50 border border-stone-100 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Origin</p>
                            <p class="mt-1 font-semibold text-stone-800">
                                {{ $product->origin?->name ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-cream-50 border border-stone-100 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Process</p>
                            <p class="mt-1 font-semibold text-stone-800">
                                {{ $product->process?->name ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-cream-50 border border-stone-100 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Roast Level</p>
                            <p class="mt-1 font-semibold text-stone-800">
                                {{ $product->roastLevel?->name ?? 'Tidak ada' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-cream-50 border border-stone-100 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Stok</p>
                            <p class="mt-1 font-semibold text-stone-800">
                                {{ number_format($product->stock, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-cream-50 border border-stone-100 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">SKU</p>
                            <p class="mt-1 font-semibold text-stone-800">
                                {{ $product->sku ?? '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- CTA --}}
                    <div class="flex flex-col sm:flex-row gap-3 mt-8">
                        <x-public.whatsapp-button
    href="{{ $this->getWhatsappUrl($product) }}"
    variant="primary"
    label="Tanya via WhatsApp"
    class="w-full sm:w-auto"
/>

                        <a
                            href="{{ route('products.index') }}"
                            wire:navigate
                            class="btn-secondary w-full sm:w-auto"
                        >
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div class="mt-10 bg-white rounded-2xl border border-stone-200 shadow-sm p-6 lg:p-8">
                <h2 class="font-display text-2xl font-bold text-stone-900 mb-4">
                    Deskripsi Produk
                </h2>

                @if($product->description)
                    <div class="prose prose-stone max-w-none">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                @else
                    <p class="text-stone-500">
                        Deskripsi produk belum tersedia.
                    </p>
                @endif

                @if($product->flavor_notes)
                    <div class="mt-6 rounded-xl bg-kole-50 border border-kole-100 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-kole-700 mb-2">
                            Flavor Notes
                        </p>

                        <p class="text-stone-700">
                            {{ $product->flavor_notes }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Related Products --}}
    <section class="pb-20">
        <div class="container-public">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
                <div>
                    <p class="section-eyebrow">Related Products</p>
                    <h2 class="section-title mt-2">
                        Produk Terkait
                    </h2>
                    <p class="section-subtitle mt-2">
                        Rekomendasi berdasarkan species, origin, atau process yang mirip.
                    </p>
                </div>

                <a href="{{ route('products.index') }}" wire:navigate class="btn-secondary">
                    Lihat Semua Produk
                </a>
            </div>

            @if($relatedProducts->isNotEmpty())
                <div class="product-grid">
                    @foreach($relatedProducts as $related)
                        @php
                            $relatedMainImage = $related->main_image;

                            $relatedStockClass = match ($related->stock_status) {
                                'tersedia' => 'badge-success',
                                'menipis' => 'badge-warning',
                                default => 'badge-danger',
                            };

                            $relatedStockLabel = match ($related->stock_status) {
                                'tersedia' => 'Tersedia',
                                'menipis' => 'Stok Menipis',
                                default => 'Habis',
                            };
                        @endphp

                        <article class="card-product" wire:key="related-product-{{ $related->id }}">
                            <div class="relative">
                                @if($relatedMainImage)
                                    <img
                                        src="{{ $relatedMainImage->url }}"
                                        alt="{{ $relatedMainImage->alt }}"
                                        class="card-product-image"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="card-product-image flex items-center justify-center">
                                        <p class="text-xs font-medium text-stone-400">
                                            Gambar belum tersedia
                                        </p>
                                    </div>
                                @endif

                                <div class="absolute top-3 left-3">
                                    <span class="badge badge-kole">
                                        {{ $related->productForm?->name ?? 'Coffee Beans' }}
                                    </span>
                                </div>

                                <div class="absolute top-3 right-3">
                                    <span class="badge {{ $relatedStockClass }}">
                                        {{ $relatedStockLabel }}
                                    </span>
                                </div>
                            </div>

                            <div class="card-product-body">
                                <h3 class="card-product-name">
                                    {{ $related->name }}
                                </h3>

                                <p class="card-product-desc">
                                    {{ $related->short_description ?: 'Produk coffee beans pilihan dari KOLE Coffee Roastery.' }}
                                </p>

                                <div class="flex flex-wrap gap-2 pt-2">
                                    @if($related->species)
                                        <span class="badge bg-stone-100 text-stone-600 border border-stone-200">
                                            {{ $related->species->name }}
                                        </span>
                                    @endif

                                    @if($related->origin)
                                        <span class="badge bg-stone-100 text-stone-600 border border-stone-200">
                                            {{ $related->origin->name }}
                                        </span>
                                    @endif

                                    @if($related->process)
                                        <span class="badge bg-stone-100 text-stone-600 border border-stone-200">
                                            {{ $related->process->name }}
                                        </span>
                                    @endif
                                </div>

                                <p class="card-product-price">
                                    {{ $related->formatted_price }}
                                </p>
                            </div>

                            <div class="card-product-footer flex-col sm:flex-row gap-2">
                                <a
                                    href="{{ route('products.show', $related->slug) }}"
                                    wire:navigate
                                    class="btn-secondary w-full sm:w-auto px-4 py-2 text-xs"
                                >
                                    Detail
                                </a>

                                <x-public.whatsapp-button
    href="{{ $this->getWhatsappUrl($related) }}"
    variant="primary"
    label="WhatsApp"
    class="w-full sm:w-auto px-4 py-2 text-xs"
/>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-dashed border-stone-300 rounded-2xl p-10 text-center">
                    <p class="font-semibold text-stone-700">
                        Belum ada produk terkait.
                    </p>

                    <p class="text-sm text-stone-500 mt-1">
                        Tambahkan produk lain dengan species, origin, atau process yang mirip.
                    </p>
                </div>
            @endif
        </div>
    </section>
</div>