<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * FISH schema: Devices / Hardware Assets with NFC tag tracking.
     */
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('nfc_tag_uid', 100)->unique();
            $table->string('asset_tag', 50)->unique();
            $table->string('device_type', 50)->default('Desktop');
            $table->string('location', 100);
            $table->jsonb('specifications'); // Stores CPU, RAM, storage, etc.
            $table->string('status', 30)->default('operational');
            $table->timestampsTz();
            $table->softDeletesTz(); // deleted_at TIMESTAMP WITH TIME ZONE NULL
        });

        // Enforce allowed device statuses
        DB::statement("ALTER TABLE devices ADD CONSTRAINT devices_status_check CHECK (status IN ('operational', 'under_maintenance', 'decommissioned'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
