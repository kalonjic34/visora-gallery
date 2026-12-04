<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_stores_and_publishes_an_image_then_redirects_with_a_message(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');
        User::factory()->create();

        $response = $this->post(route('images.store'), [
            'title' => 'My gallery image',
            'file' => UploadedFile::fake()->image('gallery.png', 32, 32),
        ]);

        $image = Image::firstOrFail();

        $response->assertRedirect(route('images.index'))
            ->assertSessionHas('message', 'Image uploaded successfully.');
        $this->assertSame('my-gallery-image', $image->slug);
        $this->assertTrue((bool) $image->is_published);
        Storage::disk('public')->assertExists($image->file);

        $this->get(route('images.index'))
            ->assertOk()
            ->assertSee('Image uploaded successfully.')
            ->assertSee($image->permalink(), false);
    }

    public function test_upload_without_an_image_returns_a_file_validation_error(): void
    {
        $this->from(route('images.create'))
            ->post(route('images.store'), ['title' => 'Missing image'])
            ->assertRedirect(route('images.create'))
            ->assertSessionHasErrors('file');
    }
}
