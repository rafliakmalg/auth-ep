<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(['username' => 'admin'], [
            'name' => 'Admin',
            'password' => 'admin123',
        ]);

        $user->roles()->syncWithoutDetaching([Role::where('name', 'admin')->value('id')]);
    }
}
