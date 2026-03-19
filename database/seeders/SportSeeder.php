<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sport;
use Illuminate\Support\Facades\DB;

class SportSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Sport::truncate(); // Clear existing data
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $sports = [
            ['name' => 'Football'],
            ['name' => 'Basketball'],
            ['name' => 'Tennis'],
            ['name' => 'Volleyball'],
            ['name' => 'Handball'],
            ['name' => 'Padel'],
            ['name' => 'Futsal'],
            ['name' => 'Rugby'],
        ];

        foreach ($sports as $sport) {
            Sport::create($sport);
        }

        $this->command->info('Sports table seeded!');
    }
}