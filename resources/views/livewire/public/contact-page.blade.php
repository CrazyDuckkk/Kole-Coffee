<div>
    <section class="section-public section-cream">
        <div class="container-public">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="section-eyebrow mb-3">Kontak</p>
                <h1 class="section-title mb-4">Hubungi KOLE Coffee</h1>
                <p class="section-subtitle mx-auto">
                    Punya pertanyaan tentang coffee beans, pemesanan, atau kebutuhan bisnis?
                    Hubungi kami melalui kontak berikut.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-[1fr_0.9fr] gap-8 items-start">
                <div class="bg-white rounded-3xl border border-stone-100 p-7 lg:p-8 shadow-sm">
                    <h2 class="font-display text-2xl font-bold text-stone-900 mb-6">
                        Informasi Kontak
                    </h2>

                    <div class="space-y-5">
                        <div class="flex gap-4">
                            <div class="w-11 h-11 rounded-xl bg-kole-100 flex items-center justify-center shrink-0">
                                <span class="text-kole-700 font-bold">📍</span>
                            </div>
                            <div>
                                <p class="font-semibold text-stone-900 mb-1">Alamat</p>
                                <p class="text-stone-600 leading-relaxed">
                                    {!! nl2br(e($settings->address)) !!}
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-11 h-11 rounded-xl bg-kole-100 flex items-center justify-center shrink-0">
                                <span class="text-kole-700 font-bold">☎</span>
                            </div>
                            <div>
                                <p class="font-semibold text-stone-900 mb-1">WhatsApp</p>
                                <a href="{{ $settings->whatsappUrl() }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="text-kole-700 hover:text-kole-900 font-medium">
                                    {{ $settings->whatsapp_number }}
                                </a>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-11 h-11 rounded-xl bg-kole-100 flex items-center justify-center shrink-0">
                                <span class="text-kole-700 font-bold">✉</span>
                            </div>
                            <div>
                                <p class="font-semibold text-stone-900 mb-1">Email</p>
                                <a href="mailto:{{ $settings->email }}"
                                   class="text-kole-700 hover:text-kole-900 font-medium">
                                    {{ $settings->email }}
                                </a>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-11 h-11 rounded-xl bg-kole-100 flex items-center justify-center shrink-0">
                                <span class="text-kole-700 font-bold">⏰</span>
                            </div>
                            <div>
                                <p class="font-semibold text-stone-900 mb-1">Jam Operasional</p>
                                <p class="text-stone-600 leading-relaxed">
                                    {!! nl2br(e($settings->operational_hours)) !!}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <x-public.whatsapp-button
    variant="primary"
    label="Chat via WhatsApp"
    message="Halo KOLE Coffee, saya ingin bertanya tentang company profile dan produk coffee beans."
    class="w-full sm:w-auto"
/>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-coffee-800 rounded-3xl p-7 lg:p-8 text-cream-100 shadow-xl">
                        <p class="section-eyebrow mb-3 text-kole-300">Social Media</p>
                        <h2 class="font-display text-2xl font-bold mb-5">
                            Ikuti KOLE Coffee
                        </h2>

                        <div class="space-y-3">
                            @if($settings->instagram_url)
                                <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer"
                                   class="block rounded-xl bg-white/10 px-4 py-3 hover:bg-white/15 transition">
                                    Instagram
                                </a>
                            @endif

                            @if($settings->facebook_url)
                                <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer"
                                   class="block rounded-xl bg-white/10 px-4 py-3 hover:bg-white/15 transition">
                                    Facebook
                                </a>
                            @endif

                            @if($settings->tiktok_url)
                                <a href="{{ $settings->tiktok_url }}" target="_blank" rel="noopener noreferrer"
                                   class="block rounded-xl bg-white/10 px-4 py-3 hover:bg-white/15 transition">
                                    TikTok
                                </a>
                            @endif

                            @if(!$settings->instagram_url && !$settings->facebook_url && !$settings->tiktok_url)
                                <p class="text-cream-100/60">
                                    Social media akan segera diperbarui.
                                </p>
                            @endif
                        </div>
                    </div>

                    @if($settings->maps_url)
                        <div class="bg-white rounded-3xl border border-stone-100 p-7 shadow-sm">
                            <h2 class="font-display text-2xl font-bold text-stone-900 mb-3">
                                Lokasi
                            </h2>
                            <p class="text-stone-500 mb-5">
                                Buka lokasi KOLE Coffee melalui Google Maps.
                            </p>

                            <a href="{{ $settings->maps_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn-secondary">
                                Buka Google Maps
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>