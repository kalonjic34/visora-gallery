<x-layout title="discover free images ">
        <div class="container-fluid gallery-page mt-4">
            <div class="gallery-heading">
                <div>
                    <p class="gallery-eyebrow">VISORA GALLERY</p>
                    <h1>Find your next favorite image</h1>
                    <p class="text-muted mb-0">A growing collection of photos shared by creators.</p>
                </div>
            </div>
            @if ($message=session('message'))
                <x-alert type="success" dismissable>
                    {{ $component->icon() }}
                    {{ $message }}
                </x-alert>
            @endif
        <div class="gallery-grid">
            @foreach ($images as $image)
            <div class="gallery-item">
                <div class="card gallery-card">
                    <a href="{{ $image->permalink() }}"><img src="{{ $image->fileUrl() }}" alt="{{ $image->title }}" class="card-img-top"></a>

                    <div class="photo-buttons">
                               <div>
            <a class="btn btn-sm btn-info me-2" href="{{ $image->route('edit') }}">Edit</a>
            <x-form action="{{ $image->route('destroy') }}" method="DELETE">

                <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Remove this image from the gallery?')">Remove</button>
            </x-form>
        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
            {{ $images->links() }}
    </div>

</x-layout>