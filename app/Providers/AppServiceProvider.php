<?php

namespace App\Providers;

use App\Models\Mahasiswa;
use App\Models\Post;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        Mahasiswa::preventLazyLoading(! app()->isProduction());

        RateLimiter::for('praktikum-login', function (Request $request): Limit {
            $email = is_string($request->input('email'))
                ? strtolower($request->input('email'))
                : 'guest';

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        Gate::define('view-admin-dashboard', fn (User $user): bool =>
            $user->hasRole('admin')
        );

        Gate::define('reports.view', fn (User $user): bool =>
            $user->hasPermissionTo('reports.view')
        );

        Gate::before(function (User $user, string $ability): ?bool {
            if ($ability !== 'view-admin-dashboard' && $user->hasRole('admin')) {
                return true;
            }

            return null;
        });
    }
}
