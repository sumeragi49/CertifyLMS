<?php

namespace Tests\Feature\Http\Settings;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_passes_with_valid_password(): void
    {
        $user = User::factory()->create();

        $updatePassword = [
            'current_password' => 'password',
            'password' => 'pass1234',
            'password_confirmation' => 'pass1234',
        ];

        $response = $this->actingAs($user)->put(route('settings.password.update'), $updatePassword);

        $updateUser = User::where('id', $user->id)
                   -> first();

        $response->assertStatus(302);
        $this->assertTrue(Hash::check('pass1234',$updateUser->password));
    }
}
