<?php

declare(strict_types=1);

namespace Tests\Feature\Http\MeetingQuota;

use App\Models\MeetingPack;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndexTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_student_can_view_meeting_packs_list(): void
    {
        $student = User::factory()->student()->create();
        MeetingPack::factory()->count(3)->published()->create();

        $response = $this->actingAs($student)->get(route('meeting-quota.checkout.select'));

        $response->assertOk();
        $response->assertViewIs('meeting-quota.checkout-select');
    }

    public function test_coach_cannot_view_meeting_packs_list(): void
    {
        $coach = User::factory()->coach()->create();
        MeetingPack::factory()->count(3)->published()->create();

        $response = $this->actingAs($coach)->get(route('meeting-quota.checkout.select'))->assertForbidden();
    }

    public function test_admin_cannot_view_meeting_packs_list(): void
    {
        $admin = User::factory()->admin()->create();
        MeetingPack::factory()->count(3)->published()->create();

        $response = $this->actingAs($admin)->get(route('meeting-quota.checkout.select'))->assertForbidden();
    }
}
