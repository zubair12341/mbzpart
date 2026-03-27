<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Part;
use App\Models\ShippingRate;

class SampleOrderSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Create sample customers ----
        $customers = [
            [
                'first_name' => 'John',
                'last_name'  => 'Anderson',
                'email'      => 'john.anderson@example.com',
                'password'   => Hash::make('password'),
                'phone'      => '555-0101',
                'is_active'  => true,
            ],
            [
                'first_name' => 'Sarah',
                'last_name'  => 'Mitchell',
                'email'      => 'sarah.mitchell@example.com',
                'password'   => Hash::make('password'),
                'phone'      => '555-0102',
                'is_active'  => true,
            ],
            [
                'first_name' => 'Robert',
                'last_name'  => 'Chen',
                'email'      => 'robert.chen@example.com',
                'password'   => Hash::make('password'),
                'phone'      => '555-0103',
                'is_active'  => true,
            ],
            [
                'first_name' => 'Emily',
                'last_name'  => 'Davis',
                'email'      => 'emily.davis@example.com',
                'password'   => Hash::make('password'),
                'phone'      => '555-0104',
                'is_active'  => true,
            ],
            [
                'first_name' => 'Michael',
                'last_name'  => 'Thompson',
                'email'      => 'michael.thompson@example.com',
                'password'   => Hash::make('password'),
                'phone'      => '555-0105',
                'is_active'  => true,
            ],
        ];

        $userIds = [];
        foreach ($customers as $customer) {
            $user      = User::updateOrCreate(['email' => $customer['email']], $customer);
            $userIds[] = $user->id;
        }

        $this->command->info('✓ Sample customers seeded (5 customers).');

        // ---- Get parts and shipping rate ----
        $parts        = Part::active()->take(20)->get();
        $shippingRate = ShippingRate::where('type', 'flat')->where('name', 'Standard Shipping')->first();

        if ($parts->isEmpty()) {
            $this->command->warn('No parts found — run PartSeeder first.');
            return;
        }

        // ---- Create sample orders ----
        $orderData = [
            [
                'user_index' => 0,
                'status'     => 'delivered',
                'pay_status' => 'paid',
                'items'      => [0, 1],
                'ship_addr'  => [
                    'first_name' => 'John', 'last_name' => 'Anderson',
                    'address_line1' => '123 Oak Street', 'city' => 'Beverly Hills',
                    'state' => 'CA', 'zip' => '90210', 'country' => 'United States',
                ],
                'created_days_ago' => 45,
            ],
            [
                'user_index' => 1,
                'status'     => 'shipped',
                'pay_status' => 'paid',
                'items'      => [2, 3, 5],
                'ship_addr'  => [
                    'first_name' => 'Sarah', 'last_name' => 'Mitchell',
                    'address_line1' => '456 Maple Ave', 'city' => 'Austin',
                    'state' => 'TX', 'zip' => '78701', 'country' => 'United States',
                ],
                'created_days_ago' => 10,
            ],
            [
                'user_index' => 2,
                'status'     => 'processing',
                'pay_status' => 'paid',
                'items'      => [4, 6],
                'ship_addr'  => [
                    'first_name' => 'Robert', 'last_name' => 'Chen',
                    'address_line1' => '789 Pine Road', 'city' => 'Seattle',
                    'state' => 'WA', 'zip' => '98101', 'country' => 'United States',
                ],
                'created_days_ago' => 3,
            ],
            [
                'user_index' => 3,
                'status'     => 'pending',
                'pay_status' => 'paid',
                'items'      => [7, 8, 9],
                'ship_addr'  => [
                    'first_name' => 'Emily', 'last_name' => 'Davis',
                    'address_line1' => '321 Elm Boulevard', 'city' => 'Chicago',
                    'state' => 'IL', 'zip' => '60601', 'country' => 'United States',
                ],
                'created_days_ago' => 1,
            ],
            [
                'user_index' => 4,
                'status'     => 'cancelled',
                'pay_status' => 'refunded',
                'items'      => [0, 2],
                'ship_addr'  => [
                    'first_name' => 'Michael', 'last_name' => 'Thompson',
                    'address_line1' => '654 Birch Lane', 'city' => 'Miami',
                    'state' => 'FL', 'zip' => '33101', 'country' => 'United States',
                ],
                'created_days_ago' => 20,
            ],
            [
                'user_index' => 0,
                'status'     => 'delivered',
                'pay_status' => 'paid',
                'items'      => [10, 11, 12],
                'ship_addr'  => [
                    'first_name' => 'John', 'last_name' => 'Anderson',
                    'address_line1' => '123 Oak Street', 'city' => 'Beverly Hills',
                    'state' => 'CA', 'zip' => '90210', 'country' => 'United States',
                ],
                'created_days_ago' => 60,
            ],
        ];

        $ordersCreated = 0;
        foreach ($orderData as $data) {
            $userId = $userIds[$data['user_index']] ?? $userIds[0];
            $addr   = $data['ship_addr'];

            // Build items
            $orderItems = [];
            $subtotal   = 0;
            foreach ($data['items'] as $idx) {
                $part = $parts->get($idx % $parts->count());
                if (!$part) continue;
                $qty       = rand(1, 2);
                $unitPrice = (float) ($part->sale_price ?? $part->price);
                $lineTotal = $qty * $unitPrice;
                $subtotal += $lineTotal;
                $orderItems[] = [
                    'part_id'     => $part->id,
                    'part_name'   => $part->name,
                    'part_number' => $part->part_number,
                    'oem_number'  => $part->oem_number,
                    'quantity'    => $qty,
                    'unit_price'  => $unitPrice,
                    'subtotal'    => $lineTotal,
                ];
            }

            if (empty($orderItems)) continue;

            $shippingAmount = $subtotal >= 150 ? 0 : ($shippingRate ? (float)$shippingRate->rate : 9.95);
            $total          = $subtotal + $shippingAmount;

            $order = Order::create([
                'user_id'          => $userId,
                'status'           => $data['status'],
                'payment_status'   => $data['pay_status'],
                'payment_method'   => 'credit_card',
                'subtotal'         => $subtotal,
                'discount_amount'  => 0,
                'shipping_amount'  => $shippingAmount,
                'tax_amount'       => 0,
                'total'            => $total,
                'shipping_rate_id' => $shippingRate?->id,
                'shipping_method'  => 'Standard Shipping',
                'ship_first_name'  => $addr['first_name'],
                'ship_last_name'   => $addr['last_name'],
                'ship_address_line1' => $addr['address_line1'],
                'ship_city'        => $addr['city'],
                'ship_state'       => $addr['state'],
                'ship_zip'         => $addr['zip'],
                'ship_country'     => $addr['country'],
                'created_at'       => now()->subDays($data['created_days_ago']),
                'updated_at'       => now()->subDays($data['created_days_ago']),
            ]);

            // Create order items
            foreach ($orderItems as $item) {
                OrderItem::create(array_merge($item, ['order_id' => $order->id]));
            }

            // Add status history
            $histories = match($data['status']) {
                'delivered' => ['pending', 'processing', 'shipped', 'delivered'],
                'shipped'   => ['pending', 'processing', 'shipped'],
                'processing'=> ['pending', 'processing'],
                'cancelled' => ['pending', 'cancelled'],
                default     => ['pending'],
            };

            foreach ($histories as $i => $status) {
                OrderStatusHistory::create([
                    'order_id'        => $order->id,
                    'status'          => $status,
                    'comment'         => ucfirst($status) . ' — updated by system.',
                    'notify_customer' => true,
                    'created_at'      => now()->subDays($data['created_days_ago'])->addHours($i * 12),
                    'updated_at'      => now()->subDays($data['created_days_ago'])->addHours($i * 12),
                ]);
            }

            // Add tracking number for shipped/delivered orders
            if (in_array($data['status'], ['shipped', 'delivered'])) {
                $order->update([
                    'tracking_number' => 'UPS' . strtoupper(substr(md5($order->id), 0, 12)),
                ]);
            }

            $ordersCreated++;
        }

        $this->command->info("✓ Sample orders seeded ({$ordersCreated} orders with items and status history).");
        $this->command->line('  Test login: john.anderson@example.com / password');
    }
}
