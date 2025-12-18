<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        //
    ];

    public function boot(): void
    {
        // منح جميع الصلاحيات ضمنياً لدور المدير
        Gate::before(function (User $user, string $ability) {
            if ($user->isAdmin()) {
                return true;
            }
        });

        // تعريف Gates للصلاحيات المحددة
        Gate::define('view-all', function (User $user) {
            return $user->hasPermission('view-all');
        });

        Gate::define('create-all', function (User $user) {
            return $user->hasPermission('create-all');
        });

        Gate::define('edit-all', function (User $user) {
            return $user->hasPermission('edit-all');
        });

        Gate::define('delete-all', function (User $user) {
            return $user->hasPermission('delete-all');
        });
    }
}
