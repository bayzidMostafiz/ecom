<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CustomerGroup;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $regularGroup = CustomerGroup::where('slug', 'regular')->first();
        $vipGroup = CustomerGroup::where('slug', 'vip')->first();

        // Demo customers
        $customers = [
            ['name' => 'Karim Ahmed', 'email' => 'karim@example.com', 'phone' => '+8801711000001', 'group' => $vipGroup],
            ['name' => 'Farah Khan', 'email' => 'farah@example.com', 'phone' => '+8801711000002', 'group' => $vipGroup],
            ['name' => 'Nabil Rahman', 'email' => 'nabil@example.com', 'phone' => '+8801711000003', 'group' => $regularGroup],
        ];
        foreach ($customers as $c) {
            $u = User::firstOrCreate(
                ['email' => $c['email']],
                [
                    'name' => $c['name'],
                    'phone' => $c['phone'],
                    'password' => Hash::make('password'),
                    'type' => 'customer',
                    'status' => 'active',
                    'customer_group_id' => $c['group']?->id,
                    'email_verified_at' => now(),
                ]
            );
            $u->syncRoles(['customer']);
        }

        // Demo vendors
        $vendorUsers = [
            [
                'name' => 'Rafiq Islam',
                'email' => 'techzone@ebazaar.com',
                'store_name' => 'TechZone BD',
                'slug' => 'techzone-bd',
                'commission_rate' => 8.00,
                'rating_avg' => 4.90,
                'status' => 'active',
                'bio' => 'Authorized electronics reseller specializing in gaming peripherals and audio gear.',
            ],
            [
                'name' => 'Nadia Sultana',
                'email' => 'fhub@ebazaar.com',
                'store_name' => 'Fashion Hub',
                'slug' => 'fashion-hub',
                'commission_rate' => 10.00,
                'rating_avg' => 4.70,
                'status' => 'active',
                'bio' => 'Modern everyday apparel and footwear for men and women.',
            ],
            [
                'name' => 'Tanvir Hossain',
                'email' => 'hc@ebazaar.com',
                'store_name' => 'HomeCraft Studio',
                'slug' => 'homecraft-studio',
                'commission_rate' => 12.00,
                'rating_avg' => 4.60,
                'status' => 'pending',
                'bio' => 'Handcrafted home decor, desk organizers, and minimalist lamps.',
            ],
        ];

        $vendors = [];
        foreach ($vendorUsers as $v) {
            $u = User::firstOrCreate(
                ['email' => $v['email']],
                [
                    'name' => $v['name'],
                    'password' => Hash::make('password'),
                    'type' => 'vendor',
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
            $u->syncRoles(['vendor']);

            $vendors[$v['slug']] = Vendor::firstOrCreate(
                ['slug' => $v['slug']],
                [
                    'user_id' => $u->id,
                    'store_name' => $v['store_name'],
                    'bio' => $v['bio'],
                    'business_email' => $v['email'],
                    'commission_rate' => $v['commission_rate'],
                    'rating_avg' => $v['rating_avg'],
                    'status' => $v['status'],
                    'verified_at' => $v['status'] === 'active' ? now() : null,
                ]
            );
        }

        // Categories & subcategories
        $electronics = Category::firstOrCreate(['slug' => 'electronics'], ['name' => 'Electronics', 'icon' => 'fa-microchip', 'sort_order' => 1, 'is_featured' => true]);
        $audio = Category::firstOrCreate(['slug' => 'audio-gear'], ['parent_id' => $electronics->id, 'name' => 'Audio Gear', 'sort_order' => 1]);
        $peripherals = Category::firstOrCreate(['slug' => 'peripherals'], ['parent_id' => $electronics->id, 'name' => 'Peripherals', 'sort_order' => 2]);
        $fashion = Category::firstOrCreate(['slug' => 'fashion'], ['name' => 'Fashion', 'icon' => 'fa-shirt', 'sort_order' => 2, 'is_featured' => true]);
        $home = Category::firstOrCreate(['slug' => 'home-living'], ['name' => 'Home & Living', 'icon' => 'fa-couch', 'sort_order' => 3, 'is_featured' => true]);

        // Brands
        $sony = Brand::firstOrCreate(['slug' => 'sony'], ['name' => 'Sony', 'is_featured' => true]);
        $logitech = Brand::firstOrCreate(['slug' => 'logitech'], ['name' => 'Logitech', 'is_featured' => true]);
        $apex = Brand::firstOrCreate(['slug' => 'ebazaar-essentials'], ['name' => 'eBazaar Essentials', 'is_featured' => true]);

        // Attributes
        $colorAttr = Attribute::firstOrCreate(['slug' => 'pa_color'], ['name' => 'Color', 'type' => 'color', 'status' => 'active']);
        $black = AttributeValue::firstOrCreate(['attribute_id' => $colorAttr->id, 'value' => 'Black'], ['swatch_hex' => '#111827', 'sort_order' => 1]);
        $blue = AttributeValue::firstOrCreate(['attribute_id' => $colorAttr->id, 'value' => 'Royal Blue'], ['swatch_hex' => '#2563EB', 'sort_order' => 2]);

        $sizeAttr = Attribute::firstOrCreate(['slug' => 'pa_size'], ['name' => 'Size', 'type' => 'button', 'status' => 'active']);
        $sizeM = AttributeValue::firstOrCreate(['attribute_id' => $sizeAttr->id, 'value' => 'M'], ['sort_order' => 1]);
        $sizeL = AttributeValue::firstOrCreate(['attribute_id' => $sizeAttr->id, 'value' => 'L'], ['sort_order' => 2]);

        // Demo products
        $products = [
            [
                'slug' => 'wireless-headphones-pro',
                'vendor_id' => $vendors['techzone-bd']->id,
                'category_id' => $audio->id,
                'brand_id' => $sony->id,
                'name' => 'Wireless Headphones Pro',
                'sku' => 'TZ-WH-208',
                'short_description' => 'Active noise-canceling over-ear headphones with 40-hour battery life.',
                'description' => 'Premium studio-grade wireless headphones featuring Bluetooth 5.3, dual-mic ENC calls, memory-foam ear cushions, and USB-C fast charging.',
                'price' => 129.00,
                'compare_price' => 159.00,
                'stock_qty' => 32,
                'has_variants' => true,
                'is_featured' => true,
                'approval_status' => 'approved',
                'status' => 'published',
            ],
            [
                'slug' => 'mechanical-keyboard-rgb',
                'vendor_id' => $vendors['techzone-bd']->id,
                'category_id' => $peripherals->id,
                'brand_id' => $logitech->id,
                'name' => 'Mechanical Keyboard RGB',
                'sku' => 'TZ-MK-104',
                'short_description' => 'Hot-swappable 75% mechanical keyboard with tactile switches and RGB backlight.',
                'description' => 'Compact aluminum-frame keyboard built for fast typing and gaming with customizable per-key RGB and detachable braided USB-C cable.',
                'price' => 68.00,
                'compare_price' => 85.00,
                'stock_qty' => 45,
                'has_variants' => false,
                'is_featured' => true,
                'approval_status' => 'approved',
                'status' => 'published',
            ],
            [
                'slug' => 'usb-c-fast-charger-65w',
                'vendor_id' => $vendors['techzone-bd']->id,
                'category_id' => $electronics->id,
                'brand_id' => $apex->id,
                'name' => 'USB-C Fast Charger 65W',
                'sku' => 'TZ-CH-065',
                'short_description' => 'Compact GaN wall adapter supporting laptops, tablets, and smartphones.',
                'description' => 'Travel-ready 65W GaN PD 3.0 dual-port charger with intelligent temperature protection.',
                'price' => 24.00,
                'compare_price' => 32.00,
                'stock_qty' => 112,
                'has_variants' => false,
                'is_featured' => false,
                'approval_status' => 'approved',
                'status' => 'published',
            ],
            [
                'slug' => 'premium-cotton-t-shirt',
                'vendor_id' => $vendors['fashion-hub']->id,
                'category_id' => $fashion->id,
                'brand_id' => $apex->id,
                'name' => 'Premium Cotton T-Shirt',
                'sku' => 'FH-TS-101',
                'short_description' => 'Breathable 100% combed cotton crew-neck tee in tailored fit.',
                'description' => 'Soft pre-shrunk everyday tee built for comfort across warm and cool seasons.',
                'price' => 25.00,
                'compare_price' => 30.00,
                'stock_qty' => 90,
                'has_variants' => true,
                'is_featured' => true,
                'approval_status' => 'approved',
                'status' => 'published',
            ],
            [
                'slug' => 'gaming-mouse-wireless',
                'vendor_id' => $vendors['techzone-bd']->id,
                'category_id' => $peripherals->id,
                'brand_id' => $logitech->id,
                'name' => 'Gaming Mouse Wireless',
                'sku' => 'TZ-GM-301',
                'short_description' => 'Ultra-lightweight wireless mouse with 25K optical sensor.',
                'description' => 'Zero-lag 2.4GHz wireless gaming mouse awaiting final admin approval.',
                'price' => 49.00,
                'compare_price' => 59.00,
                'stock_qty' => 8,
                'has_variants' => false,
                'is_featured' => false,
                'approval_status' => 'pending',
                'status' => 'draft',
            ],
            [
                'slug' => 'minimalist-desk-lamp',
                'vendor_id' => $vendors['homecraft-studio']->id,
                'category_id' => $home->id,
                'brand_id' => $apex->id,
                'name' => 'Minimalist LED Desk Lamp',
                'sku' => 'HC-DL-014',
                'short_description' => 'Warm-to-cool dimmable aluminum desk lamp with touch dimmer.',
                'description' => 'Sleek flicker-free study and workspace lamp with adjustable neck.',
                'price' => 38.00,
                'compare_price' => 45.00,
                'stock_qty' => 24,
                'has_variants' => false,
                'is_featured' => true,
                'approval_status' => 'approved',
                'status' => 'published',
            ],
        ];

        foreach ($products as $p) {
            $product = Product::firstOrCreate(['sku' => $p['sku']], $p);

            if ($p['slug'] === 'wireless-headphones-pro' && $product->variants()->count() === 0) {
                $v1 = ProductVariant::create(['product_id' => $product->id, 'sku' => 'TZ-WH-208-BLK', 'price' => 129.00, 'stock_qty' => 18]);
                $v1->attributeValues()->sync([$black->id]);
                $v2 = ProductVariant::create(['product_id' => $product->id, 'sku' => 'TZ-WH-208-BLU', 'price' => 134.00, 'stock_qty' => 14]);
                $v2->attributeValues()->sync([$blue->id]);
            }

            if ($p['slug'] === 'premium-cotton-t-shirt' && $product->variants()->count() === 0) {
                $v1 = ProductVariant::create(['product_id' => $product->id, 'sku' => 'FH-TS-101-M', 'price' => 25.00, 'stock_qty' => 45]);
                $v1->attributeValues()->sync([$sizeM->id]);
                $v2 = ProductVariant::create(['product_id' => $product->id, 'sku' => 'FH-TS-101-L', 'price' => 25.00, 'stock_qty' => 45]);
                $v2->attributeValues()->sync([$sizeL->id]);
            }
        }
    }
}
