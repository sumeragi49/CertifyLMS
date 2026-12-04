<?php

declare(strict_types=1);

namespace Tests\Feature\Http\EnrollmentNote;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentNote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_coach_can_view_enrollment_note_edit(): void
    {
        $note = EnrollmentNote::factory()->create();
        $coach = $note->author;

        $response = $this->actingAs($coach)->get(route('enrollment-notes.edit', ['note' => $note]));

        $response->assertOk();
        $response->assertViewIs('enrollment-note.edit');
    }

    public function test_admin_can_view_enrollment_note_edit(): void
    {
        $admin = User::factory()->admin()->create();
        $note = EnrollmentNote::factory()->create();
        $coach = $note->author;

        $response = $this->actingAs($admin)->get(route('enrollment-notes.edit', ['note' => $note]));

        $response->assertOk();
        $response->assertViewIs('enrollment-note.edit');
    }

    public function test_student_cannot_view_enrollment_note_edit(): void
    {
        $student = User::factory()->student()->create();
        $note = EnrollmentNote::factory()->create();

        $response = $this->actingAs($student)->get(route('enrollment-notes.edit', ['note' => $note]));

        $response->assertStatus(403);
    }

    public function test_other_coach_cannot_view_enrollment_note_edit(): void
    {
        $coach = User::factory()->coach()->create();
        $note = EnrollmentNote::factory()->create();

        $response = $this->actingAs($coach)->get(route('enrollment-notes.edit', ['note' => $note]));

        $response->assertStatus(403);
    }
}
