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
use Override;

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

    function updateSettings($data){
        $this->updateSocialProfile($data['social']);
        $this->updateOption($data['options']);
    }
    protected function updateOptions($options){
        $this->setting()->update($options);
    }

    protected function updateSocialProfile($social){
        Social::updateOrCreate(
            ['user_id'=>$this->id],
            $social
        );
    }
    function images(){
        return $this->hasMany(Image::class);
    }
    function social(){
        return $this->hasOne(Social::class)->withDefault();
    }
    function setting(){
        return $this->hasOne(Setting::class)->withDefault();
    }

    #[Override]
    protected static function booted()
    {
        static::created(function ($user){
            $user->setting()->create([
                "email_notification"=>[
                    "new_comment"=>1,
                    "new_image"=>1,
                ]
            ]);
        });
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
