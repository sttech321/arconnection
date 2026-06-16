<?php

namespace Tests\Feature;

use Tests\TestCase;

class Phase1WebSmokeTest extends TestCase
{
    protected function setUp()
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    /** @test */
    public function homepage_returns_200()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /** @test */
    public function login_page_returns_200()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    /** @test */
    public function advertiser_can_login_via_web()
    {
        $response = $this->post('/login', [
            'email' => 'advertiser@arartisan.com',
            'password' => 'password',
        ]);

        $response->assertStatus(302);
        $this->assertAuthenticated();
    }

    /** @test */
    public function authenticated_user_can_access_augmentations_create()
    {
        $this->post('/login', [
            'email' => 'advertiser@arartisan.com',
            'password' => 'password',
        ]);

        $response = $this->get('/augmentations/create');

        $response->assertStatus(200);
    }

    /** @test */
    public function guest_cannot_access_augmentations_create()
    {
        $response = $this->get('/augmentations/create');

        $response->assertStatus(302);
    }
}
