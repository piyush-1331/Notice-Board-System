<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@college.edu',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Dr. Sharma',
            'email' => 'faculty@college.edu',
            'password' => Hash::make('password'),
            'role' => 'faculty',
            'department' => 'Computer Science'
        ]);

        User::create([
            'name' => 'Rahul Student',
            'email' => 'student@college.edu',
            'password' => Hash::make('password'),
            'role' => 'student'
        ]);
    }
}
