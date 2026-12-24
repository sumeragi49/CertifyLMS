<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('meeting_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('payment_id')
                ->constrained('payments')
                ->restrictOnDelete();
            $table->string('type');
            $table->integer('amount');
            $table->text('note');
            $table->foreignUlid('admin_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamp('occurred_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_transactions');
    }
};
