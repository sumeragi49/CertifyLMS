<?php

declare(strict_types=1);

namespace Tests\Feature\Http\MeetingQuota;

use App\Models\MeetingPack;
use App\Models\User;
use App\UseCases\MeetingTransaction\CreateAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class RecordTransactionTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_student_send_stripe_published_meeting_pack()
    {
        $student = User::factory()->student()->create();
        $plan = MeetingPack::factory()->published()->create();

        $this->mock(CreateAction::class, function (MockInterface $mock) {
            $mock->shouldReceive('__invoke')
                ->once()
                ->andReturn('https://checkout.stripe.com');
        });

        $response = $this->actingAs($student)
            ->post(route('meeting-quota.checkout.create'), [
                'meeting_pack_id' => $plan->id,
            ]);

        $response->assertRedirectContains('https://checkout.stripe.com');
    }

    public function test_student_send_stripe_draft_meeting_pack()
    {
        $student = User::factory()->student()->create();
        $plan = MeetingPack::factory()->draft()->create();

        $this->mock(CreateAction::class, function (MockInterface $mock) {
            $mock->shouldNotReceive('__invoke');
        });

        $response = $this->actingAs($student)
            ->post(route('meeting-quota.checkout.create'), [
                'meeting_pack_id' => $plan->id,
            ]);

        $response->assertSessionHasErrors(['meeting_pack_id']);
    }
}
