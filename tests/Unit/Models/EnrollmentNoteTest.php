<?php

namespace Tests\Unit\Models;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentNote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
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
