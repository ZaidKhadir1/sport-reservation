<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            SportSeeder::class,
            UserSeeder::class,
            TerrainSeeder::class,
            TimeSlotSeeder::class,
            ReservationSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}