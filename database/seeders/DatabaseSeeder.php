<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name'     => 'Admin ShopNow',
            'email'    => 'admin@shopnow.fr',
            'is_admin' => true,
        ]);

        User::factory()->create([
            'name'     => 'Client Test',
            'email'    => 'client@shopnow.fr',
            'is_admin' => false,
        ]);

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
