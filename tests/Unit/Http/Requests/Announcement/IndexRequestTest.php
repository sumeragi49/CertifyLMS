<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Requests\Announcement;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class IndexRequestTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_validation_admin_can_passes_with_all_announcement(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.announcements.index'));

        $response->assertSuccessful();
    }

    public function test_coach_cannot_access_announcement(): void
    {
        $coach = User::factory()->coach()->create();

        $response = $this->actingAs($coach)->get(route('admin.announcements.index'));

        $response->assertForbidden();
    }

    public function test_student_cannot_access_announcement(): void
    {
        $student = User::factory()->student()->create();

        $response = $this->actingAs($student)->get(route('admin.announcements.index'));

        $response->assertForbidden();
    }

    #[DataProvider('invalidFilterPayloads')]
    public function test_validation_fails(array $params, string $expectedErrorField): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->getJson(route('admin.announcements.index', $params));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors($expectedErrorField);
    }

    public static function invalidFilterPayloads(): array
    {
        return [
            'page 0 で 422' => [['page' => 0], 'page'],
            'page 文字列で 422' => [['page' => 'abc'], 'page'],
        ];
    }
}
