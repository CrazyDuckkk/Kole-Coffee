<div>
    {{-- Toast --}}
    <div
        x-data="{ show: false, message: '', type: 'success' }"
        x-on:notify.window="message = $event.detail[0].message; type = $event.detail[0].type; show = true; setTimeout(() => show = false, 3500)"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-end="opacity-0"
        class="fixed top-5 right-5 z-50 min-w-72"
        style="display:none"
    >
        <div :class="{ 'alert-success': type==='success', 'alert-danger': type==='error' }"
             class="flex items-center gap-3 px-4 py-3 rounded-xl border shadow-lg text-sm font-medium">
            <span x-text="message"></span>
        </div>
    </div>

    {{-- Flash session --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)"
             class="fixed top-5 right-5 z-50 min-w-72">
            <div class="alert-success flex items-center gap-3 px-4 py-3 rounded-xl border shadow-lg text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Header --}}
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Manajemen Blog</h2>
            <p class="admin-page-subtitle">Kelola artikel edukasi dan konten SEO KOLE Coffee.</p>
        </div>
        <a href="{{ route('admin.blog.create') }}" wire:navigate class="btn-primary gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tulis Artikel
        </a>
    </div>

    {{-- Search --}}
    <div class="bg-white rounded-xl border border-stone-200 mb-4 px-4 py-3 flex items-center gap-3">
        <div class="form-input-group flex-1 max-w-sm">
            <svg class="form-input-group-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input wire:model.live.debounce.300ms="search"
                   type="search"
                   placeholder="Cari judul atau ringkasan..."
                   class="form-input pl-9">
        </div>
        <p class="text-sm text-stone-400 ml-auto">{{ $blogs->total() }} artikel</p>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">
        <div class="table-wrapper">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-200 bg-stone-50">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Artikel</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Status</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Tanggal</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($blogs as $blog)
                        <tr class="hover:bg-stone-50 transition-colors">

                            {{-- Judul + Excerpt --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    {{-- Thumbnail --}}
                                    <div class="w-14 h-10 rounded-lg overflow-hidden bg-stone-100 shrink-0">
                                        @if($blog->featured_image)
                                            <img src="{{ asset('storage/' . $blog->featured_image) }}"
                                                 alt="{{ $blog->title }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-5 h-5 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-medium text-stone-800 line-clamp-1">{{ $blog->title }}</p>
                                        <p class="text-xs text-stone-400 mt-0.5 font-mono">{{ $blog->slug }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3">
                                <button wire:click="togglePublish({{ $blog->id }})"
                                        wire:loading.attr="disabled"
                                        class="cursor-pointer">
                                    @if($blog->is_published)
                                        <span class="badge badge-success">● Published</span>
                                    @else
                                        <span class="badge badge-warning">○ Draft</span>
                                    @endif
                                </button>
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-4 py-3 text-stone-500 text-xs">
                                {{ $blog->published_at?->format('d M Y') ?? $blog->created_at->format('d M Y') }}
                            </td>

                            {{-- Aksi --}}
                            <td class="px-4 py-3">
                                <div class="table-actions justify-end">
                                    <a href="{{ route('blog.show', $blog->slug) }}"
                                       target="_blank"
                                       class="table-btn-edit gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                        Preview
                                    </a>
                                    <a href="{{ route('admin.blog.edit', $blog->id) }}"
                                       wire:navigate
                                       class="table-btn-edit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <button wire:click="delete({{ $blog->id }})"
                                            wire:confirm="Yakin ingin menghapus artikel ini? Gambar juga akan dihapus."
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
                            <td colspan="4" class="px-4 py-14 text-center">
                                <svg class="w-10 h-10 mx-auto mb-3 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                </svg>
                                <p class="text-sm font-medium text-stone-500">Belum ada artikel</p>
                                <p class="text-xs text-stone-400 mt-1">Klik "Tulis Artikel" untuk memulai.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($blogs->hasPages())
            <div class="px-4 py-3 border-t border-stone-100">
                {{ $blogs->links() }}
            </div>
        @endif
    </div>
</div>