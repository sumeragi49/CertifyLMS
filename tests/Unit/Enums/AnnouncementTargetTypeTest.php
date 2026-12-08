<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use App\Enums\AnnouncementTargetType;
use Tests\TestCase;

class AnnouncementTargetTypeTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_enum_lists_three_status_values(): void
    {
        $values = array_map(fn (AnnouncementTargetType $s) => $s->value, AnnouncementTargetType::cases());

        $this->assertEqualsCanonicalizing(
            ['all_students', 'certification', 'student'],
            $values,
        );
    }

    public function test_japanese_labels(): void
    {
        $this->assertSame('全受講生', AnnouncementTargetType::AllStudents->label());
        $this->assertSame('資格', AnnouncementTargetType::Certification->label());
        $this->assertSame('受講生', AnnouncementTargetType::User->label());
    }
}
