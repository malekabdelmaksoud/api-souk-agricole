<?php

namespace Database\Factories;

use App\Models\Annonce;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Annonce>
 */
class AnnonceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'produit_id' => Produit::factory(),
            'titre' => fake()->sentence(5),
            'description' => fake()->paragraph(2),
            'prix' => fake()->numberBetween(5, 120),
            'quantite' => fake()->numberBetween(10, 500),
            'unite' => fake()->randomElement(['kg', 'litre', 'caisse', 'sac']),
            'disponible' => true,
            'date_recolte' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
        ];
    }

    /**
     * Annonce immédiatement disponible à la vente.
     */
    public function disponible(): static
    {
        return $this->state(fn (array $attributes) => [
            'disponible' => true,
        ]);
    }

    /**
     * Annonce temporairement épuisée ou réservée.
     */
    public function indisponible(): static
    {
        return $this->state(fn (array $attributes) => [
            'disponible' => false,
        ]);
    }
}
