<?php

namespace App\Modules\Coupon\Providers;

use App\Core\Support\ModuleServiceProvider;

class CouponServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleName(): string
    {
        return 'Coupon';
    }
}
