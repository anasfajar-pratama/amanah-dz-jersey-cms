<?php

namespace App\Providers;

use App\ViewComposers\GlobalComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', GlobalComposer::class);
    }
}
