<?php

namespace App\Http\Requests;

use App\Models\Image;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use RuntimeException;

class ImageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if($this->method()=='PUT'){
            return[
                'title'=>'required'
            ];
        }
        return [
            'file' => $this->isMethod('post') ? 'required|image' : 'nullable|image',
            'title' => 'nullable|string|max:255',
        ];
    }

    public function get_data(): array
    {
        $file = $this->file('file');
        $image = $this->route('image');
        $title = $this->validated('title');

        if ($title === null || $title === '') {
            if ($image instanceof Image) {
                $title = $image->title ?: pathinfo($image->file, PATHINFO_FILENAME);
            } elseif ($file) {
                $title = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            } else {
                throw new RuntimeException('An image file is required.');
            }
        }

        $data = [
            'title' => $title,
            'file' => $image instanceof Image ? $image->file : null,
            'dimension' => $image instanceof Image ? $image->dimension : null,
            'user_id' => $image instanceof Image ? $image->user_id : null,
            'is_published' => $image instanceof Image ? $image->is_published : true,
        ];

        if ($file) {
            $path = $file->store(Image::makeDirectory(), 'public');

            if ($path === false) {
                throw new RuntimeException('The uploaded image could not be stored.');
            }

            $data['file'] = $path;
            $data['dimension'] = Image::getDimension($path);
        } elseif (! ($image instanceof Image)) {
            throw new RuntimeException('An image file is required.');
        }

        $data['slug'] = $this->get_slug($title, $image instanceof Image ? $image : null);

        return $data;


    }

    protected function get_slug(string $title, ?Image $ignore = null): string
    {
        $baseSlug = Str::slug($title) ?: 'image';
        $slug = $baseSlug;
        $suffix = 1;

        while (Image::where('slug', $slug)
            ->when($ignore, fn ($query) => $query->where('id', '!=', $ignore->id))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        return $slug;
    }
}


