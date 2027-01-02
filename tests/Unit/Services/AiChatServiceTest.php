<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\AiChatService;
use Exception;
use Gemini\Enums\Role;
use Gemini\Laravel\Facades\Gemini;
use Gemini\Resources\GenerativeModel;
use Gemini\Responses\GenerativeModel\GenerateContentResponse;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class AiChatServiceTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    private AiChatService $service;

    private function createFakeResponse(?string $text): GenerateContentResponse
    {
        $parts = $text !== null ? [['text' => $text]] : [];

        return GenerateContentResponse::from([
            'candidates' => [
                [
                    'content' => [
                        'parts' => $parts,
                        'role' => 'model',
                    ],
                    'finishReason' => 'STOP',
                    'index' => 0,
                    'safetyRatings' => [],
                ],
            ],
            'usageMetadata' => [
                'promptTokenCount' => 10,
                'candidatesTokenCount' => 10,
                'totalTokenCount' => 20,
            ],
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AiChatService;
        Config::set('ai-chat.gemini.model', 'gemini-3.5-flash-lite');
    }

    public function test_send_message_returns_reply_and_history(): void
    {
        Gemini::fake([
            GenerateContentResponse::fake([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'これはGeminiからのテスト回答です。'],
                            ],
                            'role' => 'model',
                        ],
                    ],
                ],
            ]),
        ]);

        $result = $this->service->sendMessage('こんにちは');

        $this->assertSame('これはGeminiからのテスト回答です。', $result['reply']);
        $this->assertIsArray($result['history']);
    }

    public function test_send_message_builds_correct_prompt_structure(): void
    {
        Gemini::fake([
            GenerateContentResponse::fake([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [['text' => 'OK']],
                            'role' => 'model',
                        ],
                    ],
                ],
            ]),
        ]);

        $pastMessages = [
            ['role' => 'user', 'content' => '過去の質問1'],
            ['role' => 'model', 'content' => '過去の回答1'],
        ];

        $this->service->sendMessage('今回の新しい質問', $pastMessages);

        Gemini::assertSent(
            resource: GenerativeModel::class,
            model: 'gemini-3.5-flash-lite',
            callback: function (string $method, array $parameters) {
                if ($method !== 'generateContent') {
                    return false;
                }

                $contents = $parameters;

                if (count($contents) !== 5) {
                    return false;
                }

                $isInitUserValid = $contents[0]->role === Role::USER
                    && str_contains($contents[0]->parts[0]->text, '最大2000字以内で回答してください');

                $isInitModelValid = $contents[1]->role === Role::MODEL
                    && str_contains($contents[1]->parts[0]->text, '2000字以内で入力します');

                $isPastUserValid = $contents[2]->role === Role::USER
                    && $contents[2]->parts[0]->text === '過去の質問1';

                $isPastModelValid = $contents[3]->role === Role::MODEL
                    && $contents[3]->parts[0]->text === '過去の回答1';

                $isCurrentUserValid = $contents[4]->role === Role::USER
                    && $contents[4]->parts[0]->text === '今回の新しい質問';

                return $isInitUserValid
                    && $isInitModelValid
                    && $isPastUserValid
                    && $isPastModelValid
                    && $isCurrentUserValid;
            }
        );
    }

    public function test_send_message_handles_empty_response(): void
    {
        Gemini::fake([
            $this->createFakeResponse(null),
        ]);

        $result = $this->service->sendMessage('空応答のテスト');

        $this->assertSame('', $result['reply']);
    }

    public function test_send_message_retries_and_succeeds_after_temporary_errors(): void
    {
        Gemini::fake([
            new Exception('503 Service Unavailable'),
            new Exception('429 Too Many Requests'),
            GenerateContentResponse::fake([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'リトライ後に成功した回答'],
                            ],
                            'role' => 'model',
                        ],
                    ],
                ],
            ]),
        ]);

        $result = $this->service->sendMessage('リトライテスト');

        $this->assertSame('リトライ後に成功した回答', $result['reply']);
    }
}
