<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Use Bootstrap 5 pagination
        Paginator::useBootstrapFive();

        // Share app settings with all views
        View::composer('*', function ($view) {
            try {
                $view->with('appSettings', Setting::getAllSettings());
            } catch (\Exception $e) {
                // Table may not exist yet (before migration)
                $view->with('appSettings', []);
            }
        });
    }
}
