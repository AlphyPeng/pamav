<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('login', function (Request $request) {
            $employeeId = strtolower((string) $request->input('employee_id'));
            return [
                Limit::perMinute(5)->by($employeeId . '|' . $request->ip()),
                Limit::perMinute(20)->by($request->ip()),
            ];
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(120)->by(($request->user()?->id ?? $request->ip()));
        });

        Gate::define('viewLogViewer', function ($user = null) {
            return str_starts_with(request()->ip(), '192.168.')
                || ($user && $user->can('logs.view'));
        });
    }
}
