<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();

            // Company Profile
            $table->text('about');
            $table->text('vision');
            $table->text('mission');
            $table->text('brand_values');
            $table->text('roastery_story');
            $table->text('business_strengths');

            // Contact
            $table->text('address');
            $table->string('whatsapp_number', 30);
            $table->string('email');
            $table->text('operational_hours');

            // Social media nullable
            $table->string('instagram_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('maps_url')->nullable();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        DB::table('website_settings')->insert([
            'about' => 'KOLE Coffee Roastery adalah brand coffee roastery yang berfokus pada penyediaan coffee beans berkualitas dengan karakter rasa yang konsisten, fresh, dan mudah dinikmati oleh berbagai penikmat kopi.',
            'vision' => 'Menjadi coffee roastery lokal yang dipercaya dalam menghadirkan pengalaman kopi berkualitas, hangat, dan dekat dengan pelanggan.',
            'mission' => "Memilih biji kopi berkualitas dari sumber terbaik.\nMelakukan proses roasting dengan standar yang konsisten.\nMenyediakan produk coffee beans yang cocok untuk kebutuhan personal maupun bisnis.\nMemberikan pelayanan yang responsif dan edukatif kepada pelanggan.",
            'brand_values' => "Quality\nConsistency\nCraftsmanship\nWarm Service\nLocal Pride",
            'roastery_story' => 'KOLE Coffee lahir dari kecintaan terhadap proses panjang di balik secangkir kopi. Mulai dari pemilihan green bean, proses roasting, quality control, hingga coffee beans sampai ke pelanggan, setiap tahap dilakukan dengan perhatian terhadap detail.',
            'business_strengths' => "Coffee beans fresh roast.\nPilihan origin dan roast level yang beragam.\nCocok untuk home brewer, coffee shop, dan kebutuhan bisnis.\nKonsultasi produk melalui WhatsApp.\nBrand dengan tampilan modern dan premium.",
            'address' => 'Jl. Kopi Nusantara No. 17, Bandung, Jawa Barat',
            'whatsapp_number' => '6281234567890',
            'email' => 'hello@kolecoffee.com',
            'operational_hours' => "Senin - Jumat: 09.00 - 17.00\nSabtu: 09.00 - 15.00\nMinggu: Tutup",
            'instagram_url' => null,
            'facebook_url' => null,
            'tiktok_url' => null,
            'maps_url' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('website_settings');
    }
};