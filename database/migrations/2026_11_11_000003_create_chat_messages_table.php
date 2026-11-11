<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * FISH schema: Chat Messages / AI Diagnostic Session History.
     */
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('device_id')->constrained('devices')->cascadeOnDelete();
            $table->foreignUuid('ticket_id')->nullable()->constrained('tickets')->cascadeOnDelete();
            $table->string('session_token', 100)->index('idx_chat_session'); // Groups messages per AI session
            $table->string('sender', 20); // 'user' or 'ai'
            $table->text('message');
            $table->timestampTz('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
        });

        // Enforce allowed sender types
        DB::statement("ALTER TABLE chat_messages ADD CONSTRAINT chat_messages_sender_check CHECK (sender IN ('user', 'ai'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
