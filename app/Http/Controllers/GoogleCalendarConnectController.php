<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\GoogleCalendarToken;
use App\Services\GoogleCalendarService;
use Illuminate\Http\Request;

class GoogleCalendarConnectController extends Controller
{
    public function __construct(
        private GoogleCalendarService $calendarService
    ) {}

    public function connect()
    {
        $client = $this->calendarService->execute();

        return redirect()->away($client->createAuthUrl());
    }

    public function callback(Request $request)
    {
        $user = $request->user();
        $existingToken = $user->googleCalendarToken;

        $code = $request->string('code')->toString();

        $token = $this->calendarService->fetchAccessTokenWithAuthCode($code);

        $calendarId = $this->calendarService->getCalendarId($token['access_token']);

        $user->googleCredential()->UpdateOrCreate(
            ['user_id' => $user->id],
            [
                'calendar_id' => $calendarId,
                'access_token' => $token['access_token'],
                'refresh_token' => $token['refresh_token'],
                'connected_at' => now(),
            ]
        );

        return redirect()->route('settings.availability.index')->with('success', 'googleカレンダーと同期が完了しました');
    }

    public function disconnect(Request $request, GoogleCalendarToken $credential)
    {
        $user = $request->user()->googleCredential()->delete();

        return redirect()->route('settings.availability.index')->with('success', 'Googleカレンダーの連携を解除しました。');
    }
}
