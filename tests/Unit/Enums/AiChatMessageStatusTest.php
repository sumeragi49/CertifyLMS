<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use App\Enums\AiChatMessageStatus;
use Tests\TestCase;

class AiChatMessageStatusTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_enum_lists_three_status_values(): void
    {
        $values = array_map(fn (AiChatMessageStatus $s) => $s->value, AiChatMessageStatus::cases());

        $this->assertEqualsCanonicalizing(
            ['error', 'pending', 'completed'],
            $values,
        );
    }

    public function test_japanese_labels(): void
    {
        $this->assertSame('エラー', AiChatMessageStatus::Error->label());
        $this->assertSame('進行中', AiChatMessageStatus::Pending->label());
        $this->assertSame('完了', AiChatMessageStatus::Completed->label());
    }
}
