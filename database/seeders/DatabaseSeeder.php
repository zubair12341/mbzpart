<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Run in strict dependency order.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,        // 1. Admin accounts first
            VehicleSeeder::class,      // 2. Years -> Makes -> Models -> Model-Year pivot
            CategorySeeder::class,     // 3. Parent categories + sub-categories
            PartSeeder::class,         // 4. Parts + fitments (depends on vehicles & categories)
            ShippingRateSeeder::class, // 5. Shipping rates
            PageSeeder::class,         // 6. CMS static pages
            SiteSettingsSeeder::class, // 7. Site-wide settings
            CouponSeeder::class,       // 8. Promo coupons
            SampleOrderSeeder::class,  // 9. Sample customers + orders
        ]);
    }
}
