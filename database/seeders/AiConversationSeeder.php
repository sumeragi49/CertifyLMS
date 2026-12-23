<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AiConversation;
use App\Models\Certification;
use App\Models\Enrollment;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Seeder;

class AiConversationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $student = User::query()
            ->where('email', 'student@certify-lms.test')
            ->first();

        $certification = Certification::query()
            ->where('name', '基本情報技術者試験')
            ->first();

        $enrollment = Enrollment::query()
            ->where('user_id', $student->id)
            ->where('certification_id', $certification->id)
            ->first();

        $section = Section::query()
            ->where('title', '1.1 2 進数の表現')
            ->first();

        $this->noSectionConversation($student);
        $this->sectionConversation($student, $enrollment, $section);
    }

    private function noSectionConversation(User $student): array
    {
        $noSectionConversation[] = AiConversation::factory()
            ->state([
                'user_id' => $student->id,
                'enrollment_id' => null,
                'section_id' => null,
                'title' => '新しいチャット',
                'last_message_at' => now(),
            ])
            ->create();

        return $noSectionConversation;
    }

    private function sectionConversation(User $student, $enrollment, $section): array
    {
        $sectionConversation[] = AiConversation::factory()
            ->state([
                'user_id' => $student->id,
                'enrollment_id' => $enrollment->id,
                'section_id' => $section->id,
                'title' => '進数に関する質問',
                'last_message_at' => now(),
            ])
            ->create();

        return $sectionConversation;
    }
}
