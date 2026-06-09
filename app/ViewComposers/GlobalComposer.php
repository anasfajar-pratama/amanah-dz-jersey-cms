<?php

namespace App\ViewComposers;

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class GlobalComposer
{
    public function compose(View $view): void
    {
        $settings = Cache::remember('website_settings', 3600, function () {
            return WebsiteSetting::getInstance();
        });

        $view->with('settings', $settings);
    }
}
