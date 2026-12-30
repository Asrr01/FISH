<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chat Log screens: one row per AI triage conversation (CHT-000214),
     * linked to its messages through session_token.
     */
    public function up(): void
    {
        DB::unprepared('CREATE SEQUENCE IF NOT EXISTS chat_number_seq START 1');

        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('session_number', 20)->unique()
                ->default(DB::raw("('CHT-' || lpad(nextval('chat_number_seq')::text, 6, '0'))"));
            $table->string('session_token', 100)->unique();
            $table->foreignUuid('device_id')->constrained('devices')->cascadeOnDelete();
            $table->foreignUuid('ticket_id')->nullable()->constrained('tickets')->nullOnDelete();
            $table->string('outcome', 20)->default('in_progress');
            $table->timestampTz('ended_at')->nullable();
            $table->timestampsTz();

            $table->index('device_id', 'idx_chat_sessions_device');
            $table->index('ticket_id', 'idx_chat_sessions_ticket');
            $table->index('outcome', 'idx_chat_sessions_outcome');
        });

        DB::statement("ALTER TABLE chat_sessions ADD CONSTRAINT chat_sessions_outcome_check CHECK (outcome IN ('in_progress', 'resolved_by_ai', 'escalated', 'abandoned'))");

        // Build sessions for messages that already exist
        DB::unprepared(<<<'SQL'
            INSERT INTO chat_sessions (session_token, device_id, ticket_id, outcome, created_at, updated_at)
            SELECT session_token,
                   (array_agg(device_id))[1],
                   (array_agg(ticket_id) FILTER (WHERE ticket_id IS NOT NULL))[1],
                   CASE WHEN bool_or(ticket_id IS NOT NULL) THEN 'escalated' ELSE 'in_progress' END,
                   min(created_at),
                   max(created_at)
            FROM chat_messages
            GROUP BY session_token
        SQL);

        // Technicians can now reply inside a chat (Figma "Write a message...")
        DB::statement('ALTER TABLE chat_messages DROP CONSTRAINT IF EXISTS chat_messages_sender_check');
        DB::statement("ALTER TABLE chat_messages ADD CONSTRAINT chat_messages_sender_check CHECK (sender IN ('user', 'ai', 'technician'))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE chat_messages DROP CONSTRAINT IF EXISTS chat_messages_sender_check');
        DB::statement("DELETE FROM chat_messages WHERE sender = 'technician'");
        DB::statement("ALTER TABLE chat_messages ADD CONSTRAINT chat_messages_sender_check CHECK (sender IN ('user', 'ai'))");

        Schema::dropIfExists('chat_sessions');
        DB::unprepared('DROP SEQUENCE IF EXISTS chat_number_seq');
    }
};
