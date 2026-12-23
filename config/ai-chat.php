<?php

declare(strict_types=1);

return [
    'enabled' => (bool) env('AI_CHAT_ENABLED', false),

    'gemini' => [
        'model' => env('AI_CHAT_GEMINI_MODEL', 'gemini-3.5-flash-lite'),
    ],
];
