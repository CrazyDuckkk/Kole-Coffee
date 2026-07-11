<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <p class="text-sm font-medium text-kole-700">Admin / Laporan</p>
            <h1 class="mt-1 text-2xl font-display font-bold text-stone-900">
                Laporan Internal KOLE Coffee
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-stone-500">
                Ringkasan sederhana untuk memantau produk, stok, dan konten blog.
                Fitur export belum dibuat pada tahap ini.
            </p>
        </div>

        <button
            type="button"
            wire:click="resetFilters"
            class="btn-secondary w-full lg:w-auto"
        >
            Reset Filter
        </button>
    </div>

    {{-- Filter Periode Global --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="text-sm font-semibold text-stone-800">
                    Filter Periode
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Periode memfilter data produk dan blog berdasarkan tanggal dibuat,
                    serta riwayat stok berdasarkan tanggal transaksi.
                </p>
            </div>
        </div>

        <div class="card-body">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="form-label">Tanggal Mulai</label>
                    <input
                        type="date"
                        wire:model.live="startDate"
                        class="form-input"
                    >
                </div>

                <div>
                    <label class="form-label">Tanggal Selesai</label>
                    <input
                        type="date"
                        wire:model.live="endDate"
                        class="form-input"
                    >
                    @error('endDate')
                        <p class="mt-3 text-sm font-medium text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Export Operasional --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="text-sm font-semibold text-stone-800">
                    Export Laporan
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Export mengikuti filter periode, status produk, pencarian, dan status stok yang sedang aktif.
                </p>
            </div>
        </div>

        <div class="card-body">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                <button
                    type="button"
                    wire:click="exportProducts('xlsx')"
                    wire:loading.attr="disabled"
                    wire:target="exportProducts"
                    class="btn-primary justify-center"
                >
                    Export Produk Excel
                </button>

                <button
                    type="button"
                    wire:click="exportStock('xlsx')"
                    wire:loading.attr="disabled"
                    wire:target="exportStock"
                    class="btn-primary justify-center"
                >
                    Export Stok Excel
                </button>

                <button
                    type="button"
                    wire:click="exportOperational('xlsx')"
                    wire:loading.attr="disabled"
                    wire:target="exportOperational"
                    class="btn-primary justify-center"
                >
                    Export Operasional Excel
                </button>
            </div>

            <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-3">
                <button
                    type="button"
                    wire:click="exportProducts('csv')"
                    wire:loading.attr="disabled"
                    wire:target="exportProducts"
                    class="btn-secondary justify-center"
                >
                    Export Produk CSV
                </button>

                <button
                    type="button"
                    wire:click="exportStock('csv')"
                    wire:loading.attr="disabled"
                    wire:target="exportStock"
                    class="btn-secondary justify-center"
                >
                    Export Stok CSV
                </button>

                <button
                    type="button"
                    wire:click="exportOperational('csv')"
                    wire:loading.attr="disabled"
                    wire:target="exportOperational"
                    class="btn-secondary justify-center"
                >
                    Export Operasional CSV
                </button>
            </div>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <div class="stat-card">
            <p class="stat-card-label">Produk Aktif</p>
            <p class="stat-card-value">{{ number_format($productStats['active']) }}</p>
            <p class="stat-card-change">Tampil di katalog publik</p>
        </div>

        <div class="stat-card">
            <p class="stat-card-label">Produk Nonaktif</p>
            <p class="stat-card-value">{{ number_format($productStats['inactive']) }}</p>
            <p class="stat-card-change">Tidak tampil di publik</p>
        </div>

        <div class="stat-card">
            <p class="stat-card-label">Stok Menipis</p>
            <p class="stat-card-value">{{ number_format($productStats['low_stock']) }}</p>
            <p class="stat-card-change">Stok &gt; 0 dan &lt; 10 kg</p>
        </div>

        <div class="stat-card">
            <p class="stat-card-label">Stok Habis</p>
            <p class="stat-card-value">{{ number_format($productStats['empty_stock']) }}</p>
            <p class="stat-card-change">Stok 0 kg</p>
        </div>

        <div class="stat-card">
            <p class="stat-card-label">Artikel Blog</p>
            <p class="stat-card-value">{{ number_format($blogStats['total']) }}</p>
            <p class="stat-card-change">
                {{ number_format($blogStats['published']) }} published,
                {{ number_format($blogStats['draft']) }} draft
            </p>
        </div>
    </div>

    {{-- Laporan Produk --}}
    <section class="card">
        <div class="card-header flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-base font-semibold text-stone-800">
                    Laporan Produk
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Daftar produk dengan filter status aktif/nonaktif dan status stok.
                </p>
            </div>
            <div class="mt-3 flex flex-wrap gap-2 lg:mt-0">
                <button
                    type="button"
                    wire:click="exportProducts('xlsx')"
                    class="btn-primary"
                >
                    Export Excel
                </button>

                <button
                    type="button"
                    wire:click="exportProducts('csv')"
                    class="btn-secondary"
                >
                    CSV
                </button>
            </div>
        </div>

        <div class="card-body space-y-4">
            {{-- Filter Produk --}}
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                <div>
                    <label class="form-label">Cari Produk</label>
                    <input
                        type="text"
                        wire:model.live.debounce.400ms="productSearch"
                        class="form-input"
                        placeholder="Nama produk atau SKU..."
                    >
                </div>

                <div>
                    <label class="form-label">Status Produk</label>
                    <select wire:model.live="productStatus" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Status Stok</label>
                    <select wire:model.live="productStockStatus" class="form-select">
                        <option value="">Semua Stok</option>
                        <option value="available">Tersedia</option>
                        <option value="low">Stok Menipis</option>
                        <option value="empty">Stok Habis</option>
                    </select>
                </div>
            </div>

            {{-- Tabel Produk --}}
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Bentuk</th>
                            <th>Origin</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>
                                    <div>
                                        <p class="font-semibold text-stone-800">
                                            {{ $product->name }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-stone-400">
                                            SKU: {{ $product->sku ?: '-' }}
                                        </p>
                                    </div>
                                </td>

                                <td class="text-stone-600">
                                    {{ $product->productForm?->name ?? '-' }}
                                </td>

                                <td class="text-stone-600">
                                    {{ $product->origin?->name ?? '-' }}
                                </td>

                                <td class="font-medium text-stone-700">
                                    {{ $product->formatted_price }}
                                </td>

                                <td>
                                    <span class="{{ $product->stock_status_badge }}">
                                        {{ $product->formatted_stock }}
                                    </span>
                                </td>

                                <td>
                                    @if($product->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Nonaktif</span>
                                    @endif
                                </td>

                                <td class="text-stone-500">
                                    {{ $product->created_at?->format('d M Y') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-stone-400">
                                    Belum ada data produk sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
                <div>
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>

    {{-- Laporan Stok --}}
    <section class="card">
        <div class="card-header flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-base font-semibold text-stone-800">
                    Laporan Stok
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Pantau posisi stok produk dan riwayat perubahan stok.
                </p>
            </div>
            <div class="mt-3 flex flex-wrap gap-2 lg:mt-0">
                <button
                    type="button"
                    wire:click="exportStock('xlsx')"
                    class="btn-primary"
                >
                    Export Excel
                </button>

                <button
                    type="button"
                    wire:click="exportStock('csv')"
                    class="btn-secondary"
                >
                    CSV
                </button>
            </div>
        </div>

        <div class="card-body space-y-6">

            {{-- Ringkasan Stok --}}
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div class="rounded-xl border border-stone-200 bg-stone-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-stone-500">
                        Total Stok Saat Ini
                    </p>
                    <p class="mt-2 text-xl font-display font-bold text-stone-900">
                        {{ number_format((float) $stockStats['total_stock'], 2, ',', '.') }} kg
                    </p>
                </div>

                <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-green-700">
                        Stok Masuk
                    </p>
                    <p class="mt-2 text-xl font-display font-bold text-green-800">
                        {{ number_format((float) $stockStats['stock_in'], 2, ',', '.') }} kg
                    </p>
                </div>

                <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-red-700">
                        Stok Keluar
                    </p>
                    <p class="mt-2 text-xl font-display font-bold text-red-800">
                        {{ number_format((float) $stockStats['stock_out'], 2, ',', '.') }} kg
                    </p>
                </div>

                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-amber-700">
                        Adjustment
                    </p>
                    <p class="mt-2 text-xl font-display font-bold text-amber-800">
                        {{ number_format($stockStats['adjustments']) }} kali
                    </p>
                </div>
            </div>

            {{-- Filter Stok --}}
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div>
                    <label class="form-label">Cari Produk Stok</label>
                    <input
                        type="text"
                        wire:model.live.debounce.400ms="stockSearch"
                        class="form-input"
                        placeholder="Nama produk atau SKU..."
                    >
                </div>

                <div>
                    <label class="form-label">Status Stok</label>
                    <select wire:model.live="stockStatus" class="form-select">
                        <option value="">Semua Stok</option>
                        <option value="available">Tersedia</option>
                        <option value="low">Stok Menipis</option>
                        <option value="empty">Stok Habis</option>
                    </select>
                </div>
            </div>

            {{-- Tabel Posisi Stok --}}
            <div>
                <h3 class="mb-3 text-sm font-semibold text-stone-800">
                    Posisi Stok Produk
                </h3>

                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Bentuk</th>
                                <th>Origin</th>
                                <th>Stok Saat Ini</th>
                                <th>Status Stok</th>
                                <th>Update Terakhir</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($stockProducts as $product)
                                <tr>
                                    <td>
                                        <div>
                                            <p class="font-semibold text-stone-800">
                                                {{ $product->name }}
                                            </p>
                                            <p class="mt-0.5 text-xs text-stone-400">
                                                SKU: {{ $product->sku ?: '-' }}
                                            </p>
                                        </div>
                                    </td>

                                    <td class="text-stone-600">
                                        {{ $product->productForm?->name ?? '-' }}
                                    </td>

                                    <td class="text-stone-600">
                                        {{ $product->origin?->name ?? '-' }}
                                    </td>

                                    <td class="font-semibold text-stone-800">
                                        {{ $product->formatted_stock }}
                                    </td>

                                    <td>
                                        <span class="{{ $product->stock_status_badge }}">
                                            {{ $product->stock_status_label }}
                                        </span>
                                    </td>

                                    <td class="text-stone-500">
                                        {{ $product->updated_at?->format('d M Y H:i') ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-stone-400">
                                        Tidak ada data stok sesuai filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($stockProducts->hasPages())
                    <div class="mt-4">
                        {{ $stockProducts->links() }}
                    </div>
                @endif
            </div>

            {{-- Tabel Riwayat Stok --}}
            <div>
                <h3 class="mb-3 text-sm font-semibold text-stone-800">
                    Riwayat Perubahan Stok
                </h3>

                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Sebelum</th>
                                <th>Sesudah</th>
                                <th>Admin</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($stockMovements as $movement)
                                <tr>
                                    <td class="text-stone-500">
                                        {{ $movement->created_at?->format('d M Y H:i') ?? '-' }}
                                    </td>

                                    <td class="font-medium text-stone-800">
                                        {{ $movement->product?->name ?? 'Produk dihapus' }}
                                    </td>

                                    <td>
                                        <span class="{{ $movement->badge_class }}">
                                            {{ $movement->type_label }}
                                        </span>
                                    </td>

                                    <td class="font-semibold text-stone-800">
                                        {{ $movement->quantity_label }}
                                    </td>

                                    <td class="text-stone-600">
                                        {{ number_format((float) $movement->stock_before, 2, ',', '.') }} kg
                                    </td>

                                    <td class="text-stone-600">
                                        {{ number_format((float) $movement->stock_after, 2, ',', '.') }} kg
                                    </td>

                                    <td class="text-stone-600">
                                        {{ $movement->user?->name ?? '-' }}
                                    </td>

                                    <td class="max-w-xs text-stone-500">
                                        {{ $movement->note ?: '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-10 text-center text-stone-400">
                                        Belum ada riwayat stok sesuai filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($stockMovements->hasPages())
                    <div class="mt-4">
                        {{ $stockMovements->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Laporan Blog / Konten --}}
    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="text-base font-semibold text-stone-800">
                    Laporan Blog / Konten
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Pantau artikel published dan draft.
                </p>
            </div>
        </div>

        <div class="card-body space-y-4">
            {{-- Filter Blog --}}
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div>
                    <label class="form-label">Cari Artikel</label>
                    <input
                        type="text"
                        wire:model.live.debounce.400ms="blogSearch"
                        class="form-input"
                        placeholder="Judul atau ringkasan artikel..."
                    >
                </div>

                <div>
                    <label class="form-label">Status Artikel</label>
                    <select wire:model.live="blogStatus" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
            </div>

            {{-- Tabel Blog --}}
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Artikel</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Tanggal Publish</th>
                            <th>Dibuat</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($blogs as $blog)
                            <tr>
                                <td>
                                    <div>
                                        <p class="font-semibold text-stone-800">
                                            {{ $blog->title }}
                                        </p>
                                        <p class="mt-0.5 line-clamp-1 text-xs text-stone-400">
                                            {{ $blog->excerpt ?: 'Tidak ada ringkasan.' }}
                                        </p>
                                    </div>
                                </td>

                                <td class="text-stone-600">
                                    {{ $blog->author?->name ?? 'Admin' }}
                                </td>

                                <td>
                                    @if($blog->is_published)
                                        <span class="badge badge-success">Published</span>
                                    @else
                                        <span class="badge badge-warning">Draft</span>
                                    @endif
                                </td>

                                <td class="text-stone-500">
                                    {{ $blog->published_at?->format('d M Y') ?? '-' }}
                                </td>

                                <td class="text-stone-500">
                                    {{ $blog->created_at?->format('d M Y') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-stone-400">
                                    Tidak ada artikel sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($blogs->hasPages())
                <div>
                    {{ $blogs->links() }}
                </div>
            @endif
        </div>
    </section>
</div>