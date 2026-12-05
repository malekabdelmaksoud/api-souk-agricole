<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            ['nom' => 'Sfax', 'slug' => 'sfax'],
            ['nom' => 'Tozeur', 'slug' => 'tozeur'],
            ['nom' => 'Kairouan', 'slug' => 'kairouan'],
            ['nom' => 'Nabeul', 'slug' => 'nabeul'],
            ['nom' => 'Béja', 'slug' => 'beja'],
            ['nom' => 'Zaghouan', 'slug' => 'zaghouan'],
        ];

        foreach ($regions as $region) {
            Region::firstOrCreate(
                ['slug' => $region['slug']],
                ['nom' => $region['nom']]
            );
        }
    }
}
