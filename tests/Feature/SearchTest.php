<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_and_like_filter_ignore_letter_case(): void
    {
        $this->signIn('user.read');
        User::factory()->create(['name' => 'Budi Santoso']);

        $this->getJson('/api/users?search=bUDI')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/users?filters[0][field]=name&filters[0][operator]=like&filters[0][value]=SANTOSO')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }
}
