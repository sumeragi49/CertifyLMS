<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Requests\Password;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UpdateRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_passes_with_valid_password(): void
    {
        $user = User::factory()->create();

        $updatePassword = [
            'current_password' => 'password',
            'password' => 'pass1234',
            'password_confirmation' => 'pass1234',
        ];

        $response = $this->actingAs($user)->put(route('settings.password.update'), $updatePassword);

        $updateUser = User::where('id', $user->id)
            ->first();

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertTrue(Hash::check('pass1234', $updateUser->password));
    }

    #[DataProvider('invalidPayloads')]
    public function test_validation_fails(array $overrides, string $expectedErrorField): void
    {
        $user = User::factory()->create();

        $updatePassword = array_merge([
            'name' => 'Sample Cert',
        ], $overrides);

        $response = $this->actingAs($user)->putJson(route('settings.password.update'), $updatePassword);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors($expectedErrorField);
    }

    public static function invalidPayloads(): array
    {
        return [
            'current_password 未指定で 422' => [['current_password' => ''], 'current_password'],
            'current_password 異なるパスワードで 422' => [['current_password' => 'abcdefgh'], 'current_password'],
            'password 未指定で 422' => [['password' => ''], 'password'],
            'password 8文字以上で 422' => [['password' => str_repeat('c', 9)], 'password'],
            'passwordと確認用のpasswordがの不一致 422' => [['password' => 'password', 'confirmed_password' => 'pass1234'], 'password'],
        ];
    }
}
