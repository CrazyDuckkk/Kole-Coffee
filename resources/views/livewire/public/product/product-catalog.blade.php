<div class="bg-cream-50 min-h-screen">
    {{-- Hero --}}
    <section class="pt-28 pb-12 bg-linear-to-b from-cream-100 to-cream-50">
        <div class="container-public">
            <div class="max-w-3xl">
                <p class="section-eyebrow">KOLE Coffee Catalog</p>
                <h1 class="section-title mt-3">
                    Katalog Produk Coffee Beans
                </h1>
                <p class="section-subtitle mt-4">
                    Temukan pilihan green beans dan roasted beans dari berbagai origin,
                    process, species, dan roast level yang dikurasi oleh KOLE Coffee Roastery.
                </p>
            </div>
        </div>
    </section>

    {{-- Content --}}
    <section class="pb-20">
        <div class="container-public">
            {{-- Filter --}}
            <div class="bg-white border border-stone-200 rounded-2xl shadow-sm p-5 mb-8">
                <div class="flex flex-col lg:flex-row lg:items-end gap-4">
                    {{-- Search --}}
                    <div class="w-full lg:w-2/5">
                        <label for="search" class="form-label">Cari Produk</label>
                        <div class="relative">
                            <input
                                id="search"
                                type="text"
                                wire:model.live.debounce.500ms="search"
                                class="form-input pl-10"
                                placeholder="Cari nama produk, origin, species..."
                            >

                            <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Product Form --}}
                    <div class="w-full sm:w-1/2 lg:w-1/5">
                        <label class="form-label">Product Form</label>
                        <select wire:model.live="productFormId" class="form-select">
                            <option value="">Semua Form</option>
                            @foreach($productForms as $form)
                                <option value="{{ $form->id }}">{{ $form->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Species --}}
                    <div class="w-full sm:w-1/2 lg:w-1/5">
                        <label class="form-label">Species</label>
                        <select wire:model.live="speciesId" class="form-select">
                            <option value="">Semua Species</option>
                            @foreach($speciesOptions as $species)
                                <option value="{{ $species->id }}">{{ $species->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Reset --}}
                    <div class="w-full lg:w-auto">
                        <button
                            type="button"
                            wire:click="resetFilters"
                            class="btn-secondary w-full lg:w-auto"
                        >
                            Reset
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                    {{-- Origin --}}
                    <div>
                        <label class="form-label">Origin</label>
                        <select wire:model.live="originId" class="form-select">
                            <option value="">Semua Origin</option>
                            @foreach($originOptions as $origin)
                                <option value="{{ $origin->id }}">{{ $origin->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Process --}}
                    <div>
                        <label class="form-label">Process</label>
                        <select wire:model.live="processId" class="form-select">
                            <option value="">Semua Process</option>
                            @foreach($processOptions as $process)
                                <option value="{{ $process->id }}">{{ $process->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Roast Level --}}
                    <div>
                        <label class="form-label">Roast Level</label>
                        <select wire:model.live="roastLevelId" class="form-select">
                            <option value="">Semua Roast Level</option>
                            @foreach($roastLevelOptions as $roastLevel)
                                <option value="{{ $roastLevel->id }}">{{ $roastLevel->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Info hasil --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                <p class="text-sm text-stone-500">
                    Menampilkan
                    <span class="font-semibold text-stone-800">{{ $products->firstItem() ?? 0 }}</span>
                    –
                    <span class="font-semibold text-stone-800">{{ $products->lastItem() ?? 0 }}</span>
                    dari
                    <span class="font-semibold text-stone-800">{{ $products->total() }}</span>
                    produk aktif.
                </p>

                <div wire:loading class="text-sm text-kole-700 font-medium">
                    Memuat katalog...
                </div>
            </div>

            {{-- Product Grid --}}
            @if($products->isNotEmpty())
                <div class="product-grid">
                    @foreach($products as $product)
                        @php
                            $mainImage = $product->main_image;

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

                        <article class="card-product" wire:key="product-card-{{ $product->id }}">
                            {{-- Image --}}
                            <div class="relative">
                                @if($mainImage)
                                    <img
                                        src="{{ $mainImage->url }}"
                                        alt="{{ $mainImage->alt }}"
                                        class="card-product-image"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="card-product-image flex items-center justify-center">
                                        <div class="text-center px-6">
                                            <div class="w-14 h-14 mx-auto rounded-full bg-kole-100 flex items-center justify-center mb-3">
                                                <svg class="w-7 h-7 text-kole-700" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M2 19h18v2H2v-2zm2-3h14l1.5-9H2.5L4 16zm9-13a1 1 0 011 1v1h3v2h-1.07A5.003 5.003 0 0113 11V9h-2v2a5.003 5.003 0 01-3.93-4H6V5h3V4a1 1 0 011-1h3z"/>
                                                </svg>
                                            </div>
                                            <p class="text-xs font-medium text-stone-400">
                                                Gambar belum tersedia
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                <div class="absolute top-3 left-3">
                                    <span class="badge badge-kole">
                                        {{ $product->productForm?->name ?? 'Coffee Beans' }}
                                    </span>
                                </div>

                                <div class="absolute top-3 right-3">
                                    <span class="badge {{ $stockStatusClass }}">
                                        {{ $stockStatusLabel }}
                                    </span>
                                </div>
                            </div>

                            {{-- Body --}}
                            <div class="card-product-body">
                                <div class="space-y-2">
                                    <h2 class="card-product-name">
                                        {{ $product->name }}
                                    </h2>

                                    <p class="card-product-desc">
                                        {{ $product->short_description ?: 'Produk coffee beans pilihan dari KOLE Coffee Roastery.' }}
                                    </p>
                                </div>

                                {{-- Metadata --}}
                                <div class="flex flex-wrap gap-2 pt-2">
                                    @if($product->species)
                                        <span class="badge bg-stone-100 text-stone-600 border border-stone-200">
                                            {{ $product->species->name }}
                                        </span>
                                    @endif

                                    @if($product->origin)
                                        <span class="badge bg-stone-100 text-stone-600 border border-stone-200">
                                            {{ $product->origin->name }}
                                        </span>
                                    @endif

                                    @if($product->process)
                                        <span class="badge bg-stone-100 text-stone-600 border border-stone-200">
                                            {{ $product->process->name }}
                                        </span>
                                    @endif

                                    @if($product->roastLevel)
                                        <span class="badge bg-stone-100 text-stone-600 border border-stone-200">
                                            {{ $product->roastLevel->name }}
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-auto pt-3">
                                    <p class="card-product-price">
                                        {{ $product->formatted_price }}

                                        @if($product->weight_per_unit)
                                            <span class="text-xs font-medium text-stone-400">
                                                / {{ $product->weight_per_unit }}
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            {{-- Footer --}}
                            <div class="card-product-footer flex-col sm:flex-row gap-2">
                                <a
                                    href="{{ route('products.show', $product->slug) }}"
                                    wire:navigate
                                    class="btn-secondary w-full sm:w-auto px-4 py-2 text-xs"
                                >
                                    Detail
                                </a>

                                <x-public.whatsapp-button
    href="{{ $this->getWhatsappUrl($product) }}"
    variant="primary"
    label="WhatsApp"
    class="w-full sm:w-auto px-4 py-2 text-xs"
/>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @else
                {{-- Empty State --}}
                <div class="empty-state bg-white border border-dashed border-stone-300 rounded-2xl">
                    <svg class="empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20 13V7a2 2 0 00-2-2h-3.5a2 2 0 01-1.6-.8l-.8-1.067A2 2 0 0010.5 2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2v-7z"/>
                    </svg>

                    <h3 class="empty-state-title">
                        Produk tidak ditemukan
                    </h3>

                    <p class="empty-state-desc">
                        Coba ubah keyword pencarian atau reset filter katalog.
                    </p>

                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="btn-primary mt-5"
                    >
                        Reset Filter
                    </button>
                </div>
            @endif
        </div>
    </section>
</div>