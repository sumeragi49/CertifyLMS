<?php

namespace Tests\Unit\Http\Requests\EnrollmentGoal;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentGoal;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Support\Str;
use Tests\TestCase;

class UpdateRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_passes_with_valid_update_enrollment_goal(): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create();
        $goal = EnrollmentGoal::factory()->create([
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
        ]);

        $updateGoal = [
            'title' => 'セクション10のテスト',
            'target_date' => now()->addDays(10),
            'description' => '目標は7割です',
        ];

        $response = $this->actingAs($student)->patch(route('enrollment-goals.update', $goal), $updateGoal);

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('enrollment_goals', ['title' => 'セクション10のテスト']);
    }

    #[DataProvider('invalidPayloads')]
    public function test_validation_fails(array $overrides, string $expectedErrorField): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create();
        $goal = EnrollmentGoal::factory()->create([
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
        ]);

        $updateGoal = array_merge([
            'name' => 'Sample Cert',
        ], $overrides);

        $response = $this->actingAs($student)->patchJson(route('enrollment-goals.update', $goal), $updateGoal);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors($expectedErrorField);
    }

    public function test_authorize_returns_false_for_coach(): void
    {
        $coach = User::factory()->coach()->create();
        $enrollment = Enrollment::factory()->learning()->create();
        $goal = EnrollmentGoal::factory()->create([
            'user_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
        ]);

        $updateGoal = [
            'title' => 'セクション10のテスト',
            'target_date' => now()->addDays(10),
            'description' => '目標は7割です',
        ];

        $response = $this->actingAs($coach)->patch(route('enrollment-goals.update', $goal), $updateGoal);

        $response->assertForbidden();
    }

    public function test_authorize_returns_false_for_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $enrollment = Enrollment::factory()->learning()->create();
        $goal = EnrollmentGoal::factory()->create([
            'user_id' => $admin->id,
            'enrollment_id' => $enrollment->id,
        ]);

        $updateGoal = [
            'title' => 'セクション10のテスト',
            'target_date' => now()->addDays(10),
            'description' => '目標は7割です',
        ];

        $response = $this->actingAs($admin)->patch(route('enrollment-goals.update', $goal), $updateGoal);

        $response->assertForbidden();
    }

    public static function invalidPayloads(): array
    {
        return [
            'title 未指定で 422' => [['title' => ''], 'title'],
            'title 101 文字で 422' => [['title' => str_repeat('a', 101)], 'title'],
            'target_date 日付以外の入力で 422' => [['target_date' => 'sample'], 'target_date'],
            'description 1001 文字で 422' => [['description' => str_repeat('b', 1001)], 'description'],
        ];
    }


}
