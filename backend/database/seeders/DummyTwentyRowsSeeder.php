<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DummyTwentyRowsSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $target = 20;
        $password = Hash::make('password');

        // 1. customer_groups
        $count = DB::table('customer_groups')->count();
        for ($i = $count + 1; $i <= $target; $i++) {
            DB::table('customer_groups')->insertOrIgnore([
                'name' => "Tier Group {$i}",
                'slug' => "tier-group-{$i}",
                'discount_percent' => min(25, $i % 15),
                'min_spend' => $i * 100,
                'description' => "Demo customer loyalty tier {$i}.",
                'is_active' => $i % 5 !== 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $groupIds = DB::table('customer_groups')->pluck('id')->all();

        // 2. users (ensure at least 20 customers + 20 dedicated vendor owners exist)
        $userCount = DB::table('users')->count();
        $firstNames = ['Arif', 'Sadia', 'Tanvir', 'Nusrat', 'Sajid', 'Mehedi', 'Tania', 'Imran', 'Lamia', 'Rashed', 'Farhana', 'Shakib', 'Mim', 'Fahim', 'Rumi', 'Tariq', 'Anika', 'Jubayer', 'Puja', 'Hasan'];
        $lastNames = ['Rahman', 'Islam', 'Hossain', 'Khan', 'Ahmed', 'Akter', 'Chowdhury', 'Sultana', 'Miah', 'Karim'];
        for ($i = $userCount + 1; $i <= $target; $i++) {
            $name = $firstNames[($i - 1) % count($firstNames)] . ' ' . $lastNames[($i - 1) % count($lastNames)];
            $u = User::firstOrCreate(
                ['email' => "customer{$i}@example.com"],
                [
                    'name' => $name,
                    'phone' => sprintf('+8801811%06d', $i),
                    'password' => $password,
                    'type' => 'customer',
                    'status' => $i % 9 === 0 ? 'suspended' : 'active',
                    'customer_group_id' => $groupIds[($i - 1) % count($groupIds)],
                    'email_verified_at' => $now,
                ]
            );
            $u->syncRoles(['customer']);
        }

        // 3. vendors (20 unique vendors, each owning a unique user_id)
        $vendorCount = DB::table('vendors')->count();
        $storeNames = ['Gadget World', 'Style Loft', 'Urban Home', 'Beauty Vault', 'Sportify BD', 'Book Nook', 'Tech Hive', 'Kiddo Corner', 'Kitchen Pro', 'Watch Craft', 'Green Living', 'Shoe Zone', 'Sound Lab', 'Leather Co', 'Pet Paradise', 'Glow Hub', 'Office Depot', 'Camera Plus', 'Bag Gallery', 'Cycle Mart'];
        for ($i = $vendorCount + 1; $i <= $target; $i++) {
            $owner = User::firstOrCreate(
                ['email' => "vendor{$i}@ebazaar.com"],
                [
                    'name' => "Vendor Owner {$i}",
                    'phone' => sprintf('+8801911%06d', $i),
                    'password' => $password,
                    'type' => 'vendor',
                    'status' => 'active',
                    'email_verified_at' => $now,
                ]
            );
            $owner->syncRoles(['vendor']);
            if (! DB::table('vendors')->where('user_id', $owner->id)->exists()) {
                $store = $storeNames[($i - 1) % count($storeNames)] . " #{$i}";
                $statuses = ['active', 'active', 'active', 'pending', 'suspended'];
                $st = $statuses[($i - 1) % count($statuses)];
                DB::table('vendors')->insertOrIgnore([
                    'user_id' => $owner->id,
                    'store_name' => $store,
                    'slug' => Str::slug($store) . "-{$i}",
                    'bio' => "Trusted marketplace seller specializing in quality products ({$store}).",
                    'business_email' => "vendor{$i}@ebazaar.com",
                    'business_phone' => sprintf('+8801911%06d', $i),
                    'address' => "House {$i}, Dhanmondi, Dhaka",
                    'trade_license' => sprintf('TRAD/DSCC/%06d', 100000 + $i),
                    'commission_rate' => 5 + ($i % 10),
                    'balance' => $i * 250.50,
                    'rating_avg' => round(3.8 + (($i % 12) * 0.1), 2),
                    'status' => $st,
                    'verified_at' => $st === 'active' ? $now : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
        $userIds = DB::table('users')->pluck('id')->all();
        $vendorIds = DB::table('vendors')->pluck('id')->all();

        // 4. addresses
        $cnt = DB::table('addresses')->count();
        $cities = ['Dhaka', 'Chattogram', 'Sylhet', 'Rajshahi', 'Khulna', 'Barishal'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('addresses')->insert([
                'user_id' => $userIds[($i - 1) % count($userIds)],
                'label' => $i % 2 === 0 ? 'Home' : 'Office',
                'recipient_name' => "Recipient {$i}",
                'phone' => sprintf('+8801715%06d', $i),
                'address_line' => "Road {$i}, Block " . chr(65 + ($i % 6)),
                'city' => $cities[($i - 1) % count($cities)],
                'state' => 'Bangladesh Division',
                'postal_code' => (string) (1200 + $i),
                'country' => 'Bangladesh',
                'is_default' => $i <= 5,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 5. vendor_documents
        $cnt = DB::table('vendor_documents')->count();
        $docTypes = ['trade_license', 'nid', 'tax_certificate'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('vendor_documents')->insert([
                'vendor_id' => $vendorIds[($i - 1) % count($vendorIds)],
                'doc_type' => $docTypes[($i - 1) % count($docTypes)],
                'file_path' => "docs/vendor-doc-{$i}.pdf",
                'status' => $i % 4 === 0 ? 'pending' : ($i % 7 === 0 ? 'rejected' : 'approved'),
                'admin_note' => "Verification check note #{$i}",
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 6. categories
        $cnt = DB::table('categories')->count();
        $catNames = ['Mobile Phones', 'Laptops', 'Smart Watches', 'Men Apparel', 'Women Apparel', 'Footwear', 'Skincare', 'Haircare', 'Furniture', 'Decor', 'Kitchenware', 'Sports Gear', 'Fitness', 'Books', 'Toys & Kids', 'Pet Supplies', 'Automotive', 'Jewelry', 'Stationery', 'Groceries'];
        $existingTopIds = DB::table('categories')->whereNull('parent_id')->pluck('id')->all();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            $name = $catNames[($i - 1) % count($catNames)];
            DB::table('categories')->insertOrIgnore([
                'parent_id' => ($i % 3 === 0 && count($existingTopIds) > 0) ? $existingTopIds[$i % count($existingTopIds)] : null,
                'name' => $name,
                'slug' => Str::slug($name) . "-{$i}",
                'icon' => 'fa-layer-group',
                'description' => "Explore top products in {$name}.",
                'sort_order' => $i,
                'is_featured' => $i <= 8,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $catIds = DB::table('categories')->pluck('id')->all();

        // 7. vendor_commissions
        $cnt = DB::table('vendor_commissions')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('vendor_commissions')->insert([
                'vendor_id' => $vendorIds[($i - 1) % count($vendorIds)],
                'category_id' => $catIds[($i - 1) % count($catIds)],
                'rate_percent' => 5 + ($i % 12),
                'effective_from' => $now->copy()->subDays($i * 2)->toDateString(),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 8. vendor_withdrawals
        $cnt = DB::table('vendor_withdrawals')->count();
        $methods = ['bank_transfer', 'mobile_banking', 'paypal'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('vendor_withdrawals')->insertOrIgnore([
                'vendor_id' => $vendorIds[($i - 1) % count($vendorIds)],
                'amount' => 150 + ($i * 45),
                'method' => $methods[($i - 1) % count($methods)],
                'account_details' => json_encode(['account' => "ACCT-88{$i}00", 'bank' => 'City Bank']),
                'status' => $i % 3 === 0 ? 'pending' : ($i % 5 === 0 ? 'rejected' : 'paid'),
                'reference_no' => sprintf('WDR-2027-%04d', $i),
                'note' => "Scheduled withdrawal #{$i}",
                'processed_at' => $i % 3 === 0 ? null : $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 9. brands
        $cnt = DB::table('brands')->count();
        $brandNames = ['Samsung', 'Apple', 'Xiaomi', 'Anker', 'Nike', 'Adidas', 'Puma', 'HP', 'Dell', 'Lenovo', 'Asus', 'Canon', 'JBL', 'Casio', 'Philips', 'Baseus', 'Ugreen', 'Razer', 'Zara', 'H&M'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            $name = $brandNames[($i - 1) % count($brandNames)];
            DB::table('brands')->insertOrIgnore([
                'name' => $name,
                'slug' => Str::slug($name) . "-{$i}",
                'description' => "Official {$name} products.",
                'is_featured' => $i <= 8,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $brandIds = DB::table('brands')->pluck('id')->all();

        // 10. tags
        $cnt = DB::table('tags')->count();
        $tagNames = ['Trending', 'New Arrival', 'Best Seller', 'Flash Deal', 'Limited', 'Eco Friendly', 'Gift Idea', 'Wireless', 'Waterproof', 'Cotton', 'Bluetooth', 'Fast Charge', 'Budget Pick', 'Premium', 'Gaming', 'Travel', 'Summer', 'Winter', 'Unisex', 'Handmade'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            $name = $tagNames[($i - 1) % count($tagNames)];
            DB::table('tags')->insertOrIgnore([
                'name' => $name,
                'slug' => Str::slug($name) . "-{$i}",
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $tagIds = DB::table('tags')->pluck('id')->all();

        // 11. attributes & attribute_values
        $cnt = DB::table('attributes')->count();
        $attrNames = ['Material', 'Storage', 'RAM', 'Warranty', 'Weight', 'Screen Size', 'Battery', 'Connectivity', 'Fit', 'Pattern', 'Origin', 'Wattage', 'Capacity', 'Flavor', 'Scent', 'Finish', 'Neckline', 'Sleeve', 'Edition', 'Compatibility'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            $name = $attrNames[($i - 1) % count($attrNames)];
            $types = ['dropdown', 'color', 'button', 'text'];
            DB::table('attributes')->insertOrIgnore([
                'name' => $name,
                'slug' => 'pa_' . Str::slug($name, '_') . "_{$i}",
                'type' => $types[($i - 1) % count($types)],
                'is_filterable' => true,
                'is_variation' => $i <= 10,
                'status' => $i % 6 === 0 ? 'draft' : 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $attrIds = DB::table('attributes')->pluck('id')->all();

        $cnt = DB::table('attribute_values')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('attribute_values')->insertOrIgnore([
                'attribute_id' => $attrIds[($i - 1) % count($attrIds)],
                'value' => "Option {$i}",
                'swatch_hex' => $i % 3 === 0 ? '#2563EB' : null,
                'sort_order' => $i,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $attrValIds = DB::table('attribute_values')->pluck('id')->all();

        // 12. products
        $cnt = DB::table('products')->count();
        $prodTitles = ['Smart Watch Ultra', 'Bluetooth Speaker Mini', 'Laptop Stand Aluminum', 'Ergonomic Office Chair', 'Leather Wallet Classic', 'Running Sneakers Air', 'Portable SSD 1TB', 'Webcam 1080p HD', 'Power Bank 20000mAh', 'Backpack Waterproof', 'Ceramic Coffee Mug Set', 'Air Purifier Compact', 'Hair Dryer Ionic', 'Yoga Mat Non-Slip', 'Sunglasses Polarized', 'Desk Mat XL', 'Noise-Canceling Earbuds', 'USB Hub 7-in-1', 'Smart Scale Digital', 'Mechanical Keypad'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            $name = $prodTitles[($i - 1) % count($prodTitles)] . " #{$i}";
            $price = 19 + ($i * 9.50);
            $approval = $i % 5 === 0 ? 'pending' : ($i % 9 === 0 ? 'rejected' : 'approved');
            DB::table('products')->insertOrIgnore([
                'vendor_id' => $vendorIds[($i - 1) % count($vendorIds)],
                'category_id' => $catIds[($i - 1) % count($catIds)],
                'brand_id' => $brandIds[($i - 1) % count($brandIds)],
                'name' => $name,
                'slug' => Str::slug($name) . "-{$i}",
                'sku' => sprintf('EBZ-PRD-%04d', $i),
                'short_description' => "High quality {$name} with warranty and fast delivery.",
                'description' => "Detailed product overview and specifications for {$name}.",
                'price' => $price,
                'compare_price' => $price + 15,
                'cost_price' => max(5, $price - 12),
                'stock_qty' => 5 + ($i * 4),
                'low_stock_threshold' => 10,
                'has_variants' => $i % 2 === 0,
                'is_featured' => $i <= 8,
                'approval_status' => $approval,
                'status' => $approval === 'approved' ? 'published' : 'draft',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $prodIds = DB::table('products')->pluck('id')->all();

        // 13. product_images
        $cnt = DB::table('product_images')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('product_images')->insert([
                'product_id' => $prodIds[($i - 1) % count($prodIds)],
                'path' => "products/sample-{$i}.jpg",
                'alt_text' => "Product image {$i}",
                'sort_order' => $i,
                'is_primary' => $i <= 10,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 14. product_tag
        $cnt = DB::table('product_tag')->count();
        for ($i = 0; $cnt < $target && $i < 100; $i++) {
            $ins = DB::table('product_tag')->insertOrIgnore([
                'product_id' => $prodIds[$i % count($prodIds)],
                'tag_id' => $tagIds[($i * 3) % count($tagIds)],
            ]);
            if ($ins) $cnt++;
        }

        // 15. product_variants
        $cnt = DB::table('product_variants')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('product_variants')->insertOrIgnore([
                'product_id' => $prodIds[($i - 1) % count($prodIds)],
                'sku' => sprintf('EBZ-VAR-%04d', $i),
                'price' => 25 + ($i * 6),
                'compare_price' => 35 + ($i * 6),
                'stock_qty' => 10 + $i,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $varIds = DB::table('product_variants')->pluck('id')->all();

        // 16. product_variant_attribute_values
        $cnt = DB::table('product_variant_attribute_values')->count();
        for ($i = 0; $cnt < $target && $i < 100; $i++) {
            $ins = DB::table('product_variant_attribute_values')->insertOrIgnore([
                'product_variant_id' => $varIds[$i % count($varIds)],
                'attribute_value_id' => $attrValIds[($i + 1) % count($attrValIds)],
            ]);
            if ($ins) $cnt++;
        }

        // 17. wishlists
        $cnt = DB::table('wishlists')->count();
        for ($i = 0; $cnt < $target && $i < 100; $i++) {
            $ins = DB::table('wishlists')->insertOrIgnore([
                'user_id' => $userIds[$i % count($userIds)],
                'product_id' => $prodIds[($i * 2) % count($prodIds)],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            if ($ins) $cnt++;
        }

        // 18. reviews
        $cnt = DB::table('reviews')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('reviews')->insert([
                'product_id' => $prodIds[($i - 1) % count($prodIds)],
                'user_id' => $userIds[($i - 1) % count($userIds)],
                'rating' => 3 + ($i % 3),
                'title' => "Great value #{$i}",
                'comment' => "Satisfied with build quality and fast shipping on item #{$i}.",
                'status' => $i % 4 === 0 ? 'pending' : 'approved',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 19. coupons
        $cnt = DB::table('coupons')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('coupons')->insertOrIgnore([
                'code' => sprintf('DEAL%02d', $i),
                'type' => $i % 2 === 0 ? 'percent' : 'fixed',
                'value' => $i % 2 === 0 ? (5 + ($i % 20)) : (10 + $i),
                'min_spend' => 40 + ($i * 5),
                'usage_limit' => 200,
                'used_count' => $i * 3,
                'status' => $i % 5 === 0 ? 'expired' : ($i % 7 === 0 ? 'disabled' : 'active'),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $couponIds = DB::table('coupons')->pluck('id')->all();

        // 20. orders
        $cnt = DB::table('orders')->count();
        $statuses = ['pending', 'processing', 'shipped', 'completed', 'cancelled', 'returned'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            $st = $statuses[($i - 1) % count($statuses)];
            $total = 45 + ($i * 18.50);
            DB::table('orders')->insertOrIgnore([
                'order_number' => '#' . (12550 + $i),
                'user_id' => $userIds[($i - 1) % count($userIds)],
                'coupon_id' => $i % 3 === 0 ? $couponIds[$i % count($couponIds)] : null,
                'customer_name' => $firstNames[($i - 1) % count($firstNames)] . ' ' . $lastNames[($i - 1) % count($lastNames)],
                'customer_email' => "buyer{$i}@example.com",
                'status' => $st,
                'payment_status' => in_array($st, ['cancelled', 'returned']) ? 'refunded' : ($st === 'pending' ? 'unpaid' : 'paid'),
                'subtotal' => $total,
                'grand_total' => $total,
                'placed_at' => $now->copy()->subHours($i * 6),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $orderIds = DB::table('orders')->pluck('id')->all();

        // 21. order_items
        $cnt = DB::table('order_items')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            $price = 25 + ($i * 5);
            $qty = 1 + ($i % 3);
            DB::table('order_items')->insert([
                'order_id' => $orderIds[($i - 1) % count($orderIds)],
                'vendor_id' => $vendorIds[($i - 1) % count($vendorIds)],
                'product_id' => $prodIds[($i - 1) % count($prodIds)],
                'product_name' => "Ordered Item #{$i}",
                'sku' => sprintf('EBZ-PRD-%04d', ($i % 20) + 1),
                'unit_price' => $price,
                'qty' => $qty,
                'commission_amount' => round($price * $qty * 0.08, 2),
                'line_total' => $price * $qty,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 22. invoices
        $cnt = DB::table('invoices')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('invoices')->insertOrIgnore([
                'order_id' => $orderIds[($i - 1) % count($orderIds)],
                'invoice_number' => sprintf('INV-2027-%04d', $i),
                'amount' => 50 + ($i * 15),
                'status' => $i % 4 === 0 ? 'unpaid' : ($i % 6 === 0 ? 'refunded' : 'paid'),
                'issued_at' => $now->copy()->subDays($i),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 23. carts
        $cnt = DB::table('carts')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('carts')->insert([
                'user_id' => $userIds[($i - 1) % count($userIds)],
                'customer_name' => "Shopper {$i}",
                'customer_email' => "shopper{$i}@example.com",
                'items_count' => 1 + ($i % 5),
                'cart_total' => 39 + ($i * 14),
                'status' => $i % 4 === 0 ? 'recovered' : 'abandoned',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 24. payment_methods
        $cnt = DB::table('payment_methods')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('payment_methods')->insertOrIgnore([
                'code' => "gateway_{$i}",
                'name' => "Payment Gateway {$i}",
                'type' => $i % 3 === 0 ? 'offline' : 'online',
                'fee_percent' => round(($i % 4) * 0.75, 2),
                'is_active' => $i % 5 !== 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 25. transactions
        $cnt = DB::table('transactions')->count();
        $payMethods = ['Stripe', 'PayPal', 'bKash', 'SSLCommerz', 'Nagad'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('transactions')->insertOrIgnore([
                'transaction_id' => sprintf('TXN-EBZ-%05d', $i),
                'order_id' => $orderIds[($i - 1) % count($orderIds)],
                'customer_name' => "Customer {$i}",
                'method' => $payMethods[($i - 1) % count($payMethods)],
                'amount' => 45 + ($i * 12),
                'status' => $i % 6 === 0 ? 'pending' : ($i % 8 === 0 ? 'failed' : 'succeeded'),
                'paid_at' => $now->copy()->subHours($i * 4),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 26. refunds
        $cnt = DB::table('refunds')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('refunds')->insertOrIgnore([
                'refund_number' => sprintf('RFD-2027-%04d', $i),
                'order_id' => $orderIds[($i - 1) % count($orderIds)],
                'customer_name' => "Customer {$i}",
                'amount' => 25 + ($i * 8),
                'reason' => $i % 2 === 0 ? 'Damaged in transit' : 'Size mismatch',
                'status' => $i % 3 === 0 ? 'pending' : ($i % 5 === 0 ? 'rejected' : 'refunded'),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 27. wallet_transactions
        $cnt = DB::table('wallet_transactions')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('wallet_transactions')->insert([
                'user_id' => $userIds[($i - 1) % count($userIds)],
                'owner_name' => "Wallet User {$i}",
                'type' => $i % 3 === 0 ? 'debit' : 'credit',
                'amount' => 15 + ($i * 10),
                'description' => $i % 3 === 0 ? "Order checkout payment #{$i}" : "Refund / cashback credit #{$i}",
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 28. payouts
        $cnt = DB::table('payouts')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('payouts')->insert([
                'batch_code' => 'BATCH-' . (202700 + ($i % 4)),
                'payee_name' => $i % 3 === 0 ? "Affiliate #{$i}" : "Vendor Store #{$i}",
                'payee_type' => $i % 3 === 0 ? 'affiliate' : 'vendor',
                'method' => $methods[($i - 1) % count($methods)],
                'amount' => 120 + ($i * 30),
                'status' => $i % 4 === 0 ? 'scheduled' : 'paid',
                'scheduled_at' => $now->copy()->addDays($i % 7),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 29. shipping_methods
        $cnt = DB::table('shipping_methods')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('shipping_methods')->insert([
                'name' => "Shipping Option {$i}",
                'carrier' => $i % 2 === 0 ? 'Pathao Express' : 'Steadfast',
                'flat_rate' => 3 + ($i * 1.5),
                'eta' => (1 + ($i % 4)) . '–' . (2 + ($i % 4)) . ' days',
                'is_active' => $i % 6 !== 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 30. shipping_zones
        $cnt = DB::table('shipping_zones')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('shipping_zones')->insert([
                'name' => "Zone {$i} - " . $cities[($i - 1) % count($cities)],
                'regions' => $cities[($i - 1) % count($cities)] . ' Metro & Suburbs',
                'rate' => 4 + ($i % 10),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 31. couriers
        $cnt = DB::table('couriers')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('couriers')->insertOrIgnore([
                'name' => "Courier Partner {$i}",
                'code' => "courier_{$i}",
                'support_phone' => sprintf('09610-%06d', $i),
                'avg_delivery_days' => round(1.2 + (($i % 5) * 0.4), 1),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 32. shipments
        $cnt = DB::table('shipments')->count();
        $shipSt = ['ready', 'dispatched', 'in_transit', 'delivered', 'returned'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('shipments')->insertOrIgnore([
                'tracking_number' => sprintf('TRK-EBZ-%05d', $i),
                'order_id' => $orderIds[($i - 1) % count($orderIds)],
                'courier_name' => $i % 2 === 0 ? 'Pathao Express' : 'RedX Logistics',
                'recipient_name' => "Recipient {$i}",
                'destination' => $cities[($i - 1) % count($cities)],
                'status' => $shipSt[($i - 1) % count($shipSt)],
                'eta' => $i % 4 === 0 ? 'Delivered' : '2 days',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 33. suppliers
        $cnt = DB::table('suppliers')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('suppliers')->insert([
                'name' => "Supplier Contact {$i}",
                'company_name' => "Wholesale Corp {$i}",
                'email' => "supplier{$i}@wholesale.com",
                'phone' => sprintf('+8801610%06d', $i),
                'status' => $i % 7 === 0 ? 'inactive' : 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $supIds = DB::table('suppliers')->pluck('id')->all();

        // 34. purchases
        $cnt = DB::table('purchases')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('purchases')->insertOrIgnore([
                'po_number' => sprintf('PO-2027-%04d', $i),
                'supplier_id' => $supIds[($i - 1) % count($supIds)],
                'supplier_name' => "Wholesale Corp {$i}",
                'items_count' => 20 + ($i * 5),
                'total_amount' => 800 + ($i * 150),
                'status' => $i % 3 === 0 ? 'received' : 'ordered',
                'expected_date' => $now->copy()->addDays($i % 14)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 35. banners
        $cnt = DB::table('banners')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('banners')->insert([
                'title' => "Promo Banner #{$i}",
                'position' => $i % 2 === 0 ? 'Homepage Hero' : 'Category Sidebar',
                'link_url' => "/products?promo={$i}",
                'is_active' => $i % 5 !== 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 36. sliders
        $cnt = DB::table('sliders')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('sliders')->insert([
                'title' => "Featured Slide #{$i}",
                'subtitle' => "Up to " . (10 + ($i % 40)) . "% off selected collections.",
                'cta_label' => 'Shop Now',
                'sort_order' => $i,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 37. pages
        $cnt = DB::table('pages')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('pages')->insertOrIgnore([
                'title' => "Store Info Page {$i}",
                'slug' => "info-page-{$i}",
                'content' => "CMS page content body for page {$i}.",
                'status' => $i % 5 === 0 ? 'draft' : 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 38. blogs
        $cnt = DB::table('blogs')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('blogs')->insertOrIgnore([
                'title' => "Shopping Guide & Tips #{$i}",
                'slug' => "shopping-guide-{$i}",
                'category' => $i % 2 === 0 ? 'Guides' : 'News',
                'author_name' => 'Editorial Team',
                'body' => "Helpful e-commerce article content #{$i}.",
                'status' => $i % 6 === 0 ? 'draft' : 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 39. faqs
        $cnt = DB::table('faqs')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('faqs')->insert([
                'question' => "Frequently Asked Question #{$i}?",
                'answer' => "Clear and helpful support answer for question #{$i}.",
                'category' => $i % 2 === 0 ? 'Shipping' : 'Payments',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 40. testimonials
        $cnt = DB::table('testimonials')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('testimonials')->insert([
                'author_name' => $firstNames[($i - 1) % count($firstNames)] . ' ' . $lastNames[($i - 1) % count($lastNames)],
                'role' => 'Verified Buyer',
                'rating' => 4 + ($i % 2),
                'quote' => "Fast delivery and authentic products every time I order! (#{$i})",
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 41. campaigns
        $cnt = DB::table('campaigns')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('campaigns')->insert([
                'name' => "Seasonal Campaign #{$i}",
                'channel' => $i % 2 === 0 ? 'Email + Push' : 'Social Ads',
                'budget' => 500 + ($i * 100),
                'revenue_generated' => 1400 + ($i * 320),
                'status' => $i % 4 === 0 ? 'scheduled' : 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 42. flash_sales
        $cnt = DB::table('flash_sales')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('flash_sales')->insert([
                'title' => "Flash Sale Event #{$i}",
                'discount_percent' => 10 + ($i % 35),
                'starts_at' => $now->copy()->addHours($i * 4),
                'ends_at' => $now->copy()->addHours(($i * 4) + 12),
                'status' => $i <= 5 ? 'live' : ($i % 4 === 0 ? 'ended' : 'upcoming'),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 43. affiliates
        $cnt = DB::table('affiliates')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('affiliates')->insertOrIgnore([
                'name' => "Affiliate Partner {$i}",
                'email' => "affiliate{$i}@partners.com",
                'referral_code' => sprintf('AFF%04d', $i),
                'commission_rate' => 4 + ($i % 6),
                'earnings' => 90 + ($i * 35),
                'status' => $i % 5 === 0 ? 'pending' : 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 44. tickets
        $cnt = DB::table('tickets')->count();
        $priorities = ['low', 'normal', 'high', 'urgent'];
        $tStatuses = ['open', 'in_progress', 'resolved', 'closed'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('tickets')->insertOrIgnore([
                'ticket_no' => '#TKT-' . (4090 + $i),
                'subject' => "Support request regarding order #" . (12540 + $i),
                'sender_name' => "Customer {$i}",
                'sender_email' => "customer{$i}@example.com",
                'priority' => $priorities[($i - 1) % count($priorities)],
                'status' => $tStatuses[($i - 1) % count($tStatuses)],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 45. contact_messages
        $cnt = DB::table('contact_messages')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('contact_messages')->insert([
                'subject' => "Inquiry #{$i} - Partnership & Orders",
                'sender_name' => "Sender {$i}",
                'sender_email' => "sender{$i}@example.com",
                'body' => "Hello eBazaar team, I would like more details regarding item #{$i}.",
                'is_read' => $i % 2 === 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 46. subscribers
        $cnt = DB::table('subscribers')->count();
        $sources = ['Footer Form', 'Checkout Opt-in', 'Popup Offer'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('subscribers')->insertOrIgnore([
                'email' => "subscriber{$i}@example.com",
                'source' => $sources[($i - 1) % count($sources)],
                'status' => $i % 6 === 0 ? 'unsubscribed' : 'subscribed',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 47. activity_logs
        $cnt = DB::table('activity_logs')->count();
        $mods = ['products', 'orders', 'vendors', 'settings', 'users'];
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('activity_logs')->insert([
                'user_id' => $userIds[0],
                'actor_name' => 'Admin User',
                'action' => "Performed routine update #{$i} in " . $mods[($i - 1) % count($mods)],
                'module' => $mods[($i - 1) % count($mods)],
                'ip_address' => '127.0.0.1',
                'created_at' => $now->copy()->subMinutes($i * 15),
                'updated_at' => $now,
            ]);
        }

        // 48. settings
        $cnt = DB::table('settings')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('settings')->insertOrIgnore([
                'group' => $i % 2 === 0 ? 'store' : 'email',
                'key' => "option_key_{$i}",
                'value' => "value_{$i}",
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 49. currencies
        $cnt = DB::table('currencies')->count();
        $curList = [
            ['GBP', 'British Pound', '£', 0.7900], ['INR', 'Indian Rupee', '₹', 84.5000],
            ['AUD', 'Australian Dollar', 'A$', 1.5400], ['CAD', 'Canadian Dollar', 'C$', 1.3900],
            ['JPY', 'Japanese Yen', '¥', 152.0000], ['SGD', 'Singapore Dollar', 'S$', 1.3400],
            ['AED', 'UAE Dirham', 'د.إ', 3.6700], ['SAR', 'Saudi Riyal', '﷼', 3.7500],
            ['MYR', 'Malaysian Ringgit', 'RM', 4.4500], ['CNY', 'Chinese Yuan', '¥', 7.2400],
            ['PKR', 'Pakistani Rupee', 'Rs', 278.0000], ['THB', 'Thai Baht', '฿', 34.5000],
            ['CHF', 'Swiss Franc', 'Fr', 0.8800], ['SEK', 'Swedish Krona', 'kr', 10.6000],
            ['NOK', 'Norwegian Krone', 'kr', 11.0000], ['NZD', 'New Zealand Dollar', 'NZ$', 1.6900],
            ['ZAR', 'South African Rand', 'R', 18.2000],
        ];
        foreach ($curList as [$code, $name, $sym, $rate]) {
            if (DB::table('currencies')->count() >= $target) break;
            DB::table('currencies')->insertOrIgnore([
                'code' => $code, 'name' => $name, 'symbol' => $sym,
                'exchange_rate' => $rate, 'is_default' => false, 'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // 50. tax_rates
        $cnt = DB::table('tax_rates')->count();
        for ($i = $cnt + 1; $i <= $target; $i++) {
            DB::table('tax_rates')->insert([
                'name' => "Regional Tax Rule {$i}",
                'region' => "Region {$i}",
                'rate_percent' => round(2 + ($i % 15) * 0.5, 2),
                'tax_class' => $i % 2 === 0 ? 'Standard' : 'Reduced',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 51. languages
        $cnt = DB::table('languages')->count();
        $langs = [
            ['ar', 'Arabic', 'rtl'], ['hi', 'Hindi', 'ltr'], ['es', 'Spanish', 'ltr'],
            ['fr', 'French', 'ltr'], ['de', 'German', 'ltr'], ['pt', 'Portuguese', 'ltr'],
            ['it', 'Italian', 'ltr'], ['nl', 'Dutch', 'ltr'], ['tr', 'Turkish', 'ltr'],
            ['ru', 'Russian', 'ltr'], ['zh', 'Chinese', 'ltr'], ['ja', 'Japanese', 'ltr'],
            ['ko', 'Korean', 'ltr'], ['ms', 'Malay', 'ltr'], ['id', 'Indonesian', 'ltr'],
            ['th', 'Thai', 'ltr'], ['vi', 'Vietnamese', 'ltr'], ['ur', 'Urdu', 'rtl'],
        ];
        foreach ($langs as [$code, $name, $dir]) {
            if (DB::table('languages')->count() >= $target) break;
            DB::table('languages')->insertOrIgnore([
                'code' => $code, 'name' => $name, 'direction' => $dir,
                'progress' => 40 + (crc32($code) % 60), 'is_default' => false, 'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }
}
