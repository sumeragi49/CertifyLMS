<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MeetingQuotaTransactionType;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingTransaction extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'payment_id',
        'type',
        'amount',
        'note',
        'admin_id',
        'occurred_at',
    ];

    protected $casts = [
        'type' => MeetingQuotaTransactionType::class,
        'occurred_at' => 'datetime',
    ];
}
