<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Notice;
use App\Policies\NoticePolicy;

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
        Gate::define('manage-notices', fn($user) => in_array($user->role, ['admin', 'faculty']));
        Gate::define('approve-notices', fn($user) => $user->role === 'admin');
        Gate::define('pin-notices', fn($user) => $user->role === 'admin');

        Gate::policy(Notice::class, NoticePolicy::class);
    }
}
