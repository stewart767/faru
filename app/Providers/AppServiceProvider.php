<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            $globalSettings = Setting::pluck('value', 'key')->toArray();
            View::share('globalSettings', $globalSettings);
        } catch (\Exception $e) {
            View::share('globalSettings', []);
        }
    }
}

