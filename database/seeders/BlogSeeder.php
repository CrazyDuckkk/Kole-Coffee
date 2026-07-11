<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::where('email', 'admin@kolecoffee.com')->value('id')
            ?? User::where('email', 'owner@kolecoffee.com')->value('id')
            ?? User::query()->value('id');

        $blogs = [
            [
                'title' => 'Mengenal Single Origin Coffee dan Karakter Rasanya',
                'excerpt' => 'Single origin coffee memiliki karakter rasa khas berdasarkan daerah asal, varietas, proses pascapanen, dan profil roasting.',
                'content' => '<p>Single origin coffee adalah kopi yang berasal dari satu daerah, kebun, atau wilayah tertentu. Jenis kopi ini banyak dicari karena memiliki karakter rasa yang spesifik.</p><p>Karakter rasa dapat dipengaruhi oleh ketinggian tanam, jenis tanah, varietas, iklim, dan metode proses pascapanen.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Perbedaan Light Roast, Medium Roast, dan Dark Roast',
                'excerpt' => 'Tingkat roasting memengaruhi aroma, body, acidity, dan rasa akhir pada kopi yang diseduh.',
                'content' => '<p>Roast level adalah salah satu faktor penting yang menentukan karakter akhir kopi. Light roast cenderung bright dan kompleks, medium roast lebih seimbang, sedangkan dark roast menghasilkan body yang tebal.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(6),
            ],
            [
                'title' => 'Tips Menyimpan Coffee Beans Agar Tetap Segar',
                'excerpt' => 'Penyimpanan coffee beans yang benar membantu menjaga aroma, rasa, dan kualitas kopi lebih lama.',
                'content' => '<p>Simpan coffee beans di wadah kedap udara, jauh dari cahaya langsung, panas, dan kelembapan. Giling kopi hanya saat akan diseduh agar aroma lebih terjaga.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Panduan Memilih Coffee Beans untuk Kopi Susu',
                'excerpt' => 'Kopi susu membutuhkan beans dengan body kuat, sweetness baik, dan karakter yang tetap terasa saat dicampur susu.',
                'content' => '<p>Untuk kopi susu, pilih beans dengan body medium hingga full, sweetness baik, dan karakter cokelat, caramel, atau nutty. Medium-dark roast sering menjadi pilihan aman.</p>',
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($blogs as $blogData) {
            $slug = Str::slug($blogData['title']);
            $featuredImage = "blogs/dummy/{$slug}.svg";

            Storage::disk('public')->put(
                $featuredImage,
                $this->dummySvg($blogData['title'])
            );

            Blog::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $blogData['title'],
                    'slug' => $slug,
                    'excerpt' => $blogData['excerpt'],
                    'content' => $blogData['content'],
                    'featured_image' => $featuredImage,
                    'is_published' => $blogData['is_published'],
                    'published_at' => $blogData['published_at'],
                    'created_by' => $authorId,
                ]
            );
        }
    }

    private function dummySvg(string $title): string
    {
        $title = e($title);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="700" viewBox="0 0 1200 700">
    <rect width="1200" height="700" fill="#2B1A12"/>
    <rect x="90" y="90" width="1020" height="520" rx="40" fill="#F7EFE5"/>
    <text x="600" y="320" text-anchor="middle" font-family="Arial, sans-serif" font-size="48" font-weight="700" fill="#2B1A12">{$title}</text>
    <text x="600" y="400" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" fill="#A47148">KOLE Coffee Journal</text>
</svg>
SVG;
    }
}