<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_seeder_creates_only_the_general_access_data(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(['admin', 'user'], Role::orderBy('name')->pluck('name')->all());
        $this->assertSame(['admin'], User::pluck('username')->all());
        $this->assertSame(9, Permission::count());

        $this->postJson('/api/auth/login', ['username' => 'admin', 'password' => 'admin123'])
            ->assertOk()
            ->assertJsonCount(9, 'data.permissions');
    }
}
