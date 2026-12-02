<?php

namespace Tests\Unit\Http\Requests\Avatar;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StoreRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_passes_with_valid_avatar(): void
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

    #[DataProvider('invalidPayloads')]
    public function test_validation_fails(array $overrides, string $expectedErrorField): void
    {
        $user = User::factory()->create();

        $file = [
            UploadedFile::fake()->image('avatar.jpg', 500, 500)
        ];

        if (isset($overrides['avatar_type'])) {
            $file['avatar'] = match ($overrides['avatar_type']) {
                'gif' => UploadedFile::fake()->image('animation.gif'),
                'oversize' => UploadedFile::fake()->image('large.jpg')->size(2049),
            };
            unset($overrides['avatar_type']);
        }

        $updateAvatar = array_merge($file,$overrides);

        $response = $this->actingAs($user)->postJson(route('settings.avatar.store'), $updateAvatar);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors($expectedErrorField);
    }

    public static function invalidPayloads(): array
    {
        return [
            'avatar gifで 422' => [['avatar_type' => 'gif'], 'avatar'],
            'avatar 2049KBで 422' => [['avatar_type' => 'oversize'], 'avatar']
        ];
    }
}
