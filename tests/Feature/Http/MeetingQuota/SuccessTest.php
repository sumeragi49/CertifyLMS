<?php

declare(strict_types=1);

namespace Tests\Feature\Http\MeetingQuota;

use App\Models\MeetingQuotaTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuccessTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_student_can_view_stripe_success(): void
    {
        $student = User::factory()->student()->create();
        MeetingQuotaTransaction::factory()->count(3)->create();

        $response = $this->actingAs($student)->get(route('meeting-quota.checkout.success'));

        $response->assertOk();
        $response->assertViewIs('meeting-quota.success');
    }

    public function test_coach_cannot_view_stripe_success(): void
    {
        $coach = User::factory()->coach()->create();
        MeetingQuotaTransaction::factory()->count(3)->create();

        $response = $this->actingAs($coach)->get(route('meeting-quota.checkout.success'))->assertForbidden();
    }

    public function test_admin_cannot_view_stripe_success(): void
    {
        $coach = User::factory()->coach()->create();
        MeetingQuotaTransaction::factory()->count(3)->create();

        $response = $this->actingAs($coach)->get(route('meeting-quota.checkout.success'))->assertForbidden();
    }
}
