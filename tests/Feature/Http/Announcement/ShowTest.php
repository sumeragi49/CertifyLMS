<?php

namespace Tests\Feature\Http\Announcement;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ShowTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_admin_can_view_announcement_show(): void
    {
        $announcement = Announcement::factory()->create();
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.announcements.show', ['announcement' => $announcement]));

        $response->assertOk();
        $response->assertViewIs('announcement.management.show');
    }

    public function test_coach_cannot_view_announcement_show(): void
    {
        $announcement = Announcement::factory()->create();
        $coach = User::factory()->coach()->create();

        $response = $this->actingAs($coach)->get(route('admin.announcements.show', ['announcement' => $announcement]));

        $response->assertForbidden();
    }

    public function test_student_cannot_view_announcement_show(): void
    {
        $announcement = Announcement::factory()->create();
        $student = User::factory()->student()->create();

        $response = $this->actingAs($student)->get(route('admin.announcements.show', ['announcement' => $announcement]));

        $response->assertForbidden();
    }
}
