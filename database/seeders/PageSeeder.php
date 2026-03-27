<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title'          => 'About Us',
                'slug'           => 'about-us',
                'show_in_footer' => true,
                'sort_order'     => 1,
                'content'        => '<h2>About MB Parts Store</h2>
<p>MB Parts Store is your trusted source for genuine OEM Mercedes-Benz parts. We have been serving Mercedes-Benz owners, independent mechanics, and dealerships since 2010, delivering authentic parts at competitive prices with unmatched expertise.</p>
<h3>Our Mission</h3>
<p>We believe every Mercedes-Benz deserves genuine parts. Our mission is to make authentic OEM parts accessible and affordable, backed by the expertise to help you find exactly what you need for your specific vehicle.</p>
<h3>Why Choose Us?</h3>
<ul>
<li><strong>100% Genuine OEM Parts</strong> — We source directly from Mercedes-Benz and authorized OEM suppliers including Bosch, Bilstein, Mann-Filter, and more.</li>
<li><strong>Guaranteed Fitment</strong> — Every part is matched to your Year, Make, and Model using our precise vehicle compatibility database.</li>
<li><strong>Expert Support</strong> — Our team of MB specialists is available to help you identify the correct part for your application.</li>
<li><strong>Fast Shipping</strong> — Most in-stock orders ship within 1–2 business days from our warehouse.</li>
<li><strong>30-Day Returns</strong> — Not the right part? Return it hassle-free within 30 days.</li>
</ul>
<h3>Our Catalog</h3>
<p>We carry over 50,000 parts covering all Mercedes-Benz models from 1990 to present, including C-Class, E-Class, S-Class, GLC, GLE, GLS, G-Class, AMG GT, and all EQ electric vehicles.</p>',
            ],
            [
                'title'          => 'Shipping Policy',
                'slug'           => 'shipping-policy',
                'show_in_footer' => true,
                'sort_order'     => 2,
                'content'        => '<h2>Shipping Policy</h2>
<h3>Processing Time</h3>
<p>All in-stock orders placed before 2:00 PM EST Monday–Friday are processed and shipped the same business day. Orders placed after 2:00 PM EST or on weekends/holidays ship the next business day.</p>
<h3>Shipping Options</h3>
<table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
<tr><th>Method</th><th>Estimated Delivery</th><th>Cost</th></tr>
<tr><td>Standard Shipping</td><td>5–7 Business Days</td><td>$9.95</td></tr>
<tr><td>Expedited Shipping</td><td>2–3 Business Days</td><td>$19.95</td></tr>
<tr><td>Overnight Shipping</td><td>1 Business Day</td><td>$39.95</td></tr>
<tr><td>Free Shipping</td><td>5–7 Business Days</td><td>FREE on orders over $150</td></tr>
</table>
<h3>Tracking</h3>
<p>Once your order ships, you will receive a shipping confirmation email with your tracking number. You can also track your order anytime from your account or our <a href="/track-order">Track Order</a> page.</p>
<h3>International Shipping</h3>
<p>We currently ship to the United States and Canada. International orders may be subject to additional customs fees and duties, which are the responsibility of the customer.</p>',
            ],
            [
                'title'          => 'Return Policy',
                'slug'           => 'return-policy',
                'show_in_footer' => true,
                'sort_order'     => 3,
                'content'        => '<h2>Return Policy</h2>
<h3>30-Day Returns</h3>
<p>We accept returns on most items within 30 days of the delivery date. Items must be in their original, unused condition and in original packaging.</p>
<h3>How to Return</h3>
<ol>
<li>Log in to your account and navigate to <strong>My Orders</strong>.</li>
<li>Select the order and click <strong>Request Return</strong>.</li>
<li>Select the item(s) and reason for return.</li>
<li>We will review your request within 1–2 business days and send a prepaid return label.</li>
<li>Ship the item back using the provided label.</li>
<li>Refunds are processed within 5–7 business days of receiving the item.</li>
</ol>
<h3>Non-Returnable Items</h3>
<ul>
<li>Electrical components (sensors, ECU modules) that have been installed</li>
<li>Items damaged due to improper installation</li>
<li>Special-order items</li>
<li>Items returned after 30 days</li>
</ul>
<h3>Defective Parts</h3>
<p>If you receive a defective or incorrect part, contact us immediately. We will ship a replacement at no charge and arrange return of the defective item.</p>',
            ],
            [
                'title'          => 'Privacy Policy',
                'slug'           => 'privacy-policy',
                'show_in_footer' => true,
                'sort_order'     => 4,
                'content'        => '<h2>Privacy Policy</h2>
<p>Last updated: January 1, 2024</p>
<p>MB Parts Store ("we", "us", or "our") is committed to protecting your privacy. This policy explains how we collect, use, and protect your personal information.</p>
<h3>Information We Collect</h3>
<ul>
<li><strong>Account Information:</strong> Name, email, phone number, and password when you register.</li>
<li><strong>Order Information:</strong> Shipping address, payment method, and order history.</li>
<li><strong>Vehicle Information:</strong> Year, make, and model of vehicle(s) saved to your garage.</li>
<li><strong>Usage Data:</strong> Pages visited, search queries, and browsing behavior on our site.</li>
</ul>
<h3>How We Use Your Information</h3>
<ul>
<li>To process and fulfill your orders</li>
<li>To send order confirmation and shipping notifications</li>
<li>To provide customer support</li>
<li>To improve our website and product catalog</li>
<li>To send promotional emails (with your consent)</li>
</ul>
<h3>Data Security</h3>
<p>We use industry-standard SSL encryption for all data transmission. Payment information is processed through PCI-compliant payment processors. We never store full credit card numbers on our servers.</p>
<h3>Contact</h3>
<p>For privacy concerns, contact us at privacy@mbparts.com.</p>',
            ],
            [
                'title'          => 'Terms & Conditions',
                'slug'           => 'terms-conditions',
                'show_in_footer' => true,
                'sort_order'     => 5,
                'content'        => '<h2>Terms & Conditions</h2>
<p>By using MB Parts Store, you agree to these terms and conditions. Please read them carefully.</p>
<h3>Use of Website</h3>
<p>You agree to use this website for lawful purposes only. You may not use the site to transmit any harmful, fraudulent, or illegal content.</p>
<h3>Product Information</h3>
<p>We make every effort to ensure part descriptions, images, and fitment information are accurate. However, we recommend verifying fitment with your vehicle\'s VIN before ordering. We are not responsible for installation errors.</p>
<h3>Pricing</h3>
<p>All prices are in USD and subject to change without notice. We reserve the right to cancel orders in the event of pricing errors.</p>
<h3>Intellectual Property</h3>
<p>All content on this website, including part descriptions, images, and branding, is the property of MB Parts Store. Mercedes-Benz® is a registered trademark of Daimler AG. MB Parts Store is an independent retailer and is not affiliated with Mercedes-Benz AG.</p>
<h3>Limitation of Liability</h3>
<p>MB Parts Store is not liable for any damages resulting from misuse of parts, improper installation, or delays caused by shipping carriers beyond our control.</p>',
            ],
            [
                'title'          => 'FAQ',
                'slug'           => 'faq',
                'show_in_footer' => false,
                'sort_order'     => 6,
                'content'        => '<h2>Frequently Asked Questions</h2>
<h3>How do I find the right part for my vehicle?</h3>
<p>Use our <strong>Vehicle Selector</strong> at the top of the page. Select your Year, Make, and Model — all parts shown are guaranteed to fit your vehicle. You can also search by part number or OEM number using the search bar.</p>
<h3>Are your parts genuine OEM?</h3>
<p>Yes. We carry 100% genuine OEM parts sourced directly from Mercedes-Benz and their authorized OEM suppliers (Bosch, Bilstein, Mann-Filter, etc.). Every part comes with the manufacturer\'s original part number.</p>
<h3>How do I know if a part fits my vehicle?</h3>
<p>When you select your vehicle using the Vehicle Selector, only compatible parts are shown in search results and catalog pages. Each product page also lists all compatible vehicles.</p>
<h3>How long does shipping take?</h3>
<p>Standard shipping takes 5–7 business days. Expedited (2–3 days) and Overnight options are available. Orders over $150 qualify for free standard shipping.</p>
<h3>Can I return a part?</h3>
<p>Yes. We accept returns within 30 days of delivery. Items must be unused and in original packaging. See our full <a href="/pages/return-policy">Return Policy</a> for details.</p>
<h3>Do you offer a warranty?</h3>
<p>All genuine OEM parts carry the manufacturer\'s warranty. Most parts are warranted for 12 months or 12,000 miles. Aftermarket/OEM-spec parts from suppliers like Bosch and Bilstein carry their own manufacturer warranties.</p>
<h3>How do I track my order?</h3>
<p>You will receive a shipping confirmation email with a tracking link. You can also use our <a href="/track-order">Track Order</a> page with just your order number and email address.</p>',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                array_merge($page, ['is_active' => true, 'meta_title' => $page['title'] . ' — MB Parts Store'])
            );
        }

        $this->command->info('✓ Pages seeded (6 CMS pages).');
    }
}
