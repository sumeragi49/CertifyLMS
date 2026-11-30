<?php

declare(strict_types=1);

namespace Tests\Feature\Http\EnrollmentGoal;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentGoal;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MarkAchieveTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_mark_achieved_enrollment_goal(): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create([
            'user_id' => $student->id,
        ]);
        $goal = EnrollmentGoal::factory()->create([
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
        ]);

        $response = $this->actingAs($student)->post(route('enrollment-goals.markAchieved', $goal));

        $response->assertRedirect(route('enrollments.show', $enrollment));

        $achievedGoal = EnrollmentGoal::where('id', $goal->id)
                     -> first();

        $this->assertDatabaseHas('enrollment_goals', [
            'achieved_at' => $achievedGoal['achieved_at'],
        ]);
    }

    public function test_student_cannot_mark_achieved_enrollment_goal(): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create([
            'user_id' => $student->id,
        ]);
        $goal = EnrollmentGoal::factory()->create([
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
            'achieved_at' => now(),
        ]);

        $response = $this->actingAs($student)->post(route('enrollment-goals.markAchieved', $goal));

        $response->assertRedirect(route('enrollments.show', $enrollment));

        $response->assertSessionHas('error', '学習目標は既に達成状態にです。');
    }
}
