<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('part_id')->nullable()->constrained()->nullOnDelete();

            // Snapshot of part at time of order (in case part changes later)
            $table->string('part_name');
            $table->string('part_number');
            $table->string('oem_number')->nullable();
            $table->string('part_image')->nullable();

            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 10, 2);       // price at time of order
            $table->decimal('subtotal', 10, 2);          // qty * unit_price

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
