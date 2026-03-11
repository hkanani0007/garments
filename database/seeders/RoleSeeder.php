<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['manager', 'main_master', 'cutting_master', 'line_master', 'qc_master', 'thread_cutting', 'button', 'hand_work', 'press', 'packaging', 'export'];
        $i = 1;
        foreach($roles as $role) {
            User::create([
                'full_name' => ucfirst(str_replace('_', ' ', $role)),
                'email' => $role . '@test.com',
                'mobile_number' => '888888888' . $i,
                'password' => Hash::make('12345678'),
                'user_type' => $role,
                'status' => 1
            ]);
            $i++;
        }
    }
}
