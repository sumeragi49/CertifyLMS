<?php

declare(strict_types=1);

namespace Tests\Unit\Policies;

use App\Models\Certificate;
use App\Models\Certification;
use App\Models\CertificationCoachAssignment;
use App\Models\Enrollment;
use App\Models\User;
use App\Policies\DownloadPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DownloadPolicyTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_student_can_do_everything(): void
    {
        $student = User::factory()->student()->create();
        $cert = Certificate::factory()->create([
            'user_id' => $student->id,
        ]);

        $policy = new DownloadPolicy;

        $this->assertTrue($policy->pdf($student, $cert));
    }

    public function test_coach_can_manage_only_assigned_certification(): void
    {
        $coach = User::factory()->coach()->create();
        $otherCoach = User::factory()->coach()->create();
        $certification = Certification::factory()->create();
        $enrollment = Enrollment::factory()->create([
            'certification_id' => $certification->id,
        ]);
        $certificate = Certificate::factory()->create([
            'enrollment_id' => $enrollment->id,
        ]);
        CertificationCoachAssignment::factory()->create([
            'user_id' => $coach->id,
            'certification_id' => $certification->id,
        ]);

        $policy = new DownloadPolicy;

        $this->assertTrue($policy->pdf($coach, $certificate));
        $this->assertFalse($policy->pdf($otherCoach, $certificate));
    }

    public function test_admin_can_do_everything(): void
    {
        $admin = User::factory()->admin()->create();
        $certificate = Certificate::factory()->create();

        $policy = new DownloadPolicy;

        $this->assertTrue($policy->pdf($admin, $certificate));
    }
}
