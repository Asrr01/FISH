<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Make tracking codes unguessable: TKT-000142-7F3A (sequence + 4 random hex chars).
     */
    public function up(): void
    {
        DB::unprepared("ALTER TABLE tickets ALTER COLUMN tracking_code SET DEFAULT ('TKT-' || lpad(nextval('ticket_number_seq')::text, 6, '0') || '-' || upper(substr(md5(random()::text), 1, 4)))");
    }

    public function down(): void
    {
        DB::unprepared("ALTER TABLE tickets ALTER COLUMN tracking_code SET DEFAULT ('TKT-' || lpad(nextval('ticket_number_seq')::text, 6, '0'))");
    }
};
