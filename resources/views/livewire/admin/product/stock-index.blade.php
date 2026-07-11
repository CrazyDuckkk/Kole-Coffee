<div class="space-y-6">
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Pengelolaan Stok</h2>
            <p class="admin-page-subtitle">
                Kelola stok produk KOLE Coffee dalam satuan kilogram dan pantau riwayat perubahannya.
            </p>
        </div>
    </div>

    @if($successMessage)
        <div class="alert alert-success">
            {{ $successMessage }}
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-stone-200 px-4 py-3 flex flex-wrap items-center gap-3">
                <div class="form-input-group flex-1 min-w-56">
                    <svg class="form-input-group-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>

                    <input
                        wire:model.live.debounce.300ms="search"
                        type="search"
                        class="form-input"
                        placeholder="Cari nama produk atau SKU..."
                    >
                </div>

                <select wire:model.live="stockStatus" class="form-select w-auto">
                    <option value="">Semua Status</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="terbatas">Terbatas</option>
                    <option value="habis">Habis</option>
                </select>
            </div>

            <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">
                <div class="table-wrapper">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-stone-200 bg-stone-50">
                                <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Produk</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Kategori</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Stok</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Status</th>
                                <th class="text-right px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-stone-100">
                            @forelse($products as $product)
                                <tr class="hover:bg-stone-50 transition-colors">
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-stone-800">{{ $product->name }}</p>
                                        <p class="text-xs text-stone-400 mt-0.5 font-mono">
                                            {{ $product->sku ?: '—' }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-3">
                                        <p class="text-stone-700">
                                            {{ $product->productForm?->name ?? '—' }}
                                        </p>
                                        <p class="text-xs text-stone-400">
                                            {{ $product->origin?->name ?? '—' }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-3 font-semibold text-stone-800">
                                        {{ $product->formatted_stock }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <span class="{{ $product->stock_status_badge }}">
                                            {{ $product->stock_status_label }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <button
                                                type="button"
                                                wire:click="selectProduct({{ $product->id }}, 'in')"
                                                class="table-btn-edit"
                                            >
                                                Masuk
                                            </button>

                                            <button
                                                type="button"
                                                wire:click="selectProduct({{ $product->id }}, 'out')"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-xs font-medium text-red-700 bg-red-50 border border-red-200 hover:bg-red-100"
                                            >
                                                Keluar
                                            </button>

                                            <button
                                                type="button"
                                                wire:click="selectProduct({{ $product->id }}, 'adjustment')"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-xs font-medium text-amber-700 bg-amber-50 border border-amber-200 hover:bg-amber-100"
                                            >
                                                Adjustment
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-12 text-center text-stone-400">
                                        <p class="text-sm font-medium">Produk tidak ditemukan.</p>
                                        <p class="text-xs mt-1">Coba ubah keyword pencarian atau filter stok.</p>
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

        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-100">
                    <h3 class="font-semibold text-stone-800">Update Stok</h3>
                    <p class="text-xs text-stone-500 mt-1">
                        Pilih produk dari tabel, lalu lakukan perubahan stok dalam satuan kilogram.
                    </p>
                </div>

                <div class="p-5">
                    @if($selectedProduct)
                        <div class="mb-5 rounded-lg bg-kole-50 border border-kole-100 p-4">
                            <p class="text-sm font-semibold text-stone-800">
                                {{ $selectedProduct->name }}
                            </p>
                            <p class="text-xs text-stone-500 mt-1">
                                Stok saat ini:
                                <span class="font-semibold text-kole-800">
                                    {{ $selectedProduct->formatted_stock }}
                                </span>
                            </p>
                        </div>

                        <form wire:submit="save" class="space-y-4">
                            <div>
                                <label class="form-label">Jenis Perubahan</label>
                                <select wire:model.live="movementType" class="form-select">
                                    <option value="in">Stok Masuk</option>
                                    <option value="out">Stok Keluar</option>
                                    <option value="adjustment">Adjustment</option>
                                </select>
                                @error('movementType')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            @if($movementType === 'adjustment')
                                <div>
                                    <label class="form-label">Stok Akhir Baru</label>
                                    <input
                                        wire:model="targetStock"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        class="form-input"
                                        placeholder="Contoh: 1.50"
                                    >
                                    <p class="form-hint">Isi stok akhir produk dalam kilogram. Contoh: 0.25, 0.50, 1.50.</p>
                                    @error('targetStock')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            @else
                                <div>
                                    <label class="form-label">Jumlah</label>
                                    <input
                                        wire:model="quantity"
                                        type="number"
                                        min="0.01"
                                        step="0.01"
                                        class="form-input"
                                        placeholder="Contoh: 0.50"
                                    >
                                    <p class="form-hint">Jumlah stok dalam kilogram. Contoh: 0.25, 0.50, 1.00.</p>
                                    @error('quantity')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif

                            <div>
                                <label class="form-label">Catatan</label>
                                <textarea
                                    wire:model="note"
                                    rows="3"
                                    class="form-textarea"
                                    placeholder="Contoh: Restock dari supplier, sample keluar, koreksi stok opname..."
                                ></textarea>
                                @error('note')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="btn-primary w-full"
                            >
                                <span wire:loading.remove>Simpan Perubahan Stok</span>
                                <span wire:loading>Menyimpan...</span>
                            </button>
                        </form>
                    @else
                        <div class="text-center py-10">
                            <div class="mx-auto w-12 h-12 rounded-full bg-stone-100 flex items-center justify-center mb-3">
                                <span class="text-xl">☕</span>
                            </div>
                            <p class="text-sm font-medium text-stone-700">Belum ada produk dipilih</p>
                            <p class="text-xs text-stone-400 mt-1">
                                Klik tombol Masuk, Keluar, atau Adjustment pada salah satu produk.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-100">
                    <h3 class="font-semibold text-stone-800">Riwayat Stok</h3>
                    <p class="text-xs text-stone-500 mt-1">
                        @if($selectedProduct)
                            Riwayat untuk produk yang dipilih.
                        @else
                            Riwayat perubahan stok terbaru.
                        @endif
                    </p>
                </div>

                <div class="divide-y divide-stone-100">
                    @forelse($recentMovements as $movement)
                        <div class="p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-medium text-stone-800">
                                        {{ $movement->product?->name ?? 'Produk dihapus' }}
                                    </p>
                                    <p class="text-xs text-stone-500 mt-1">
                                        {{ $movement->created_at->format('d M Y H:i') }}
                                        oleh
                                        {{ $movement->user?->name ?? 'System' }}
                                    </p>
                                </div>

                                <span class="{{ $movement->badge_class }}">
                                    {{ $movement->type_label }}
                                </span>
                            </div>

                            <div class="mt-3 grid grid-cols-3 gap-2 text-xs">
                                <div class="rounded-lg bg-stone-50 p-2">
                                    <p class="text-stone-400">Sebelum</p>
                                    <p class="font-semibold text-stone-700">
                                        {{ number_format((float) $movement->stock_before, 2, ',', '.') }} kg
                                    </p>
                                </div>

                                <div class="rounded-lg bg-stone-50 p-2">
                                    <p class="text-stone-400">Perubahan</p>
                                    <p class="font-semibold text-stone-700">
                                        {{ $movement->quantity_label }}
                                    </p>
                                </div>

                                <div class="rounded-lg bg-stone-50 p-2">
                                    <p class="text-stone-400">Sesudah</p>
                                    <p class="font-semibold text-stone-700">
                                        {{ number_format((float) $movement->stock_after, 2, ',', '.') }} kg
                                    </p>
                                </div>
                            </div>

                            @if($movement->note)
                                <p class="mt-2 text-xs text-stone-500">
                                    Catatan: {{ $movement->note }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-stone-400">
                            Belum ada riwayat stok.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>