<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Availability;

use App\Models\GoogleCalendarToken;
use App\Models\User;
use App\Services\GoogleCalendarService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class IndexTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_google_calendar_connect_coach_can_see_view_connect_availability(): void
    {
        $coach = User::factory()->coach()->create();
        $connect = GoogleCalendarToken::factory()->create([
            'user_id' => $coach->id,
        ]);

        $this->mock(GoogleCalendarService::class, function (MockInterface $mock) {
            $mock->shouldReceive('getEvents')
                ->andReturn([]);
        });

        $response = $this->actingAs($coach)->get(route('settings.availability.index'));

        $response->assertOk();
        $response->assertSee('primary');
    }

    public function test_google_calendar_disconnect_coach_can_see_view_connect_availability(): void
    {
        $coach = User::factory()->coach()->create();

        $response = $this->actingAs($coach)->get(route('settings.availability.index'));

        $response->assertOk();
        $response->assertSee('未連携');
    }

    public function test_coach_can_connect_google_calendar(): void
    {
        $coach = User::factory()->coach()->create();

        $this->mock(GoogleCalendarService::class, function (MockInterface $mock) {
            $mock->shouldReceive('fetchAccessTokenWithAuthCode')
                ->andReturn([
                    'access_token' => 'new-access-token',
                    'refresh_token' => 'new-refresh-token',
                ]);

            $mock->shouldReceive('getCalendarId')
                ->andReturn('primary');
        });

        $response = $this->actingAs($coach)->get(route('settings.google-calendar.callback', ['code' => 'dummy-auth-code']));

        $response->assertRedirect();

        $this->assertDatabaseHas('google_calendar_tokens', [
            'user_id' => $coach->id,
        ]);
    }

    public function test_coach_can_disconnect_google_calendar(): void
    {
        $this->withoutExceptionHandling();

        $coach = User::factory()->coach()->create();
        $connect = GoogleCalendarToken::factory()->create([
            'user_id' => $coach->id,
        ]);

        $response = $this->actingAs($coach)->delete(route('settings.google-calendar.destroy'));

        $response->assertRedirect();

        $this->assertDatabaseMissing('google_calendar_tokens', [
            'user_id' => $coach->id,
        ]);
    }
}
