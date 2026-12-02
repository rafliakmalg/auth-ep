<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_seeder_creates_only_the_general_access_data(): void
    {
        // Tanpa ProjectSeeder, supaya tes ini tetap berlaku di project turunan.
        $seeders = [PermissionSeeder::class, RoleSeeder::class, UserSeeder::class];

        $this->seed($seeders);
        $this->seed($seeders);

        $this->assertSame(['admin', 'user'], Role::orderBy('name')->pluck('name')->all());
        $this->assertSame(['admin'], User::pluck('username')->all());
        $this->assertSame(9, Permission::count());

        $this->postJson('/api/auth/login', ['username' => 'admin', 'password' => 'admin123'])
            ->assertOk()
            ->assertJsonCount(9, 'data.permissions');
    }
}
