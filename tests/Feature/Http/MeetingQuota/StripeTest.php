<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\MeetingQuotaTransactionType;
use App\Enums\PaymentStatus;
use App\Models\MeetingPack;
use App\Models\MeetingQuotaTransaction;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class StripeTest extends TestCase
{
    use RefreshDatabase;

    private string $webhookSecret = 'whsec_test_secret_1234567890';

    private string $endpoint = '/webhooks/stripe';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.stripe.webhook_secret' => $this->webhookSecret]);
    }

    private function generateStripeSignature(string $payload, ?string $secret = null, ?int $timestamp = null): string
    {
        $secret ??= $this->webhookSecret;
        $timestamp ??= time();

        $signedPayload = "{$timestamp}.{$payload}";
        $signature = hash_hmac('sha256', $signedPayload, $secret);

        return "t={$timestamp},v1={$signature}";
    }

    private function createCheckoutCompletedPayload(User $user, MeetingPack $pack, string $sessionId = 'cs_test_session_001'): string
    {
        $data = [
            'id' => 'evt_test_'.uniqid(),
            'object' => 'event',
            'type' => 'checkout.session.completed',
            'data' => [
                'object' => [
                    'id' => $sessionId,
                    'object' => 'checkout.session',
                    'payment_status' => 'paid',
                    'amount_total' => $pack->price,
                    'currency' => 'jpy',
                    'metadata' => [
                        'user_id' => (string) $user->id,
                        'meeting_pack_id' => (string) $pack->id,
                    ],
                ],
            ],
        ];

        return json_encode($data, JSON_THROW_ON_ERROR);
    }

    private function postStripeWebhook(string $payload, ?string $signatureHeader = null): TestResponse
    {
        $server = [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
        ];

        if ($signatureHeader !== null) {
            $server['HTTP_STRIPE_SIGNATURE'] = $signatureHeader;
        }

        return $this->call('POST', route('stripe.webhook'), [], [], [], $server, $payload);
    }

    public function test_student_transaction_meeting_pack_with_webhook(): void
    {
        $user = User::factory()->student()->create();
        $pack = MeetingPack::factory()->create([
            'meeting_count' => 5,
            'price' => 3000,
            'description' => '5回分パック',
        ]);
        $sessionId = 'cs_test_valid_001';

        $payload = $this->createCheckoutCompletedPayload($user, $pack, $sessionId);
        $signature = $this->generateStripeSignature($payload);

        $response = $this->postStripeWebhook($payload, $signature);

        $response->assertOk()
            ->assertSeeText('Webhook Handled');

        $this->assertDatabaseHas('payments', [
            'stripe_checkout_session_id' => $sessionId,
            'meeting_pack_id' => $pack->id,
            'quantity' => 5,
            'amount' => 3000,
            'status' => PaymentStatus::Completed->value,
        ]);

        $payment = Payment::where('stripe_checkout_session_id', $sessionId)->firstOrFail();

        $this->assertDatabaseHas('meeting_quota_transactions', [
            'user_id' => $user->id,
            'type' => MeetingQuotaTransactionType::Purchased->value,
            'amount' => 5,
            'related_payment_id' => $payment->id,
            'note' => '5回分パック',
        ]);
    }

    public function test_student_cannot_transaction_meeting_pack_with_invalid_signature(): void
    {
        $user = User::factory()->create();
        $pack = MeetingPack::factory()->create();

        $payload = $this->createCheckoutCompletedPayload($user, $pack, 'cs_test_invalid_sig');
        $invalidSignature = $this->generateStripeSignature($payload, 'whsec_wrong_secret');

        $response = $this->postStripeWebhook($payload, $invalidSignature);

        $response->assertStatus(400)
            ->assertSeeText('Invalid webhook');

        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseCount('meeting_quota_transactions', 0);
    }

    public function test_student_cannot_transaction_retry_meeting_pack(): void
    {
        $user = User::factory()->create();
        $pack = MeetingPack::factory()->create([
            'meeting_count' => 5,
            'price' => 3000,
        ]);
        $sessionId = 'cs_test_idempotent_001';

        $payload = $this->createCheckoutCompletedPayload($user, $pack, $sessionId);
        $signature = $this->generateStripeSignature($payload);

        $this->postStripeWebhook($payload, $signature)->assertOk();

        $this->travel(5)->seconds();
        $retrySignature = $this->generateStripeSignature($payload);

        $this->postStripeWebhook($payload, $retrySignature)->assertOk();

        $this->assertSame(1, Payment::where('stripe_checkout_session_id', $sessionId)->count());

        $payment = Payment::where('stripe_checkout_session_id', $sessionId)->firstOrFail();
        $this->assertSame(1, MeetingQuotaTransaction::where('related_payment_id', $payment->id)->count());
    }
}
