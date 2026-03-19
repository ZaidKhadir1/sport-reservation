<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Terrain;
use Illuminate\Support\Facades\DB;

class TerrainSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Terrain::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $terrains = [
            [
                'name' => 'Stade Municipal - Terrain A',
                'city' => 'Casablanca',
                'address' => 'Avenue Hassan II, Maarif',
                'price_per_hour' => 300.00,
                'owner_id' => 2, // Mohamed Alami
                'sport_id' => 1, // Football
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Basket Hall Center',
                'city' => 'Casablanca',
                'address' => 'Rue Allal Ben Abdellah, Gauthier',
                'price_per_hour' => 250.00,
                'owner_id' => 2, // Mohamed Alami
                'sport_id' => 2, // Basketball
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Royal Tennis Club',
                'city' => 'Rabat',
                'address' => 'Avenue Mohammed VI, Agdal',
                'price_per_hour' => 400.00,
                'owner_id' => 3, // Fatima Zahra
                'sport_id' => 3, // Tennis
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Padel Pro Center',
                'city' => 'Marrakech',
                'address' => 'Route de l\'Ourika, Gueliz',
                'price_per_hour' => 350.00,
                'owner_id' => 3, // Fatima Zahra
                'sport_id' => 6, // Padel
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Futsal Arena',
                'city' => 'Casablanca',
                'address' => 'Boulevard Zerktouni, Racine',
                'price_per_hour' => 280.00,
                'owner_id' => 4, // Karim Bennani
                'sport_id' => 7, // Futsal
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Volleyball Beach',
                'city' => 'Tangier',
                'address' => 'Corniche de Tanger, Plage Municipale',
                'price_per_hour' => 220.00,
                'owner_id' => 4, // Karim Bennani
                'sport_id' => 4, // Volleyball
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];

        foreach ($terrains as $terrain) {
            Terrain::create($terrain);
        }

        $this->command->info('Terrains table seeded!');
    }
}