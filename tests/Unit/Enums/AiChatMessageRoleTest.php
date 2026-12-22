<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use App\Enums\AiChatMessageRole;
use Tests\TestCase;

class AiChatMessageRoleTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_enum_lists_three_status_values(): void
    {
        $values = array_map(fn (AiChatMessageRole $s) => $s->value, AiChatMessageRole::cases());

        $this->assertEqualsCanonicalizing(
            ['user', 'model'],
            $values,
        );
    }

    public function test_japanese_labels(): void
    {
        $this->assertSame('生徒', AiChatMessageRole::User->label());
        $this->assertSame('gemini', AiChatMessageRole::Model->label());
    }
}
