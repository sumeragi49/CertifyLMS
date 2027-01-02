<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use RuntimeException;

class GoogleCalendarService
{
    public function execute(): Client
    {
        $client = app()->make(Client::class);
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(Config('services.google.redirect'));
        $client->setScopes([Calendar::CALENDAR]);
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return $client;
    }

    public function getCalendarId(string $accessToken): string
    {
        $client = app()->make(Client::class);
        $client->setAccessToken($accessToken);

        $service = app()->make(Calendar::class, ['clientOrConfig' => $client]);
        $calendar = $service->calendars->get('primary');

        return $calendar->getId();
    }

    public function fetchAccessTokenWithAuthCode(string $code): array
    {
        return $this->execute()->fetchAccessTokenWithAuthCode($code);
    }

    public function getEvents(User $user, Carbon $start, Carbon $end): array
    {
        if (app()->isLocal() && $user->googleCredential?->access_token === 'dummy_access_token') {
            $dummyEvent = new Event([
                'id' => 'dummy-event-1',
                'summary' => '【テスト】Googleカレンダー予定',
                'start' => ['dateTime' => $start->copy()->addDays(1)->setTime(13, 0)->toRfc3339String()],
                'end' => ['dateTime' => $start->copy()->addDays(1)->setTime(14, 0)->toRfc3339String()],
            ]);

            return [$dummyEvent];
        }

        $client = $this->clientForUser($user);

        $client = $this->clientForUser($user);
        $service = app()->make(Calendar::class, ['clientOrConfig' => $client]);

        $calendarId = $user->googleCredential->calendar_id ?? 'primary';

        $optParams = [
            'timeMin' => $start->toRfc3339String(),
            'timeMax' => $end->toRfc3339String(),
            'singleEvents' => true,
            'orderBy' => 'startTime',
        ];

        $results = $service->events->listEvents($calendarId, $optParams);

        return $results->getItems();
    }

    public function clientForUser(User $user): Client
    {

        $credential = $user->googleCredential;

        if (! $credential) {
            throw new RuntimeException('Googleカレンダーが連携されていません。');
        }

        $client = app()->make(Client::class);
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->addScope(Calendar::CALENDAR);

        $client->setAccessToken([
            'access_token' => $credential->access_token,
            'refresh_token' => $credential->refresh_token,
            'expires_in' => $credential->expires_at
                ? max(0, now()->diffInSeconds($credential->expires_at, false))
                : 0,
            'created' => now()->timestamp,
        ]);

        if ($client->isAccessTokenExpired()) {
            if (! $credential->refresh_token) {
                throw new RuntimeException('リフレッシュトークンが存在しません。再連携が必要です。');
            }

            $newToken = $client->fetchAccessTokenWithRefreshToken($credential->refresh_token);

            if (isset($newToken['error'])) {
                throw new RuntimeException('トークンの更新に失敗しました: '.($newToken['error_description'] ?? $newToken['error']));
            }

            $credential->update([
                'access_token' => $newToken['access_token'],
                'refresh_token' => $newToken['refresh_token'] ?? $credential->refresh_token,
                'expires_at' => now()->addSeconds($newToken['expires_in'] ?? 3600),
            ]);
        }

        return $client;
    }

    public function createEvent(
        User $user,
        string $title,
        Carbon $start,
        Carbon $end,
        ?string $description = null
    ): string {
        $client = $this->clientForUser($user);
        $service = app()->make(Calendar::class, ['clientOrConfig' => $client]);

        $calendarId = $user->googleCredential->calendar_id ?? 'primary';

        $event = new Event([
            'summary' => $title,
            'description' => $description,
            'start' => [
                'dateTime' => $start->toRfc3339String(),
                'timeZone' => 'Asia/Tokyo',
            ],
            'end' => [
                'dateTime' => $end->toRfc3339String(),
                'timeZone' => 'Asia/Tokyo',
            ],
        ]);

        $createdEvent = $service->events->insert($calendarId, $event);

        return $createdEvent->getId();
    }

    public function deleteEvent(User $user, string $eventId): void
    {
        $client = $this->clientForUser($user);
        $service = app()->make(Calendar::class, ['clientOrConfig' => $client]);

        $calendarId = $user->googleCredential->calendar_id ?? 'primary';

        $service->events->delete($calendarId, $eventId);
    }
}
