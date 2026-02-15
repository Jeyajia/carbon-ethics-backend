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
            'name' => 'Jeahan Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user', 
        ]);

        User::create([
            'name' => 'Customer Test',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}