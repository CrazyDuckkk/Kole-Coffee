<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $metaDescription ?? 'KOLE Coffee Roastery — Premium Single Origin Coffee dari Indonesia' }}">

    <title>{{ $title ?? 'KOLE Coffee Roastery' }}</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    {{-- Fonts sudah di-load dari app.css via Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Vite: CSS + JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Livewire Styles --}}
    @livewireStyles
</head>
<body class="bg-white text-stone-800 antialiased">

    {{-- ═══ NAVBAR ═══ --}}
    <x-public.navbar />

    {{-- ═══ KONTEN HALAMAN ═══ --}}
    {{-- Setiap Livewire component public akan dirender di sini --}}
    <main>
        {{ $slot }}
    </main>

    {{-- ═══ FOOTER ═══ --}}
    <x-public.footer />

    {{-- ═══ TOMBOL WHATSAPP FLOATING ═══ --}}
    <x-public.whatsapp-button />

    {{-- Livewire Scripts --}}
    @livewireScripts

</body>
</html>