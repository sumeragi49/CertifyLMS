<?php

declare(strict_types=1);

namespace Tests\Feature\Http\EnrollmentNote;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentNote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_coach_can_update_enrollment_note(): void
    {
        $coach = User::factory()->coach()->create();
        $enrollment = Enrollment::factory()->learning()->create();

        $note = EnrollmentNote::factory()->create([
            'author_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
        ]);

        $updateNote = [
            'body' => 'いい調子です。このまま頑張りましょう。',
        ];

        $response = $this->actingAs($coach)->patch(route('enrollment-notes.update', $note),$updateNote);

        $response->assertRedirect(route('enrollments.show', $enrollment));

        $this->assertDatabaseHas('enrollment_notes', [
            'author_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
            'body' => 'いい調子です。このまま頑張りましょう。',
        ]);
    }

    public function test_admin_can_update_enrollment_note(): void
    {
        $admin = User::factory()->admin()->create();
        $coach = User::factory()->coach()->create();
        $enrollment = Enrollment::factory()->learning()->create();

        $note = EnrollmentNote::factory()->create([
            'author_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
        ]);

        $updateNote = [
            'body' => 'いい調子です。このまま頑張りましょう。',
        ];

        $response = $this->actingAs($admin)->patch(route('enrollment-notes.update', $note),$updateNote);

        $response->assertRedirect(route('enrollments.show', $enrollment));

        $this->assertDatabaseHas('enrollment_notes', [
            'author_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
            'body' => 'いい調子です。このまま頑張りましょう。',
        ]);
    }
}
