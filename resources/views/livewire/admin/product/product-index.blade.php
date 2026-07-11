<div>
    {{-- Toast Notification --}}
    <div
        x-data="{ show: false, message: '', type: 'success' }"
        x-on:notify.window="message = $event.detail[0].message; type = $event.detail[0].type; show = true; setTimeout(() => show = false, 3500)"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed top-5 right-5 z-50 min-w-72 max-w-sm"
        style="display:none"
    >
        <div
            :class="{ 'alert-success': type==='success', 'alert-danger': type==='error', 'alert-warning': type==='warning' }"
            class="flex items-center gap-3 px-4 py-3 rounded-xl border shadow-lg text-sm font-medium"
        >
            <span x-text="message"></span>
        </div>
    </div>

    {{-- Flash session dari redirect --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)"
             class="fixed top-5 right-5 z-50 min-w-72">
            <div class="alert-success flex items-center gap-3 px-4 py-3 rounded-xl border shadow-lg text-sm font-medium">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Katalog Produk</h2>
            <p class="admin-page-subtitle">Kelola semua produk kopi KOLE.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" wire:navigate class="btn-primary gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Produk
        </a>
    </div>

    {{-- Filter & Search --}}
    <div class="bg-white rounded-xl border border-stone-200 mb-4 px-4 py-3 flex flex-wrap items-center gap-3">
        {{-- Search --}}
        <div class="form-input-group flex-1 min-w-48">
            <svg class="form-input-group-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input wire:model.live.debounce.300ms="search" type="search"
                   placeholder="Cari nama atau SKU..."
                   class="form-input pl-9">
        </div>

        {{-- Filter Form --}}
        <select wire:model.live="filterForm" class="form-select w-auto">
            <option value="">Semua Bentuk</option>
            @foreach($productForms as $form)
                <option value="{{ $form->slug }}">{{ $form->name }}</option>
            @endforeach
        </select>

        {{-- Filter Status --}}
        <select wire:model.live="filterStatus" class="form-select w-auto">
            <option value="">Semua Status</option>
            <option value="active">Aktif</option>
            <option value="inactive">Nonaktif</option>
        </select>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">
        <div class="table-wrapper">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-200 bg-stone-50">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">#</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Produk</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Bentuk</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Asal</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Harga</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Stok</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Status</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-stone-50 transition-colors">
                            <td class="px-4 py-3 text-stone-400 text-xs">{{ $products->firstItem() + $loop->index }}</td>

                            {{-- Nama & SKU --}}
                            <td class="px-4 py-3">
                                <p class="font-medium text-stone-800">{{ $product->name }}</p>
                                <p class="text-xs text-stone-400 mt-0.5 font-mono">
                                    {{ $product->sku ?: '—' }}
                                </p>
                            </td>

                            {{-- Bentuk produk --}}
                            <td class="px-4 py-3">
                                @if($product->productForm?->slug === 'roasted-beans')
                                    <span class="badge badge-kole">Roasted</span>
                                @else
                                    <span class="badge badge-info">Green</span>
                                @endif
                            </td>

                            {{-- Asal & Spesies --}}
                            <td class="px-4 py-3">
                                <p class="text-stone-700">{{ $product->origin?->name ?? '—' }}</p>
                                <p class="text-xs text-stone-400">{{ $product->species?->name ?? '' }}</p>
                            </td>

                            {{-- Harga --}}
                            <td class="px-4 py-3 font-medium text-stone-800">
                                {{ $product->formatted_price }}
                            </td>

                            {{-- Stok --}}
                            <td class="px-4 py-3">
                                @php $status = $product->stock_status; @endphp
                                @if($status === 'habis')
                                    <span class="badge badge-danger">Habis</span>
                                @elseif($status === 'menipis')
                                    <span class="badge badge-warning">{{ number_format($product->stock) }}g</span>
                                @else
                                    <span class="text-sm text-stone-600">{{ number_format($product->stock) }}g</span>
                                @endif
                            </td>

                            {{-- Status toggle --}}
                            <td class="px-4 py-3">
                                <button
                                    wire:click="toggleActive({{ $product->id }})"
                                    wire:loading.attr="disabled"
                                    class="cursor-pointer"
                                >
                                    @if($product->is_active)
                                        <span class="badge badge-success">● Aktif</span>
                                    @else
                                        <span class="badge badge-danger">○ Nonaktif</span>
                                    @endif
                                </button>
                            </td>

                            {{-- Aksi --}}
                            <td class="px-4 py-3">
                                <div class="table-actions justify-end">
                                    <a href="{{ route('admin.products.images', $product->id) }}"
   wire:navigate
   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-stone-100 text-stone-600 hover:bg-stone-200 transition">
    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
    </svg>
    Gambar
</a>
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       wire:navigate
                                       class="table-btn-edit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <button
                                        wire:click="delete({{ $product->id }})"
                                        wire:confirm="Yakin ingin menghapus produk ini?"
                                        class="table-btn-delete">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-stone-400">
                                <svg class="w-10 h-10 mx-auto mb-3 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                <p class="text-sm font-medium">Belum ada produk</p>
                                <p class="text-xs mt-1">Klik "Tambah Produk" untuk menambahkan produk pertama.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="px-4 py-3 border-t border-stone-100">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>