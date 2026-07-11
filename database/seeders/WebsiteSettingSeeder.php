<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class WebsiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $updatedBy = User::where('email', 'owner@kolecoffee.com')->value('id');

        $data = [
            'about' => 'KOLE Coffee Roastery adalah brand coffee roastery lokal yang berfokus pada coffee beans berkualitas, fresh roast, dan pengalaman kopi yang hangat untuk home brewer, coffee shop, serta kebutuhan bisnis.',
            'vision' => 'Menjadi coffee roastery lokal yang dipercaya dalam menghadirkan coffee beans berkualitas dengan karakter rasa yang konsisten, modern, dan mudah dinikmati.',
            'mission' => "Memilih green beans berkualitas dari origin terbaik.\nMelakukan proses roasting dengan standar yang konsisten.\nMenyediakan coffee beans untuk kebutuhan personal dan bisnis.\nMemberikan pelayanan responsif melalui WhatsApp.\nMengedukasi pelanggan agar lebih mudah memilih kopi sesuai kebutuhan.",
            'brand_values' => "Quality\nConsistency\nCraftsmanship\nWarm Service\nLocal Pride",
            'roastery_story' => 'KOLE Coffee lahir dari kecintaan terhadap proses panjang di balik secangkir kopi. Mulai dari pemilihan green beans, proses roasting, quality control, hingga coffee beans sampai ke pelanggan, setiap tahap dilakukan dengan perhatian pada detail.',
            'business_strengths' => "Fresh roast dan kualitas konsisten.\nPilihan origin, process, dan roast level yang beragam.\nCocok untuk home brewer, coffee shop, dan kebutuhan bisnis.\nKonsultasi produk melalui WhatsApp.\nBrand modern, premium, dan mudah diakses.",
            'address' => 'Jl. Kopi Nusantara No. 17, Bandung, Jawa Barat',
            'whatsapp_number' => '6281234567890',
            'email' => 'hello@kolecoffee.com',
            'operational_hours' => "Senin - Jumat: 09.00 - 17.00\nSabtu: 09.00 - 15.00\nMinggu: Tutup",
            'instagram_url' => 'https://instagram.com/kolecoffee',
            'facebook_url' => null,
            'tiktok_url' => null,
            'maps_url' => 'https://maps.google.com',
            'updated_by' => $updatedBy,
        ];

        $setting = WebsiteSetting::query()->first();

        if ($setting) {
            $setting->update($data);
        } else {
            WebsiteSetting::create($data);
        }
    }
}