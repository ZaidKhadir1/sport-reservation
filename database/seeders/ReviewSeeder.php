<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\User;
use App\Models\Terrain;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Review::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $clients = User::where('role', 'client')->get();
        $terrains = Terrain::all();

        $reviews = [
            [
                'rating' => 5,
                'comment' => 'Excellent terrain, très bien entretenu!',
                'user_id' => 5, // Direct ID
                'terrain_id' => 1,
            ],
            [
                'rating' => 4,
                'comment' => 'Bon terrain, éclairage parfait pour les matchs en soirée.',
                'user_id' => 6,
                'terrain_id' => 2,
            ],
            [
                'rating' => 5,
                'comment' => 'Super accueil, terrain de qualité!',
                'user_id' => 7,
                'terrain_id' => 3,
            ],
            [
                'rating' => 3,
                'comment' => 'Terrain correct mais un peu cher.',
                'user_id' => 8,
                'terrain_id' => 1,
            ],
        ];

        foreach ($reviews as $review) {
            Review::create([
                'rating' => $review['rating'],
                'comment' => $review['comment'],
                'user_id' => $review['user_id'],
                'terrain_id' => $review['terrain_id'],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        $this->command->info('Sample reviews added!');
    }
}