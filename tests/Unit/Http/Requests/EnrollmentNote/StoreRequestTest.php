<?php

namespace Tests\Unit\Http\Requests\EnrollmentNote;

use App\Models\User;
use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Support\Str;
use Tests\TestCase;

class StoreRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_passes_with_valid_store_enrollment_note(): void
    {
        $coach = User::factory()->coach()->create();
        $enrollment = Enrollment::factory()->learning()->create();

        $note = [
            'author_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
            'body' => 'いい調子です。このまま頑張りましょう。',
        ];

        $response = $this->actingAs($coach)->post(route('enrollments.notes.store', $enrollment), $note);

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('enrollment_notes', [
            'body' => 'いい調子です。このまま頑張りましょう。'
        ]);
    }

    #[DataProvider('invalidPayloads')]
    public function test_validation_fails(array $overrides, string $expectedErrorField): void
    {
        $coach = User::factory()->coach()->create();
        $enrollment = Enrollment::factory()->learning()->create();

        $note = array_merge([
            'author_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
            'body' => 'いい調子です。このまま頑張りましょう。',
        ], $overrides);

        $response = $this->actingAs($coach)->postJson(route('enrollments.notes.store', $enrollment), $note);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors($expectedErrorField);
    }

    public static function invalidPayloads(): array
    {
        return [
            'body 未指定で 422' => [['body' => ''], 'body'],
            'body 2001 文字で 422' => [['body' => str_repeat('a', 2001)], 'body'],
        ];
    }
}
