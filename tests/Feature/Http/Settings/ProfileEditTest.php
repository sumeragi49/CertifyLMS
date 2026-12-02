<?php

namespace Tests\Feature\Http\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProfileEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_profiles_list(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('settings.profile.edit'));

        $response->assertOk();
        $response->assertViewIs('settings.profile');
    }

    public function test_coach_can_view_profiles_list(): void
    {
        $user = User::factory()->coach()->create();

        $response = $this->actingAs($user)->get(route('settings.profile.edit'));

        $response->assertOk();
        $response->assertViewIs('settings.profile');
        $response->assertSee('固定面談 URL');
    }

    public function test_tab_matches_profile_only(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('settings.profile.edit', ['tab' => 'profile']));

        $response->assertOk();
        $response->assertSee($user->name);
        $response->assertDontSee('パスワードを変更する');
    }

    public function test_tab_matches_password_only(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('settings.profile.edit', ['tab' => 'password']));

        $response->assertOk();
        $response->assertSee("パスワードを変更する");
        $response->assertDontSee($user->email);
    }
}
