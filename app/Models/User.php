<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'role'=>Role::class
        ];
    }
    function images(){
        return $this->hasMany(Image::class);
    }
    function social(){
        return $this->hasOne(Social::class)->withDefault();
    }
    // function recent_social(){
    //     return $this->hasOne(Social::class)->latestOfMany();
    // }
    // function oldest_social(){
    //     return $this->hasOne(Social::class)->oldestOfMany();
    // }
    // function social_priority(){
    //     return $this->hasOne(Social::class)->ofMany('priority','min');
    // }
    function get_images_count(){
        $imagesCount = $this->images()->published()->count();
        return $imagesCount .' '. str()->plural('image',$imagesCount);
    }
}
