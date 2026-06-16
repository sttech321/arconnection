<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Phase1ApiSmokeTest extends TestCase
{
    /** @var string */
    protected $token;

    protected function setUp()
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        $this->token = $this->fetchAccessToken();
    }

    /** @test */
    public function oauth_password_grant_returns_token()
    {
        $this->assertNotEmpty($this->token);
    }

    /** @test */
    public function api_user_requires_authentication()
    {
        $response = $this->getJson('/api/user');

        $response->assertStatus(401);
    }

    /** @test */
    public function api_user_returns_authenticated_user()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$this->token,
            'Accept' => 'application/json',
        ])->getJson('/api/user');

        $response->assertStatus(200);
        $response->assertJsonStructure(['id', 'email']);
    }

    /** @test */
    public function api_search_returns_paginated_results()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$this->token,
            'Accept' => 'application/json',
        ])->getJson('/api/search');

        $response->assertStatus(200);
        $response->assertJsonStructure(['data', 'links']);
    }

    /** @test */
    public function api_profile_returns_user_profile()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$this->token,
            'Accept' => 'application/json',
        ])->getJson('/api/profile');

        $response->assertStatus(200);
        $response->assertJsonStructure(['data' => ['userId', 'email']]);
    }

    /** @test */
    public function api_key_returns_mobile_config()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$this->token,
            'Accept' => 'application/json',
        ])->getJson('/api/key');

        $response->assertStatus(200);
        $response->assertJsonStructure(['vl', 'vlv', 'vli']);
    }

    /** @test */
    public function api_logout_revokes_session()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$this->token,
            'Accept' => 'application/json',
        ])->getJson('/api/logout');

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    /**
     * @return string
     */
    protected function fetchAccessToken()
    {
        $client = DB::table('oauth_clients')
            ->where('password_client', 1)
            ->where('revoked', 0)
            ->first();

        $this->assertNotNull($client, 'OAuth password client missing. Check oauth_clients table.');

        $response = $this->postJson('/oauth/token', [
            'grant_type' => 'password',
            'client_id' => $client->id,
            'client_secret' => $client->secret,
            'username' => 'advertiser@arartisan.com',
            'password' => 'password',
            'scope' => '',
        ]);

        $response->assertStatus(200, 'OAuth failed: '.$response->getContent());

        $payload = json_decode($response->getContent(), true);

        return $payload['access_token'];
    }
}
