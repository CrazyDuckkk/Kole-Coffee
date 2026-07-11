# CLAUDE.md

## Project
KOLE Coffee Roastery — company profile & product catalog website (BUKAN
e-commerce: tidak ada cart, checkout, payment gateway, atau login customer).
Interaksi pembelian terjadi lewat WhatsApp inquiry.

Stack: Laravel 13, Livewire 4, Tailwind CSS v4, MySQL.
Package kunci: Spatie Laravel Permission, Spatie Media Library,
Livewire WithFileUploads, Sluggable, Excel export, ApexCharts.

Tiga role saja: Visitor (publik), Admin Operasional, Super Admin/Owner.
Role dikelola via Spatie Laravel Permission. `User` model tetap punya
helper `isSuperAdmin()`, `isAdmin()`, `isAnyAdmin()` untuk backward
compatibility.

## Commands
- `php artisan serve` — jalankan dev server
- `npm run dev` — jalankan Vite (Tailwind v4 build)
- `php artisan migrate` — jalankan migration
- `php artisan storage:link` — wajib setelah setup awal (upload pakai disk `public`)
- `php artisan view:clear` — jalankan setelah perubahan Blade-only yang tidak muncul

## Struktur & konvensi penting
- Livewire view WAJIB punya satu root `<div>` — view yang cuma isi `@include`
  tanpa wrapper akan gagal silent.
- Abstract method di trait: method milik developer (`resetForm`, `loadForEdit`,
  `getModel`) boleh abstract. Method bawaan Livewire parent (`dispatch`,
  `resetValidation`) dideklarasikan via `@method` PHPDoc di trait, BUKAN
  abstract method — supaya component class tidak dipaksa re-implement
  behavior yang sudah diwariskan.
- Master data CRUD (product_forms, species, origins, processes, roast_levels)
  pakai trait bersama `HasMasterDataCrud`.
- Product CRUD pakai trait `HasProductForm` (dipakai ProductCreate & ProductEdit).
  `roast_level_id` validasinya kondisional berdasarkan slug product form.
- Slug unique validation saat edit: pakai `Rule::unique()->ignore()`.
- Semua view publik pakai fallback `@if($collection->isNotEmpty())` — tidak
  boleh error saat data kosong.
- Search input pakai `wire:model.live.debounce`, delete pakai `wire:confirm`,
  Livewire component pakai `#[Layout]` dan `#[Title]`, pagination pakai
  `WithPagination` + `$queryString`.
- ApexCharts: `fill` gradient cuma jalan di `type: 'area'`, bukan `type: 'line'`.
  `dataLabels position: 'center'` dengan teks putih (bukan `'bottom'`, bikin
  overlap di bar chart).

## UI overhaul (sedang berjalan)
Project sedang migrasi ke desain baru — tema "Artisanal Brew Aesthetic"
(warm & earthy: cream/caramel/espresso/terracotta, Playfair Display +
Be Vietnam Pro). Referensi desain lengkap ada di folder
`design/kole-design-handoff/`:
- `DESIGN.md` — spec warna, tipografi, shape, elevation
- `IMPLEMENTATION-NOTES.md` — cara memetakan spec ke struktur project ini
  (mapping token ke `app.css`, deviasi wajib dari referensi, urutan eksekusi)
- `reference/{homepage,catalog,detail,admin}/code.html` — struktur HTML/Tailwind
  acuan dari Stitch, JADI ACUAN UTAMA untuk penempatan elemen

**Wajib baca `IMPLEMENTATION-NOTES.md` sebelum menyentuh file UI apa pun.**
Struktur DOM & urutan section di `code.html` referensi dipertahankan; yang
berubah hanya konten (jadi dinamis dari database) dan bagian yang memang
tidak relevan untuk company profile (lihat daftar deviasi di
IMPLEMENTATION-NOTES.md — cart/checkout dihapus, sidebar admin diganti menu asli).

## Hindari
- Jangan pakai Bootstrap.
- Jangan tambah fitur cart/checkout/payment gateway/customer login.
- Jangan redesign ulang tata letak dari referensi Stitch — ikuti struktur yang ada.
- Jangan jadikan `docs/skills` project ini format dokumentasi resmi kalau
  belum diminta — cukup ikuti pola yang sudah ada di codebase.