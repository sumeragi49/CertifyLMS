<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Requests\AiConversation;

use PHPUnit\Framework\TestCase;

class UpdateRequestTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_validation_passes_with_valid_meeting_pack(): void
    {
        $student = User::factory()->student()->learning()->create();
        $plan = MeetingPack::factory()->create();

        $updatePlan = [
            'name' => '12回パック',
            'description' => 'ちょうど3か月分の面談パックです。',
            'meeting_count' => '12',
            'price' => 150000,
            'stripe_price_id' => null,
            'status' => 'draft',
            'sort_order' => 15,
            'updated_by_user_id' => $admin->id,
        ];

        $response = $this->actingAs($admin)->patch(route('admin.meeting-packs.update', $plan), $updatePlan);

        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('meeting_packs', ['name' => '12回パック']);
    }
}
