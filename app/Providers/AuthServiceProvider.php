
<?php

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Image;
use App\Enums\Role;

class AuthServiceProvider extends ServiceProvider{
     

protected $policies = [
    // Image::class =>PolicyForImage::class,
];
 function boot()
 {
    $this->registerPolicies();
    Gate::define('update-image', function (User $user, Image $image) {
        return (int) $image->user_id === (int) $user->id;
    });
    Gate::define('delete-image', function (User $user, Image $image) {
        return (int) $image->user_id === (int) $user->id;
    });
    Gate::before(function($user, $ability){
    if ($user->role===Role::Admin) {
            return true;
        }
    });
 }
}

