<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

use App\Models\User;
use Illuminate\Auth\Access\Response as AccessResponse;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
            $this->registerPolicies();

        Gate::define('manage-users', function (User $user) {
            return $user->hasRole('admin')
                ? AccessResponse::allow()
                : AccessResponse::deny('Forbidden');
        });
        Gate::define('manage-invoices', function (User $user) {
            return $user->hasRole('admin')
                ? AccessResponse::allow()
                : AccessResponse::deny('Forbidden');
        });
    }
}
