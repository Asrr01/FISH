<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * FISH schema: Tickets / Active Service Requests.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('tracking_code', 20)->unique();
            $table->foreignUuid('device_id')->constrained('devices')->restrictOnDelete();
            $table->foreignUuid('assigned_technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reported_by_name', 100)->nullable();
            $table->string('reported_by_contact', 100)->nullable();
            $table->string('status', 30)->default('open');
            $table->string('priority', 20)->default('medium');
            $table->text('ai_summary')->nullable();       // Gemini AI diagnostic summary
            $table->text('resolution_notes')->nullable(); // Technician resolution notes
            $table->timestampsTz();
            $table->timestampTz('resolved_at')->nullable();

            // Composite index for dashboard filtering by status + priority
            $table->index(['status', 'priority'], 'idx_tickets_status_priority');
        });

        // Enforce allowed ticket statuses
        DB::statement("ALTER TABLE tickets ADD CONSTRAINT tickets_status_check CHECK (status IN ('open', 'claimed', 'under_repair', 'resolved', 'cancelled'))");

        // Enforce allowed priority levels
        DB::statement("ALTER TABLE tickets ADD CONSTRAINT tickets_priority_check CHECK (priority IN ('low', 'medium', 'high', 'critical'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
