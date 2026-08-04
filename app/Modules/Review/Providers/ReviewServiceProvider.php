<?php

namespace App\Modules\Review\Providers;

use App\Core\Support\ModuleServiceProvider;

class ReviewServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleName(): string
    {
        return 'Review';
    }
}
