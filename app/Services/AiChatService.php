<?php

declare(strict_types=1);

namespace App\Services;

use Gemini\Data\Content;
use Gemini\Enums\Role;
use Gemini\Laravel\Facades\Gemini;

class AiChatService
{
    public function sendMessage(string $userMessage, array $pastMessages = []): array
    {
        $history = [
            Content::parse(
                part: '私が記入した内容について最大2000字以内で回答してください。',
                role: Role::USER
            ),
            Content::parse(
                part: 'はい、わかりました。私はあなたの記入内容について2000字以内で入力します。',
                role: Role::MODEL
            ),
        ];

        if (! empty($pastMessages)) {
            foreach ($pastMessages as $msg) {
                $history[] = Content::parse(
                    part: $msg['content'],
                    role: $msg['role'] === 'user' ? Role::USER : Role::MODEL
                );
            }
        }

        $chat = Gemini::generativeModel(model: 'gemini-3.5-flash-lite')
            ->startChat(history: $history);

        $response = $chat->sendMessage($userMessage);

        return [
            'reply' => $response->text(),
            'history' => $chat->history,
        ];
    }
}
