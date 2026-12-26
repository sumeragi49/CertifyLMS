<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use App\Enums\PaymentStatus;
use Tests\TestCase;

class PaymentStatusTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_enum_lists_two_status_values(): void
    {
        $values = array_map(fn (PaymentStatus $s) => $s->value, PaymentStatus::cases());

        $this->assertEqualsCanonicalizing(
            ['error', 'completed'],
            $values,
        );
    }

    public function test_japanese_labels(): void
    {
        $this->assertSame('エラー', PaymentStatus::Error->label());
        $this->assertSame('完了', PaymentStatus::Completed->label());
    }
}
