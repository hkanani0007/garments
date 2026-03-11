<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles
        $roles = [
            'admin',
            'manager',
            'main_master',
            'cutting_master',
            'line_master',
            'qc_master',
            'thread_cutting',
            'button',
            'hand_work',
            'press',
            'packaging',
            'export'
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Assign roles to existing users based on user_type column
        $users = User::all();
        foreach ($users as $user) {
            if ($user->user_type && in_array($user->user_type, $roles)) {
                $user->assignRole($user->user_type);
            } elseif ($user->user_type === 'admin') {
                 $user->assignRole('admin');
            }
        }
    }
}
