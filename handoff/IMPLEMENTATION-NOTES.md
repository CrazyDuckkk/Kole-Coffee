# KOLE Coffee Roastery — UI Overhaul: Implementation Notes

Tujuan: reproduksi **placement, struktur, dan detail visual** dari referensi
Stitch (`reference/*/code.html` + `screen.png`) semirip mungkin, ke dalam
project Laravel 13 + Livewire 4 + Tailwind v4 yang sudah ada. Struktur
DOM/urutan section/utility class dari file `code.html` adalah acuan utama —
JANGAN redesign ulang tata letaknya. Yang berubah hanya konten (jadi dinamis
dari database), navigasi (disesuaikan rute nyata), dan elemen yang memang
tidak relevan untuk company profile (bukan e-commerce).

Baca `DESIGN.md` untuk filosofi & spec lengkap (warna, tipografi, shape,
elevation, komponen). Dokumen ini fokus ke **cara memetakannya ke project
yang sudah berjalan**, bukan mengulang spec tersebut.

---

## 1. Migrasi token ke `resources/css/app.css` (Tailwind v4 `@theme`)

Project sudah punya sistem alias semantik (`--color-kole-*`, `--color-coffee-*`)
yang dipakai di semua component class (`.btn-primary`, `.card-product`, dst).
Supaya perubahan warna otomatis menjalar ke seluruh komponen tanpa menyentuh
tiap file Blade satu-satu, **update nilai hex token yang sudah ada** ke nilai
target Stitch, jangan bikin sistem token baru yang terpisah.

| Token existing (app.css) | Nilai lama | Nilai baru (dari Stitch) | Sumber |
|---|---|---|---|
| `--color-kole-500` (aksen/CTA) | `#c97f22` | `#864f00` | `primary` |
| `--color-kole-600` | `#a8621a` | `#a86500` | `primary-container` |
| `--color-kole-700` (bg btn-primary) | `#8a4b18` | `#864f00` | `primary` |
| `--color-kole-800` (hover btn) | `#6b3a18` | `#683c00` | `on-primary-fixed-variant` |
| `--color-coffee-600` (kole-brown, navbar admin) | `#5e3d1e` | `#7b5735` | `secondary` |
| `--color-coffee-800` (kole-dark, sidebar admin) | `#2e1c0a` | `#323029` | `inverse-surface` |
| `--color-cream-100` (bg publik) | `#fdf8ec` | `#fef9ed` | `background` / `surface` |
| `--color-kole-cream` | `#fdf8ec` | `#fef9ed` | sama seperti di atas |

Tambahkan token baru (belum ada di app.css):

```css
--color-kole-terracotta: #974228;      /* tertiary — badge Limited/New/Dark Roast */
--color-kole-terracotta-container: #b65a3e;
--color-surface-container: #f2eee2;    /* bg section abu-krem, mis. footer, story block */
--color-surface-container-low: #f8f3e7;
--color-outline-variant: #d8c3b1;      /* border tipis card */
--color-on-surface-variant: #534436;   /* teks sekunder */
```

Font: ganti `--font-sans` dari Inter ke **Be Vietnam Pro**. `--font-display` /
`--font-serif` tetap **Playfair Display** — tidak berubah dari setup sekarang.
Update `@import url(...)` Google Fonts di baris atas `app.css`.

Border radius: base `0.5rem` (8px) untuk button/card, `1rem`–`1.5rem` untuk
elemen featured (story card, hero image). Tombol primary/secondary radius
membesar ke `12px` saat hover (lihat `.custom-3d-button` shadow di
`homepage/code.html` baris ~124 dan class `filter-chip` di catalog).

Tekstur: class `.bean-grain` (dot pattern SVG data-uri, opacity 5%) dipakai
di `<body>` publik — lihat `homepage/code.html` baris 110-114 untuk kode
persisnya, tinggal salin ke `@layer components` di app.css.

---

## 2. Deviasi yang WAJIB dilakukan (jangan copy literal dari Stitch)

Stitch generate dengan asumsi generik/e-commerce. Beberapa bagian tidak cocok
dengan model bisnis KOLE (company profile, WhatsApp inquiry, 3 role):

- **Hapus semua elemen cart/checkout**: icon shopping bag di header, tombol
  "Add to Basket" di product detail → ganti jadi tombol **"Chat via WhatsApp"**
  (pola sudah ada di card katalog Stitch, style-nya konsisten dipakai ulang).
- **Newsletter signup di footer** ("Stay Caffeinated") → boleh dipertahankan
  sebagai elemen visual, tapi tidak perlu wired ke backend (bukan requirement
  project). Kalau mau disederhanakan, boleh diganti jadi link WhatsApp/Instagram.
- **Sidebar admin Stitch** (`Inventory`, `Roast Schedule`, `Orders`, `Settings`)
  adalah placeholder generik — WAJIB diganti dengan menu nyata sesuai role:
  - Admin Operasional: Dashboard, Produk, Master Data (Bentuk Produk, Spesies,
    Origin, Proses, Roast Level), Blog
  - Super Admin: semua di atas + Admin Manager, Audit Trail, Report
  Struktur visual sidebar (dark bg, active state `bg-secondary` + border kiri
  4px `border-tertiary`) dipertahankan persis — hanya isi menu yang diganti.
- **Testimoni, foto produk, nama produk** di semua file `code.html` adalah
  dummy — ganti dengan data asli dari model (`products`, `species`, `origins`,
  `processes`, `roast_levels`). Struktur card/section-nya dipertahankan.
- **Roast Level indicator**: posisi "bean pointer" di Stitch di-hardcode
  (`left: 35%`). Di implementasi nyata, posisi ini harus dihitung dari
  `roast_levels.sort_order` (atau kolom urutan yang ada) dibagi total level,
  bukan angka statis.

---

## 3. Pemetaan halaman referensi → file project

| Referensi Stitch | File Blade project | Catatan |
|---|---|---|
| `reference/homepage/code.html` | `resources/views/livewire/public/homepage.blade.php` (8 section yang sudah ada) | Petakan tiap section Stitch (hero, season's best, our story, testimonials) ke section homepage yang sudah ada; section yang tidak ada padanannya boleh ditambahkan mengikuti urutan Stitch |
| `reference/catalog/code.html` | `resources/views/livewire/public/product-catalog.blade.php` (atau nama sejenis) | Filter chip (`All Beans`, `Single Origin`, dst) → mapping ke filter `product_forms`/kategori yang sudah ada, pakai `wire:model.live.debounce` sesuai pola project |
| `reference/detail/code.html` | `resources/views/livewire/public/product-detail.blade.php` | Spec chips (Arabica Heirloom, Origin, Process, Altitude) → bind ke relasi `species`, `origins`, `processes`; roast spectrum → hitung posisi dari `roast_levels` |
| `reference/admin/code.html` | `resources/views/layouts/admin.blade.php` + `layouts/superadmin.blade.php` (sidebar/shell), dashboard component masing-masing | Sidebar shell dipakai ulang untuk kedua layout admin (warna sama), isi menu beda sesuai role |

Layout global (`layouts/public.blade.php`) ambil header/footer dari
`homepage/code.html` (top nav sticky + footer) karena itu shared component
untuk semua halaman publik.

---

## 4. Urutan eksekusi yang disarankan

1. Update `app.css` — token warna, font, `.bean-grain`, radius, shadow utility
   (`card-shadow`, `custom-3d-button`) — sekali jalan, base untuk semua halaman.
2. `layouts/public.blade.php` — nav + footer (dipakai semua halaman publik).
3. `layouts/admin.blade.php` & `layouts/superadmin.blade.php` — sidebar shell.
4. Homepage.
5. Product catalog + product detail.
6. Sisa halaman publik (Blog, About, Contact) — ikuti bahasa desain yang sama
   walau tidak ada referensi Stitch persis (card blog pakai pola yang sama
   dengan card produk).
7. Admin Operasional panel (Dashboard, Product CRUD, Master Data, Blog CRUD).
8. Super Admin panel (Dashboard+charts, Admin Manager, Audit Trail, Report).

Di tiap langkah: buka `code.html` yang relevan, salin struktur HTML/class
Tailwind-nya ke Blade, ganti konten statis jadi binding Livewire/Blade,
sesuaikan class warna custom (mis. `bg-primary`) ke token yang sudah
dimigrasikan di app.css (langkah 1), dan hilangkan dependency ke
`tailwind.config` inline Stitch (project pakai Tailwind v4 `@theme`, bukan
config JS) serta ke Material Symbols font kalau project pakai icon set lain
— cek `layouts/*.blade.php` yang sudah ada untuk lihat icon set yang
sedang dipakai sebelum memutuskan.
