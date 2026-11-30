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

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_update_enrollment_goal(): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create([
            'user_id' => $student->id,
        ]);
        $goal = EnrollmentGoal::factory()->create([
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
        ]);

        $updateGoal = [
            'title' => 'セクション10完了',
            'target_date' => now()->addDays(10),
            'description' => '目標は7割です。',
        ];

        $response = $this->actingAs($student)->patch(route('enrollment-goals.update', $goal),$updateGoal);

        $response->assertRedirect(route('enrollments.show', $enrollment));

        $date = $updateGoal['target_date']->format('Y-m-d');

        $this->assertDatabaseHas('enrollment_goals', [
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
            'target_date' => $date,
            'title' => 'セクション10完了',
            'description' => '目標は7割です。',
        ]);
    }
}
