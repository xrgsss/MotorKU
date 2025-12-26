<?php

namespace Database\Seeders;

use App\Models\Motor;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MotorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create a test user
        $user = User::firstOrCreate([
            'email' => 'motoruser@example.com',
        ], [
            'name' => 'Motor User',
            'password' => bcrypt('password'),
        ]);

        // Create sample motors
        Motor::create([
            'name' => 'Honda CBR 150R',
            'price' => 25000000,
            'description' => 'Motor sport bekas kondisi bagus',
            'user_id' => $user->id,
        ]);

        Motor::create([
            'name' => 'Yamaha NMAX',
            'price' => 30000000,
            'description' => 'Skuter matic premium',
            'user_id' => $user->id,
        ]);
    }
}
