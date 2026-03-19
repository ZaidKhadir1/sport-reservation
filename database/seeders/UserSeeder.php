<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $users = [
            // Admin
            [
                'name' => 'Admin User',
                'email' => 'admin@sports.com',
                'password' => Hash::make('password'),
                'phone' => '0612345678',
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // Terrain Owners
            [
                'name' => 'Mohamed Alami',
                'email' => 'mohamed@example.com',
                'password' => Hash::make('password'),
                'phone' => '0612345679',
                'role' => 'owner',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Fatima Zahra',
                'email' => 'fatima@example.com',
                'password' => Hash::make('password'),
                'phone' => '0612345680',
                'role' => 'owner',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Karim Bennani',
                'email' => 'karim@example.com',
                'password' => Hash::make('password'),
                'phone' => '0612345681',
                'role' => 'owner',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // Regular Clients
            [
                'name' => 'Ahmed Benani',
                'email' => 'ahmed@example.com',
                'password' => Hash::make('password'),
                'phone' => '0612345682',
                'role' => 'client',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Sara El Fassi',
                'email' => 'sara@example.com',
                'password' => Hash::make('password'),
                'phone' => '0612345683',
                'role' => 'client',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Youssef El Amrani',
                'email' => 'youssef@example.com',
                'password' => Hash::make('password'),
                'phone' => '0612345684',
                'role' => 'client',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Nadia Berrada',
                'email' => 'nadia@example.com',
                'password' => Hash::make('password'),
                'phone' => '0612345685',
                'role' => 'client',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        $this->command->info('Users table seeded!');
    }
}