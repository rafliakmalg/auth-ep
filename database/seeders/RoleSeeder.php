<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name' => 'admin'], ['label' => 'Admin']);
        $admin->permissions()->sync(Permission::pluck('id'));

        // Role dasar tanpa izin; izinnya diatur per project.
        Role::firstOrCreate(['name' => 'user'], ['label' => 'User']);
    }
}
