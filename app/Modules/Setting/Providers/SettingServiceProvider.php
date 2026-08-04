<?php

namespace App\Modules\Setting\Providers;

use App\Core\Support\ModuleServiceProvider;

class SettingServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleName(): string
    {
        return 'Setting';
    }
}
