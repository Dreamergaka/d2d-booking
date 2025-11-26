<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN ACCOUNT
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'System Admin',
                'password' => Hash::make('password123'),
                'phone'    => '09123456789',
                'role'     => 'admin',
            ]
        );

        // TEST PASSENGER
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name'     => 'Test User',
                'password' => Hash::make('password123'),
                'phone'    => '09000000000',
                'role'     => 'passenger',
            ]
        );
    }
}
