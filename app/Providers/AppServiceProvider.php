<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\JobPosting;
use App\Models\User;
use App\Policies\AuditLogPolicy;
use App\Policies\CompanyPolicy;
use App\Policies\JobPostingPolicy;
use App\Policies\UserPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Gate::policy(Company::class, CompanyPolicy::class);
        Gate::policy(JobPosting::class, JobPostingPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::define('viewAnyAuditLog', [AuditLogPolicy::class, 'viewAny']);

        // Di luar produksi: lazy loading, atribut yang tidak ada, dan mass-assignment yang
        // diabaikan diam-diam berubah menjadi exception, jadi bug otorisasi/data cepat ketahuan.
        Model::shouldBeStrict(! $this->app->isProduction());

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Tampilan paginasi bertema portal (resources/views/vendor/pagination/portal.blade.php).
        Paginator::defaultView('vendor.pagination.portal');

        // Kebijakan password default (docs/01 bagian 4). Cek kebocoran memanggil API pihak luar,
        // jadi hanya di produksi.
        Password::defaults(function () {
            $rule = Password::min(12)->mixedCase()->numbers();

            return $this->app->isProduction() ? $rule->uncompromised() : $rule;
        });
    }
}
