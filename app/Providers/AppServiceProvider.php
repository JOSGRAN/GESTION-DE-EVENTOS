<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        Gate::define('retry-invitation', function (User $user) {
            // Allow all if configured
            if ((bool) config('app.retry_allow_all', false)) {
                return true;
            }
            // Admins based on configured email list
            $admins = array_filter(array_map('trim', explode(',', (string) config('app.admin_emails', ''))));
            if (!empty($admins)) {
                return in_array($user->email, $admins, true);
            }
            // Fallback: only first user (ID=1)
            return $user->id === 1;
        });
    }
}
