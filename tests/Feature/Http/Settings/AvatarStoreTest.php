<?php

namespace Tests\Feature\Http\Settings;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AvatarStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_passes_with_valid_avatar(): void
    {
        Storage::fake('public');

        carbon::setTestNow('2026-12-02 12:00:00');

        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('avatar.jpg', 500, 500);

        $updateAvatar = [
            'avatar' => $file,
        ];

        $response = $this->actingAs($user)->postJson(route('settings.avatar.store'), $updateAvatar);

        $response->assertStatus(302);

        Storage::disk('public')->assertExists('images/20261202_120000_avatar.jpg');

        $this->assertEquals('/storage/images/20261202_120000_avatar.jpg', $user->avatar_url);

        Carbon::setTestNow();
    }
}
