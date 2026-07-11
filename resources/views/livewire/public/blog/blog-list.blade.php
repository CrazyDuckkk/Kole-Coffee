<div>

    {{-- Hero --}}
    <section class="pt-28 pb-12 bg-cream-50 border-b border-stone-100">
        <div class="container-public">
            <p class="section-eyebrow mb-3">Jurnal KOLE Coffee</p>
            <h1 class="section-title">Blog & Artikel</h1>
            <p class="section-subtitle mt-3">
                Edukasi kopi, tips brewing, cerita origin, dan insight dari dunia roastery kami.
            </p>

            {{-- Search --}}
            <div class="mt-6 max-w-md relative">
                <input wire:model.live.debounce.400ms="search"
                       type="text"
                       placeholder="Cari artikel..."
                       class="form-input pl-10 pr-4 py-3 text-sm">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                </svg>
                @if($search)
                    <button wire:click="$set('search', '')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                @endif
            </div>
        </div>
    </section>

    {{-- List Artikel --}}
    <section class="section-public section-light">
        <div class="container-public">

            {{-- Info hasil search --}}
            @if($search)
                <p class="text-sm text-stone-500 mb-6">
                    Menampilkan hasil untuk
                    <span class="font-semibold text-stone-800">"{{ $search }}"</span>
                    — {{ $blogs->total() }} artikel ditemukan
                </p>
            @endif

            @if($blogs->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($blogs as $blog)
                        <x-public.blog-card :blog="$blog" />
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($blogs->hasPages())
                    <div class="mt-10 flex justify-center">
                        {{ $blogs->links() }}
                    </div>
                @endif

            @else
                <div class="text-center py-20">
                    <svg class="w-12 h-12 mx-auto mb-4 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <p class="text-stone-500 font-medium">
                        {{ $search ? 'Artikel tidak ditemukan.' : 'Belum ada artikel yang dipublish.' }}
                    </p>
                    @if($search)
                        <button wire:click="$set('search', '')"
                                class="mt-3 text-sm text-kole-600 hover:text-kole-700 font-medium">
                            ← Lihat semua artikel
                        </button>
                    @endif
                </div>
            @endif

        </div>
    </section>

</div>