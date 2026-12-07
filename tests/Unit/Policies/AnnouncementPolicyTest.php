<?php

declare(strict_types=1);

namespace Tests\Unit\Policies;

use App\Models\Announcement;
use App\Models\User;
use App\Policies\AnnouncementPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AnnouncementPolicyTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_admin_can_full_access(): void
    {
        $admin = User::factory()->admin()->create();
        $announcement = Announcement::factory()->create();
        $policy = new AnnouncementPolicy;

        $this->assertTrue($policy->viewAny($admin));
        $this->assertTrue($policy->view($admin, $announcement));
        $this->assertTrue($policy->create($admin));
    }

    public function test_coach_cannot_full_access(): void
    {
        $coach = User::factory()->coach()->create();
        $announcement = Announcement::factory()->create();
        $policy = new AnnouncementPolicy;

        $this->assertFalse($policy->viewAny($coach));
        $this->assertFalse($policy->view($coach, $announcement));
        $this->assertFalse($policy->create($coach));
    }

    public function test_student_cannot_full_access(): void
    {
        $student = User::factory()->student()->create();
        $announcement = Announcement::factory()->create();
        $policy = new AnnouncementPolicy;

        $this->assertFalse($policy->viewAny($student));
        $this->assertFalse($policy->view($student, $announcement));
        $this->assertFalse($policy->create($student));
    }
}
