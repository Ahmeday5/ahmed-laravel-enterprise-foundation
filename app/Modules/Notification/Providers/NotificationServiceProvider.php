<?php

namespace App\Modules\Notification\Providers;

use App\Core\Support\ModuleServiceProvider;

class NotificationServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleName(): string
    {
        return 'Notification';
    }
}
