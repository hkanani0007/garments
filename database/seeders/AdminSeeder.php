<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'full_name' => 'Admin User 1',
            'email' => 'admin@admin.com',
            'mobile_number' => '9999999991',
            'password' => Hash::make('12345678'),
            'user_type' => 'admin',
            'status' => 1
        ]);

        User::create([
            'full_name' => 'Admin User 2',
            'email' => 'admin2@admin.com',
            'mobile_number' => '9999999992',
            'password' => Hash::make('12345678'),
            'user_type' => 'admin',
            'status' => 1
        ]);
    }
}
