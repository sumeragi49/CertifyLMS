<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AiChatMessageRole;
use App\Enums\AiChatMessageStatus;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiMessage extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'ai_conversation_id',
        'content',
        'status',
        'role',
        'response_time_ms',
        'output_tokens',
        'error_detail',
    ];

    protected $casts = [
        'status' => AiChatMessageStatus::class,
        'role' => AiChatMessageRole::class,
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(AiConversation::class, 'ai_conversation_id');
    }
}
