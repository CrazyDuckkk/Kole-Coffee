<div>

{{-- ════════════════════════════════════════════════════════════
     SECTION 1 — HERO
     Background gelap coffee, teks terang, CTA 2 tombol
     ════════════════════════════════════════════════════════════ --}}
<section class="relative min-h-[90vh] flex items-center bg-coffee-900 overflow-hidden">

    {{-- Pattern dekoratif background --}}
    <div class="absolute inset-0 opacity-10"
         style="background-image: radial-gradient(circle at 20% 50%, #c97f22 0%, transparent 50%),
                                  radial-gradient(circle at 80% 20%, #8a4b18 0%, transparent 40%);">
    </div>

    {{-- Garis dekoratif kanan --}}
    <div class="absolute right-0 top-0 bottom-0 w-px bg-linear-to-b from-transparent via-kole-600/30 to-transparent"></div>

    <div class="container-public relative z-10">
        <div class="max-w-2xl">

            {{-- Eyebrow --}}
            <p class="inline-flex items-center gap-2 text-kole-300 text-xs font-semibold tracking-[0.15em] uppercase mb-6">
                <span class="w-8 h-px bg-kole-400 inline-block"></span>
                Single Origin Coffee Roastery
            </p>

            {{-- Heading utama --}}
            <h1 class="font-display text-5xl md:text-6xl lg:text-7xl font-bold text-cream-50 leading-[1.1] mb-6">
                Dari Kebun<br>
                <span class="text-kole-400">ke Cangkir</span><br>
                Anda.
            </h1>

            {{-- Deskripsi --}}
            <p class="text-cream-200/80 text-lg leading-relaxed mb-10 max-w-lg">
                KOLE Coffee Roastery menghadirkan green beans dan roasted beans
                single origin terbaik dari pegunungan Indonesia, diproses dengan
                presisi untuk setiap sip yang bermakna.
            </p>

            {{-- CTA --}}
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('products.index') }}"
                   wire:navigate
                   class="btn-primary text-base px-8 py-3.5 gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 11H5m14 0l-7-7m7 7l-7 7"/>
                    </svg>
                    Lihat Katalog
                </a>
                <x-public.whatsapp-button
                    href="{{ $whatsappUrl }}"
                    variant="outline-light"
                    label="Hubungi via WhatsApp"
                />
            </div>

        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-cream-100/40">
        <span class="text-xs tracking-widest uppercase">Scroll</span>
        <div class="w-px h-8 bg-linear-to-b from-cream-100/40 to-transparent"></div>
    </div>

</section>


{{-- ════════════════════════════════════════════════════════════
     SECTION 2 — VALUE PROPOSITION
     3 keunggulan singkat, ikon, teks pendek
     ════════════════════════════════════════════════════════════ --}}
<section class="section-public section-cream border-b border-stone-100">
    <div class="container-public">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">

            {{-- Value 1 --}}
            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-kole-100 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7 text-kole-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-display font-bold text-stone-900 text-lg mb-2">Traceable Origin</h3>
                    <p class="text-stone-500 text-sm leading-relaxed">
                        Setiap biji kopi kami dapat dilacak langsung ke petani dan kebun asalnya.
                        Transparansi dari hulu ke hilir.
                    </p>
                </div>
            </div>

            {{-- Value 2 --}}
            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-kole-100 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7 text-kole-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-display font-bold text-stone-900 text-lg mb-2">Quality Assured</h3>
                    <p class="text-stone-500 text-sm leading-relaxed">
                        Setiap lot diuji melalui proses cupping ketat sebelum sampai ke tangan Anda.
                        Konsistensi adalah janji kami.
                    </p>
                </div>
            </div>

            {{-- Value 3 --}}
            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-kole-100 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7 text-kole-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-display font-bold text-stone-900 text-lg mb-2">Freshly Roasted</h3>
                    <p class="text-stone-500 text-sm leading-relaxed">
                        Roasted to order — kami memanggang sesuai pesanan agar kopi selalu
                        berada di puncak kesegarannya saat tiba di meja Anda.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     SECTION 3 — FEATURED PRODUCTS
     Grid 3 kartu produk unggulan
     ════════════════════════════════════════════════════════════ --}}
<section class="section-public section-light">
    <div class="container-public">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
            <div>
                <p class="section-eyebrow mb-2">Pilihan Terbaik Kami</p>
                <h2 class="section-title">Produk Unggulan</h2>
            </div>
            <a href="{{ route('products.index') }}"
               wire:navigate
               class="btn-secondary text-sm shrink-0 self-start sm:self-auto">
                Lihat Semua Produk →
            </a>
        </div>

        @if($featuredProducts->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredProducts as $product)
                    <x-public.product-card :product="$product" />
                @endforeach
            </div>
        @else
            {{-- Fallback jika belum ada produk featured --}}
            <div class="text-center py-16 text-stone-400">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <p class="text-sm">Produk unggulan akan segera hadir.</p>
            </div>
        @endif

    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     SECTION 4 — TENTANG KOLE (singkat)
     Split layout: teks kiri, stats kanan
     ════════════════════════════════════════════════════════════ --}}
<section class="section-public section-cream">
    <div class="container-public">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">

            {{-- Teks --}}
            <div>
                <p class="section-eyebrow mb-3">Tentang Kami</p>
                <h2 class="section-title mb-5">
                    Lebih dari Sekadar<br>
                    <span class="text-kole-600">Secangkir Kopi</span>
                </h2>
                <p class="text-stone-500 leading-relaxed mb-5">
                    KOLE Coffee Roastery lahir dari kecintaan mendalam terhadap kopi Indonesia.
                    Kami bekerja langsung bersama petani lokal di berbagai daerah penghasil kopi
                    terbaik — Gayo, Toraja, Flores, dan lebih banyak lagi.
                </p>
                <p class="text-stone-500 leading-relaxed mb-8">
                    Setiap batch yang kami roast merupakan hasil dari proses panjang: dari
                    memilih green beans terbaik, menguji profil rasa, hingga memastikan setiap
                    biji mencapai potensi maksimalnya sebelum sampai ke tangan Anda.
                </p>
                <a href="{{ route('about') }}"
                   wire:navigate
                   class="btn-primary gap-2">
                    Kenali KOLE Coffee
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            {{-- Stats / angka --}}
            <div class="grid grid-cols-2 gap-5">

                <div class="bg-white rounded-2xl p-6 border border-stone-100 shadow-sm">
                    <p class="font-display text-4xl font-bold text-kole-700 mb-1">15+</p>
                    <p class="text-stone-500 text-sm leading-snug">Origin Kopi<br>dari Seluruh Indonesia</p>
                </div>

                <div class="bg-coffee-800 rounded-2xl p-6 text-cream-100">
                    <p class="font-display text-4xl font-bold text-kole-300 mb-1">500+</p>
                    <p class="text-cream-200/70 text-sm leading-snug">Pelanggan Puas<br>di Seluruh Indonesia</p>
                </div>

                <div class="bg-coffee-800 rounded-2xl p-6 text-cream-100">
                    <p class="font-display text-4xl font-bold text-kole-300 mb-1">3+</p>
                    <p class="text-cream-200/70 text-sm leading-snug">Tahun Pengalaman<br>di Industri Kopi</p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-stone-100 shadow-sm">
                    <p class="font-display text-4xl font-bold text-kole-700 mb-1">100%</p>
                    <p class="text-stone-500 text-sm leading-snug">Single Origin<br>No Blend</p>
                </div>

            </div>

        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     SECTION 5 — KEUNGGULAN BRAND
     3-4 poin dengan ikon dan keterangan
     ════════════════════════════════════════════════════════════ --}}
<section class="section-public bg-coffee-800">
    <div class="container-public">

        <div class="text-center mb-12">
            <p class="section-eyebrow text-kole-300 mb-3">Mengapa KOLE?</p>
            <h2 class="section-title text-cream-100">Standar yang Tidak Kami Kompromikan</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            @php
            $features = [
                [
                    'icon' => 'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3',
                    'title' => 'Direct Trade',
                    'desc'  => 'Hubungan langsung dengan petani menjamin kualitas dan harga yang adil untuk semua pihak.',
                ],
                [
                    'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
                    'title' => 'Roast to Order',
                    'desc'  => 'Kami tidak menyimpan stok roasted lama. Setiap pesanan dipanggang segar sebelum dikirim.',
                ],
                [
                    'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
                    'title' => 'Tasting Notes',
                    'desc'  => 'Setiap produk dilengkapi catatan rasa dari hasil cupping session bersama Q Grader kami.',
                ],
                [
                    'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
                    'title' => 'Konsultasi Gratis',
                    'desc'  => 'Bingung pilih kopi yang tepat? Tim kami siap membantu via WhatsApp tanpa biaya konsultasi.',
                ],
            ];
            @endphp

            @foreach($features as $feature)
                <div class="flex flex-col gap-4 p-6 rounded-2xl bg-white/5 border border-white/10
                            hover:bg-white/10 transition-colors">
                    <div class="w-11 h-11 rounded-xl bg-kole-600/30 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-kole-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="{{ $feature['icon'] }}"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display font-semibold text-cream-100 text-base mb-1.5">
                            {{ $feature['title'] }}
                        </h3>
                        <p class="text-cream-200/60 text-sm leading-relaxed">
                            {{ $feature['desc'] }}
                        </p>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     SECTION 6 — TESTIMONI UNGGULAN
     3 kartu testimoni dengan bintang rating
     ════════════════════════════════════════════════════════════ --}}
<section class="section-public section-cream">
    <div class="container-public">
        <div class="text-center mb-10">
            <p class="section-eyebrow mb-3">Kata Mereka</p>
            <h2 class="section-title">Pelanggan yang Berbicara</h2>
        </div>

        @if($testimonials->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($testimonials as $testimonial)
                    <x-public.testimonial-card :testimonial="$testimonial" />
                @endforeach
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('testimonials') }}"
                   wire:navigate
                   class="btn-ghost text-kole-700 font-semibold text-sm">
                    Lihat Semua Testimoni →
                </a>
            </div>
        @else
            <div class="text-center py-12 text-stone-400 text-sm">
                Testimoni akan segera hadir.
            </div>
        @endif
    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     SECTION 7 — ARTIKEL TERBARU
     3 blog card horizontal/grid
     ════════════════════════════════════════════════════════════ --}}
<section class="section-public section-light">
    <div class="container-public">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
            <div>
                <p class="section-eyebrow mb-2">Dari Jurnal Kami</p>
                <h2 class="section-title">Artikel Terbaru</h2>
            </div>
            <a href="{{ route('blog.index') }}"
               wire:navigate
               class="btn-secondary text-sm shrink-0 self-start sm:self-auto">
                Semua Artikel →
            </a>
        </div>

        @if($latestBlogs->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($latestBlogs as $blog)
                    <a href="{{ route('blog.show', $blog->slug) }}"
                       wire:navigate
                       class="group flex flex-col bg-white rounded-2xl border border-stone-100
                              overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200">

                        {{-- Gambar cover --}}
                        <div class="aspect-video bg-cream-100 overflow-hidden">
                            @if($blog->cover_image)
                                <img src="{{ asset('storage/' . $blog->cover_image) }}"
                                     alt="{{ $blog->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-kole-50">
                                    <svg class="w-10 h-10 text-kole-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        {{-- Konten card --}}
                        <div class="p-5 flex flex-col gap-2 flex-1">
                            <p class="text-xs text-stone-400 font-medium">
                                {{ $blog->formatted_date }}
                            </p>
                            <h3 class="font-display font-bold text-stone-900 text-base leading-snug
                                       group-hover:text-kole-700 transition-colors line-clamp-2">
                                {{ $blog->title }}
                            </h3>
                            @if($blog->excerpt)
                                <p class="text-stone-500 text-sm leading-relaxed line-clamp-2 flex-1">
                                    {{ $blog->excerpt }}
                                </p>
                            @endif
                            <p class="text-kole-600 text-sm font-semibold mt-2 group-hover:gap-2 transition-all">
                                Baca selengkapnya →
                            </p>
                        </div>

                    </a>
                @endforeach
            </div>

        @else
            <div class="text-center py-12 text-stone-400 text-sm">
                Artikel akan segera hadir.
            </div>
        @endif

    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     SECTION 8 — CTA KATALOG
     Banner lebar dengan background kopi
     ════════════════════════════════════════════════════════════ --}}
<section class="section-public bg-kole-800">
    <div class="container-public">
        <div class="max-w-2xl mx-auto text-center">

            <p class="section-eyebrow text-kole-300 mb-4">Ready to Brew?</p>
            <h2 class="font-display text-4xl md:text-5xl font-bold text-cream-50 mb-5 leading-tight">
                Temukan Kopi Sempurna<br>untuk Anda
            </h2>
            <p class="text-cream-100/70 text-lg mb-10 leading-relaxed">
                Jelajahi koleksi green beans dan roasted beans kami yang dikurasi
                langsung dari petani terbaik Indonesia.
            </p>

            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('products.index') }}"
                   wire:navigate
                   class="inline-flex items-center gap-2 px-8 py-4 bg-kole-400 hover:bg-kole-300
                          text-coffee-900 font-bold text-base rounded-lg transition-all duration-200
                          hover:-translate-y-0.5 shadow-lg shadow-kole-900/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 11H5m14 0l-7-7m7 7l-7 7"/>
                    </svg>
                    Jelajahi Katalog
                </a>
                <x-public.whatsapp-button
                    href="{{ $whatsappUrl }}"
                    variant="outline-light-lg"
                    label="Tanya via WhatsApp"
                />
            </div>

        </div>
    </div>
</section>

</div>