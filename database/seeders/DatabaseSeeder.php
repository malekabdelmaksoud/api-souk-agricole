<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'agriculteur1@example.com'],
            [
                'name' => 'Salah Ben Amor',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'agriculteur2@example.com'],
            [
                'name' => 'Fatma Trabelsi',
                'password' => Hash::make('password'),
            ]
        );

        $this->call([
            ProduitSeeder::class,
            RegionSeeder::class,
            AnnonceSeeder::class,
        ]);
    }
}
