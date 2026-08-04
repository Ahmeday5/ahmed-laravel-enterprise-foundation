<?php

namespace App\Modules\Cart\Providers;

use App\Core\Support\ModuleServiceProvider;

class CartServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleName(): string
    {
        return 'Cart';
    }
}
