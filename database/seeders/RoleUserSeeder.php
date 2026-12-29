<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

// Roles and the default Admin and Staff accounts
class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::create(['name' => 'Admin', 'description' => 'Full access, including delete']);
        $staff = Role::create(['name' => 'Staff', 'description' => 'Create, view and update']);

        User::create(['role_id' => $admin->role_id, 'name' => 'Clinic Admin', 'email' => 'admin@clinic.test', 'password' => 'password']);
        User::create(['role_id' => $staff->role_id, 'name' => 'Front Desk', 'email' => 'staff@clinic.test', 'password' => 'password']);
    }
}
