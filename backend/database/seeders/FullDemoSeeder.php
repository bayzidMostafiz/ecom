<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FullDemoSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Coupons
        DB::table('coupons')->insertOrIgnore([
            ['code' => 'WELCOME10', 'type' => 'percent', 'value' => 10, 'min_spend' => 50, 'usage_limit' => 500, 'used_count' => 142, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'FLAT20', 'type' => 'fixed', 'value' => 20, 'min_spend' => 150, 'usage_limit' => 200, 'used_count' => 64, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'FLASH25', 'type' => 'percent', 'value' => 25, 'min_spend' => 100, 'usage_limit' => 100, 'used_count' => 100, 'status' => 'expired', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // Orders & Invoices
        $orders = [
            ['order_number' => '#12548', 'customer_name' => 'Jahid Hasan', 'customer_email' => 'jahid@example.com', 'status' => 'completed', 'payment_status' => 'paid', 'subtotal' => 150, 'grand_total' => 150, 'placed_at' => $now->copy()->subDays(1), 'created_at' => $now, 'updated_at' => $now],
            ['order_number' => '#12549', 'customer_name' => 'Rina Akter', 'customer_email' => 'rina@example.com', 'status' => 'pending', 'payment_status' => 'unpaid', 'subtotal' => 85.50, 'grand_total' => 85.50, 'placed_at' => $now->copy()->subHours(6), 'created_at' => $now, 'updated_at' => $now],
            ['order_number' => '#12550', 'customer_name' => 'Asif Iqbal', 'customer_email' => 'asif@example.com', 'status' => 'processing', 'payment_status' => 'paid', 'subtotal' => 220, 'grand_total' => 220, 'placed_at' => $now->copy()->subHours(12), 'created_at' => $now, 'updated_at' => $now],
            ['order_number' => '#12551', 'customer_name' => 'Sumaiya Chowdhury', 'customer_email' => 'sumaiya@example.com', 'status' => 'cancelled', 'payment_status' => 'refunded', 'subtotal' => 55, 'grand_total' => 55, 'placed_at' => $now->copy()->subDays(2), 'created_at' => $now, 'updated_at' => $now],
            ['order_number' => '#12552', 'customer_name' => 'Karim Ahmed', 'customer_email' => 'karim@example.com', 'status' => 'returned', 'payment_status' => 'refunded', 'subtotal' => 129, 'grand_total' => 129, 'placed_at' => $now->copy()->subDays(3), 'created_at' => $now, 'updated_at' => $now],
        ];
        foreach ($orders as $o) {
            DB::table('orders')->insertOrIgnore($o);
            $oid = DB::table('orders')->where('order_number', $o['order_number'])->value('id');
            if ($oid) {
                DB::table('invoices')->insertOrIgnore([
                    'order_id' => $oid,
                    'invoice_number' => 'INV-' . ltrim($o['order_number'], '#'),
                    'amount' => $o['grand_total'],
                    'status' => $o['payment_status'] === 'paid' ? 'paid' : ($o['payment_status'] === 'refunded' ? 'refunded' : 'unpaid'),
                    'issued_at' => $o['placed_at'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Abandoned Carts
        DB::table('carts')->insertOrIgnore([
            ['customer_name' => 'Karim Ahmed', 'customer_email' => 'karim@example.com', 'items_count' => 3, 'cart_total' => 184.00, 'status' => 'abandoned', 'created_at' => $now, 'updated_at' => $now],
            ['customer_name' => 'Farah Khan', 'customer_email' => 'farah@example.com', 'items_count' => 1, 'cart_total' => 129.00, 'status' => 'abandoned', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // Payments & Shipping
        DB::table('payment_methods')->insertOrIgnore([
            ['code' => 'stripe', 'name' => 'Stripe Cards', 'type' => 'online', 'fee_percent' => 2.9, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'sslcommerz', 'name' => 'SSLCommerz / bKash', 'type' => 'online', 'fee_percent' => 2.0, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'cod', 'name' => 'Cash on Delivery', 'type' => 'offline', 'fee_percent' => 0.0, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('transactions')->insertOrIgnore([
            ['transaction_id' => 'TXN-98412', 'customer_name' => 'Jahid Hasan', 'method' => 'Stripe', 'amount' => 150.00, 'status' => 'succeeded', 'paid_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            ['transaction_id' => 'TXN-98413', 'customer_name' => 'Asif Iqbal', 'method' => 'bKash', 'amount' => 220.00, 'status' => 'succeeded', 'paid_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            ['transaction_id' => 'TXN-98414', 'customer_name' => 'Sumaiya Chowdhury', 'method' => 'Stripe', 'amount' => 55.00, 'status' => 'refunded', 'paid_at' => $now, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('refunds')->insertOrIgnore([
            ['refund_number' => 'RFD-301', 'customer_name' => 'Karim Ahmed', 'amount' => 129.00, 'reason' => 'Wrong color delivered', 'status' => 'pending', 'created_at' => $now, 'updated_at' => $now],
            ['refund_number' => 'RFD-302', 'customer_name' => 'Sumaiya Chowdhury', 'amount' => 55.00, 'reason' => 'Order cancelled', 'status' => 'refunded', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('couriers')->insertOrIgnore([
            ['name' => 'Pathao Express', 'code' => 'pathao', 'support_phone' => '09610-003030', 'avg_delivery_days' => 1.5, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Steadfast Courier', 'code' => 'steadfast', 'support_phone' => '09678-045045', 'avg_delivery_days' => 2.0, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'RedX Logistics', 'code' => 'redx', 'support_phone' => '09610-007339', 'avg_delivery_days' => 2.5, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('shipments')->insertOrIgnore([
            ['tracking_number' => 'TRK-PT-88120', 'courier_name' => 'Pathao Express', 'recipient_name' => 'Asif Iqbal', 'destination' => 'Dhaka Metro', 'status' => 'in_transit', 'eta' => 'Tomorrow', 'created_at' => $now, 'updated_at' => $now],
            ['tracking_number' => 'TRK-SF-88121', 'courier_name' => 'Steadfast Courier', 'recipient_name' => 'Jahid Hasan', 'destination' => 'Chattogram', 'status' => 'delivered', 'eta' => 'Delivered', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // Suppliers & Purchases
        DB::table('suppliers')->insertOrIgnore([
            ['name' => 'TechSource Wholesale', 'company_name' => 'TechSource Ltd.', 'email' => 'supply@techsource.com', 'phone' => '+8801712000111', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'CottonMill BD', 'company_name' => 'CottonMill Textiles', 'email' => 'orders@cottonmill.com', 'phone' => '+8801712000222', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('purchases')->insertOrIgnore([
            ['po_number' => 'PO-2027-01', 'supplier_name' => 'TechSource Wholesale', 'items_count' => 120, 'total_amount' => 4250.00, 'status' => 'ordered', 'expected_date' => $now->copy()->addDays(5)->toDateString(), 'created_at' => $now, 'updated_at' => $now],
            ['po_number' => 'PO-2027-02', 'supplier_name' => 'CottonMill BD', 'items_count' => 300, 'total_amount' => 2890.00, 'status' => 'received', 'expected_date' => $now->copy()->subDays(2)->toDateString(), 'created_at' => $now, 'updated_at' => $now],
        ]);

        // Support, Messages, Subscribers & Logs
        DB::table('tickets')->insertOrIgnore([
            ['ticket_no' => '#TKT-4091', 'subject' => 'Missing item in #12548', 'sender_name' => 'Jahid Hasan', 'sender_email' => 'jahid@example.com', 'priority' => 'urgent', 'status' => 'open', 'created_at' => $now, 'updated_at' => $now],
            ['ticket_no' => '#TKT-4092', 'subject' => 'Vendor payout delay inquiry', 'sender_name' => 'Rafiq Islam', 'sender_email' => 'techzone@ebazaar.com', 'priority' => 'high', 'status' => 'in_progress', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('subscribers')->insertOrIgnore([
            ['email' => 'karim@example.com', 'source' => 'Footer Form', 'status' => 'subscribed', 'created_at' => $now, 'updated_at' => $now],
            ['email' => 'farah@example.com', 'source' => 'Checkout Opt-in', 'status' => 'subscribed', 'created_at' => $now, 'updated_at' => $now],
            ['email' => 'olduser@example.com', 'source' => 'Popup Offer', 'status' => 'unsubscribed', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('activity_logs')->insertOrIgnore([
            ['actor_name' => 'Admin User', 'action' => 'Seeded Phase 1-3 MySQL schema and demo catalog', 'module' => 'system', 'ip_address' => '127.0.0.1', 'created_at' => $now, 'updated_at' => $now],
            ['actor_name' => 'Admin User', 'action' => 'Approved product Wireless Headphones Pro', 'module' => 'products', 'ip_address' => '127.0.0.1', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // Localization & Settings
        DB::table('currencies')->insertOrIgnore([
            ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'exchange_rate' => 1.0000, 'is_default' => true, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'BDT', 'name' => 'Bangladeshi Taka', 'symbol' => '৳', 'exchange_rate' => 119.5000, 'is_default' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'exchange_rate' => 0.9200, 'is_default' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('tax_rates')->insertOrIgnore([
            ['name' => 'Standard VAT', 'region' => 'Bangladesh (All)', 'rate_percent' => 7.50, 'tax_class' => 'Standard', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Electronics VAT', 'region' => 'Bangladesh (All)', 'rate_percent' => 5.00, 'tax_class' => 'Reduced', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('languages')->insertOrIgnore([
            ['code' => 'en', 'name' => 'English (US)', 'direction' => 'ltr', 'progress' => 100, 'is_default' => true, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'bn', 'name' => 'Bengali (বাংলা)', 'direction' => 'ltr', 'progress' => 92, 'is_default' => false, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $defaults = [
            ['general', 'store_name', 'eBazaar Online Store'],
            ['general', 'contact_email', 'support@ebazaar.com'],
            ['general', 'contact_phone', '+880 1712-345678'],
            ['general', 'default_currency', 'USD'],
            ['general', 'timezone', 'Asia/Dhaka'],
        ];
        foreach ($defaults as [$g, $k, $v]) {
            DB::table('settings')->insertOrIgnore(['group' => $g, 'key' => $k, 'value' => $v, 'created_at' => $now, 'updated_at' => $now]);
        }
    }
}
