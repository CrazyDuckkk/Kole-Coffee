<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'customer_name' => 'Raka Pratama',
                'customer_title' => 'Home Brewer',
                'content' => 'Beans dari KOLE Coffee fresh dan aromanya keluar banget saat diseduh manual brew. Packaging juga rapi.',
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'customer_name' => 'Nadia Putri',
                'customer_title' => 'Owner Coffee Booth',
                'content' => 'Kami pakai roasted beans KOLE untuk menu kopi susu. Rasanya stabil dan cocok untuk kebutuhan harian.',
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'customer_name' => 'Dimas Nugroho',
                'customer_title' => 'Coffee Enthusiast',
                'content' => 'Pilihan originnya menarik. Saya suka Gayo Natural karena fruity dan aftertaste-nya bersih.',
                'rating' => 4,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'customer_name' => 'Sari Melati',
                'customer_title' => 'Customer Retail',
                'content' => 'Admin responsif saat tanya rekomendasi beans lewat WhatsApp. Sangat membantu untuk pemula.',
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonialData) {
            $slug = Str::slug($testimonialData['customer_name']);
            $avatarPath = "testimonials/dummy/{$slug}.svg";

            Storage::disk('public')->put(
                $avatarPath,
                $this->dummyAvatar($testimonialData['customer_name'])
            );

            Testimonial::updateOrCreate(
                ['customer_name' => $testimonialData['customer_name']],
                array_merge($testimonialData, [
                    'avatar' => $avatarPath,
                ])
            );
        }
    }

    private function dummyAvatar(string $name): string
    {
        $initial = strtoupper(mb_substr($name, 0, 1));
        $name = e($name);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400">
    <rect width="400" height="400" rx="200" fill="#2B1A12"/>
    <circle cx="200" cy="200" r="150" fill="#C89B63"/>
    <text x="200" y="225" text-anchor="middle" font-family="Arial, sans-serif" font-size="120" font-weight="700" fill="#F7EFE5">{$initial}</text>
    <title>{$name}</title>
</svg>
SVG;
    }
}