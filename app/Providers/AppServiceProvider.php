<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::before(function (User $user, string $ability): ?bool {
            return $user->hasPermission($ability) ? true : null;
        });

        Blade::if('permission', function (string $permission): bool {
            $user = auth()->user();
            if (! $user) {
                return false;
            }
            foreach (explode('|', $permission) as $perm) {
                if ($user->hasPermission(trim($perm))) {
                    return true;
                }
            }
            return false;
        });
    }
}
