<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Électronique',      'description' => 'Casques, enceintes, chargeurs et accessoires tech.',    'sort_order' => 1],
            ['name' => 'Informatique',      'description' => 'Claviers, souris, supports et périphériques PC/Mac.',    'sort_order' => 2],
            ['name' => 'Maison & Bureau',   'description' => 'Éclairage, rangement et décoration de bureau.',         'sort_order' => 3],
            ['name' => 'Mode & Accessoires','description' => 'Sacs, montres et accessoires du quotidien.',             'sort_order' => 4],
            ['name' => 'Papeterie',         'description' => 'Carnets, stylos et fournitures de bureau premium.',      'sort_order' => 5],
        ];

        foreach ($categories as $category) {
            Category::create(array_merge($category, ['is_active' => true]));
        }
    }
}
