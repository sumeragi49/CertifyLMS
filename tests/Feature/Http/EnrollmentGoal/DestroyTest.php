<?php

declare(strict_types=1);

namespace Tests\Feature\Http\EnrollmentGoal;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentGoal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DestroyTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_destroy_enrollment_goal(): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create([
            'user_id' => $student->id,
        ]);
        $goal = EnrollmentGoal::factory()->create([
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
        ]);

        $response = $this->actingAs($student)->delete(route('enrollment-goals.destroy', $goal));

        $response->assertRedirect(route('enrollments.show', $enrollment));

        $this->assertDatabaseMissing('enrollment_goals', [
            'id' => $goal->id,
        ]);
    }
}
