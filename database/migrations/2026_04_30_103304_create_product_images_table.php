<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                  ->constrained('products')
                  ->cascadeOnDelete();
            // Jika produk dihapus (hard delete), semua gambarnya ikut terhapus
            // Catatan: dengan softDeletes di products, ini tidak terpanggil

            $table->string('file_path');
            // Path relatif dari storage, contoh: "products/gayo-natural-2025.webp"
            // Akses via: Storage::url($image->file_path)

            $table->string('file_name')->nullable();
            // Nama file asli saat upload, untuk referensi

            $table->string('alt_text')->nullable();
            // Alt text untuk SEO & aksesibilitas
            // Default: nama produk jika kosong

            $table->unsignedTinyInteger('sort_order')->default(0);
            // Urutan tampil: 0 = pertama (gambar utama)
            // Admin bisa drag-and-drop untuk mengurutkan ulang

            $table->boolean('is_primary')->default(false);
            // true = gambar utama yang tampil di card produk
            // Hanya SATU per produk yang boleh is_primary = true

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};