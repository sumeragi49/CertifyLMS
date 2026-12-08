<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Requests\Profile;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UpdateRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_passes_with_valid_profile(): void
    {
        $user = User::factory()->create();

        $updateProfile = [
            'name' => '田中太郎',
            'bio' => 'よろしくお願いいします。',
        ];

        $response = $this->actingAs($user)->patch(route('settings.profile.update'), $updateProfile);

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('users', ['name' => '田中太郎']);
    }

    public function test_validation_passes_with_valid_coach_profile(): void
    {
        $user = User::factory()->coach()->create();

        $updateProfile = [
            'name' => '田中太郎',
            'bio' => 'よろしくお願いいします。',
            'meeting_url' => 'https://meet.google.com/coach-taro-room',
        ];

        $response = $this->actingAs($user)->patch(route('settings.profile.update'), $updateProfile);

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('users', [
            'name' => '田中太郎',
            'meeting_url' => 'https://meet.google.com/coach-taro-room',
        ]);
    }

    #[DataProvider('invalidPayloads')]
    public function test_validation_fails(array $overrides, string $expectedErrorField): void
    {
        $user = User::factory()->coach()->create();

        $updateProfile = array_merge([
            'name' => 'Sample Cert',
        ], $overrides);

        $response = $this->actingAs($user)->patchJson(route('settings.profile.update'), $updateProfile);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors($expectedErrorField);
    }

    public static function invalidPayloads(): array
    {
        return [
            'name 未指定で 422' => [['name' => ''], 'name'],
            'name 51 文字で 422' => [['name' => str_repeat('a', 51)], 'name'],
            'bio 1001 文字で 422' => [['bio' => str_repeat('b', 1001)], 'bio'],
            'meeting_url wwwで 422' => [['meeting_url' => 'www'], 'meeting_url'],
            'meeting_url 501文字で 422' => [['meeting_url' => str_repeat('c', 501)], 'meeting_url'],
        ];
    }
}
