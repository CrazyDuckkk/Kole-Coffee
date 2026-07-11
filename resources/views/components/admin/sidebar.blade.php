{{--
    SIDEBAR ADMIN KOLE COFFEE
    ─────────────────────────────────────────────────────────────────
    Dipakai di layouts/admin.blade.php via <x-admin.sidebar />
    Alpine.js $sidebarOpen dikontrol dari layout parent.

    Menu ditampilkan berdasarkan role:
    - Semua admin : Dashboard, Produk, Stok, Blog, Testimoni, Laporan, Audit Trail, Pengaturan
    - Super Admin  : + Manajemen User, Full Audit Trail, Advanced Reports
--}}

<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-40
           w-64 flex flex-col
           bg-kole-dark
           transition-transform duration-300 ease-in-out
           lg:static lg:inset-auto lg:z-auto lg:translate-x-0"
>

    {{-- ══ LOGO AREA ══════════════════════════════════════════════ --}}
    <div class="flex items-center gap-3 px-5 h-16 border-b border-white/10 shrink-0">
        <div class="w-8 h-8 rounded-full bg-kole-caramel flex items-center justify-center shrink-0">
            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M2 19h18v2H2v-2zm2-3h14l1.5-9H2.5L4 16zm9-13a1 1 0 011 1v1h3v2h-1.07A5.003 5.003 0 0113 11V9h-2v2a5.003 5.003 0 01-3.93-4H6V5h3V4a1 1 0 011-1h3z"/>
            </svg>
        </div>
        <div class="leading-tight">
            <p class="font-display font-bold text-kole-cream text-base leading-none">KOLE Coffee</p>
            <p class="text-[10px] font-medium tracking-widest text-kole-cream/40 uppercase mt-0.5">Admin Panel</p>
        </div>
    </div>

    {{-- ══ NAVIGASI (scrollable jika konten panjang) ═══════════════ --}}
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5">

        {{-- ── Dashboard ── --}}
        @php $isDashboard = request()->routeIs('admin.dashboard') @endphp
        <a href="{{ route('admin.dashboard') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ $isDashboard ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>

        {{-- ── GRUP: Produk ── --}}
        <p class="text-[10px] font-semibold tracking-widest text-kole-cream/30 uppercase px-3 pt-4 pb-1">Produk</p>

        @php $isProducts = request()->routeIs('admin.products.*') @endphp
        <a href="{{ route('admin.products.index') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ $isProducts ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            Katalog Produk
        </a>

        @php $isStocks = request()->routeIs('admin.stocks.*') @endphp
        <a href="{{ route('admin.stocks.index') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ $isStocks ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Stok Produk
        </a>

        {{-- ── GRUP: Konten ── --}}
        <p class="text-[10px] font-semibold tracking-widest text-kole-cream/30 uppercase px-3 pt-4 pb-1">Konten</p>

        @php $isBlog = request()->routeIs('admin.blog.*') @endphp
        <a href="{{ route('admin.blog.index') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ $isBlog ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
            </svg>
            Blog
        </a>

        @php $isTestimonials = request()->routeIs('admin.testimonials.*') @endphp
        <a href="{{ route('admin.testimonials.index') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ $isTestimonials ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
            </svg>
            Testimoni
        </a>

        {{-- ── GRUP: Master Data ── --}}
        <p class="text-[10px] font-semibold tracking-widest text-kole-cream/30 uppercase px-3 pt-4 pb-1">Master Data</p>

        @php $isMaster = request()->routeIs('admin.master.*') @endphp

        <a href="{{ route('admin.master.species') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ request()->routeIs('admin.master.species') ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
            </svg>
            Spesies
        </a>

        <a href="{{ route('admin.master.origins') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ request()->routeIs('admin.master.origins') ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Asal Kopi
        </a>

        <a href="{{ route('admin.master.processes') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ request()->routeIs('admin.master.processes') ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Proses
        </a>

        <a href="{{ route('admin.master.roast-levels') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ request()->routeIs('admin.master.roast-levels') ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
            </svg>
            Roast Level
        </a>

        <a href="{{ route('admin.master.product-forms') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ request()->routeIs('admin.master.product-forms') ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            Bentuk Produk
        </a>

        {{-- ── GRUP: Laporan & Log ── --}}
        <p class="text-[10px] font-semibold tracking-widest text-kole-cream/30 uppercase px-3 pt-4 pb-1">Laporan & Log</p>

        @php $isReports = request()->routeIs('admin.reports.*') @endphp
        <a href="{{ route('admin.reports.index') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ $isReports ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Laporan
        </a>

        @php $isAudit = request()->routeIs('admin.audit-trail.*') @endphp
        <a href="{{ route('admin.audit-trail.index') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ $isAudit ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Audit Trail
        </a>

        {{-- ── GRUP: Pengaturan ── --}}
        <p class="text-[10px] font-semibold tracking-widest text-kole-cream/30 uppercase px-3 pt-4 pb-1">Pengaturan</p>

        @php $isSettings = request()->routeIs('admin.settings.*') @endphp
        <a href="{{ route('admin.settings.index') }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                  {{ $isSettings ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Pengaturan Website
        </a>

        {{-- ══ SUPER ADMIN ONLY ════════════════════════════════════ --}}
        @if(auth()->user()?->isSuperAdmin())

            {{-- Divider visual --}}
            <div class="mx-3 my-3 border-t border-kole-caramel/20"></div>

            <p class="text-[10px] font-semibold tracking-widest text-kole-caramel/60 uppercase px-3 pb-1 flex items-center gap-1.5">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                </svg>
                Super Admin
            </p>

            @php $isOwnerDashboard = request()->routeIs('superadmin.dashboard') @endphp
<a href="{{ route('superadmin.dashboard') }}" wire:navigate
   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
          {{ $isOwnerDashboard ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
    </svg>
    Dashboard Owner
</a>

            @php $isUsers = request()->routeIs('superadmin.users.*') @endphp
            <a href="{{ route('superadmin.users.index') }}" wire:navigate
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                      {{ $isUsers ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                Manajemen User
            </a>

            @php $isFullAudit = request()->routeIs('superadmin.full-audit-trail.*') @endphp
            <a href="{{ route('superadmin.full-audit-trail.index') }}" wire:navigate
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                      {{ $isFullAudit ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Full Audit Trail
            </a>

            @php $isAdvReports = request()->routeIs('superadmin.advanced-reports.*') @endphp
            <a href="{{ route('superadmin.advanced-reports.index') }}" wire:navigate
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150
                      {{ $isAdvReports ? 'bg-kole-caramel/20 text-kole-caramel font-semibold' : 'text-kole-cream/70 hover:bg-white/10 hover:text-kole-cream' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                </svg>
                Advanced Reports
            </a>

        @endif

    </nav>

    {{-- ══ INFO USER di bawah sidebar ═════════════════════════════ --}}
    <div class="px-4 py-3 border-t border-white/10 shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-kole-brown flex items-center justify-center shrink-0">
                <span class="text-xs font-bold text-kole-cream uppercase">
                    {{ substr(auth()->user()?->name ?? 'A', 0, 1) }}
                </span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-kole-cream truncate leading-none">
                    {{ auth()->user()?->name }}
                </p>
                <p class="text-xs text-kole-cream/40 mt-0.5 leading-none">
                    {{ auth()->user()?->isSuperAdmin() ? 'Super Admin' : 'Admin Operasional' }}
                </p>
            </div>
        </div>
    </div>

</aside>