<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Standalone years lookup (distinct years available in catalog)
        Schema::create('vehicle_years', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Which years a model is available in
        Schema::create('vehicle_model_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_model_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_year_id')->constrained('vehicle_years')->cascadeOnDelete();
            $table->unique(['vehicle_model_id', 'vehicle_year_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_model_years');
        Schema::dropIfExists('vehicle_years');
    }
};
