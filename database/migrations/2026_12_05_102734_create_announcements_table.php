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
        Schema::create('announcements', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('title', 200);
            $table->text('body', 5000);
            $table->string('target_type', 100);
            $table->foreignUlid('target_certification_id')
                ->nullable()
                ->constrained('certifications')
                ->restrictOnDelete();
            $table->foreignUlid('target_user_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();
            $table->unsignedInteger('dispatched_count')
                ->nullable();
            $table->timestamp('dispatched_at')
                ->useCurrent()
                ->nullable();
            $table->foreignUlid('dispatcher_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
