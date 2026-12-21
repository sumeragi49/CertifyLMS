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
        Schema::create('ai_messages', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('ai_conversation_id')
                ->nullable()
                ->constrained('ai_conversations')
                ->restrictOnDelete();
            $table->text('content', 2000);
            $table->string('status')->default('pending');
            $table->string('role')->default('user');
            $table->integer('response_time_ms')->nullable();
            $table->integer('output_tokens')->nullable();
            $table->text('error_detail')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_messages');
    }
};
