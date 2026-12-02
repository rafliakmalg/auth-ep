<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Kata sandi contoh untuk lokal. Ganti sebelum dipakai di production.
        $user = User::firstOrCreate(['username' => 'admin'], [
            'name' => 'Admin',
            'password' => 'admin123',
        ]);

        $user->roles()->syncWithoutDetaching([Role::where('name', 'admin')->value('id')]);
    }
}
