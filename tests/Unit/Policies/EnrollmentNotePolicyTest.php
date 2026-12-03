<?php

namespace Tests\Unit\Policies;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentNote;
use App\Policies\EnrollmentNotePolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EnrollmentNotePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_coach_can_perform_all_enrollment_notes_operations(): void
    {
        $coach = User::factory()->coach()->create();
        $enrollment = Enrollment::factory()->learning()->create();
        $note = EnrollmentNote::factory()->create([
            'author_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
        ]);
        $policy = new EnrollmentNotePolicy;

        $this->assertTrue($policy->viewAny($coach, $enrollment));
        $this->assertTrue($policy->create($coach));
        $this->assertTrue($policy->update($coach, $note));
        $this->assertTrue($policy->delete($coach, $note));
    }

    public function test_other_coach_cannot_perform_all_enrollment_notes_operations(): void
    {
        $coach1 = User::factory()->coach()->create();
        $coach2 = User::factory()->coach()->create();
        $enrollment = Enrollment::factory()->learning()->create();
        $note = EnrollmentNote::factory()->create([
            'author_id' => $coach1->id,
            'enrollment_id' => $enrollment->id,
        ]);
        $policy = new EnrollmentNotePolicy;

        $this->assertTrue($policy->viewAny($coach2, $enrollment));
        $this->assertTrue($policy->create($coach2));
        $this->assertFalse($policy->update($coach2, $note));
        $this->assertFalse($policy->delete($coach2, $note));
    }

    public function test_admin_cannot_perform_all_enrollment_notes_operations(): void
    {
        $coach = User::factory()->coach()->create();
        $admin = User::factory()->admin()->create();
        $enrollment = Enrollment::factory()->learning()->create();
        $note = EnrollmentNote::factory()->create([
            'author_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
        ]);
        $policy = new EnrollmentNotePolicy;

        $this->assertTrue($policy->viewAny($admin, $enrollment));
        $this->assertFalse($policy->create($admin));
        $this->assertTrue($policy->update($admin, $note));
        $this->assertTrue($policy->delete($admin, $note));
    }

    public function test_student_cannot_perform_all_enrollment_notes_operations(): void
    {
        $coach = User::factory()->coach()->create();
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create();
        $note = EnrollmentNote::factory()->create([
            'author_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
        ]);
        $policy = new EnrollmentNotePolicy;

        $this->assertFalse($policy->viewAny($student, $enrollment));
        $this->assertFalse($policy->create($student));
        $this->assertFalse($policy->update($student, $note));
        $this->assertFalse($policy->delete($student, $note));
    }
}
