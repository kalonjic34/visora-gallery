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
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Storage;
use Override;

#[Fillable(['name', 'email', 'password','username','profile_image','cover_image','city','country','about_me'])]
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

    public function profileImageUrl() {
        return Storage::url($this->profile_image?$this->profile_image:"users/user-default.png");
    }
    public function coverImageUrl() {
        return Storage::url($this->cover);
    }
    public function hasCoverImage() {
        return !!$this->cover_image;
    }

    public function url()
    {
        return route('author.show', $this->username);
    }

    public function inlineProfile()
    {
        return collect([
            $this->name,
            trim(join("/", [$this->city, $this->country]), "/"),
            "Member since " . $this->created_at->toFormattedDateString(),
            $this->getImagesCount()
        ])->filter()->implode(" • ");
    }

    function updateSettings($data){
        $this->update($data['user']);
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

    public static function makeDirectory(){
        $directory ='users';
        Storage::makeDirectory($directory);
        return $directory;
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

    function get_images_count(){
        $imagesCount = $this->images()->published()->count();
        return $imagesCount .' '. str()->plural('image',$imagesCount);
    }
}
