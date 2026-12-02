<?php

namespace Tests\Feature\Http\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_passes_with_valid_profile(): void
    {
        $user = User::factory()->create();

        $updateProfile = [
            'name' => '田中太郎',
            'bio' => 'よろしくお願いいします。',
        ];

        $response = $this->actingAs($user)->patch(route('settings.profile.update'), $updateProfile);

        $response->assertStatus(302);
        $this->assertDatabaseHas('users', [
            'name' => '田中太郎'
        ]);
    }

    public function test_coach_passes_with_valid_profile(): void
    {
        $coach = User::factory()->coach()->create();

        $updateProfile = [
            'name' => '田中太郎',
            'bio' => 'よろしくお願いいします。',
            'meeting_url' => 'https://meet.google.com/coach-test-room'
        ];

        $response = $this->actingAs($coach)->patch(route('settings.profile.update'), $updateProfile);

        $response->assertStatus(302);
        $this->assertDatabaseHas('users', [
            'name' => '田中太郎',
            'bio' => 'よろしくお願いいします。',
            'meeting_url' => 'https://meet.google.com/coach-test-room',
        ]);
    }
}
