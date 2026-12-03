<?php

namespace Database\Factories;

use App\Models\Image;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Image>
 */
class ImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'=>$title=$this->faker->sentence(),
            'slug'=>str()->slug($title),
            'file'=>$this->faker->imageUrl($width=1920,$height=1280),
            'dimension'=>$width.'x'.$height,
            'views_count'=>$this->faker->randomNumber(5),
            'downloads_count'=>$this->faker->randomNumber(5),
            'user_id'=>User::factory(),
        ];
    }
}
