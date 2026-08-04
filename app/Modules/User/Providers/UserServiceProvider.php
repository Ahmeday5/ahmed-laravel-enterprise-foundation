<?php

namespace App\Modules\User\Providers;

use App\Core\Support\ModuleServiceProvider;

class UserServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleName(): string
    {
        return 'User';
    }
}
