<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShippingRate;

class ShippingRateSeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            [
                'name'            => 'Standard Shipping',
                'type'            => 'flat',
                'rate'            => 9.95,
                'estimated_days'  => '5–7 business days',
                'is_active'       => true,
                'sort_order'      => 1,
            ],
            [
                'name'            => 'Expedited Shipping',
                'type'            => 'flat',
                'rate'            => 19.95,
                'estimated_days'  => '2–3 business days',
                'is_active'       => true,
                'sort_order'      => 2,
            ],
            [
                'name'            => 'Overnight Shipping',
                'type'            => 'flat',
                'rate'            => 39.95,
                'estimated_days'  => '1 business day',
                'is_active'       => true,
                'sort_order'      => 3,
            ],
            [
                'name'            => 'Free Shipping (Orders $150+)',
                'type'            => 'free',
                'rate'            => 0.00,
                'min_order_total' => 150.00,
                'estimated_days'  => '5–7 business days',
                'is_active'       => true,
                'sort_order'      => 0,
            ],
            [
                'name'            => 'Heavy Parts Shipping (Over 20kg)',
                'type'            => 'weight',
                'rate'            => 29.95,
                'min_weight'      => 20.000,
                'estimated_days'  => '5–7 business days',
                'is_active'       => true,
                'sort_order'      => 4,
            ],
        ];

        foreach ($rates as $rate) {
            ShippingRate::updateOrCreate(['name' => $rate['name']], $rate);
        }

        $this->command->info('✓ Shipping rates seeded (5 rates).');
    }
}
