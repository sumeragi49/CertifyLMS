<?php

namespace Tests\Feature\Http\Announcement;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CreateTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_admin_can_view_announcement_create(): void
    {
        $admin = User::factory()->admin()->create();
        $response = $this->actingAs($admin)->get(route('admin.announcements.create'));

        $response->assertOk();
        $response->assertViewIs('announcement.management.create');
    }

    public function test_coach_cannot_view_announcement_create(): void
    {
        $coach = User::factory()->coach()->create();
        $response = $this->actingAs($coach)->get(route('admin.announcements.create'));

        $response->assertStatus(403);
        $response->assertSee('403');
    }

    public function test_student_cannot_view_announcement_create(): void
    {
        $student = User::factory()->student()->create();
        $response = $this->actingAs($student)->get(route('admin.announcements.create'));

        $response->assertStatus(403);
        $response->assertSee('403');
    }
}
