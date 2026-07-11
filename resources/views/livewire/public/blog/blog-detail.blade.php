<div>

    {{-- Hero dengan featured image --}}
    <section class="pt-20">

        {{-- Featured Image --}}
        @if($blog->featured_image)
            <div class="w-full aspect-21/7 overflow-hidden bg-stone-100">
                <img src="{{ asset('storage/' . $blog->featured_image) }}"
                     alt="{{ $blog->title }}"
                     class="w-full h-full object-cover">
            </div>
        @else
            <div class="w-full h-40 bg-linear-to-br from-kole-800 to-coffee-900"></div>
        @endif

    </section>

    {{-- Konten Utama --}}
    <section class="section-public section-light">
        <div class="container-public">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-10 lg:gap-14">

                {{-- ── ARTIKEL (3/4) ── --}}
                <article class="lg:col-span-3">

                    {{-- Meta --}}
                    <div class="flex flex-wrap items-center gap-3 mb-5">
                        <a href="{{ route('blog.index') }}"
                           wire:navigate
                           class="text-xs font-semibold text-kole-600 hover:text-kole-700
                                  bg-kole-50 px-3 py-1 rounded-full border border-kole-100">
                            ← Blog
                        </a>
                        <span class="text-stone-300">|</span>
                        <span class="text-xs text-stone-400">{{ $blog->formatted_date }}</span>
                        <span class="text-stone-300">|</span>
                        <span class="text-xs text-stone-400">{{ $blog->reading_time }}</span>
                        @if($blog->author)
                            <span class="text-stone-300">|</span>
                            <span class="text-xs text-stone-400">Oleh {{ $blog->author->name }}</span>
                        @endif
                    </div>

                    {{-- Judul --}}
                    <h1 class="font-display text-3xl md:text-4xl font-bold text-stone-900 leading-tight mb-5">
                        {{ $blog->title }}
                    </h1>

                    {{-- Excerpt --}}
                    @if($blog->excerpt)
                        <p class="text-lg text-stone-500 leading-relaxed border-l-4 border-kole-300 pl-4 mb-8 italic">
                            {{ $blog->excerpt }}
                        </p>
                    @endif

                    {{-- Konten HTML --}}
                    <div class="prose prose-stone prose-lg max-w-none
                                prose-headings:font-display prose-headings:text-stone-900
                                prose-a:text-kole-600 prose-a:no-underline hover:prose-a:underline
                                prose-blockquote:border-kole-400 prose-blockquote:text-stone-500
                                prose-strong:text-stone-800">
                        {!! $blog->content !!}
                    </div>

                    {{-- Share / CTA bawah artikel --}}
                    <div class="mt-12 pt-8 border-t border-stone-100 flex flex-col sm:flex-row
                                items-start sm:items-center justify-between gap-4">
                        <p class="text-stone-500 text-sm">Ada pertanyaan tentang kopi?</p>
                        <a href="https://wa.me/{{ config('kole.whatsapp_number', '6281234567890') }}?text={{ urlencode('Halo KOLE Coffee! Saya baru baca artikel "' . $blog->title . '" dan ingin bertanya lebih lanjut.') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn-primary gap-2 text-sm">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Tanya via WhatsApp
                        </a>
                    </div>

                </article>

                {{-- ── SIDEBAR (1/4) ── --}}
                <aside class="lg:col-span-1">

                    {{-- Artikel Terbaru --}}
                    @if($relatedBlogs->isNotEmpty())
                        <div class="bg-cream-50 rounded-2xl p-5 border border-stone-100">
                            <h3 class="font-display font-semibold text-stone-800 text-base mb-4">
                                Artikel Lainnya
                            </h3>
                            <div class="flex flex-col gap-4">
                                @foreach($relatedBlogs as $related)
                                    <a href="{{ route('blog.show', $related->slug) }}"
                                       wire:navigate
                                       class="group flex gap-3 items-start">
                                        {{-- Thumbnail --}}
                                        <div class="w-16 h-12 rounded-lg overflow-hidden bg-stone-100 shrink-0">
                                            @if($related->featured_image)
                                                <img src="{{ asset('storage/' . $related->featured_image) }}"
                                                     alt="{{ $related->title }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-kole-50 flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-kole-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-stone-700 leading-snug
                                                       group-hover:text-kole-700 transition-colors line-clamp-2">
                                                {{ $related->title }}
                                            </p>
                                            <p class="text-xs text-stone-400 mt-1">
                                                {{ $related->formatted_date }}
                                            </p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- CTA Sidebar --}}
                    <div class="mt-5 bg-coffee-800 rounded-2xl p-5 text-center">
                        <p class="text-kole-300 text-xs font-semibold uppercase tracking-wider mb-2">
                            Tertarik dengan kopi kami?
                        </p>
                        <p class="text-cream-100/80 text-sm mb-4 leading-relaxed">
                            Jelajahi katalog single origin pilihan kami.
                        </p>
                        <a href="{{ route('products.index') }}"
                           wire:navigate
                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-kole-400 hover:bg-kole-300
                                  text-coffee-900 font-bold text-sm rounded-lg transition-colors">
                            Lihat Katalog →
                        </a>
                    </div>

                </aside>

            </div>
        </div>
    </section>

</div>