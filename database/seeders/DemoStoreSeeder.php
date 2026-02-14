<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreDomain;
use App\Models\StoreMembership;
use App\Models\StoreUsage;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoStoreSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'owner@etmamstore.com'],
            [
                'name' => 'Demo Owner',
                'password' => Hash::make('password'),
                'phone' => null,
            ]
        );

        $plan = Plan::where('slug', 'pro')->first();
        if (! $plan) {
            return;
        }

        $store = Store::firstOrCreate(
            ['slug' => 'demo'],
            [
                'name' => 'ETMAM Demo Store',
                'language' => 'ar',
                'currency' => 'SAR',
                'country' => 'SA',
                'phone' => null,
                'settings' => [],
                'theme_config' => ['primary' => '#1E3A5F', 'accent' => '#F97316'],
                'is_active' => true,
            ]
        );

        StoreMembership::firstOrCreate(
            ['user_id' => $user->id, 'store_id' => $store->id],
            [
                'role' => 'owner',
                'status' => 'active',
                'joined_at' => now(),
            ]
        );

        StoreDomain::firstOrCreate(
            ['domain' => $store->slug . '.' . config('app.platform_domain', 'etmamstore.com')],
            [
                'store_id' => $store->id,
                'type' => 'trial_subdomain',
                'status' => 'active',
                'verified_at' => now(),
            ]
        );

        Subscription::firstOrCreate(
            ['store_id' => $store->id],
            [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addYear(),
                'gateway' => 'stub',
            ]
        );

        StoreUsage::getOrCreateForStore($store->id);

        $cat1 = Category::firstOrCreate(
            ['store_id' => $store->id, 'slug' => 'electronics'],
            ['name_ar' => 'إلكترونيات', 'name_en' => 'Electronics', 'sort_order' => 1, 'is_active' => true]
        );
        $cat2 = Category::firstOrCreate(
            ['store_id' => $store->id, 'slug' => 'fashion'],
            ['name_ar' => 'أزياء', 'name_en' => 'Fashion', 'sort_order' => 2, 'is_active' => true]
        );

        $products = [
            ['name_ar' => 'منتج تجريبي 1', 'name_en' => 'Demo Product 1', 'slug' => 'demo-product-1', 'price' => 49.99, 'quantity' => 100],
            ['name_ar' => 'منتج تجريبي 2', 'name_en' => 'Demo Product 2', 'slug' => 'demo-product-2', 'price' => 99.99, 'quantity' => 50],
            ['name_ar' => 'منتج تجريبي 3', 'name_en' => 'Demo Product 3', 'slug' => 'demo-product-3', 'price' => 29.99, 'quantity' => 200],
        ];

        foreach ($products as $i => $p) {
            Product::withoutGlobalScopes()->firstOrCreate(
                ['store_id' => $store->id, 'slug' => $p['slug']],
                [
                    'category_id' => $i % 2 === 0 ? $cat1->id : $cat2->id,
                    'name_ar' => $p['name_ar'],
                    'name_en' => $p['name_en'],
                    'price' => $p['price'],
                    'quantity' => $p['quantity'],
                    'low_stock_threshold' => 10,
                    'track_quantity' => true,
                    'is_active' => true,
                ]
            );
        }

        Banner::firstOrCreate(
            ['store_id' => $store->id, 'image' => 'https://via.placeholder.com/800x300/1E3A5F/fff?text=ETMAM+Demo'],
            [
                'title_ar' => 'مرحباً بكم',
                'title_en' => 'Welcome',
                'sort_order' => 0,
                'is_active' => true,
            ]
        );

        // طلب تجريبي لعرضه في لوحة تحكم المتجر وتحديث حالته (استكمال الشراء)
        $demoOrder = Order::withoutGlobalScopes()->firstOrCreate(
            ['store_id' => $store->id, 'number' => 'ORD-DEMO001'],
            [
                'user_id' => $user->id,
                'status' => 'pending',
                'customer_name' => 'عميل تجريبي',
                'customer_email' => 'customer@example.com',
                'customer_phone' => '0500000000',
                'shipping_address' => 'الرياض، المملكة العربية السعودية',
                'billing_address' => null,
                'subtotal' => 49.99,
                'shipping_amount' => 10.00,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'total' => 59.99,
                'currency' => 'SAR',
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'notes' => null,
            ]
        );
        $p1 = Product::withoutGlobalScopes()->where('store_id', $store->id)->where('slug', 'demo-product-1')->first();
        if ($p1 && $demoOrder->items()->count() === 0) {
            OrderItem::create([
                'order_id' => $demoOrder->id,
                'product_id' => $p1->id,
                'product_variant_id' => null,
                'product_name' => $p1->name_ar ?? 'منتج تجريبي 1',
                'variant_name' => null,
                'sku' => null,
                'quantity' => 1,
                'unit_price' => 49.99,
                'total' => 49.99,
                'options' => null,
            ]);
        }

        $this->command->info('Demo store created. Slug: demo. Login: owner@etmamstore.com / password');
        $this->command->info('Path mode URL: ' . url('/s/demo'));
        $this->command->info('Store admin orders: ' . url('/s/demo/store-admin/orders') . ' (order id: ' . $demoOrder->id . ')');
    }
}
