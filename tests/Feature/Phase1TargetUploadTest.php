<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class Phase1TargetUploadTest extends TestCase
{
    protected function setUp()
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    /** @test */
    public function authenticated_user_can_upload_target_preview()
    {
        $user = \App\User::where('email', 'advertiser@arartisan.com')->first();
        $this->assertNotNull($user);

        $file = UploadedFile::fake()->image('target.jpg', 400, 400);

        $response = $this->actingAs($user)->post('/augmentations/create/target', [
            'file' => $file,
        ]);

        $response->assertStatus(200);

        $stored = collect(\Storage::disk('s3Storage')->files('storage/uploads'))
            ->filter(function ($path) {
                return strpos($path, 'ARArt') !== false;
            });

        $this->assertNotEmpty($stored, 'Preview image was not stored on s3Storage disk.');
    }
}
