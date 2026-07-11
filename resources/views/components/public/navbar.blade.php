{{--
    NAVBAR PUBLIC KOLE COFFEE
    - Sticky di atas saat scroll
    - Mobile: hamburger menu
    - Desktop: link horizontal
    - Aktif state otomatis berdasarkan route
--}}

<header
    x-data="{ open: false, scrolled: false }"
    x-init="
        window.addEventListener('scroll', () => {
            scrolled = window.scrollY > 20
        })
    "
    :class="scrolled
        ? 'bg-white shadow-md border-b border-stone-100'
        : 'bg-white/95 backdrop-blur-sm'"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
>
    <div class="container-public">
        <div class="flex items-center justify-between h-16 lg:h-18">

            {{-- ── LOGO ── --}}
            <a href="{{ route('home') }}"
               class="flex items-center gap-2.5 shrink-0"
               wire:navigate>
                {{-- Icon kopi sederhana SVG --}}
                <div class="w-8 h-8 rounded-full bg-kole-700 flex items-center justify-center">
                    <svg class="w-4 h-4 text-cream-100" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M2 19h18v2H2v-2zm2-3h14l1.5-9H2.5L4 16zm9-13a1 1 0 011 1v1h3v2h-1.07A5.003 5.003 0 0113 11V9h-2v2a5.003 5.003 0 01-3.93-4H6V5h3V4a1 1 0 011-1h3z"/>
                    </svg>
                </div>
                <div class="flex flex-col leading-tight">
                    <span class="font-display font-bold text-stone-900 text-lg leading-none">
                        KOLE
                    </span>
                    <span class="text-[10px] font-medium tracking-[0.15em] text-kole-600 uppercase leading-none">
                        Coffee Roastery
                    </span>
                </div>
            </a>

            {{-- ── NAVIGASI DESKTOP ── --}}
            <nav class="hidden lg:flex items-center gap-1">
                @php
                    $navLinks = [
                        ['label' => 'Beranda',       'route' => 'home'],
                        ['label' => 'Produk',         'route' => 'products.index'],
                        ['label' => 'Blog',           'route' => 'blog.index'],
                        ['label' => 'Testimoni',      'route' => 'testimonials'],
                        ['label' => 'Tentang KOLE',   'route' => 'about'],
                        ['label' => 'Kontak',         'route' => 'contact'],
                    ];
                @endphp

                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       wire:navigate
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition-all duration-150
                              {{ request()->routeIs($link['route'])
                                  ? 'text-kole-700 bg-kole-50'
                                  : 'text-stone-600 hover:text-kole-700 hover:bg-kole-50' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach

                {{-- Tombol WhatsApp Desktop --}}
                <a href="https://wa.me/{{ config('kole.whatsapp_number', '6281234567890') }}?text={{ urlencode('Halo KOLE Coffee, saya ingin bertanya tentang produk.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="ml-3 btn-primary text-sm px-4 py-2 flex items-center gap-2"
                >
                    {{-- Icon WhatsApp --}}
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    WhatsApp
                </a>
            </nav>

            {{-- ── HAMBURGER BUTTON (Mobile) ── --}}
            <button
                @click="open = !open"
                class="lg:hidden p-2 rounded-lg text-stone-600 hover:text-kole-700
                       hover:bg-kole-50 transition-colors"
                :aria-expanded="open"
                aria-label="Toggle menu"
            >
                {{-- Icon berubah antara hamburger dan X --}}
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

        </div>
    </div>

    {{-- ── MENU MOBILE ── --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="lg:hidden border-t border-stone-100 bg-white"
        @click.outside="open = false"
    >
        <nav class="container-public py-3 flex flex-col gap-1">

            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   wire:navigate
                   @click="open = false"
                   class="px-4 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ request()->routeIs($link['route'])
                              ? 'text-kole-700 bg-kole-50 font-semibold'
                              : 'text-stone-600 hover:text-kole-700 hover:bg-kole-50' }}"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach

            {{-- Tombol WhatsApp Mobile --}}
            <a href="https://wa.me/{{ config('kole.whatsapp_number', '6281234567890') }}?text={{ urlencode('Halo KOLE Coffee, saya ingin bertanya tentang produk.') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="mt-2 btn-primary text-sm flex items-center justify-center gap-2"
            >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                WhatsApp Kami
            </a>

        </nav>
    </div>

</header>

{{-- Spacer agar konten tidak tertutup navbar fixed --}}
<div class="h-16 lg:h-18"></div>