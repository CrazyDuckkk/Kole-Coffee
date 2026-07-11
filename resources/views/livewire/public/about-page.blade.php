<div>
    <section class="section-public section-cream">
        <div class="container-public">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="section-eyebrow mb-3">Tentang KOLE</p>
                    <h1 class="section-title mb-5">
                        Coffee Roastery dengan Karakter Rasa yang Konsisten
                    </h1>
                    <p class="section-subtitle">
                        {!! nl2br(e($settings->about)) !!}
                    </p>
                </div>

                <div class="bg-coffee-800 rounded-3xl p-8 text-cream-100 shadow-xl">
                    <p class="text-sm uppercase tracking-[0.2em] text-kole-300 mb-4">
                        Roastery Story
                    </p>
                    <h2 class="font-display text-3xl font-bold mb-4">
                        Cerita Roastery
                    </h2>
                    <p class="text-cream-100/70 leading-relaxed">
                        {!! nl2br(e($settings->roastery_story)) !!}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-public section-light">
        <div class="container-public">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white rounded-2xl border border-stone-100 p-7 shadow-sm">
                    <p class="section-eyebrow mb-3">Visi</p>
                    <h2 class="font-display text-2xl font-bold text-stone-900 mb-4">
                        Arah KOLE Coffee
                    </h2>
                    <p class="text-stone-600 leading-relaxed">
                        {!! nl2br(e($settings->vision)) !!}
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-stone-100 p-7 shadow-sm">
                    <p class="section-eyebrow mb-3">Misi</p>
                    <h2 class="font-display text-2xl font-bold text-stone-900 mb-4">
                        Cara Kami Bertumbuh
                    </h2>

                    <ul class="space-y-3">
                        @foreach($settings->lines('mission') as $mission)
                            <li class="flex gap-3 text-stone-600">
                                <span class="mt-2 w-2 h-2 rounded-full bg-kole-600 shrink-0"></span>
                                <span>{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section-public section-cream">
        <div class="container-public">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <p class="section-eyebrow mb-3">Brand Values</p>
                <h2 class="section-title mb-4">Nilai yang Kami Jaga</h2>
                <p class="section-subtitle mx-auto">
                    Prinsip utama KOLE Coffee dalam membangun produk dan pelayanan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($settings->lines('brand_values') as $value)
                    <div class="bg-white rounded-2xl border border-stone-100 p-6 text-center shadow-sm">
                        <div class="w-12 h-12 mx-auto mb-4 rounded-full bg-kole-100 flex items-center justify-center">
                            <span class="text-kole-700 font-bold">✓</span>
                        </div>
                        <h3 class="font-display text-xl font-bold text-stone-900">
                            {{ $value }}
                        </h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-public section-light">
        <div class="container-public">
            <div class="grid grid-cols-1 lg:grid-cols-[0.9fr_1.1fr] gap-10 items-start">
                <div>
                    <p class="section-eyebrow mb-3">Keunggulan Bisnis</p>
                    <h2 class="section-title mb-4">
                        Kenapa Memilih KOLE Coffee?
                    </h2>
                    <p class="section-subtitle">
                        KOLE Coffee tidak hanya menjual coffee beans, tetapi juga menghadirkan pengalaman produk yang rapi, responsif, dan mudah dipahami pelanggan.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($settings->lines('business_strengths') as $strength)
                        <div class="rounded-2xl border border-stone-100 bg-white p-5 shadow-sm">
                            <p class="font-semibold text-stone-800">
                                {{ $strength }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>