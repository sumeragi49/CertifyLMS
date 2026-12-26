<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use App\Enums\MeetingQuotaTransactionType;
use Tests\TestCase;

class MeetingQuotaTransactionTypeTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_enum_lists_five_status_values(): void
    {
        $values = array_map(fn (MeetingQuotaTransactionType $s) => $s->value, MeetingQuotaTransactionType::cases());

        $this->assertEqualsCanonicalizing(
            ['granted_initial', 'purchased', 'consumed', 'refunded', 'admin_grant'],
            $values,
        );
    }

    public function test_japanese_labels(): void
    {
        $this->assertSame('初期付与', MeetingQuotaTransactionType::GrantedInitial->label());
        $this->assertSame('購入', MeetingQuotaTransactionType::Purchased->label());
        $this->assertSame('消費', MeetingQuotaTransactionType::Consumed->label());
        $this->assertSame('返却', MeetingQuotaTransactionType::Refunded->label());
        $this->assertSame('管理者付与', MeetingQuotaTransactionType::AdminGrant->label());
    }
}
