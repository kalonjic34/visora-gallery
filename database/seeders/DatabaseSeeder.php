<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Image;
use App\Models\Social;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {
        $images=Storage::allFiles('images');
        foreach($images as $image){
            if(strpos($image,".DS_Store")) continue;
            Image::factory()->create([
                'file'=>$image,
                'dimension'=>Image::getDimension($image),
                'is_published'=>true
            ]);
        }

        User::find([2,4,6])->each(function ($user) {
            if (! $user->social()->exists()) {
                $user->social()->save(Social::factory()->make());
            }
        });
    }

}
