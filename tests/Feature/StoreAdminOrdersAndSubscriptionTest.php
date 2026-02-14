<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Store;
use App\Models\StoreMembership;
use App\Models\Subscription;
use App\Models\User;
use App\Tenancy\Tenancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreAdminOrdersAndSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    protected function createPlan(): Plan
    {
        return Plan::create([
            'slug' => 'pro',
            'name_ar' => 'Pro',
            'name_en' => 'Pro',
            'price' => 299,
            'billing_interval' => 'monthly',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    protected function createStore(string $slug = 'demo'): Store
    {
        return Store::create([
            'name' => 'Test Store',
            'slug' => $slug,
            'language' => 'ar',
            'currency' => 'SAR',
            'country' => 'SA',
            'settings' => [],
            'theme_config' => [],
            'is_active' => true,
        ]);
    }

    /** @test */
    public function store_admin_orders_settings_returns_200_with_active_subscription(): void
    {
        $plan = $this->createPlan();
        $user = User::factory()->create();
        $store = $this->createStore();
        StoreMembership::create([
            'user_id' => $user->id,
            'store_id' => $store->id,
            'role' => 'owner',
            'status' => 'active',
            'joined_at' => now(),
        ]);
        Subscription::create([
            'user_id' => $user->id,
            'store_id' => $store->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addMonth(),
            'gateway' => 'stub',
        ]);

        $this->app->make(Tenancy::class)->setStore($store);

        $response = $this->actingAs($user)->get('/store-admin/orders/settings');

        $response->assertStatus(200);
        $response->assertDontSee('Please choose a plan to access this feature');
    }

    /** @test */
    public function store_admin_orders_settings_returns_200_without_subscription_orders_not_gated(): void
    {
        $user = User::factory()->create();
        $store = $this->createStore();
        StoreMembership::create([
            'user_id' => $user->id,
            'store_id' => $store->id,
            'role' => 'owner',
            'status' => 'active',
            'joined_at' => now(),
        ]);

        $this->app->make(Tenancy::class)->setStore($store);

        $response = $this->actingAs($user)->get('/store-admin/orders/settings');

        $response->assertStatus(200);
    }

    /** @test */
    public function store_admin_orders_index_returns_200_with_membership(): void
    {
        $user = User::factory()->create();
        $store = $this->createStore();
        StoreMembership::create([
            'user_id' => $user->id,
            'store_id' => $store->id,
            'role' => 'owner',
            'status' => 'active',
            'joined_at' => now(),
        ]);

        $this->app->make(Tenancy::class)->setStore($store);

        $response = $this->actingAs($user)->get('/store-admin/orders');

        $response->assertStatus(200);
    }
}
