<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Maintenance logs become Draft -> Closed records (Figma).
     *  - Replaces the blanket append-only trigger: drafts must stay editable, closed logs are frozen.
     *  - Adds log numbers (LOG-000418), resolution notes and a parts table (name + quantity).
     */
    public function up(): void
    {
        // 1. Remove the old "nothing can ever change" guard
        DB::unprepared('DROP TRIGGER IF EXISTS maintenance_logs_append_only ON maintenance_logs');
        DB::unprepared('DROP FUNCTION IF EXISTS forbid_ledger_changes()');

        // 2. New columns
        DB::unprepared('CREATE SEQUENCE IF NOT EXISTS log_number_seq START 1');

        Schema::table('maintenance_logs', function (Blueprint $table) {
            $table->string('log_number', 20)->nullable();
            $table->string('status', 20)->default('draft');
            $table->text('resolution_notes')->nullable();
            $table->timestampTz('closed_at')->nullable();
        });

        // 3. Existing rows were written under append-only rules, so they are final
        DB::unprepared(<<<'SQL'
            UPDATE maintenance_logs
            SET status = 'closed',
                closed_at = created_at,
                log_number = 'LOG-' || lpad(nextval('log_number_seq')::text, 6, '0')
            WHERE log_number IS NULL
        SQL);
        DB::unprepared(<<<'SQL'
            UPDATE maintenance_logs l
            SET resolution_notes = t.resolution_notes
            FROM tickets t WHERE t.id = l.ticket_id AND l.resolution_notes IS NULL
        SQL);

        DB::unprepared("ALTER TABLE maintenance_logs ALTER COLUMN log_number SET DEFAULT ('LOG-' || lpad(nextval('log_number_seq')::text, 6, '0'))");
        DB::statement('ALTER TABLE maintenance_logs ALTER COLUMN log_number SET NOT NULL');
        DB::statement('ALTER TABLE maintenance_logs ADD CONSTRAINT maintenance_logs_log_number_unique UNIQUE (log_number)');
        DB::statement("ALTER TABLE maintenance_logs ADD CONSTRAINT maintenance_logs_status_check CHECK (status IN ('draft', 'closed'))");

        // A draft can be started before the technician has written anything
        DB::statement('ALTER TABLE maintenance_logs ALTER COLUMN action_taken DROP NOT NULL');
        DB::statement("ALTER TABLE maintenance_logs ADD CONSTRAINT maintenance_logs_closed_requires_action CHECK (status <> 'closed' OR (action_taken IS NOT NULL AND action_taken <> ''))");

        // One open draft per ticket
        DB::statement("CREATE UNIQUE INDEX uniq_draft_log_per_ticket ON maintenance_logs (ticket_id) WHERE status = 'draft'");

        // 4. Parts used (name + quantity, tied to inventory)
        Schema::create('maintenance_log_parts', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('maintenance_log_id')->constrained('maintenance_logs')->cascadeOnDelete();
            $table->foreignUuid('spare_part_id')->constrained('spare_parts')->restrictOnDelete();
            $table->smallInteger('quantity')->default(1);
            $table->timestampTz('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));

            $table->unique(['maintenance_log_id', 'spare_part_id']);
            $table->index('spare_part_id');
        });
        DB::statement('ALTER TABLE maintenance_log_parts ADD CONSTRAINT maintenance_log_parts_quantity_check CHECK (quantity > 0)');

        // 5. Closed logs (and their parts) are frozen at database level
        DB::unprepared(<<<'SQL'
            CREATE OR REPLACE FUNCTION guard_closed_maintenance_logs() RETURNS trigger AS $$
            BEGIN
                IF OLD.status = 'closed' THEN
                    RAISE EXCEPTION 'Closed maintenance logs cannot be modified or deleted';
                END IF;
                IF TG_OP = 'DELETE' THEN
                    RETURN OLD;
                END IF;
                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;

            CREATE TRIGGER maintenance_logs_closed_guard
            BEFORE UPDATE OR DELETE ON maintenance_logs
            FOR EACH ROW EXECUTE FUNCTION guard_closed_maintenance_logs();

            CREATE OR REPLACE FUNCTION guard_closed_log_parts() RETURNS trigger AS $$
            DECLARE
                parent_id uuid;
            BEGIN
                parent_id := CASE WHEN TG_OP = 'DELETE' THEN OLD.maintenance_log_id ELSE NEW.maintenance_log_id END;
                IF EXISTS (SELECT 1 FROM maintenance_logs WHERE id = parent_id AND status = 'closed') THEN
                    RAISE EXCEPTION 'Parts of a closed maintenance log cannot be changed';
                END IF;
                IF TG_OP = 'DELETE' THEN
                    RETURN OLD;
                END IF;
                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;

            CREATE TRIGGER maintenance_log_parts_closed_guard
            BEFORE INSERT OR UPDATE OR DELETE ON maintenance_log_parts
            FOR EACH ROW EXECUTE FUNCTION guard_closed_log_parts();
        SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS maintenance_logs_closed_guard ON maintenance_logs');
        Schema::dropIfExists('maintenance_log_parts');
        DB::unprepared('DROP FUNCTION IF EXISTS guard_closed_log_parts()');
        DB::unprepared('DROP FUNCTION IF EXISTS guard_closed_maintenance_logs()');

        DB::statement('DROP INDEX IF EXISTS uniq_draft_log_per_ticket');
        DB::statement('ALTER TABLE maintenance_logs DROP CONSTRAINT IF EXISTS maintenance_logs_closed_requires_action');
        DB::statement("UPDATE maintenance_logs SET action_taken = '' WHERE action_taken IS NULL");
        DB::statement('ALTER TABLE maintenance_logs ALTER COLUMN action_taken SET NOT NULL');
        DB::statement('ALTER TABLE maintenance_logs DROP CONSTRAINT IF EXISTS maintenance_logs_status_check');
        DB::statement('ALTER TABLE maintenance_logs DROP CONSTRAINT IF EXISTS maintenance_logs_log_number_unique');

        Schema::table('maintenance_logs', fn (Blueprint $table) => $table->dropColumn(['log_number', 'status', 'resolution_notes', 'closed_at']));
        DB::unprepared('DROP SEQUENCE IF EXISTS log_number_seq');

        // Restore the previous append-only guard
        DB::unprepared(<<<'SQL'
            CREATE OR REPLACE FUNCTION forbid_ledger_changes() RETURNS trigger AS $$
            BEGIN
                RAISE EXCEPTION '% is append-only', TG_TABLE_NAME;
            END;
            $$ LANGUAGE plpgsql;

            CREATE TRIGGER maintenance_logs_append_only
            BEFORE UPDATE OR DELETE ON maintenance_logs
            FOR EACH ROW EXECUTE FUNCTION forbid_ledger_changes();
        SQL);
    }
};
