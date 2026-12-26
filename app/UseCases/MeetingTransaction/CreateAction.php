<?php

declare(strict_types=1);

namespace App\UseCases\MeetingTransaction;

use App\Models\MeetingPack;
use App\Models\User;
use Stripe\Checkout\Session;
use Stripe\Stripe;

final class CreateAction
{
    public function __invoke(User $student, MeetingPack $plan): string
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'mode' => 'payment',
            'line_items' => [[
                'price_data' => [
                    'currency' => 'jpy',
                    'unit_amount' => $plan->price,
                    'product_data' => [
                        'name' => $plan->name,
                    ],
                ],
                'quantity' => 1,
            ]],
            'success_url' => route('meeting-quota.checkout.success'),
            'cancel_url' => route('meeting-quota.checkout.select'),
            'metadata' => [
                'user_id' => $student->id,
                'meeting_pack_id' => $plan->id,
            ],
        ]);

        return $session->url;
    }
}
