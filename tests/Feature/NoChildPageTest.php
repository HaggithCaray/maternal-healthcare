<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoChildPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_stay_on_the_page_and_can_register_a_child_when_there_is_none(): void
    {
        $midwife = User::factory()->create(['role' => 'admin']);

        foreach (['/growth', '/immunization'] as $page) {
            $this->actingAs($midwife)->get($page)
                ->assertOk()
                ->assertSee('No child registered yet')
                ->assertSee('Register a child');
        }
    }

    public function test_a_mother_with_no_linked_child_is_told_so_without_a_register_button(): void
    {
        $mother = User::factory()->create(['role' => 'user']);

        foreach (['/growth', '/immunization'] as $page) {
            $this->actingAs($mother)->get($page)
                ->assertOk()
                ->assertSee('No child linked to your account yet')
                ->assertDontSee('Register a child');
        }
    }
}
