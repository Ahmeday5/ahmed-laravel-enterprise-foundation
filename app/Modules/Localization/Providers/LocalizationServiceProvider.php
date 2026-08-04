<?php

namespace App\Modules\Localization\Providers;

use App\Core\Support\ModuleServiceProvider;

class LocalizationServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleName(): string
    {
        return 'Localization';
    }
}
