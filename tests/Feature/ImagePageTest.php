<?php

namespace Tests\Feature;

use App\Models\Image;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImagePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_links_to_published_image_detail_pages(): void
    {
        $image = Image::factory()->create([
            'is_published' => true,
        ]);

        $this->get(route('images.index'))
            ->assertOk()
            ->assertSee('href="'.$image->permalink().'"', false);
    }

    public function test_image_detail_page_renders_its_image(): void
    {
        $image = Image::factory()->create([
            'is_published' => true,
        ]);

        $this->get(route('images.show', $image->slug))
            ->assertOk()
            ->assertSee($image->title)
            ->assertSee('src="'.$image->fileUrl().'"', false);
    }
}
