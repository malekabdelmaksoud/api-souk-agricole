<?php

namespace Database\Seeders;

use App\Models\Annonce;
use App\Models\Produit;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnonceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $produits = Produit::all();
        $regions = Region::all();

        $titresParProduit = [
            'olives' => [
                'Olives Chemlali récolte 2026',
                'Huile d\'olive vierge extra première pression',
                'Olives de table Meski en saumure',
                'Huile d\'olive biologique de montagne',
                'Lot d\'olives noires séchées au soleil',
            ],
            'dattes' => [
                'Dattes Deglet Nour branchées premium',
                'Dattes Deglet Nour en caissettes 5 kg',
                'Dattes Allig de saison récolte fraîche',
                'Dattes bio du Jérid triées à la main',
                'Lot de dattes Kenta pour pâtisserie',
            ],
            'amandes' => [
                'Amandes décortiquées douces du Sahel',
                'Amandes en coque récolte d\'automne',
                'Amandes biologiques non traitées',
                'Lot d\'amandes grillées artisanales',
                'Amandes Achak fraîchement récoltées',
            ],
            'agrumes' => [
                'Oranges Maltaises juteuses du Cap Bon',
                'Clémentines douces sans pépins',
                'Citrons jaunes frais de verger',
                'Oranges Thomson calibre supérieur',
                'Mandarines parfumées récolte du jour',
            ],
        ];

        $index = 0;

        foreach ($produits as $produit) {
            $titres = $titresParProduit[$produit->slug] ?? [
                "Lot agricole {$produit->nom} #1",
                "Lot agricole {$produit->nom} #2",
                "Lot agricole {$produit->nom} #3",
                "Lot agricole {$produit->nom} #4",
                "Lot agricole {$produit->nom} #5",
            ];

            foreach ($titres as $titre) {
                $user = $users[$index % $users->count()];
                $factory = $index % 5 === 4
                    ? Annonce::factory()->indisponible()
                    : Annonce::factory()->disponible();

                $annonce = $factory->create([
                    'user_id' => $user->id,
                    'produit_id' => $produit->id,
                    'titre' => $titre,
                ]);

                $regionIds = $regions->random(rand(1, 2))->pluck('id')->all();
                $annonce->regions()->attach($regionIds);

                $index++;
            }
        }
    }
}
