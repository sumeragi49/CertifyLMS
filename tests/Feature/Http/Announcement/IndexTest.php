<?php

namespace Tests\Feature\Http\Announcement;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class IndexTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_admin_can_view_announcements_list(): void
    {
        $admin = User::factory()->admin()->create();
        Announcement::factory()->count(5)->create();

        $response = $this->actingAs($admin)->get(route('admin.announcements.index'));

        $response->assertOk();
        $response->assertViewIs('announcement.management.index');
    }

    public function test_coach_cannot_access_admin_announcements_index(): void
    {
        $coach = User::factory()->coach()->create();

        $this->actingAs($coach)
            ->get(route('admin.announcements.index'))
            ->assertForbidden();
    }

    public function test_student_cannot_access_admin_announcements_index(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('admin.announcements.index'))
            ->assertForbidden();
    }

    public function test_paginates_10_per_page(): void
    {
        $admin = User::factory()->admin()->create();
        Announcement::factory()->count(15)->create();

        $response = $this->actingAs($admin)->get(route('admin.announcements.index'));

        $response->assertOk();
        $announcements = $response->viewData('announcements');
        $this->assertSame(10, $announcements->perPage());
        $this->assertSame(15, $announcements->total());
    }
}
