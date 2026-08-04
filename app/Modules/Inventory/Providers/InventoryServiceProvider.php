<?php

namespace App\Modules\Inventory\Providers;

use App\Core\Support\ModuleServiceProvider;

class InventoryServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleName(): string
    {
        return 'Inventory';
    }
}
