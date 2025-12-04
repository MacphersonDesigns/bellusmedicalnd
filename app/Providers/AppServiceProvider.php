<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use App\Models\Service;
use App\Models\WellnessService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Force generated URLs (asset(), storage, media) to use APP_URL host/port
        if ($appUrl = config('app.url')) {
            URL::forceRootUrl($appUrl);
        }

        View::composer('front.layout*', function ($view) {
            $view->with('wellnessServices', WellnessService::all());
        });
    }
}
