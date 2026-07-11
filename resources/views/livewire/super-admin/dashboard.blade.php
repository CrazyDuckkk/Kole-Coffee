<div class="space-y-6">

    {{-- ══ HEADER ══════════════════════════════════════════════ --}}
    <div class="admin-page-header">
        <div>
            <p class="text-sm font-medium text-kole-700">Super Admin / Dashboard Owner</p>
            <h1 class="admin-page-title mt-1">Dashboard Owner KOLE Coffee</h1>
            <p class="admin-page-subtitle">
                Ringkasan visual untuk memantau komposisi produk, status stok,
                performa konten, dan aktivitas admin.
            </p>
        </div>
        <p class="hidden text-xs text-stone-400 lg:block">
            {{ now()->translatedFormat('l, d F Y') }}
        </p>
    </div>

    {{-- ══ SUMMARY CARDS ════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4 xl:grid-cols-7">

        <div class="stat-card xl:col-span-1">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Total Produk</p>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-kole-50">
                    <svg class="h-5 w-5 text-kole-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($summary['totalProducts']) }}</p>
            <p class="stat-card-change">Semua produk katalog</p>
        </div>

        <div class="stat-card xl:col-span-1">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Produk Aktif</p>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-50">
                    <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($summary['activeProducts']) }}</p>
            <p class="stat-card-change">Tampil di public catalog</p>
        </div>

        <div class="stat-card xl:col-span-1">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Stok Menipis</p>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50">
                    <svg class="h-5 w-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($summary['lowStockProducts']) }}</p>
            <p class="stat-card-change">Stok &lt; 10 kg</p>
        </div>

        <div class="stat-card xl:col-span-1">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Stok Habis</p>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-50">
                    <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($summary['emptyProducts']) }}</p>
            <p class="stat-card-change">Stok ≤ 0</p>
        </div>

        <div class="stat-card xl:col-span-1">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Artikel Blog</p>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50">
                    <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($summary['totalBlogs']) }}</p>
            <p class="stat-card-change">Total konten blog</p>
        </div>

        <div class="stat-card xl:col-span-1">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Product Form</p>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-kole-50">
                    <svg class="h-5 w-5 text-kole-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($summary['totalProductForms']) }}</p>
            <p class="stat-card-change">Master bentuk produk</p>
        </div>

        <div class="stat-card xl:col-span-1">
            <div class="flex items-center justify-between">
                <p class="stat-card-label">Species</p>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-stone-100">
                    <svg class="h-5 w-5 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                </div>
            </div>
            <p class="stat-card-value">{{ number_format($summary['totalSpecies']) }}</p>
            <p class="stat-card-change">Master species kopi</p>
        </div>

    </div>

    {{-- ══ CHART ROW 1: Product Form + Species ════════════════ --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- Chart 1: Product Form (Bar vertikal) --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="text-sm font-semibold text-stone-800">
                        Produk per Product Form
                    </h2>
                    <p class="mt-1 text-xs text-stone-500">
                        Distribusi produk berdasarkan bentuk (Green Beans / Roasted Beans).
                    </p>
                </div>
            </div>
            <div class="card-body">
                {{-- wire:ignore wajib ada agar Livewire tidak menghapus DOM chart --}}
                <div wire:ignore id="chart-product-forms" class="min-h-72"></div>
            </div>
        </div>

        {{-- Chart 2: Species (Bar horizontal) --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="text-sm font-semibold text-stone-800">
                        Produk per Species
                    </h2>
                    <p class="mt-1 text-xs text-stone-500">
                        Distribusi produk berdasarkan species kopi (Arabica / Robusta).
                    </p>
                </div>
            </div>
            <div class="card-body">
                <div wire:ignore id="chart-species" class="min-h-72"></div>
            </div>
        </div>

    </div>

    {{-- ══ CHART ROW 2: Stok + Blog Monthly ══════════════════ --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- Chart 3: Status Stok (Donut) --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="text-sm font-semibold text-stone-800">Status Stok Produk</h2>
                    <p class="mt-1 text-xs text-stone-500">
                        Proporsi produk berdasarkan kondisi stok saat ini.
                    </p>
                </div>
            </div>
            <div class="card-body">
                <div wire:ignore id="chart-stock-status" class="min-h-72"></div>
            </div>
        </div>

        {{-- Chart 4: Artikel Blog per Bulan (Area) --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="text-sm font-semibold text-stone-800">Artikel Blog per Bulan</h2>
                    <p class="mt-1 text-xs text-stone-500">
                        Jumlah artikel yang dibuat dalam 6 bulan terakhir.
                    </p>
                </div>
            </div>
            <div class="card-body">
                <div wire:ignore id="chart-blogs-monthly" class="min-h-72"></div>
            </div>
        </div>

    </div>

    {{-- ══ CHART ROW 3: Aktivitas Admin (full width) ══════════ --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="text-sm font-semibold text-stone-800">
                    Aktivitas Admin per Bulan
                </h2>
                <p class="mt-1 text-xs text-stone-500">
                    Total aksi yang dicatat oleh audit trail dalam 6 bulan terakhir.
                </p>
            </div>
            @if ($summary['auditTrailReady'])
                <span class="badge badge-success">Audit Trail Aktif</span>
            @else
                <span class="badge badge-warning">Audit Trail Tidak Aktif</span>
            @endif
        </div>

        <div class="card-body">
            @if (! $summary['auditTrailReady'])
                <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    ⚠️ Grafik aktivitas admin belum aktif karena tabel
                    <span class="font-semibold">audit_trails</span>
                    belum tersedia atau belum ada data. Grafik akan aktif otomatis setelah ada aktivitas admin.
                </div>
            @endif
            <div wire:ignore id="chart-admin-activities" class="min-h-80"></div>
        </div>
    </div>

    {{-- ══ JAVASCRIPT CHARTS ════════════════════════════════════
         Gunakan @script agar Livewire otomatis jalankan ulang
         setelah navigasi wire:navigate, dan juga handle destroy
         saat component di-unmount.
    ══════════════════════════════════════════════════════════ --}}
    @script
    <script>
        // ── Data dari PHP/Livewire (JSON encoded, XSS-safe) ───────
        const koleChartData = @json($chartData);

        // ── Palet warna brand KOLE Coffee ─────────────────────────
        // Dipakai konsisten di semua chart agar sesuai desain brand
        const KOLE_COLORS = {
            caramel:  '#c97f22',   // kole-500 — warna utama brand
            gold:     '#de9d3f',   // kole-400 — aksen
            light:    '#e9bc6e',   // kole-300 — terang
            pale:     '#f3d9a8',   // kole-200 — sangat terang
            dark:     '#8a4b18',   // kole-700 — gelap
            darker:   '#6b3a18',   // kole-800 — sangat gelap
            green:    '#16a34a',   // status tersedia
            amber:    '#d97706',   // status menipis
            red:      '#dc2626',   // status habis
            blue:     '#2563eb',   // informasi
            stone:    '#78716c',   // netral
        };

        // ── Registry chart — simpan instance agar bisa di-destroy ─
        const koleCharts = {};

        function destroyChart(key) {
            if (koleCharts[key]) {
                koleCharts[key].destroy();
                delete koleCharts[key];
            }
        }

        function renderChart(key, selector, options) {
            // Guard: ApexCharts belum load atau elemen tidak ada
            if (typeof ApexCharts === 'undefined') {
                console.warn('[KOLE] ApexCharts belum tersedia saat render', key);
                return;
            }

            const el = document.querySelector(selector);
            if (!el) {
                console.warn('[KOLE] Elemen chart tidak ditemukan:', selector);
                return;
            }

            // Destroy dulu jika sudah ada instance sebelumnya
            destroyChart(key);

            koleCharts[key] = new ApexCharts(el, options);
            koleCharts[key].render();
        }

        // ── Opsi dasar yang dipakai semua chart ───────────────────
        function baseOptions() {
            return {
                chart: {
                    fontFamily: 'Inter, ui-sans-serif, system-ui, sans-serif',
                    toolbar:    { show: false },
                    animations: { enabled: true, speed: 400 },
                },
                dataLabels: { enabled: true },
                legend:     { position: 'bottom', fontSize: '12px' },
                stroke:     { curve: 'smooth' },
                noData:     { text: 'Belum ada data', style: { color: '#a8a29e' } },
                tooltip:    { theme: 'light' },
                grid: {
                    borderColor: '#f5f5f4',
                    strokeDashArray: 4,
                },
            };
        }

        // ── Chart 1: Product Form — Bar vertikal ──────────────────
        function renderChartProductForms() {
            renderChart('productForms', '#chart-product-forms', {
                ...baseOptions(),
                chart: {
                    ...baseOptions().chart,
                    type:   'bar',
                    height: 288,
                },
                series: [{
                    name: 'Jumlah Produk',
                    data: koleChartData.productForms.series,
                }],
                xaxis: {
                    categories: koleChartData.productForms.labels,
                    labels: { style: { fontSize: '12px', colors: '#78716c' } },
                },
                yaxis: {
                    labels: { style: { colors: '#78716c' } },
                    min: 0,
                    forceNiceScale: true,
                },
                plotOptions: {
                    bar: {
                        borderRadius:    6,
                        columnWidth:     '45%',
                        distributed:     true,   // setiap bar beda warna
                        dataLabels: { position: 'top' },
                    },
                },
                colors: [KOLE_COLORS.caramel, KOLE_COLORS.gold, KOLE_COLORS.dark],
                dataLabels: {
                    enabled:    true,
                    offsetY:    -20,
                    style: { fontSize: '12px', colors: ['#1c1917'] },
                },
                legend: { show: false },
            });
        }

        // ── Chart 2: Species — Bar horizontal ─────────────────────
        function renderChartSpecies() {
            renderChart('species', '#chart-species', {
                ...baseOptions(),
                chart: {
                    ...baseOptions().chart,
                    type:   'bar',
                    height: 288,
                },
                series: [{
                    name: 'Jumlah Produk',
                    data: koleChartData.species.series,
                }],
                xaxis: {
                    categories: koleChartData.species.labels,
                    labels: { style: { fontSize: '12px', colors: '#78716c' } },
                },
                yaxis: {
                    labels: { style: { colors: '#78716c' } },
                    min: 0,
                    forceNiceScale: true,
                },
                plotOptions: {
                    bar: {
                        borderRadius:  6,
                        horizontal:    true,
                        barHeight:     '55%',
                        distributed:   true,
                        dataLabels: { position: 'center' },
                    },
                },
                colors: [KOLE_COLORS.caramel, KOLE_COLORS.gold, KOLE_COLORS.light, KOLE_COLORS.dark],
                dataLabels: {
                    enabled: true,
                    formatter: (val) => val,
                    style: { fontSize: '12px', colors: ['#ffffff'] },
                },
                dropShadow: false,
                legend: { show: false },
            });
        }

        // ── Chart 3: Status Stok — Donut ──────────────────────────
        function renderChartStockStatus() {
            renderChart('stockStatus', '#chart-stock-status', {
                ...baseOptions(),
                chart: {
                    ...baseOptions().chart,
                    type:   'donut',
                    height: 288,
                },
                series: koleChartData.stockStatus.series,
                labels: koleChartData.stockStatus.labels,
                colors: [KOLE_COLORS.green, KOLE_COLORS.amber, KOLE_COLORS.red],
                plotOptions: {
                    pie: {
                        donut: {
                            size: '60%',
                            labels: {
                                show:  true,
                                total: {
                                    show:  true,
                                    label: 'Total Produk',
                                    color: '#78716c',
                                    fontSize: '13px',
                                    formatter: (w) => w.globals.seriesTotals.reduce((a, b) => a + b, 0),
                                },
                                value: {
                                    fontSize: '22px',
                                    fontWeight: 700,
                                    color: '#1c1917',
                                },
                            },
                        },
                    },
                },
                dataLabels: {
                    enabled:   true,
                    formatter: (val) => val.toFixed(1) + '%',
                },
                legend: {
                    position: 'bottom',
                    fontSize:  '13px',
                    markers:  { size: 10, radius: 4 },
                },
            });
        }

        // ── Chart 4: Blog per Bulan — Area ────────────────────────
        function renderChartBlogsMonthly() {
            renderChart('blogsMonthly', '#chart-blogs-monthly', {
                ...baseOptions(),
                chart: {
                    ...baseOptions().chart,
                    type:   'area',
                    height: 288,
                },
                series: [{
                    name: 'Artikel',
                    data: koleChartData.blogsMonthly.series,
                }],
                xaxis: {
                    categories: koleChartData.blogsMonthly.labels,
                    labels: { style: { fontSize: '11px', colors: '#78716c' } },
                },
                yaxis: {
                    labels: { style: { colors: '#78716c' } },
                    min: 0,
                    forceNiceScale: true,
                },
                colors:      [KOLE_COLORS.caramel],
                fill: {
                    type:     'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom:    0.45,
                        opacityTo:      0.05,
                        stops: [0, 100],
                    },
                },
                stroke: { width: 2, curve: 'smooth' },
                dataLabels: { enabled: false },
                markers:    { size: 4, colors: [KOLE_COLORS.caramel], strokeWidth: 0 },
            });
        }

        // ── Chart 5: Aktivitas Admin — Line ───────────────────────
        function renderChartAdminActivities() {
            renderChart('adminActivities', '#chart-admin-activities', {
                ...baseOptions(),
                chart: {
                    ...baseOptions().chart,
                    type:   'area',
                    height: 320,
                },
                series: [{
                    name: 'Aktivitas Admin',
                    data: koleChartData.adminActivitiesMonthly.series,
                }],
                xaxis: {
                    categories: koleChartData.adminActivitiesMonthly.labels,
                    labels: { style: { fontSize: '11px', colors: '#78716c' } },
                },
                yaxis: {
                    labels: { style: { colors: '#78716c' } },
                    min: 0,
                    forceNiceScale: true,
                },
                colors:  [KOLE_COLORS.dark],
                stroke:  { width: 3, curve: 'smooth' },
                markers: {
                    size:         6,
                    colors:       [KOLE_COLORS.caramel],
                    strokeColors: '#fff',
                    strokeWidth:  2,
                    hover:        { size: 8 },
                },
                fill: {
                    type:     'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom:    0.2,
                        opacityTo:      0.0,
                        stops: [0, 100],
                    },
                },
                dataLabels: { enabled: false },
            });
        }

        // ── Render semua chart ─────────────────────────────────────
        // Dibungkus requestAnimationFrame agar DOM sudah stabil
        // sebelum ApexCharts mencoba mount ke elemen
        function renderAllCharts() {
            requestAnimationFrame(() => {
                renderChartProductForms();
                renderChartSpecies();
                renderChartStockStatus();
                renderChartBlogsMonthly();
                renderChartAdminActivities();
            });
        }

        renderAllCharts();

        // ── Cleanup saat component di-unmount (wire:navigate) ─────
        // Livewire 4: gunakan $wire.$cleanup atau Livewire.hook
        Livewire.hook('component.deinitialized', ({ component }) => {
            if (component.el.querySelector('#chart-product-forms')) {
                Object.keys(koleCharts).forEach(destroyChart);
            }
        });
    </script>
    @endscript

</div>