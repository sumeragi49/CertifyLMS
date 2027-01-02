<?php

declare(strict_types=1);

namespace App\UseCases\MeetingTransaction;

use App\Enums\MeetingQuotaTransactionType;
use App\Enums\PaymentStatus;
use App\Models\MeetingPack;
use App\Models\MeetingQuotaTransaction;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Stripe\Checkout\Session;
use Stripe\Event;

class RecordTransactionAction
{
    public function __invoke(Event $event): ?MeetingQuotaTransaction
    {
        if ($event->type !== 'checkout.session.completed') {
            return null;
        }

        /** @var Session $session */
        $session = $event->data->object;

        if ($session->payment_status !== 'paid') {
            return null;
        }

        return DB::transaction(function () use ($session) {
            $userId = $session->metadata->user_id;
            $plan = MeetingPack::findOrFail($session->metadata->meeting_pack_id);
            $now = now();

            $payment = Payment::firstOrCreate([
                'stripe_checkout_session_id' => $session->id,
            ],
                [
                    'meeting_pack_id' => $plan->id,
                    'quantity' => $plan->meeting_count,
                    'amount' => $plan->price,
                    'status' => PaymentStatus::Completed->value,
                ]);

            return MeetingQuotaTransaction::firstOrCreate(
                [
                    'related_payment_id' => $payment->id,
                    'type' => MeetingQuotaTransactionType::Purchased,
                ],
                [
                    'user_id' => $userId,
                    'amount' => $plan->meeting_count,
                    'note' => $plan->description,
                    'occurred_at' => $now,
                ]
            );
        });
    }
}
