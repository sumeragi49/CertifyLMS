<?php

namespace Tests\Unit\Models;

use App\Enums\AnnouncementTargetType;
use App\Models\Announcement;
use App\Models\Certification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_announcement_relation_returns_parent_user(): void
    {
        // Arrange
        $user = User::factory()->student()->create();
        $announcement = Announcement::factory()->for($user, 'targetUser')->create();

        // Act
        $parent = $announcement->targetUser;

        // Assert
        $this->assertTrue($parent->is($user));
    }

    public function test_announcement_relation_returns_parent_certification(): void
    {
        // Arrange
        $certification = Certification::factory()->published()->create();
        $announcement = Announcement::factory()->for($certification, 'targetCertification')->create();

        // Act
        $parent = $announcement->targetCertification;

        // Assert
        $this->assertTrue($parent->is($certification));
    }

    public function test_announcement_relation_returns_parent_createdBy(): void
    {
        // Arrange
        $admin = User::factory()->admin()->create();
        $announcement = Announcement::factory()->for($admin, 'createdBy')->create();

        // Act
        $parent = $announcement->createdBy;

        // Assert
        $this->assertTrue($parent->is($admin));
    }
}
