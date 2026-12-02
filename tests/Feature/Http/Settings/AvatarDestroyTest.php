<?php

namespace Tests\Feature\Http\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AvatarDestroyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_passes_with_valid_avatar_destroy(): void
    {
        $user = User::factory()->create([
            'avatar_url' => '/storage/images/test.jpg',
        ]);

        $response = $this->actingAs($user)->delete(route('settings.avatar.destroy'));

        $response->assertStatus(302);

        $this->assertDatabaseMissing('users', [
            'avatar_url' => '/storage/images/test.jpg'
        ]);
    }
}
