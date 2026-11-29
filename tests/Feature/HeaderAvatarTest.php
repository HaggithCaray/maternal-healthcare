<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderAvatarTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_header_shows_the_avatar_for_the_signed_in_role(): void
    {
        foreach (['admin' => 'health-worker', 'user' => 'patient'] as $role => $avatar) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)->get('/account/password')
                ->assertOk()
                ->assertSee("images/avatars/{$avatar}.png", false);

            $this->assertFileExists(public_path("images/avatars/{$avatar}.png"));
        }
    }
}
