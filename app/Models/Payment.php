<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'meeting_pack_id',
        'quantity',
        'amount',
        'status',
    ];

    protected $casts = [
        'status' => PaymentStatus::class,
    ];
}
