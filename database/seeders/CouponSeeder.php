<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Coupon;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            [
                'code'                 => 'WELCOME10',
                'type'                 => 'percentage',
                'value'                => 10,
                'min_order_amount'     => 50.00,
                'max_discount'         => 50.00,
                'usage_limit'          => null,
                'usage_limit_per_user' => 1,
                'is_active'            => true,
                'description'          => '10% off your first order (max $50 discount).',
            ],
            [
                'code'                 => 'SAVE20',
                'type'                 => 'percentage',
                'value'                => 20,
                'min_order_amount'     => 200.00,
                'max_discount'         => 100.00,
                'usage_limit'          => 100,
                'usage_limit_per_user' => 1,
                'is_active'            => true,
                'description'          => '20% off orders over $200 (max $100 discount).',
            ],
            [
                'code'                 => 'FLAT25',
                'type'                 => 'fixed',
                'value'                => 25,
                'min_order_amount'     => 100.00,
                'max_discount'         => null,
                'usage_limit'          => 200,
                'usage_limit_per_user' => 2,
                'is_active'            => true,
                'description'          => '$25 flat discount on orders over $100.',
            ],
            [
                'code'                 => 'FREESHIP',
                'type'                 => 'fixed',
                'value'                => 9.95,
                'min_order_amount'     => 75.00,
                'max_discount'         => 9.95,
                'usage_limit'          => null,
                'usage_limit_per_user' => 3,
                'is_active'            => true,
                'description'          => 'Free standard shipping on orders over $75.',
            ],
            [
                'code'                 => 'BRAKES15',
                'type'                 => 'percentage',
                'value'                => 15,
                'min_order_amount'     => 80.00,
                'max_discount'         => 60.00,
                'usage_limit'          => 50,
                'usage_limit_per_user' => 1,
                'is_active'            => true,
                'description'          => '15% off brake parts orders over $80.',
            ],
            [
                'code'                 => 'EXPIRED50',
                'type'                 => 'fixed',
                'value'                => 50,
                'min_order_amount'     => null,
                'max_discount'         => null,
                'usage_limit'          => 10,
                'usage_limit_per_user' => 1,
                'expires_at'           => now()->subDay(),
                'is_active'            => false,
                'description'          => 'Expired test coupon.',
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::updateOrCreate(['code' => $coupon['code']], $coupon);
        }

        $this->command->info('✓ Coupons seeded (6 coupons).');
        $this->command->line('  Active codes: WELCOME10 / SAVE20 / FLAT25 / FREESHIP / BRAKES15');
    }
}
