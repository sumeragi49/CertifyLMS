<?php

namespace Tests\Unit\Policies;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentGoal;
use App\Policies\EnrollmentGoalPolicy;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Support\Str;
use Tests\TestCase;

class EnrollmentGoalPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_perform_all_enrollment_goals_operations(): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create([
            'user_id' => $student->id,
        ]);
        $goal = EnrollmentGoal::factory()->create([
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
        ]);
        $policy = new EnrollmentGoalPolicy;

        $this->assertTrue($policy->create($student, $enrollment));
        $this->assertTrue($policy->update($student, $goal));
        $this->assertTrue($policy->delete($student, $goal));
        $this->assertTrue($policy->markAchieved($student, $goal));
        $this->assertTrue($policy->unmarkAchieved($student, $goal));
    }

    public function test_admin_and_coach_and_other_student_cannot_manage_enrollment_goals(): void
    {
        $student = User::factory()->student()->create();
        $admin = User::factory()->admin()->create();
        $coach = User::factory()->coach()->create();
        $otherStudent = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->learning()->create([
            'user_id' => $student->id,
        ]);
        $goal = EnrollmentGoal::factory()->create([
            'user_id' => $student->id,
            'enrollment_id' => $enrollment->id,
        ]);
        $policy = new EnrollmentGoalPolicy;

        foreach ([$admin, $coach, $otherStudent] as $user) {
            $this->assertFalse($policy->create($user, $enrollment));
            $this->assertFalse($policy->update($user, $goal));
            $this->assertFalse($policy->delete($user, $goal));
            $this->assertFalse($policy->markAchieved($user, $goal));
            $this->assertFalse($policy->unmarkAchieved($user, $goal));
        }
    }
}

