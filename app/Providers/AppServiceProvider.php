<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Cv;
use App\Policies\ApplicationPolicy;
use App\Policies\CvPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        Gate::policy(Application::class, ApplicationPolicy::class);
        Gate::policy(Cv::class, CvPolicy::class);
    }
}
