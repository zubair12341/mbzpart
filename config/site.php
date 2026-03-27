<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Site-wide Configuration
    |--------------------------------------------------------------------------
    */

    'name'                    => env('SITE_NAME', 'MB Parts Store'),
    'tagline'                 => env('SITE_TAGLINE', 'Genuine OEM Mercedes-Benz Parts'),
    'phone'                   => env('SITE_PHONE', '1-800-MB-PARTS'),
    'email'                   => env('SITE_EMAIL', 'support@mbparts.com'),
    'address'                 => env('SITE_ADDRESS', ''),

    /*
    | Announcement bar text (set null to hide)
    */
    'announcement'            => env('SITE_ANNOUNCEMENT', 'Free shipping on orders over $150 · 30-Day Returns · Genuine OEM Parts'),

    /*
    | Currency
    */
    'currency'                => env('SITE_CURRENCY', 'USD'),
    'currency_symbol'         => env('SITE_CURRENCY_SYMBOL', '$'),

    /*
    | Free shipping threshold (0 = disabled)
    */
    'free_shipping_threshold' => env('FREE_SHIPPING_THRESHOLD', 150),

    /*
    | Per-page defaults
    */
    'catalog_per_page'        => 24,
    'admin_per_page'          => 20,

    /*
    | Social links
    */
    'social'                  => [
        'facebook'  => env('SOCIAL_FACEBOOK', ''),
        'twitter'   => env('SOCIAL_TWITTER', ''),
        'instagram' => env('SOCIAL_INSTAGRAM', ''),
        'youtube'   => env('SOCIAL_YOUTUBE', ''),
    ],
];
