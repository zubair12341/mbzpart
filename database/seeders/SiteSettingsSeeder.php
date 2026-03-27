<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name',          'value' => 'MB Parts Store',                              'group' => 'general'],
            ['key' => 'site_tagline',        'value' => 'Genuine OEM Mercedes-Benz Parts',             'group' => 'general'],
            ['key' => 'site_logo',           'value' => '',                                            'group' => 'general'],
            ['key' => 'site_favicon',        'value' => '',                                            'group' => 'general'],
            ['key' => 'currency',            'value' => 'USD',                                         'group' => 'general'],
            ['key' => 'currency_symbol',     'value' => '$',                                           'group' => 'general'],
            ['key' => 'free_shipping_threshold', 'value' => '150',                                     'group' => 'general'],
            ['key' => 'tax_rate',            'value' => '0',                                           'group' => 'general'],
            ['key' => 'announcement_bar',    'value' => 'Free shipping on orders over $150 · 30-Day Returns · Genuine OEM Parts', 'group' => 'general'],
            ['key' => 'maintenance_mode',    'value' => '0',                                           'group' => 'general'],

            // Contact
            ['key' => 'contact_phone',       'value' => '1-800-MB-PARTS',                             'group' => 'contact'],
            ['key' => 'contact_email',       'value' => 'support@mbparts.com',                        'group' => 'contact'],
            ['key' => 'contact_address',     'value' => '123 Parts Avenue, Auto City, CA 90210, USA', 'group' => 'contact'],
            ['key' => 'contact_hours',       'value' => 'Mon–Fri 8:00 AM – 6:00 PM EST',             'group' => 'contact'],

            // Social
            ['key' => 'social_facebook',     'value' => 'https://facebook.com/mbpartsstore',          'group' => 'social'],
            ['key' => 'social_twitter',      'value' => 'https://twitter.com/mbpartsstore',           'group' => 'social'],
            ['key' => 'social_instagram',    'value' => 'https://instagram.com/mbpartsstore',         'group' => 'social'],
            ['key' => 'social_youtube',      'value' => '',                                           'group' => 'social'],

            // SEO
            ['key' => 'meta_title',          'value' => 'MB Parts Store — Genuine OEM Mercedes-Benz Parts', 'group' => 'seo'],
            ['key' => 'meta_description',    'value' => 'Shop genuine OEM Mercedes-Benz parts. Guaranteed fitment, fast shipping, 30-day returns. Find parts by Year, Make, and Model.', 'group' => 'seo'],
            ['key' => 'google_analytics',    'value' => '',                                           'group' => 'seo'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        $this->command->info('✓ Site settings seeded (' . count($settings) . ' settings).');
    }
}
