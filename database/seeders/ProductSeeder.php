<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $elec     = Category::where('name', 'Électronique')->first();
        $info     = Category::where('name', 'Informatique')->first();
        $maison   = Category::where('name', 'Maison & Bureau')->first();
        $mode     = Category::where('name', 'Mode & Accessoires')->first();
        $papeterie = Category::where('name', 'Papeterie')->first();

        $products = [
            // Électronique
            ['category_id' => $elec?->id,      'product_name' => 'Casque Audio Premium',         'product_price' => 149.99, 'stock' => 25,  'is_featured' => true,  'description' => 'Casque sans fil haute fidélité avec réduction de bruit active. Autonomie 30h, Bluetooth 5.2, coussinets mémoire de forme pour un confort optimal.'],
            ['category_id' => $elec?->id,      'product_name' => 'Montre Connectée Sport',        'product_price' => 199.00, 'stock' => 40,  'is_featured' => true,  'description' => 'Montre intelligente avec suivi GPS, cardiofréquencemètre, 50+ modes sportifs. Étanche 5 ATM, écran AMOLED, autonomie 7 jours.'],
            ['category_id' => $elec?->id,      'product_name' => 'Enceinte Bluetooth Portable',  'product_price' => 79.95,  'stock' => 60,  'is_featured' => false, 'description' => 'Son 360° puissant et immersif dans un format compact. Résistante à l\'eau IPX7, autonomie 12h, charge rapide USB-C.'],
            ['category_id' => $elec?->id,      'product_name' => 'Chargeur Sans Fil 15W',        'product_price' => 29.99,  'stock' => 100, 'is_featured' => false, 'description' => 'Chargeur à induction ultra-rapide compatible Qi. Charge 15W pour smartphones récents, compatible avec étuis jusqu\'à 5mm.'],
            ['category_id' => $elec?->id,      'product_name' => 'Câble Tressé USB-C 2m',        'product_price' => 14.99,  'stock' => 200, 'is_featured' => false, 'description' => 'Câble USB-C premium tressé nylon, charge rapide 100W, transfert de données 40Gbps. Compatible tous appareils USB-C.'],

            // Informatique
            ['category_id' => $info?->id,      'product_name' => 'Clavier Mécanique Compact',    'product_price' => 115.00, 'stock' => 20,  'is_featured' => true,  'description' => 'Clavier TKL mécanique rétroéclairé RGB. Switches red linéaires, sans pavé numérique, compatible Windows/Mac, connexion USB-C.'],
            ['category_id' => $info?->id,      'product_name' => 'Support Ergonomique PC',       'product_price' => 55.00,  'stock' => 45,  'is_featured' => false, 'description' => 'Support réglable en aluminium pour ordinateur portable. Compatible 11–17\", hauteur réglable sur 6 niveaux, pliable pour transport.'],
            ['category_id' => $info?->id,      'product_name' => 'Tapis de Souris XXL',          'product_price' => 19.90,  'stock' => 120, 'is_featured' => false, 'description' => 'Grand tapis de bureau 90×40cm en microfibre. Surface optimisée pour souris optique et laser, base antidérapante, bords cousus.'],

            // Maison & Bureau
            ['category_id' => $maison?->id,    'product_name' => 'Lampe de Bureau LED',          'product_price' => 45.50,  'stock' => 80,  'is_featured' => true,  'description' => 'Lampe LED à intensité et température de couleur réglables (2700K–6500K). Bras articulé, port USB de charge, certifiée Eye Care.'],
            ['category_id' => $maison?->id,    'product_name' => 'Thermos Inox 500ml',           'product_price' => 34.00,  'stock' => 70,  'is_featured' => false, 'description' => 'Thermos double paroi en acier inoxydable. Garde les boissons chaudes 12h, froides 24h. Sans BPA, couvercle ergonomique anti-fuite.'],

            // Mode & Accessoires
            ['category_id' => $mode?->id,      'product_name' => 'Sac à Dos Urbain',            'product_price' => 89.00,  'stock' => 30,  'is_featured' => false, 'description' => 'Sac à dos multifonctions en polyester recyclé. Compartiment laptop 15\", port USB intégré, poche anti-RFID, volume 25L.'],

            // Papeterie
            ['category_id' => $papeterie?->id, 'product_name' => 'Carnet Premium Cuir',         'product_price' => 24.90,  'stock' => 150, 'is_featured' => false, 'description' => 'Carnet A5 à couverture en cuir véritable, papier ivoire 100g/m², 200 pages, signet intégré. Idéal pour notes et croquis.'],
        ];

        foreach ($products as $product) {
            Product::create(array_merge($product, ['is_active' => true]));
        }
    }
}
