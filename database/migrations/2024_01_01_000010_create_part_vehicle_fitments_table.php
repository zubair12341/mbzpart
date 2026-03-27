<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * part_vehicle_fitments:
     * Links a part to a specific vehicle model + year combination.
     * A part can fit many model/year pairs. A vehicle can have many parts.
     */
    public function up(): void
    {
        Schema::create('part_vehicle_fitments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('part_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_model_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_year_id')->constrained('vehicle_years')->cascadeOnDelete();
            $table->string('notes')->nullable(); // e.g. "Fits base model only"
            $table->unique(['part_id', 'vehicle_model_id', 'vehicle_year_id'], 'fitment_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('part_vehicle_fitments');
    }
};
