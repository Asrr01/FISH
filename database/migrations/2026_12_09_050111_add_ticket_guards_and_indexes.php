<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One active ticket per device (concurrency guard from the proposal)
        DB::statement("
            CREATE UNIQUE INDEX uniq_active_ticket_per_device
            ON tickets (device_id)
            WHERE status IN ('open', 'claimed', 'under_repair')
        ");

        // PostgreSQL doesn't index foreign keys automatically
        Schema::table('tickets', function (Blueprint $table) {
            $table->index('device_id', 'idx_tickets_device');
            $table->index('assigned_technician_id', 'idx_tickets_technician');
        });
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->index('ticket_id', 'idx_chat_ticket');
        });
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS uniq_active_ticket_per_device');
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex('idx_tickets_device');
            $table->dropIndex('idx_tickets_technician');
        });
        Schema::table('chat_messages', fn (Blueprint $table) => $table->dropIndex('idx_chat_ticket'));
    }
};
