<?php

namespace App\Providers;

use App\Modules\Cart\Providers\CartServiceProvider;
use App\Modules\Catalog\Providers\CatalogServiceProvider;
use App\Modules\Coupon\Providers\CouponServiceProvider;
use App\Modules\Inventory\Providers\InventoryServiceProvider;
use App\Modules\Localization\Providers\LocalizationServiceProvider;
use App\Modules\Notification\Providers\NotificationServiceProvider;
use App\Modules\Order\Providers\OrderServiceProvider;
use App\Modules\Payment\Providers\PaymentServiceProvider;
use App\Modules\Review\Providers\ReviewServiceProvider;
use App\Modules\Setting\Providers\SettingServiceProvider;
use App\Modules\Shipping\Providers\ShippingServiceProvider;
use App\Modules\User\Providers\UserServiceProvider;
use Illuminate\Support\ServiceProvider;

/**
 * Registers every module's own ServiceProvider.
 *
 * This is the single place that knows the full list of active modules.
 * To disable a module, comment out its line here — nothing else in the
 * framework needs to change.
 */
class ModulesServiceProvider extends ServiceProvider
{
    /**
     * @var array<int, class-string<ServiceProvider>>
     */
    protected array $moduleProviders = [
        UserServiceProvider::class,
        CatalogServiceProvider::class,
        InventoryServiceProvider::class,
        OrderServiceProvider::class,
        CartServiceProvider::class,
        CouponServiceProvider::class,
        PaymentServiceProvider::class,
        ShippingServiceProvider::class,
        LocalizationServiceProvider::class,
        NotificationServiceProvider::class,
        ReviewServiceProvider::class,
        SettingServiceProvider::class,
    ];

    public function register(): void
    {
        foreach ($this->moduleProviders as $provider) {
            $this->app->register($provider);
        }
    }
}
