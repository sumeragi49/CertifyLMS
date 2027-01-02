<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\User;
use App\Services\GoogleCalendarService;
use Carbon\Carbon;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Calendar as CalendarModel;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\Events;
use Google\Service\Calendar\Resource\Calendars;
use Google\Service\Calendar\Resource\Events as EventsResource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Psr\Log\NullLogger;
use RuntimeException;
use Tests\TestCase;

class GoogleCalendarServiceTest extends TestCase
{
    use RefreshDatabase;

    private function makeClientMock(): Client
    {
        $clientMock = Mockery::mock(Client::class)->shouldIgnoreMissing();
        $clientMock->shouldReceive('getLogger')->andReturn(new NullLogger);

        return $clientMock;
    }

    public function test_execute_builds_oauth_client_and_auth_url(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-secret',
            'services.google.redirect' => 'http://localhost/google/callback',
        ]);

        $service = new GoogleCalendarService;
        $authUrl = $service->execute()->createAuthUrl();

        $this->assertStringContainsString('https://accounts.google.com/o/oauth2/v2/auth', $authUrl);
        $this->assertStringContainsString('client_id=test-client-id', $authUrl);
        $this->assertStringContainsString('access_type=offline', $authUrl);
        $this->assertStringContainsString('prompt=consent', $authUrl);
    }

    public function test_fetch_access_token_with_auth_code_and_get_calendar_id(): void
    {
        $clientMock = $this->makeClientMock();
        $clientMock->shouldReceive('fetchAccessTokenWithAuthCode')
            ->once()
            ->with('valid-auth-code')
            ->andReturn([
                'access_token' => 'new-access-token',
                'refresh_token' => 'new-refresh-token',
                'expires_in' => 3600,
                'created' => now()->timestamp,
            ]);
        $this->instance(Client::class, $clientMock);

        $calendarsResource = Mockery::mock(Calendars::class);
        $calendarsResource->shouldReceive('get')
            ->once()
            ->with('primary')
            ->andReturn(new CalendarModel(['id' => 'coach@example.com']));

        $calendarMock = Mockery::mock(Calendar::class);
        $calendarMock->calendars = $calendarsResource;
        $this->app->bind(Calendar::class, fn () => $calendarMock);

        $service = new GoogleCalendarService;

        $token = $service->fetchAccessTokenWithAuthCode('valid-auth-code');
        $calendarId = $service->getCalendarId($token['access_token']);

        $this->assertSame('new-access-token', $token['access_token']);
        $this->assertSame('coach@example.com', $calendarId);
    }

    public function test_client_for_user_refreshes_expired_token_and_updates_credential(): void
    {
        $user = User::factory()->create();
        $credential = $user->googleCredential()->create([
            'calendar_id' => 'primary',
            'access_token' => 'expired-access-token',
            'refresh_token' => 'valid-refresh-token',
            'expires_at' => now()->subMinutes(10),
            'connected_at' => now(),
        ]);

        $clientMock = Mockery::mock(Client::class)->shouldIgnoreMissing();
        $clientMock->shouldReceive('isAccessTokenExpired')->once()->andReturn(true);
        $clientMock->shouldReceive('fetchAccessTokenWithRefreshToken')
            ->once()
            ->with('valid-refresh-token')
            ->andReturn([
                'access_token' => 'refreshed-access-token',
                'expires_in' => 3600,
                'created' => now()->timestamp,
            ]);
        $this->instance(Client::class, $clientMock);

        $service = new GoogleCalendarService;
        $service->clientForUser($user);

        $credential->refresh();
        $this->assertSame('refreshed-access-token', $credential->access_token);
        $this->assertSame('valid-refresh-token', $credential->refresh_token);
    }

    public function test_client_for_user_throws_exception_when_refresh_fails(): void
    {
        $user = User::factory()->create();
        $user->googleCredential()->create([
            'calendar_id' => 'primary',
            'access_token' => 'expired-access-token',
            'refresh_token' => 'revoked-refresh-token',
            'expires_at' => now()->subMinutes(10),
            'connected_at' => now(),
        ]);

        $clientMock = Mockery::mock(Client::class);
        $clientMock->shouldReceive('setClientId', 'setClientSecret', 'setRedirectUri', 'addScope', 'setAccessToken');
        $clientMock->shouldReceive('isAccessTokenExpired')->once()->andReturn(true);
        $clientMock->shouldReceive('fetchAccessTokenWithRefreshToken')
            ->once()
            ->with('revoked-refresh-token')
            ->andReturn([
                'error' => 'invalid_grant',
                'error_description' => 'Token has been expired or revoked.',
            ]);
        $this->instance(Client::class, $clientMock);

        $service = new GoogleCalendarService;

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('トークンの更新に失敗しました: Token has been expired or revoked.');

        $service->clientForUser($user);
    }

    public function test_client_for_user_throws_exception_when_not_connected(): void
    {
        $user = User::factory()->create();
        $service = new GoogleCalendarService;

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Googleカレンダーが連携されていません。');

        $service->clientForUser($user);
    }

    public function test_get_events_returns_events_for_period(): void
    {
        $user = User::factory()->create();
        $user->googleCredential()->create([
            'calendar_id' => 'coach@example.com',
            'access_token' => 'valid-token',
            'refresh_token' => 'refresh-token',
            'expires_at' => now()->addHour(),
            'connected_at' => now(),
        ]);

        $clientMock = $this->makeClientMock();
        $clientMock->shouldReceive('isAccessTokenExpired')->andReturn(false);
        $this->instance(Client::class, $clientMock);

        $eventsCollection = new Events;
        $eventsCollection->setItems([
            new Event(['id' => 'evt-1', 'summary' => '既存予定']),
        ]);

        $eventsResource = Mockery::mock(EventsResource::class);
        $eventsResource->shouldReceive('listEvents')
            ->once()
            ->withArgs(function (string $calendarId, array $params) {
                return $calendarId === 'coach@example.com'
                    && $params['singleEvents'] === true
                    && $params['orderBy'] === 'startTime';
            })
            ->andReturn($eventsCollection);

        $calendarMock = Mockery::mock(Calendar::class);
        $calendarMock->events = $eventsResource;
        $this->app->bind(Calendar::class, fn () => $calendarMock);

        $service = new GoogleCalendarService;
        $events = $service->getEvents($user, Carbon::parse('2027-01-10 00:00:00'), Carbon::parse('2027-01-11 00:00:00'));

        $this->assertCount(1, $events);
        $this->assertSame('evt-1', $events[0]->getId());
    }

    public function test_delete_event_deletes_event(): void
    {
        $user = User::factory()->create();
        $user->googleCredential()->create([
            'calendar_id' => 'primary',
            'access_token' => 'valid-token',
            'refresh_token' => 'refresh-token',
            'expires_at' => now()->addHour(),
            'connected_at' => now(),
        ]);

        $clientMock = $this->makeClientMock();
        $clientMock->shouldReceive('isAccessTokenExpired')->andReturn(false);
        $this->instance(Client::class, $clientMock);

        $eventsResource = Mockery::mock(EventsResource::class);
        $eventsResource->shouldReceive('delete')
            ->once()
            ->with('primary', 'event-1');

        $calendarMock = Mockery::mock(Calendar::class);
        $calendarMock->events = $eventsResource;
        $this->app->bind(Calendar::class, fn () => $calendarMock);

        $service = new GoogleCalendarService;
        $service->deleteEvent($user, 'event-1');

        $this->assertTrue(true);
    }
}
