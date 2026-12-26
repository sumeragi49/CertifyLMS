<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\MeetingPack;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'meeting_pack_id' => MeetingPack::factory()->published(),
            'stripe_checkout_session_id' => 'cs_test_a000000000000000000000000000000000000000000000000000000000',
            'quantity' => 1,
            'amount' => 3000,
            'status' => 'completed',
        ];
    }
}
