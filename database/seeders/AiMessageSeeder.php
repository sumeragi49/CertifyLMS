<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\AiChatMessageRole;
use App\Enums\AiChatMessageStatus;
use App\Models\AiConversation;
use App\Models\AiMessage;
use Illuminate\Database\Seeder;

class AiMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $noSectionConversation = AiConversation::query()
            ->where('title', '新しいチャット')
            ->first();

        $sectionConversation = AiConversation::query()
            ->where('title', '進数に関する質問')
            ->first();

        $this->createNoSectionMessage($noSectionConversation);
        $this->createSectionMessage($sectionConversation);
    }

    private function createNoSectionMessage($noSectionConversation): array
    {
        $data = [
            [
                'content' => '二進数と十進数について',
                'status' => AiChatMessageStatus::Completed,
                'role' => AiChatMessageRole::User,
            ],
            [
                'content' => '二進数は0,1で表現される。十進数は0~9の一桁の自然数で表現されるなじみ深い表現方法',
                'status' => AiChatMessageStatus::Completed,
                'role' => AiChatMessageRole::Model,
            ],
            [
                'content' => '十進数以上の表現方法を教えてください',
                'status' => AiChatMessageStatus::Error,
                'role' => AiChatMessageRole::User,
            ],
            [
                'content' => '十進数以上の表現方法を教えてください',
                'status' => AiChatMessageStatus::Completed,
                'role' => AiChatMessageRole::User,
            ],
            [
                'content' => '十進数以上を表現する場合はアルファベットを使用して表現されます',
                'status' => AiChatMessageStatus::Completed,
                'role' => AiChatMessageRole::Model,
            ],
        ];

        $noSectionMessages = [];
        foreach ($data as $row) {
            $noSectionMessages[] = AiMessage::factory()
                ->state([
                    'ai_conversation_id' => $noSectionConversation->id,
                    'content' => $row['content'],
                    'status' => $row['status']->value,
                    'role' => $row['role']->value,
                ])
                ->create();
        }

        return $noSectionMessages;
    }

    private function createSectionMessage($sectionConversation): array
    {
        $data = [
            [
                'content' => '二進数と十進数について',
                'status' => AiChatMessageStatus::Completed,
                'role' => AiChatMessageRole::User,
            ],
            [
                'content' => '二進数は0,1で表現される。十進数は0~9の一桁の自然数で表現されるなじみ深い表現方法',
                'status' => AiChatMessageStatus::Completed,
                'role' => AiChatMessageRole::Model,
            ],
            [
                'content' => '十進数以上の表現方法を教えてください',
                'status' => AiChatMessageStatus::Error,
                'role' => AiChatMessageRole::User,
            ],
            [
                'content' => '十進数以上の表現方法を教えてください',
                'status' => AiChatMessageStatus::Completed,
                'role' => AiChatMessageRole::User,
            ],
            [
                'content' => '十進数以上を表現する場合はアルファベットを使用して表現されます',
                'status' => AiChatMessageStatus::Completed,
                'role' => AiChatMessageRole::Model,
            ],
        ];

        $sectionMessages = [];
        foreach ($data as $row) {
            $sectionMessages[] = AiMessage::factory()
                ->state([
                    'ai_conversation_id' => $sectionConversation->id,
                    'content' => $row['content'],
                    'status' => $row['status']->value,
                    'role' => $row['role']->value,
                ])
                ->create();
        }

        return $sectionMessages;
    }
}
