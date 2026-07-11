<div class="space-y-6">
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Dashboard Admin</h2>
            <p class="admin-page-subtitle">
                Selamat datang kembali, <span class="font-medium text-stone-700">{{ $adminName }}</span>.
                Berikut ringkasan data operasional KOLE Coffee.
            </p>
        </div>

        <div class="flex items-center gap-2 text-xs text-stone-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- Ringkasan Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Produk Aktif</p>
                <div class="w-9 h-9 rounded-lg bg-green-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($stats['active_products']) }}</p>
            <p class="stat-card-change">Produk tampil di katalog publik</p>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Produk Tidak Aktif</p>
                <div class="w-9 h-9 rounded-lg bg-stone-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M18.364 18.364A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($stats['inactive_products']) }}</p>
            <p class="stat-card-change">Produk disembunyikan dari publik</p>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Stok Menipis</p>
                <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($stats['low_stock_products']) }}</p>
            <p class="stat-card-change">Stok lebih dari 0 dan kurang dari 10 kg</p>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Artikel Blog</p>
                <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($stats['blogs']) }}</p>
            <p class="stat-card-change">Total artikel blog</p>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Testimoni</p>
                <div class="w-9 h-9 rounded-lg bg-kole-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-kole-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($stats['testimonials']) }}</p>
            <p class="stat-card-change">Total testimoni pelanggan</p>
        </div>
    </div>

    {{-- Tabel Produk Terbaru dan Artikel Terbaru --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-semibold text-stone-800">Produk Terbaru</h3>
                    <p class="text-xs text-stone-500 mt-1">5 produk terakhir yang ditambahkan.</p>
                </div>

                <a href="{{ route('admin.products.index') }}"
                   wire:navigate
                   class="text-xs font-semibold text-kole-700 hover:text-kole-900">
                    Lihat Semua
                </a>
            </div>

            <div class="card-body p-0">
                <div class="table-wrapper border-0 rounded-none">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($latestProducts as $product)
                                <tr>
                                    <td>
                                        <div>
                                            <p class="font-semibold text-stone-800">
                                                {{ $product->name }}
                                            </p>
                                            <p class="text-xs text-stone-400 mt-0.5">
                                                {{ $product->productForm?->name ?? 'Tanpa Bentuk' }}
                                                @if($product->origin)
                                                    · {{ $product->origin->name }}
                                                @endif
                                            </p>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="font-medium text-stone-700">
                                            {{ number_format((float) $product->stock, 2, ',', '.') }} kg
                                        </span>
                                    </td>

                                    <td>
                                        <span class="{{ $this->stockStatusBadge($product) }}">
                                            {{ $this->stockStatusLabel($product) }}
                                        </span>
                                    </td>

                                    <td class="text-right">
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                           wire:navigate
                                           class="table-btn-edit">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-stone-400 py-8">
                                        Belum ada produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="text-sm font-semibold text-stone-800">Artikel Terbaru</h3>
                    <p class="text-xs text-stone-500 mt-1">5 artikel blog terakhir yang dibuat.</p>
                </div>

                <a href="{{ route('admin.blog.index') }}"
                   wire:navigate
                   class="text-xs font-semibold text-kole-700 hover:text-kole-900">
                    Lihat Semua
                </a>
            </div>

            <div class="card-body p-0">
                <div class="table-wrapper border-0 rounded-none">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Artikel</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($latestBlogs as $blog)
                                <tr>
                                    <td>
                                        <div>
                                            <p class="font-semibold text-stone-800">
                                                {{ $blog->title }}
                                            </p>
                                            <p class="text-xs text-stone-400 mt-0.5">
                                                Oleh {{ $blog->author?->name ?? 'Admin' }}
                                            </p>
                                        </div>
                                    </td>

                                    <td>
                                        @if($blog->is_published)
                                            <span class="badge badge-success">Published</span>
                                        @else
                                            <span class="badge badge-warning">Draft</span>
                                        @endif
                                    </td>

                                    <td class="text-stone-500">
                                        {{ $blog->created_at?->translatedFormat('d M Y') ?? '-' }}
                                    </td>

                                    <td class="text-right">
                                        <a href="{{ route('admin.blog.edit', $blog->id) }}"
                                           wire:navigate
                                           class="table-btn-edit">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-stone-400 py-8">
                                        Belum ada artikel blog.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Aktivitas Ringkas --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-sm font-semibold text-stone-800">Aktivitas Ringkas</h3>
                <p class="text-xs text-stone-500 mt-1">
                    Ditampilkan otomatis jika tabel audit trail sudah tersedia.
                </p>
            </div>

            <a href="{{ route('admin.audit-trail.index') }}"
               wire:navigate
               class="text-xs font-semibold text-kole-700 hover:text-kole-900">
                Lihat Audit Trail
            </a>
        </div>

        <div class="card-body">
            @if($activities->isNotEmpty())
                <div class="space-y-3">
                    @foreach($activities as $activity)
                        <div class="flex items-start justify-between gap-4 rounded-lg border border-stone-100 bg-stone-50 px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-stone-800">
                                    {{ $activity['description'] }}
                                </p>

                                <p class="text-xs text-stone-500 mt-1">
                                    {{ $activity['user'] }}
                                    @if($activity['subject'])
                                        · {{ class_basename($activity['subject']) }}
                                    @endif
                                </p>
                            </div>

                            <span class="text-xs text-stone-400 whitespace-nowrap">
                                {{ $activity['time'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-lg border border-dashed border-stone-200 bg-stone-50 px-4 py-8 text-center">
                    <p class="text-sm font-medium text-stone-700">
                        Audit trail belum tersedia.
                    </p>
                    <p class="text-xs text-stone-500 mt-1">
                        Nanti jika fitur audit trail sudah dibuat, aktivitas terbaru akan muncul di sini.
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>