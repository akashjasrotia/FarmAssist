<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@farmassist.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'phone' => '1234567890',
            'location' => 'Headquarters',
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'Farmer John',
            'email' => 'john@farmer.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'phone' => '0987654321',
            'location' => 'Punjab',
            'role' => 'farmer',
        ]);
    }
}
