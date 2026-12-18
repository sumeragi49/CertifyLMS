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
        $client = new Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(Config('services.google.redirect'));
        $client->setScopes([Calendar::CALENDAR]);
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return $client;
    }

    public function getCalendarId(String $accessToken): string
    {
        $client = new Client();
        $client->setAccessToken($accessToken);

        $service = new Calendar($client);
        $calendar = $service->calendars->get('primary');

        return $calendar->getId();
    }

    public function fetchAccessTokenWithAuthCode(String $code): array
    {
        return $this->execute()->fetchAccessTokenWithAuthCode($code);
    }

    public function getEvents(User $user, Carbon $start, Carbon $end): array
    {
        if (app()->isLocal() && $user->googleCredential?->access_token === 'dummy_access_token') {
            $dummyEvent = new \Google\Service\Calendar\Event([
                'id'      => 'dummy-event-1',
                'summary' => '【テスト】Googleカレンダー予定',
                'start'   => ['dateTime' => $start->copy()->addDays(1)->setTime(13, 0)->toRfc3339String()],
                'end'     => ['dateTime' => $start->copy()->addDays(1)->setTime(14, 0)->toRfc3339String()],
            ]);

            return [$dummyEvent];
        }

        // 以降は通常の Google API 通信処理...
        $client = $this->clientForUser($user);

        // ユーザーのトークンがセットされたGoogle\Clientを取得
        $client = $this->clientForUser($user);
        $service = new Calendar($client);

        // 連携時に保存したカレンダーID（未保存なら 'primary'）
        $calendarId = $user->googleCredential->calendar_id ?? 'primary';

        // 取得オプションの指定
        $optParams = [
            'timeMin'      => $start->toRfc3339String(), // 取得開始日時（ISO8601/RFC3339形式）
            'timeMax'      => $end->toRfc3339String(),   // 取得終了日時
            'singleEvents' => true,                      // 繰り返し予定を個別のイベントに展開する
            'orderBy'      => 'startTime',               // 開始時間順にソート（singleEvents=trueが必須）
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

        $client = new Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->addScope(Calendar::CALENDAR);

        // DBに保存されているトークン情報をセット
        $client->setAccessToken([
            'access_token'  => $credential->access_token,
            'refresh_token' => $credential->refresh_token,
            'expires_in'    => $credential->expires_at
                ? max(0, now()->diffInSeconds($credential->expires_at, false))
                : 0,
        ]);

        // アクセストークンの期限が切れている場合はリフレッシュトークンで再取得
        if ($client->isAccessTokenExpired()) {
            if (! $credential->refresh_token) {
                throw new RuntimeException('リフレッシュトークンが存在しません。再連携が必要です。');
            }

            $newToken = $client->fetchAccessTokenWithRefreshToken($credential->refresh_token);

            if (isset($newToken['error'])) {
                throw new RuntimeException('トークンの更新に失敗しました: ' . ($newToken['error_description'] ?? $newToken['error']));
            }

            // 新しいトークンでDBを更新
            $credential->update([
                'access_token'  => $newToken['access_token'],
                'refresh_token' => $newToken['refresh_token'] ?? $credential->refresh_token,
                'expires_at'    => now()->addSeconds($newToken['expires_in'] ?? 3600),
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
        $service = new Calendar($client);

        $calendarId = $user->googleCredential->calendar_id ?? 'primary';

        $event = new Event([
            'summary'     => $title,
            'description' => $description,
            'start'       => [
                'dateTime' => $start->toRfc3339String(),
                'timeZone' => 'Asia/Tokyo',
            ],
            'end'         => [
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
    $service = new Calendar($client);

    $calendarId = $user->googleCredential->calendar_id ?? 'primary';

    $service->events->delete($calendarId, $eventId);
}
}