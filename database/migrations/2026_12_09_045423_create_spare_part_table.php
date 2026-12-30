<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Inventory screen: spare parts and their stock levels.
     */
    public function up(): void
    {
        Schema::create('spare_parts', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('name', 100)->unique();
            $table->string('category', 50);                         // Cables, Memory, Peripherals, Storage...
            $table->integer('quantity')->default(0);
            $table->integer('low_stock_threshold')->default(3);     // quantity <= threshold => "Low stock"
            $table->timestampsTz();

            $table->index('category');
        });

        DB::statement('ALTER TABLE spare_parts ADD CONSTRAINT spare_parts_quantity_check CHECK (quantity >= 0)');
        DB::statement('ALTER TABLE spare_parts ADD CONSTRAINT spare_parts_threshold_check CHECK (low_stock_threshold >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('spare_parts');
    }
};
