<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\MessageBag;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::share('errors', new MessageBag());
    }
}
