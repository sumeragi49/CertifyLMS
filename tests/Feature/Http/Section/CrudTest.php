<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Section;

use App\Models\Certification;
use App\Models\Chapter;
use App\Models\Part;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\ContentTestHelpers;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use ContentTestHelpers, RefreshDatabase;

    public function test_store_section_includes_body(): void
    {
        $admin = User::factory()->admin()->create();
        $cert = Certification::factory()->published()->create();
        $part = Part::factory()->forCertification($cert)->draft()->create();
        $chapter = Chapter::factory()->forPart($part)->draft()->create();

        $this->actingAs($admin)
            ->post(route('admin.chapters.sections.store', $chapter), [
                'title' => 'はじめに',
                'body' => '## 概要

本セクションでは...',
            ])
            ->assertRedirect();

        $section = Section::where('title', 'はじめに')->firstOrFail();
        $this->assertStringContainsString('概要', $section->body);
        $this->assertSame('draft', $section->status->value);
    }

    public function test_update_updates_body(): void
    {
        $admin = User::factory()->admin()->create();
        [$part, $chapter, $section] = $this->makePartChain(Certification::factory()->published()->create(), 'draft');

        $this->actingAs($admin)
            ->patch(route('admin.sections.update', $section), [
                'title' => '新タイトル',
                'body' => 'updated body',
            ])
            ->assertRedirect();

        $section->refresh();
        $this->assertSame('新タイトル', $section->title);
        $this->assertSame('updated body', $section->body);
    }

    public function test_preview_returns_html(): void
    {
        $admin = User::factory()->admin()->create();
        [$part, $chapter, $section] = $this->makePartChain(Certification::factory()->published()->create(), 'draft');

        $this->actingAs($admin)
            ->postJson(route('admin.sections.preview', $section), [
                'body' => "# タイトル\n\n本文",
            ])
            ->assertOk()
            ->assertJsonStructure(['html']);
    }

    public function test_assigned_coach_store_creates_section(): void
    {
        $coach = User::factory()->coach()->create();
        $cert = Certification::factory()->published()->create();
        $this->assignCoach($coach, $cert);
        $part = Part::factory()->forCertification($cert)->draft()->create();
        $chapter = Chapter::factory()->forPart($part)->draft()->create();
        $section = [
            'chapter_id' => $chapter->id,
            'title' => '1.1 3 true or false',
            'description' => 'boolのよってtrue or falseを判定する。',
            'body' => '##boolの真偽チェック',
        ];

        $this->actingAs($coach)
            ->post(route('admin.chapters.sections.store', $chapter), $section)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('sections', [
            'chapter_id' => $chapter->id,
        ]);
    }

    public function test_assigned_coach_update_section(): void
    {
        $coach = User::factory()->coach()->create();
        $cert = Certification::factory()->published()->create();
        $this->assignCoach($coach, $cert);
        $part = Part::factory()->forCertification($cert)->draft()->create();
        $chapter = Chapter::factory()->forPart($part)->draft()->create();
        $section = Section::factory()->forChapter($chapter)->draft()->create();
        $updateSection = [
            'chapter_id' => $chapter->id,
            'title' => '1.1 3 true or false',
            'description' => 'boolのよってtrue or falseを判定する。',
            'body' => '##boolの真偽チェック',
        ];

        $this->actingAs($coach)
            ->patch(route('admin.sections.update', $section), $updateSection)
            ->assertRedirect();

        $this->assertDatabaseHas('sections', [
            'title' => '1.1 3 true or false',
            'description' => 'boolのよってtrue or falseを判定する。',
            'body' => '##boolの真偽チェック',
        ]);
    }

    public function test_assigned_coach_destroy_section(): void
    {
        $coach = User::factory()->coach()->create();
        $cert = Certification::factory()->published()->create();
        $this->assignCoach($coach, $cert);
        $part = Part::factory()->forCertification($cert)->draft()->create();
        $chapter = Chapter::factory()->forPart($part)->published()->create();
        $section = Section::factory()->forChapter($chapter)->draft()->create();

        $this->actingAs($coach)
            ->delete(route('admin.sections.destroy', $section))
            ->assertRedirect();

        $this->assertDatabaseMissing('sections', [
            'id' => $section->id,
        ]);
    }

    public function test_assigned_coach_section_publish_then_unpublish(): void
    {
        $coach = User::factory()->coach()->create();
        $cert = Certification::factory()->published()->create();
        $this->assignCoach($coach, $cert);
        $part = Part::factory()->forCertification($cert)->draft()->create();
        $chapter = Chapter::factory()->forPart($part)->draft()->create();
        $section = Section::factory()->forChapter($chapter)->draft()->create();

        $this->actingAs($coach)
            ->post(route('admin.sections.publish', $section))
            ->assertRedirect();
        $this->assertSame('published', $section->fresh()->status->value);

        $this->actingAs($coach)
            ->post(route('admin.sections.unpublish', $section))
            ->assertRedirect();
        $this->assertSame('draft', $section->fresh()->status->value);
    }
}
