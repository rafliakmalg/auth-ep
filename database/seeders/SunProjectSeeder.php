<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SunProjectSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SunProjectPermissionSeeder::class,
            SunProjectRoleSeeder::class,
            SunProjectUserSeeder::class,
        ]);
    }
}
