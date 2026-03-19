<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TimeSlot;
use App\Models\Terrain;
use Illuminate\Support\Facades\DB;

class TimeSlotSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        TimeSlot::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $terrains = Terrain::all();
        
        $slots = [
            ['08:00', '10:00'],
            ['10:00', '12:00'],
            ['12:00', '14:00'],
            ['14:00', '16:00'],
            ['16:00', '18:00'],
            ['18:00', '20:00'],
            ['20:00', '22:00'],
        ];

        foreach ($terrains as $terrain) {
            foreach ($slots as $slot) {
                TimeSlot::create([
                    'start_time' => $slot[0],
                    'end_time' => $slot[1],
                    'terrain_id' => $terrain->id_terrain,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        $this->command->info('Time slots seeded! Each terrain has 7 time slots.');
    }
}