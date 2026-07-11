{{--
    TOPBAR ADMIN KOLE COFFEE
    ─────────────────────────────────────────────────────────────────
    Dipakai di layouts/admin.blade.php via <x-admin.topbar />
    Props yang digunakan dari Alpine.js parent: sidebarOpen (toggle)

    Berisi:
    - Hamburger button (mobile) → toggle sidebar
    - Judul halaman dinamis dari $pageTitle
    - Breadcrumb opsional
    - Badge role user
    - Tombol logout
--}}

<header class="sticky top-0 z-30 bg-white border-b border-stone-200 shadow-sm">
    <div class="flex items-center gap-3 px-4 h-16">

        {{-- ── Hamburger (Mobile only) ── --}}
        <button
            @click="sidebarOpen = !sidebarOpen"
            class="lg:hidden p-2 rounded-lg text-stone-500 hover:text-stone-700 hover:bg-stone-100 transition-colors"
            aria-label="Toggle sidebar"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        {{-- ── Judul Halaman ── --}}
        <div class="flex-1 min-w-0">
            <h1 class="text-base font-semibold text-stone-800 truncate font-sans">
                {{ $pageTitle ?? 'Admin Panel' }}
            </h1>
            {{-- Breadcrumb opsional --}}
            @isset($breadcrumb)
                <p class="text-xs text-stone-400 mt-0.5">{{ $breadcrumb }}</p>
            @endisset
        </div>

        {{-- ── Sisi Kanan: Info User + Logout ── --}}
        <div class="flex items-center gap-3 shrink-0">

            {{-- Badge Role --}}
            <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                         {{ auth()->user()?->isSuperAdmin()
                             ? 'bg-kole-caramel/15 text-kole-700'
                             : 'bg-stone-100 text-stone-600' }}">
                {{ auth()->user()?->isSuperAdmin() ? '✦ Super Admin' : 'Admin' }}
            </span>

            {{-- Nama User (desktop) --}}
            <span class="hidden md:block text-sm font-medium text-stone-700 truncate max-w-35">
                {{ auth()->user()?->name }}
            </span>

            {{-- Divider --}}
            <div class="hidden sm:block w-px h-5 bg-stone-200"></div>

            {{-- Tombol Logout --}}
            <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                    class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium
                           text-stone-500 hover:text-red-600 hover:bg-red-50
                           transition-all duration-150"
                    title="Logout"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span class="hidden sm:inline">Logout</span>
                </button>
            </form>

        </div>
    </div>
</header>