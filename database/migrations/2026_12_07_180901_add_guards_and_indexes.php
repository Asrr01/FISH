<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One active ticket per device
        DB::statement("
            CREATE UNIQUE INDEX uniq_active_ticket_per_device
            ON tickets (device_id)
            WHERE status IN ('open', 'claimed', 'under_repair')
        ");

        // Postgres doesn't auto-index foreign keys
        Schema::table('tickets', function (Blueprint $table) {
            $table->index('device_id', 'idx_tickets_device');
            $table->index('assigned_technician_id', 'idx_tickets_technician');
        });
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->index('ticket_id', 'idx_chat_ticket');
        });

        // Append-only ledger, enforced by the database
        DB::unprepared("
            CREATE FUNCTION forbid_ledger_changes() RETURNS trigger AS $$
            BEGIN
                RAISE EXCEPTION '% is append-only', TG_TABLE_NAME;
            END;
            $$ LANGUAGE plpgsql;

            CREATE TRIGGER maintenance_logs_append_only
            BEFORE UPDATE OR DELETE ON maintenance_logs
            FOR EACH ROW EXECUTE FUNCTION forbid_ledger_changes();
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS maintenance_logs_append_only ON maintenance_logs');
        DB::unprepared('DROP FUNCTION IF EXISTS forbid_ledger_changes()');
        DB::statement('DROP INDEX IF EXISTS uniq_active_ticket_per_device');
        Schema::table('tickets', fn (Blueprint $t) => $t->dropIndex(['device_id']));
        Schema::table('tickets', fn (Blueprint $t) => $t->dropIndex('idx_tickets_technician'));
        Schema::table('chat_messages', fn (Blueprint $t) => $t->dropIndex('idx_chat_ticket'));
    }
};