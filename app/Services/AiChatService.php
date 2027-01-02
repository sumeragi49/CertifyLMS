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

        $model = (string) config('ai-chat.gemini.model', 'gemini-3.5-flash-lite');

        return retry(3, function () use ($model, $history, $userMessage) {
            $chat = Gemini::generativeModel(model: $model)
                ->startChat(history: $history);

            $response = $chat->sendMessage($userMessage);

            $replyText = collect($response->parts())
                ->map(fn ($part) => $part->text ?? '')
                ->implode('');

            return [
                'reply' => $replyText,
                'history' => $chat->history,
            ];
        }, 100);
    }
}
