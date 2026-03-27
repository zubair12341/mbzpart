<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();     // e.g. MBP-20240001
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // null = guest

            // Status
            $table->enum('status', [
                'pending',
                'processing',
                'shipped',
                'delivered',
                'cancelled',
                'refunded',
            ])->default('pending');

            // Pricing
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('shipping_amount', 10, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);

            // Coupon
            $table->string('coupon_code')->nullable();
            $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();

            // Shipping
            $table->foreignId('shipping_rate_id')->nullable()->constrained('shipping_rates')->nullOnDelete();
            $table->string('shipping_method')->nullable();

            // Shipping address (snapshot at time of order)
            $table->string('ship_first_name');
            $table->string('ship_last_name');
            $table->string('ship_phone', 30)->nullable();
            $table->string('ship_address_line1');
            $table->string('ship_address_line2')->nullable();
            $table->string('ship_city');
            $table->string('ship_state')->nullable();
            $table->string('ship_zip', 20);
            $table->string('ship_country', 100)->default('United States');

            // Payment
            $table->enum('payment_method', ['credit_card', 'paypal', 'bank_transfer', 'cod'])->default('credit_card');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->string('transaction_id')->nullable();

            // Tracking
            $table->string('tracking_number')->nullable();
            $table->string('tracking_url')->nullable();

            // Guest
            $table->string('guest_email')->nullable();
            $table->string('guest_name')->nullable();

            // Notes
            $table->text('customer_notes')->nullable();
            $table->text('admin_notes')->nullable();

            // Vehicle context (optional — which vehicle this order was for)
            $table->foreignId('vehicle_model_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vehicle_year_id')->nullable()->constrained('vehicle_years')->nullOnDelete();

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('order_number');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
