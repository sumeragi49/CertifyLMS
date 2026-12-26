<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\MeetingPack;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_meeting_pack_relation_returns_payment(): void
    {
        // Arrange
        $plan = MeetingPack::factory()->published()->create();
        $payment = Payment::factory()->create([
            'meeting_pack_id' => $plan->id,
        ]);

        // Act
        $meetingPlan = $payment->meetingPack;

        // Assert
        $this->assertTrue($meetingPlan->is($plan));
    }
}
