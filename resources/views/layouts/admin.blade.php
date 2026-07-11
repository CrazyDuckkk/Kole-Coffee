<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin' }} — KOLE Coffee</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

{{--
    x-data di <body> → state Alpine.js tersedia untuk SELURUH layout:
    - sidebarOpen : kontrol sidebar mobile (default tertutup)
--}}
<body
    class="h-full bg-stone-50 font-sans antialiased"
    x-data="{ sidebarOpen: false }"
>

    {{-- ══ WRAPPER UTAMA ════════════════════════════════════════════ --}}
    {{--
        Struktur:
        [sidebar 256px fixed] | [kolom kanan: topbar + content]

        Desktop: sidebar selalu tampil, layout flex berdampingan
        Mobile : sidebar absolute overlay, di-toggle dengan sidebarOpen
    --}}
    <div class="flex h-full">

        {{-- ── SIDEBAR ── --}}
        <x-admin.sidebar />

        {{-- ── OVERLAY mobile (gelap di belakang sidebar) ── --}}
        <div
            x-show="sidebarOpen"
            x-transition:enter="transition-opacity ease-linear duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-black/50 lg:hidden"
            style="display: none;"
        ></div>

        {{-- ── KOLOM KANAN (topbar + konten) ── --}}
        <div class="flex flex-col flex-1 min-w-0 min-h-full">

            {{-- Topbar — menerima $pageTitle dari Livewire component --}}
            <x-admin.topbar :pageTitle="$title ?? 'Admin Panel'" />

            {{-- ── AREA KONTEN UTAMA ── --}}
            <main class="flex-1 overflow-y-auto">

                {{-- Flash message global — tampil jika ada session --}}
                @if(session('success'))
                    <div class="mx-6 mt-4">
                        <div class="alert-success flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mx-6 mt-4">
                        <div class="alert-danger flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                {{-- Slot — diisi oleh masing-masing Livewire component --}}
                <div class="p-6">
                    {{ $slot }}
                </div>

            </main>

        </div>
    </div>

    @livewireScripts
</body>
</html>