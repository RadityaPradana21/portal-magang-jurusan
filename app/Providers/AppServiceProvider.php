<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Company;
use App\Models\Cv;
use App\Models\JobPosting;
use App\Policies\ApplicationPolicy;
use App\Policies\CompanyPolicy;
use App\Policies\CvPolicy;
use App\Policies\JobPostingPolicy;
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
        Gate::policy(Company::class, CompanyPolicy::class);
        Gate::policy(Cv::class, CvPolicy::class);
        Gate::policy(JobPosting::class, JobPostingPolicy::class);
    }
}
