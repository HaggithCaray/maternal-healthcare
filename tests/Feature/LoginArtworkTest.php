<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginArtworkTest extends TestCase
{
    public function test_the_login_page_shows_the_mother_and_baby_artwork(): void
    {
        $this->get('/')->assertOk()->assertSee('images/login-mother-baby.webp', false);

        $this->assertFileExists(public_path('images/login-mother-baby.webp'));
    }
}
