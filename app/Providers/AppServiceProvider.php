<?php

namespace App\Providers;

use App\Enums\Role;
use App\Models\Image;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        Paginator::useBootstrapFive();
        Gate::define('update-image', fn (User $user, Image $image) =>
            $user->id === $image->user_id || $user->role === Role::Editor
        );
        Gate::define('delete-image',function(User $user, Image $image){
            
            return $user->id ===$image->user_id();
        });
        Gate::before(function($user, $ability){
            if ($user->role===Role::Admin) {
                return true;
            }
        });
    }
}
