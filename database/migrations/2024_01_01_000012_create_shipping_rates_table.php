<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                  // e.g. Standard Shipping
            $table->enum('type', ['flat', 'weight', 'order_total', 'free'])->default('flat');
            $table->decimal('rate', 8, 2)->default(0);               // base rate $
            $table->decimal('min_order_amount', 8, 2)->nullable();   // for free shipping threshold
            $table->decimal('min_weight', 8, 3)->nullable();
            $table->decimal('max_weight', 8, 3)->nullable();
            $table->decimal('min_order_total', 8, 2)->nullable();
            $table->decimal('max_order_total', 8, 2)->nullable();
            $table->string('estimated_days')->nullable();            // e.g. "3-5 business days"
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
