<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Enrollment;
use App\Models\EnrollmentNote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentNoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_note_relation_returns_parent_user(): void
    {
        $coach = User::factory()->coach()->create();
        $note = EnrollmentNote::factory()->for($coach, 'author')->create();

        $parent = $note->author;

        $this->assertTrue($parent->is($coach));
    }

    public function test_note_relation_returns_parent_enrollment(): void
    {
        $enrollment = Enrollment::factory()->learning()->create();
        $note = EnrollmentNote::factory()->for($enrollment)->create();

        $parent = $note->enrollment;

        $this->assertTrue($parent->is($enrollment));
    }
}
