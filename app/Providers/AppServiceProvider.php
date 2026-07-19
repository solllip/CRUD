<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
        Schema::defaultStringLength(191);
        
        view()->composer('*', function ($view) {
            $all = SiteSetting::LANGUAGES;
            $active = SiteSetting::activeLanguages();
            $view->with('site_languages_all', $all)->with('site_languages_active', $active);
        });
    }
}
