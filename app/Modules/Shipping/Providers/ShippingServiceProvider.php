<?php

namespace App\Modules\Shipping\Providers;

use App\Core\Support\ModuleServiceProvider;

class ShippingServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleName(): string
    {
        return 'Shipping';
    }
}
