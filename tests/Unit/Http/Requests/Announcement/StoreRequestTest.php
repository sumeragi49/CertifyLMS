<?php

namespace Tests\Unit\Http\Requests\Announcement;

use App\Models\User;
use App\Models\Announcement;
use App\Models\Certification;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StoreRequestTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_validation_passes_with_valid_announcement_all_student(): void
    {
        $admin = User::factory()->admin()->create();

        $announcement = [
            'title' => 'メンテナンスのお知らせ',
            'body' => '~月~日01:00から~月~日06:00までメンテナンスのため本アプリケーションが使えません。',
            'target_type' => 'all_students',
        ];

        $response = $this->actingAs($admin)->post(route('admin.announcements.store'), $announcement);

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('announcements', ['title' => 'メンテナンスのお知らせ']);
    }

    public function test_validation_passes_with_valid_announcement_certification(): void
    {
        $admin = User::factory()->admin()->create();
        $certification = Certification::factory()->published()->create();

        $announcement = [
            'title' => 'メンテナンスのお知らせ',
            'body' => '~月~日01:00から~月~日06:00までメンテナンスのため本アプリケーションが使えません。',
            'target_type' => 'certification',
            'target_certification_id' => $certification->id,
        ];

        $response = $this->actingAs($admin)->post(route('admin.announcements.store'), $announcement);

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('announcements', ['target_certification_id' => $certification->id]);
    }

    public function test_validation_passes_with_valid_announcement_only_student(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->student()->create();

        $announcement = [
            'title' => 'メンテナンスのお知らせ',
            'body' => '~月~日01:00から~月~日06:00までメンテナンスのため本アプリケーションが使えません。',
            'target_type' => 'student',
            'target_user_id' => $student->id,
        ];

        $response = $this->actingAs($admin)->post(route('admin.announcements.store'), $announcement);

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('announcements', ['target_user_id' => $student->id]);
    }

    #[DataProvider('invalidPayloads')]
    public function test_validation_fails(array $overrides, string $expectedErrorField): void
    {
        $admin = User::factory()->admin()->create();

        $announcement = array_merge([
            'title' => 'Sample Cert',
        ], $overrides);

        $response = $this->actingAs($admin)->postJson(route('admin.announcements.store'), $announcement);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors($expectedErrorField);
    }

    public static function invalidPayloads(): array
    {
        return [
            'title 未指定で 422' => [['title' => ''], 'title'],
            'title 201 文字で 422' => [['title' => str_repeat('a', 201)], 'title'],
            'body 未指定で 422' => [['body' => ''], 'body'],
            'body 5001 文字で 422' => [['body' => str_repeat('b', 5001)], 'body'],
            'target_type 未指定で 422' => [['target_type' => ''], 'target_type'],
            'target_type unknownで422' => [['target_type' => 'unknown'], 'target_type'],
            'target_certification_id 存在しない ulid で 422' => [['target_certification_id' => (string) Str::ulid()], 'target_certification_id'],
            'target_user_id 存在しない ulid で 422' => [['target_user_id' => (string) Str::ulid()], 'target_user_id'],
        ];
    }
}
