<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('sub_category_id')->nullable()->constrained('categories')->nullOnDelete();

            // Identification
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('part_number')->unique();            // Internal SKU
            $table->string('oem_number')->nullable()->index(); // OEM / OE number
            $table->string('manufacturer')->nullable();        // e.g. Bosch, Brembo, OEM

            // Content
            $table->text('description')->nullable();
            $table->text('notes')->nullable();                 // fitment notes, warnings

            // Pricing
            $table->decimal('price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();  // null = no sale
            $table->decimal('cost_price', 10, 2)->nullable();  // internal only

            // Inventory
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(5);

            // Physical
            $table->decimal('weight', 8, 3)->nullable();       // kg
            $table->string('dimensions')->nullable();          // L x W x H cm

            // Flags
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_oem')->default(true);

            // SEO
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();

            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
            $table->softDeletes();

            // Indexes for common lookups
            $table->index(['is_active', 'is_featured']);
            $table->index(['category_id', 'is_active']);
            $table->index('part_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parts');
    }
};
