<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Moda y Accesorios',
                'slug' => 'moda-y-accesorios',
                'description' => 'Colección exclusiva de prendas de alta costura, bolsos de diseñador y accesorios de lujo que definen elegancia atemporal.',
                'image' => 'categories/moda.jpg',
            ],
            [
                'name' => 'Perfume y Belleza',
                'slug' => 'perfume-y-belleza',
                'description' => 'Fragancias sofisticadas y productos de belleza premium que capturan la esencia del lujo contemporáneo.',
                'image' => 'categories/perfume.jpg',
            ],
            [
                'name' => 'Joyería',
                'slug' => 'joyeria',
                'description' => 'Piezas de joyería fina elaboradas con metales preciosos y gemas excepcionales, símbolos de distinción y refinamiento.',
                'image' => 'categories/joyeria.jpg',
            ],
            [
                'name' => 'Tecnología',
                'slug' => 'tecnologia',
                'description' => 'Innovación y diseño se encuentran en nuestra selección de dispositivos tecnológicos premium y accesorios de vanguardia.',
                'image' => 'categories/tecnologia.jpg',
            ],
            [
                'name' => 'Maison',
                'slug' => 'maison',
                'description' => 'Objetos de diseño y decoración que transforman espacios en experiencias sensoriales de lujo y confort.',
                'image' => 'categories/maison.jpg',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
