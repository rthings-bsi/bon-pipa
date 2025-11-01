<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Model to policy mappings
     */
    protected $policies = [
        \App\Models\BonPipa::class => \App\Policies\BonPipaPolicy::class,
        // Add other model-policy mappings here
    ];

    /**
     * Register any authentication / authorization services
     */
    public function boot()
    {
        $this->registerPolicies();

        // Super admin bypass (with safety check)
        Gate::before(function (?User $user, $ability) {
            // Only allow bypass if user is authenticated and is super_admin
            return optional($user)->hasRole('super_admin') ? true : null;
        });

        // Define common permissions
        $this->defineGates();
    }

    /**
     * Define application gates/permissions
     */
    protected function defineGates(): void
    {
        // Bon Pipa permissions
        Gate::define('access-bon-pipa', function (User $user) {
            return $user->can('view_any_bon:pipe');
        });

        // User management permissions
        Gate::define('manage-users', function (User $user) {
            return $user->hasAnyRole(['super_admin']);
        });

        // Add more permission checks as needed
        Gate::define('view-dashboard', function (User $user) {
            return $user->hasPermissionTo('view_dashboard');
        });
    }
}
