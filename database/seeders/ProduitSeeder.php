<?php

namespace Database\Seeders;

use App\Models\Produit;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produits = [
            ['nom' => 'Olives', 'slug' => 'olives'],
            ['nom' => 'Dattes', 'slug' => 'dattes'],
            ['nom' => 'Amandes', 'slug' => 'amandes'],
            ['nom' => 'Agrumes', 'slug' => 'agrumes'],
        ];

        foreach ($produits as $produit) {
            Produit::firstOrCreate(
                ['slug' => $produit['slug']],
                ['nom' => $produit['nom']]
            );
        }
    }
}
