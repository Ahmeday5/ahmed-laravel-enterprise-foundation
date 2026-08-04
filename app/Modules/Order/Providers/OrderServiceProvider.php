<?php

namespace App\Modules\Order\Providers;

use App\Core\Support\ModuleServiceProvider;

class OrderServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleName(): string
    {
        return 'Order';
    }
}
