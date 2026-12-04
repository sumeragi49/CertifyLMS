<?php

declare(strict_types=1);

namespace Tests\Feature\Http\EnrollmentNote;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentNote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_coach_can_store_enrollment_note(): void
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
            'author_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
            'body' => 'いい調子です。このまま頑張りましょう。'
        ]);
    }

    public function test_required_fields_are_validated(): void
    {
        $coach = User::factory()->coach()->create();
        $enrollment = Enrollment::factory()->learning()->create();

        $note = [
            'user_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
            'body' => '',
        ];

        $response = $this->actingAs($coach)->post(route('enrollments.notes.store', $enrollment),$note);

        $response->assertSessionHasErrors('body');
    }

    public function test_student_cannot_store_enrollment_note(): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create();

        $note = [
            'author_id' => $student->id,
            'enrollment_id' => $enrollment->id,
            'body' => 'いい調子です。このまま頑張りましょう。',
        ];

        $response = $this->actingAs($student)->post(route('enrollments.notes.store', $enrollment), $note);

        $response->assertForbidden();
    }

    public function test_admin_can_store_enrollment_note(): void
    {
        $admin = User::factory()->admin()->create();
        $enrollment = Enrollment::factory()->learning()->create();

        $note = [
            'author_id' => $admin->id,
            'enrollment_id' => $enrollment->id,
            'body' => 'いい調子です。このまま頑張りましょう。',
        ];

        $response = $this->actingAs($admin)->post(route('enrollments.notes.store', $enrollment), $note);

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('enrollment_notes', [
            'author_id' => $admin->id,
            'enrollment_id' => $enrollment->id,
            'body' => 'いい調子です。このまま頑張りましょう。'
        ]);
    }
}
