<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // ── Identitas Produk ──────────────────────────────────
            $table->string('name');
            $table->string('slug')->unique();        // auto-generate dari name (eloquent-sluggable)
            $table->text('description')->nullable(); // deskripsi panjang produk
            $table->text('short_description')->nullable(); // ringkasan untuk kartu produk

            // ── Relasi ke Master Tables ───────────────────────────
            $table->foreignId('product_form_id')
                  ->constrained('product_forms')
                  ->restrictOnDelete();
            // Green Beans / Roasted Beans

            $table->foreignId('species_id')
                  ->constrained('species')
                  ->restrictOnDelete();
            // Arabica / Robusta

            $table->foreignId('origin_id')
                  ->constrained('origins')
                  ->restrictOnDelete();
            // Gayo, Toraja, dst.

            $table->foreignId('process_id')
                  ->constrained('processes')
                  ->restrictOnDelete();
            // Natural, Washed, Honey, dst.

            $table->foreignId('roast_level_id')
                  ->nullable()
                  ->constrained('roast_levels')
                  ->nullOnDelete();
            // NULL = Green Beans (belum di-roast)
            // Wajib diisi jika product_form = Roasted Beans
            // Validasi bisnis ini ada di Model, bukan di DB

            // ── Informasi Komersial ───────────────────────────────
            $table->unsignedInteger('price');
            // Harga dalam Rupiah (integer, tidak pakai decimal)
            // Contoh: 150000 = Rp 150.000

            $table->unsignedInteger('price_per_kg')->nullable();
            // Harga per kg jika produk dijual dalam satuan berbeda
            // (opsional, untuk keperluan perbandingan harga)

            $table->unsignedInteger('stock')->default(0);
            // Stok dalam gram
            // Contoh: 1000 = 1 kg

            $table->string('weight_per_unit')->nullable();
            // "250g", "500g", "1kg" — label tampilan di depan

            // ── Status Produk ─────────────────────────────────────
            $table->boolean('is_active')->default(true);
            // false = tidak tampil di halaman publik

            $table->boolean('is_featured')->default(false);
            // true = tampil di section "Featured" homepage

            // ── Flavor Notes (opsional, teks bebas) ──────────────
            $table->string('flavor_notes')->nullable();
            // "Dark Chocolate, Berry, Citrus" — ditampilkan sebagai tag

            // ── SEO ───────────────────────────────────────────────
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            // ── Audit ─────────────────────────────────────────────
            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->foreignId('updated_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes(); // untuk audit trail — data tidak benar-benar dihapus
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};