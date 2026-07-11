<?php

namespace Database\Seeders;

use App\Models\Origin;
use App\Models\Process;
use App\Models\ProductForm;
use App\Models\RoastLevel;
use App\Models\Species;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $productForms = [
            ['name' => 'Green Beans', 'slug' => 'green-beans'],
            ['name' => 'Roasted Beans', 'slug' => 'roasted-beans'],
        ];

        foreach ($productForms as $form) {
            ProductForm::updateOrCreate(
                ['slug' => $form['slug']],
                $form
            );
        }

        $speciesList = [
            [
                'name' => 'Arabica',
                'slug' => 'arabica',
                'description' => 'Biji kopi dengan kompleksitas rasa tinggi, aroma kaya, dan acidity yang elegan.',
                'is_active' => true,
            ],
            [
                'name' => 'Robusta',
                'slug' => 'robusta',
                'description' => 'Biji kopi dengan body tebal, rasa bold, dan kandungan kafein lebih tinggi.',
                'is_active' => true,
            ],
        ];

        foreach ($speciesList as $species) {
            Species::updateOrCreate(
                ['slug' => $species['slug']],
                $species
            );
        }

        $origins = [
            [
                'name' => 'Gayo, Aceh',
                'slug' => 'gayo-aceh',
                'region' => 'Sumatera',
                'altitude' => '1.200 - 1.600 mdpl',
                'description' => 'Kopi Gayo dikenal dengan body penuh, acidity rendah, dan karakter earthy-spicy.',
                'is_active' => true,
            ],
            [
                'name' => 'Mandheling, Sumatera Utara',
                'slug' => 'mandheling-sumatera-utara',
                'region' => 'Sumatera',
                'altitude' => '900 - 1.500 mdpl',
                'description' => 'Kopi Mandheling memiliki body berat, dark chocolate, herbal, dan earthy.',
                'is_active' => true,
            ],
            [
                'name' => 'Java Preanger, Jawa Barat',
                'slug' => 'java-preanger-jawa-barat',
                'region' => 'Jawa',
                'altitude' => '1.200 - 1.700 mdpl',
                'description' => 'Kopi Jawa Barat dengan karakter nutty, caramel, mild acidity, dan clean aftertaste.',
                'is_active' => true,
            ],
            [
                'name' => 'Toraja, Sulawesi Selatan',
                'slug' => 'toraja-sulawesi-selatan',
                'region' => 'Sulawesi',
                'altitude' => '1.100 - 1.800 mdpl',
                'description' => 'Kopi Toraja memiliki body tebal, aroma herbal, dark chocolate, dan earthy.',
                'is_active' => true,
            ],
            [
                'name' => 'Flores Bajawa, NTT',
                'slug' => 'flores-bajawa-ntt',
                'region' => 'Flores',
                'altitude' => '1.200 - 1.800 mdpl',
                'description' => 'Kopi Flores Bajawa dengan karakter manis, clean, floral, dan fruity.',
                'is_active' => true,
            ],
            [
                'name' => 'Kintamani, Bali',
                'slug' => 'kintamani-bali',
                'region' => 'Bali',
                'altitude' => '900 - 1.500 mdpl',
                'description' => 'Kopi Kintamani dikenal dengan karakter citrusy, floral, dan bright acidity.',
                'is_active' => true,
            ],
        ];

        foreach ($origins as $origin) {
            Origin::updateOrCreate(
                ['slug' => $origin['slug']],
                $origin
            );
        }

        $processes = [
            [
                'name' => 'Natural',
                'slug' => 'natural',
                'description' => 'Proses kering bersama buah kopi, menghasilkan rasa fruity dan body tebal.',
                'is_active' => true,
            ],
            [
                'name' => 'Washed',
                'slug' => 'washed',
                'description' => 'Proses cuci yang menghasilkan rasa clean, bright, dan jernih.',
                'is_active' => true,
            ],
            [
                'name' => 'Honey',
                'slug' => 'honey',
                'description' => 'Proses dengan sebagian mucilage tetap menempel, menghasilkan sweetness tinggi.',
                'is_active' => true,
            ],
            [
                'name' => 'Wet-Hulled',
                'slug' => 'wet-hulled',
                'description' => 'Proses khas Indonesia yang menghasilkan body tebal dan low acidity.',
                'is_active' => true,
            ],
            [
                'name' => 'Anaerobic',
                'slug' => 'anaerobic',
                'description' => 'Fermentasi tertutup untuk karakter rasa intens, unik, dan eksperimental.',
                'is_active' => true,
            ],
        ];

        foreach ($processes as $process) {
            Process::updateOrCreate(
                ['slug' => $process['slug']],
                $process
            );
        }

        $roastLevels = [
            [
                'name' => 'Light Roast',
                'slug' => 'light',
                'level_order' => 1,
                'description' => 'Roast ringan dengan acidity cerah dan karakter origin lebih dominan.',
                'is_active' => true,
            ],
            [
                'name' => 'Medium Roast',
                'slug' => 'medium',
                'level_order' => 2,
                'description' => 'Roast seimbang antara sweetness, acidity, dan body.',
                'is_active' => true,
            ],
            [
                'name' => 'Medium-Dark Roast',
                'slug' => 'medium-dark',
                'level_order' => 3,
                'description' => 'Roast dengan body lebih tebal dan rasa cokelat lebih dominan.',
                'is_active' => true,
            ],
            [
                'name' => 'Dark Roast',
                'slug' => 'dark',
                'level_order' => 4,
                'description' => 'Roast gelap dengan body bold, low acidity, dan rasa kuat.',
                'is_active' => true,
            ],
        ];

        foreach ($roastLevels as $roastLevel) {
            RoastLevel::updateOrCreate(
                ['slug' => $roastLevel['slug']],
                $roastLevel
            );
        }
    }
}