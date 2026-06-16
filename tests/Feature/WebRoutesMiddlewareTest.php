<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Tests for routes/web.php guest + auth middleware groups (lines 25–46).
 */
class WebRoutesMiddlewareTest extends TestCase
{
    /** @var \App\User */
    protected $user;

    protected function setUp()
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        $this->user = User::where('email', 'advertiser@arartisan.com')->first();
        $this->assertNotNull($this->user, 'Seed advertiser@arartisan.com for route middleware tests.');
    }

    /** @test */
    public function welcome_page_is_public_for_guests()
    {
        $this->get('/')->assertStatus(200);
    }

    /** @test */
    public function welcome_page_is_public_for_authenticated_users()
    {
        $this->actingAs($this->user)->get('/')->assertStatus(200);
    }

    /** @test */
    public function guest_can_submit_login()
    {
        $response = $this->post('/login', [
            'email' => 'advertiser@arartisan.com',
            'password' => 'password',
        ]);

        $response->assertStatus(302);
        $this->assertAuthenticated();
    }

    /** @test */
    public function authenticated_user_is_redirected_from_login_post()
    {
        $response = $this->actingAs($this->user)->post('/login', [
            'email' => 'advertiser@arartisan.com',
            'password' => 'password',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/home');
    }

    /** @test */
    public function authenticated_user_is_redirected_from_register_post()
    {
        $response = $this->actingAs($this->user)->post('/register', [
            'name' => 'Blocked Guest',
            'email' => 'blocked@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/home');
    }

    /** @test */
    public function authenticated_user_is_redirected_from_password_reset_request()
    {
        $response = $this->actingAs($this->user)->post('/password/email', [
            'email' => 'advertiser@arartisan.com',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/home');
    }

    /** @test */
    public function authenticated_user_is_redirected_from_social_login_redirect()
    {
        $response = $this->actingAs($this->user)->get('/login/linkedin');

        $response->assertStatus(302);
        $response->assertRedirect('/home');
    }

    /** @test */
    public function guest_cannot_access_home()
    {
        $this->get('/home')->assertStatus(302);
    }

    /** @test */
    public function authenticated_user_can_access_home()
    {
        $this->actingAs($this->user)->get('/home')->assertStatus(200);
    }

    /**
     * @test
     * @dataProvider protectedAjaxUploadRoutes
     */
    public function guest_cannot_access_protected_ajax_upload_routes($uri)
    {
        $this->post($uri, ['file' => UploadedFile::fake()->image('test.jpg')])
            ->assertStatus(302);
    }

    /**
     * @test
     * @dataProvider protectedAjaxUploadCreateRoutes
     */
    public function authenticated_user_can_access_protected_ajax_upload_create_routes($uri)
    {
        $response = $this->actingAs($this->user)->post($uri, [
            'file' => UploadedFile::fake()->image('test.jpg'),
        ]);

        $response->assertStatus(200);
    }

    /** @test */
    public function authenticated_user_can_access_protected_ajax_upload_edit_routes_when_augmentation_exists()
    {
        $augmentation = \App\Models\Augmentation::where('team_id', $this->user->currentTeam->id)->first();

        if (! $augmentation) {
            $this->markTestSkipped('No augmentation in database for edit upload route tests.');
        }

        $editRoutes = [
            'augmentations/'.$augmentation->id.'/edit/target',
            'augmentations/'.$augmentation->id.'/edit/arlogo',
            'augmentations/'.$augmentation->id.'/edit/ctaBtn',
        ];

        foreach ($editRoutes as $uri) {
            $this->actingAs($this->user)->post($uri, [
                'file' => UploadedFile::fake()->image('test.jpg'),
            ])->assertStatus(200);
        }
    }

    /** @test */
    public function guest_cannot_access_named_ajaxupload_route()
    {
        $this->post(route('ajaxupload'), [
            'file' => UploadedFile::fake()->image('test.jpg'),
        ])->assertStatus(302);
    }

    /** @test */
    public function authenticated_user_can_access_named_home_route()
    {
        $this->actingAs($this->user)->get(route('home'))->assertStatus(200);
    }

    /**
     * Create-form upload URIs under the auth middleware group.
     *
     * @return array
     */
    public function protectedAjaxUploadCreateRoutes()
    {
        return [
            'create target' => ['augmentations/create/target'],
            'create arlogo' => ['augmentations/create/arlogo'],
            'create ctaBtn' => ['augmentations/create/ctaBtn'],
        ];
    }

    /**
     * All upload URIs under the auth middleware group (guest must be blocked).
     *
     * @return array
     */
    public function protectedAjaxUploadRoutes()
    {
        return array_merge($this->protectedAjaxUploadCreateRoutes(), [
            'edit target' => ['augmentations/1/edit/target'],
            'edit arlogo' => ['augmentations/1/edit/arlogo'],
            'edit ctaBtn' => ['augmentations/1/edit/ctaBtn'],
        ]);
    }
}
