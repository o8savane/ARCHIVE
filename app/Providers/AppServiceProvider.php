<?php

namespace App\Providers;

use App\Enums\UserStatus;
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
        Gate::define('admin', function ($user) {
            return $user->role == UserStatus::Admin;
        });

        Gate::define('client', function ($user) {
            return $user->role == UserStatus::Client;
        });

        Gate::define('operateur', function ($user) {
            return $user->role == UserStatus::Operateur;
        });

        Gate::define('user', function ($user) {
            return $user->role == UserStatus::User ;
        });


    }
}
