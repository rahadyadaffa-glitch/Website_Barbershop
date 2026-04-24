<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Services
        Service::firstOrCreate(['name' => 'Haircut'], ['price' => 5000000, 'duration_hours' => 1]);
        Service::firstOrCreate(['name' => 'Coloring'], ['price' => 15000000, 'duration_hours' => 1]);
        Service::firstOrCreate(['name' => 'Down Perm'], ['price' => 12000000, 'duration_hours' => 1]);

        // Seed Example Barber
        User::firstOrCreate(
            ['email' => 'barber@clipflow.test'],
            [
                'name' => 'Master Barber',
                'password' => Hash::make('password'),
                'role' => 'barber',
            ]
        );

        // Seed Example Owner (Admin)
        User::firstOrCreate(
            ['email' => 'owner@clipflow.test'],
            [
                'name' => 'Shop Owner',
                'password' => Hash::make('password'),
                'role' => 'owner',
            ]
        );
    }
}
