<?php

namespace App\Modules\Catalog\Providers;

use App\Core\Support\ModuleServiceProvider;

class CatalogServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleName(): string
    {
        return 'Catalog';
    }
}
