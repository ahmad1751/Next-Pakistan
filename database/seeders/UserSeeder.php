<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@nextpakistan.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Organization
        User::create([
            'name' => 'AI Organization',
            'email' => 'org@nextpakistan.com',
            'password' => Hash::make('password'),
            'role' => 'organization',
            'status' => 'active',
        ]);

        // Teacher
        User::create([
            'name' => 'Dr. Teacher',
            'email' => 'teacher@nextpakistan.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'status' => 'active',
        ]);

        // Student
        User::create([
            'name' => 'Ali Student',
            'email' => 'student@nextpakistan.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'status' => 'active',
        ]);
    }
}
