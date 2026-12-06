<?php

declare(strict_types=1);

namespace Tests\Unit\Events;

use App\Events\AnnouncementMessageSent;
use App\Models\User;
use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementMessageSentTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_event_holds_announcement_admin(): void
    {
        // Arrange
        $announcement = Announcement::factory()->create();
        $admin = User::factory()->admin()->create();

        // Act
        $event = new AnnouncementMessageSent($announcement, $admin);

        // Assert
        $this->assertTrue($event->announcement->is($announcement), 'event->announcement は作成したアナウンスを保持するはず');
    }
}
