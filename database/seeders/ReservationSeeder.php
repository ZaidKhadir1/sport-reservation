<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Terrain;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReservationSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Reservation::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Get all clients (users with role 'client')
        $clients = User::where('role', 'client')->get();
        
        // Get all terrains
        $terrains = Terrain::all();
        
        // Get all time slots
        $timeSlots = TimeSlot::all();

        // Create sample reservations with CORRECT property names
        $reservations = [
            [
                'date' => Carbon::now()->addDays(2)->toDateString(),
                'status' => 'confirmed',
                'user_id' => 5, // Direct ID instead of object property
                'terrain_id' => 1,
                'slot_id' => 3,
            ],
            [
                'date' => Carbon::now()->addDays(3)->toDateString(),
                'status' => 'confirmed',
                'user_id' => 6,
                'terrain_id' => 2,
                'slot_id' => 5,
            ],
            [
                'date' => Carbon::now()->addDays(1)->toDateString(),
                'status' => 'pending',
                'user_id' => 7,
                'terrain_id' => 3,
                'slot_id' => 6,
            ],
        ];

        foreach ($reservations as $reservation) {
            // Check if this slot is already booked
            $existing = Reservation::where('date', $reservation['date'])
                ->where('terrain_id', $reservation['terrain_id'])
                ->where('slot_id', $reservation['slot_id'])
                ->first();

            if (!$existing) {
                Reservation::create([
                    'date' => $reservation['date'],
                    'status' => $reservation['status'],
                    'user_id' => $reservation['user_id'],
                    'terrain_id' => $reservation['terrain_id'],
                    'slot_id' => $reservation['slot_id'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        $this->command->info('Sample reservations created successfully!');
    }
}