<?php

declare(strict_types=1);

namespace Tests\Feature\Http\MeetingQuota;

use App\Models\MeetingPack;
use App\Models\User;
use App\UseCases\MeetingTransaction\CreateAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Stripe\ApiRequestor;
use Stripe\HttpClient\ClientInterface;
use Tests\TestCase;

class CreateTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_student_create_stripe_published_meeting_pack()
    {
        $student = User::factory()->student()->create();
        $plan = MeetingPack::factory()->published()->create();

        $httpClient = Mockery::mock(ClientInterface::class);
        $httpClient->shouldReceive('request')
            ->once()
            ->andReturn([
                json_encode([
                    'id' => 'cs_test_123',
                    'object' => 'checkout.session',
                    'url' => 'https://stripe.com',
                ]),
                200,
                [],
            ]);
        ApiRequestor::setHttpClient($httpClient);

        $action = new CreateAction;
        $url = $action($student, $plan);

        $this->assertSame('https://stripe.com', $url);
    }
}
