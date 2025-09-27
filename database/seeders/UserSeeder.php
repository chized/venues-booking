<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin (privilege 1)
        User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'privilege' => 1,
            ]
        );

        // Support Admin (privilege 2)
        User::updateOrCreate(
            ['email' => 'supportadmin@example.com'],
            [
                'name' => 'Support Admin',
                'password' => Hash::make('password'),
                'privilege' => 2,
            ]
        );

        // Normal User (privilege 3)
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Normal User',
                'password' => Hash::make('password'),
                'privilege' => 3,
            ]
        );
    }
}