<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginThrottleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->create(['email' => 'target@example.com']);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', ['email' => 'target@example.com', 'password' => 'salah'])
                ->assertStatus(401);
        }

        $this->postJson('/api/login', ['email' => 'target@example.com', 'password' => 'salah'])
            ->assertStatus(429);
    }

    public function test_throttle_is_per_account_not_global(): void
    {
        User::factory()->create(['email' => 'target@example.com']);
        User::factory()->create(['email' => 'lain@example.com']);

        for ($i = 0; $i < 6; $i++) {
            $this->postJson('/api/login', ['email' => 'target@example.com', 'password' => 'salah']);
        }

        $this->postJson('/api/login', ['email' => 'lain@example.com', 'password' => 'salah'])
            ->assertStatus(401);
    }
}