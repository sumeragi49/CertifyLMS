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

class StoreTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_student_can_store_enrollment_goal(): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create([
            'user_id' => $student->id,
        ]);

        $goal = [
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
            'title' => 'セクション10完了',
            'target_date' => now()->addDays(10),
            'description' => '目標は7割です。',
        ];

        $response = $this->actingAs($student)->post(route('enrollments.goals.store', $enrollment),$goal);

        $response->assertRedirect(route('enrollments.show', $enrollment));

        $date = $goal['target_date']->format('Y-m-d');

        $this->assertDatabaseHas('enrollment_goals', [
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
            'target_date' => $date,
            'title' => 'セクション10完了',
            'description' => '目標は7割です。',
        ]);
    }

    public function test_required_fields_are_validated(): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create([
            'user_id' => $student->id,
        ]);

        $goal = [
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
            'title' => '',
            'target_date' => now()->addDays(10),
            'description' => '目標は7割です。',
        ];

        $response = $this->actingAs($student)->post(route('enrollments.goals.store', $enrollment),$goal);

        $response->assertSessionHasErrors('title');
    }

    public function test_coach_cannot_create_enrollment_goal(): void
    {
        $coach = User::factory()->coach()->create();
        $enrollment = Enrollment::factory()->learning()->create([
            'user_id' => $coach->id,
        ]);

        $goal = [
            'user_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
            'title' => 'セクション10完了',
            'target_date' => now()->addDays(10),
            'description' => '目標は7割です。',
        ];

        $response = $this->actingAs($coach)->post(route('enrollments.goals.store', $enrollment),$goal);

        $response->assertForbidden();
    }

    public function test_admin_cannot_create_enrollment_goal(): void
    {
        $admin = User::factory()->admin()->create();
        $enrollment = Enrollment::factory()->learning()->create([
            'user_id' => $admin->id,
        ]);

        $goal = [
            'user_id' => $admin->id,
            'enrollment_id' => $enrollment->id,
            'title' => 'セクション10完了',
            'target_date' => now()->addDays(10),
            'description' => '目標は7割です。',
        ];

        $response = $this->actingAs($admin)->post(route('enrollments.goals.store', $enrollment),$goal);

        $response->assertForbidden();
    }
}
