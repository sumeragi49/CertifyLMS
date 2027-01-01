<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Enums\ContentStatus;
use App\Models\Certification;
use App\Models\Chapter;
use App\Models\Enrollment;
use App\Models\Part;
use App\Models\Section;
use App\Models\SectionProgress;
use App\Models\User;
use App\Services\EnrollmentSummaryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentSummaryServiceTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    private EnrollmentSummaryService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new EnrollmentSummaryService;
    }

    public function test_enrollment_calculates_completed_sections(): void
    {
        $user = User::factory()->student()->create();
        $certification = Certification::factory()->create();
        $enrollment = Enrollment::factory()->create([
            'user_id' => $user->id,
            'certification_id' => $certification->id,
        ]);
        $part = Part::factory()->create([
            'certification_id' => $certification->id,
            'status' => ContentStatus::Published->value,
        ]);
        $chapter = Chapter::factory()->create([
            'part_id' => $part->id,
            'status' => ContentStatus::Published->value,
        ]);
        $sections = Section::factory()->count(3)->create([
            'chapter_id' => $chapter->id,
            'status' => ContentStatus::Published->value,
        ]);
        Section::factory()->create([
            'chapter_id' => $chapter->id,
            'status' => ContentStatus::Draft->value,
        ]);
        SectionProgress::factory()->create([
            'enrollment_id' => $enrollment->id,
            'section_id' => $sections[0]->id,
        ]);

        $result = $this->service->summarizeProgress($enrollment);

        $this->assertSame(3, $result->sectionsTotal);
        $this->assertSame(0.3333, $result->sectionCompletionRatio);
    }
}
