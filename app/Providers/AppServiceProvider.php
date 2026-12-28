<?php

namespace App\Providers;

use App\Policies\ReportPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::define('view-analytics', [ReportPolicy::class, 'viewAnalytics']);
        Gate::define('view-projections', [ReportPolicy::class, 'viewProjections']);
    }
}
