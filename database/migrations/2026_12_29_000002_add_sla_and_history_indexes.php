<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Indexes for hot filters:
     *  - tickets.claimed_at: SLA escalation command runs every minute and filters on it.
     *  - maintenance_logs.closed_at: repair history lists/filters closed logs by it.
     */
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->index('claimed_at', 'idx_tickets_claimed_at');
        });

        Schema::table('maintenance_logs', function (Blueprint $table) {
            $table->index('closed_at', 'idx_logs_closed_at');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex('idx_tickets_claimed_at');
        });

        Schema::table('maintenance_logs', function (Blueprint $table) {
            $table->dropIndex('idx_logs_closed_at');
        });
    }
};
