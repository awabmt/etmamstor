<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\PlanFeature;
use Illuminate\Database\Seeder;

class PlansSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'slug' => 'starter',
                'name_ar' => 'المبتدئ',
                'name_en' => 'Starter',
                'description_ar' => 'مناسب للمتاجر الصغيرة',
                'description_en' => 'For small stores',
                'price' => 99,
                'billing_interval' => 'monthly',
                'sort_order' => 1,
                'is_active' => true,
                'features' => [
                    'products' => '50',
                    'staff' => '1',
                    'orders_per_month' => '200',
                    'coupons' => 'no',
                    'banners' => '1',
                    'custom_domain' => 'no',
                    'inventory_alerts' => 'yes',
                    'advanced_reports' => 'no',
                ],
            ],
            [
                'slug' => 'pro',
                'name_ar' => 'المحترف',
                'name_en' => 'Pro',
                'description_ar' => 'لمتاجر متوسطة وكبيرة',
                'description_en' => 'For growing stores',
                'price' => 299,
                'billing_interval' => 'monthly',
                'sort_order' => 2,
                'is_active' => true,
                'features' => [
                    'products' => '500',
                    'staff' => '5',
                    'orders_per_month' => '5000',
                    'coupons' => 'yes',
                    'banners' => '5',
                    'custom_domain' => 'yes',
                    'inventory_alerts' => 'yes',
                    'advanced_reports' => 'yes',
                ],
            ],
            [
                'slug' => 'enterprise',
                'name_ar' => 'المؤسسات',
                'name_en' => 'Enterprise',
                'description_ar' => 'بدون حدود مع دعم مخصص',
                'description_en' => 'Unlimited with SLA',
                'price' => 999,
                'billing_interval' => 'monthly',
                'sort_order' => 3,
                'is_active' => true,
                'features' => [
                    'products' => 'unlimited',
                    'staff' => 'unlimited',
                    'orders_per_month' => 'unlimited',
                    'coupons' => 'yes',
                    'banners' => 'unlimited',
                    'custom_domain' => 'yes',
                    'inventory_alerts' => 'yes',
                    'advanced_reports' => 'yes',
                ],
            ],
        ];

        foreach ($plans as $data) {
            $features = $data['features'];
            unset($data['features']);
            $plan = Plan::updateOrCreate(['slug' => $data['slug']], $data);
            foreach ($features as $key => $value) {
                PlanFeature::updateOrCreate(
                    ['plan_id' => $plan->id, 'feature_key' => $key],
                    ['feature_value' => $value]
                );
            }
        }
    }
}
