<?php

namespace App\Providers;

use App\Models\User;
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
        // Admin: punya role 'admin' (dari Tia) atau emailnya ada di BOT_ADMIN_EMAILS
        Gate::define('admin', fn (User $user) => $user->role === 'admin'
            || in_array($user->email, config('bot.email_admin'), true));
    }
}
