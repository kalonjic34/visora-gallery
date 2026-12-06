<?php

namespace App\Models;

use Database\Factories\ImageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    /** @use HasFactory<ImageFactory> */
    use HasFactory;
    protected $fillable = ['title', 'slug', 'file', 'dimension', 'user_id', 'is_published','slug'];

    function user(){
        return $this->belongsTo(User::class);
    }
    function uploadDate(){
        return $this->created_at->diffForHumans();
    }

    public static function makeDirectory()
    {
        $subFolder = 'images/' . date('Y/m/d');
        Storage::makeDirectory($subFolder);
        return $subFolder;
    }
        public static function getDimension($image){
        [$width,$height]=getimagesize(Storage::path($image));
        return $width .'x'. $height;
    }

    public function scopePublished($query) {
        return $query->where('is_published',true);
    }

    function fileUrl(){
        return Storage::url($this->file);
    }

    function permalink(){
        return $this->slug ? route('images.show', $this->slug) :'#';
    }
    function route($method, $key='id'){
        return route("images.{$method}",$this->$key);
    }

     function get_slug(){
        $slug = str($this->title)->slug();
        $numSlugFound = static::where('slug','regexp',"^".$slug. "(-[0-9])?")->count();
        if($numSlugFound>0){
            return $slug."-".$numSlugFound-1;
        }
        return $slug;
    }

    protected static function booted(){
        static::creating(function($image){
            if($image->title){
                $image->slug=$image->get_slug();
                $image->is_published=true;
            }
        });
        static::updating(function($image){
            if($image->title && !$image->slug){
                $image->slug=$image->get_slug();
                $image->is_published=true;
            }
        });
        static::deleted(function($image){
            Storage::delete($image->file);
        });
    }

}
