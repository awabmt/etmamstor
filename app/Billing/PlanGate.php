<?php

namespace App\Billing;

use App\Models\Plan;
use App\Models\Store;
use App\Models\StoreUsage;

class PlanGate
{
    public function __construct(
        protected Store $store
    ) {}

    public static function forStore(Store $store): self
    {
        return new self($store);
    }

    public function getPlan(): ?Plan
    {
        return $this->store->plan();
    }

    public function getUsage(): StoreUsage
    {
        return StoreUsage::getOrCreateForStore($this->store->id);
    }

    public function canCreateProduct(): bool
    {
        $plan = $this->getPlan();
        if (! $plan) {
            return false;
        }
        $limit = $plan->getFeatureInt('products');
        if ($limit === PHP_INT_MAX) {
            return true;
        }
        return $this->getUsage()->products_count < $limit;
    }

    public function canInviteStaff(): bool
    {
        $plan = $this->getPlan();
        if (! $plan) {
            return false;
        }
        $limit = $plan->getFeatureInt('staff');
        if ($limit === PHP_INT_MAX) {
            return true;
        }
        return $this->getUsage()->staff_count < $limit;
    }

    public function canCreateCoupon(): bool
    {
        $plan = $this->getPlan();
        if (! $plan) {
            return false;
        }
        return $plan->getFeatureBool('coupons');
    }

    public function canCreateBanner(): bool
    {
        $plan = $this->getPlan();
        if (! $plan) {
            return false;
        }
        $limit = $plan->getFeatureInt('banners');
        if ($limit === 0) {
            return false;
        }
        if ($limit === PHP_INT_MAX) {
            return true;
        }
        return $this->getUsage()->banners_count < $limit;
    }

    public function canUseCustomDomain(): bool
    {
        $plan = $this->getPlan();
        if (! $plan) {
            return false;
        }
        return $plan->getFeatureBool('custom_domain');
    }

    public function canAcceptOrdersThisMonth(): bool
    {
        $plan = $this->getPlan();
        if (! $plan) {
            return false;
        }
        $limit = $plan->getFeatureInt('orders_per_month');
        if ($limit === PHP_INT_MAX) {
            return true;
        }
        return $this->getUsage()->orders_this_month < $limit;
    }

    public function hasAdvancedReports(): bool
    {
        $plan = $this->getPlan();
        if (! $plan) {
            return false;
        }
        return $plan->getFeatureBool('advanced_reports');
    }

    public function hasInventoryAlerts(): bool
    {
        $plan = $this->getPlan();
        if (! $plan) {
            return true; // default yes
        }
        return $plan->getFeatureBool('inventory_alerts');
    }

    public function productsLimit(): int
    {
        $plan = $this->getPlan();
        return $plan ? $plan->getFeatureInt('products') : 0;
    }

    public function staffLimit(): int
    {
        $plan = $this->getPlan();
        return $plan ? $plan->getFeatureInt('staff') : 0;
    }

    public function bannersLimit(): int
    {
        $plan = $this->getPlan();
        return $plan ? $plan->getFeatureInt('banners') : 0;
    }

    public function ordersPerMonthLimit(): int
    {
        $plan = $this->getPlan();
        return $plan ? $plan->getFeatureInt('orders_per_month') : 0;
    }
}
