<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Phase1SecurityTest extends TestCase
{
    /** @var string */
    protected $token;

    protected function setUp()
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        $client = DB::table('oauth_clients')->where('password_client', 1)->first();
        $this->assertNotNull($client);

        $tokenResponse = $this->postJson('/oauth/token', [
            'grant_type' => 'password',
            'client_id' => $client->id,
            'client_secret' => $client->secret,
            'username' => 'advertiser@arartisan.com',
            'password' => 'password',
            'scope' => '',
        ]);

        $this->token = json_decode($tokenResponse->getContent(), true)['access_token'];
    }

    /** @test */
    public function unauthenticated_campaign_uploads_are_rejected()
    {
        $file = UploadedFile::fake()->image('cta.jpg');

        $this->post('/api/campaigns/cta-button-upload', ['cta_btn' => $file])
            ->assertStatus(302);

        $this->post('/api/campaigns/brand-logo/upload', ['brand_logo' => $file])
            ->assertStatus(302);

        $video = UploadedFile::fake()->create('ad.mp4', 100, 'video/mp4');

        $this->post('/api/ads/video-upload', ['video' => $video])
            ->assertStatus(302);
    }

    /** @test */
    public function authenticated_user_can_update_profile_via_api()
    {
        $user = User::where('email', 'advertiser@arartisan.com')->first();
        $originalName = $user->name;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$this->token,
            'Accept' => 'application/json',
        ])->postJson('/api/update', ['name' => 'Security Test Name']);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $response->assertJson(['user' => ['name' => 'Security Test Name']]);

        $user->name = $originalName;
        $user->save();
    }

    /** @test */
    public function team_experiences_requires_authentication()
    {
        $this->getJson('/api/exp/1')->assertStatus(401);
    }

    /** @test */
    public function authenticated_user_can_list_team_experiences()
    {
        $user = User::where('email', 'advertiser@arartisan.com')->first();
        $teamId = $user->teams->first()->id;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$this->token,
            'Accept' => 'application/json',
        ])->getJson('/api/exp/'.$teamId);

        $response->assertStatus(200);
    }

    /** @test */
    public function guest_cannot_upload_augmentation_target_preview()
    {
        $file = UploadedFile::fake()->image('target.jpg');

        $this->post('/augmentations/create/target', ['file' => $file])
            ->assertStatus(302);
    }

    /** @test */
    public function authenticated_user_can_upload_augmentation_target_preview()
    {
        $user = User::where('email', 'advertiser@arartisan.com')->first();

        $file = UploadedFile::fake()->image('target.jpg');

        $response = $this->actingAs($user)->post('/augmentations/create/target', [
            'file' => $file,
        ]);

        $response->assertStatus(200);
    }
}
