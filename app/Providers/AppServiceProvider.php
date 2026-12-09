<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Company;
use App\Models\JobPosting;
use App\Policies\ApplicationPolicy;
use App\Policies\CompanyPolicy;
use App\Policies\JobPostingPolicy;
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
        Gate::policy(Company::class, CompanyPolicy::class);
        Gate::policy(JobPosting::class, JobPostingPolicy::class);
        Gate::policy(Application::class, ApplicationPolicy::class);
    }
}
