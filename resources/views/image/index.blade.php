<x-layout title="My gallery">
    <div class="container-fluid gallery-page mt-4">
        <div class="gallery-heading">
            <div>
                <p class="gallery-eyebrow">VISORA GALLERY</p>
                <h1>My Visora collection</h1>
                <p class="text-muted mb-0">Manage your uploaded photos and share new moments with the Visora community.</p>
            </div>
            <a href="{{ route('images.create') }}" class="btn btn-primary app-upload-button">
                <x-icon src="upload.svg" alt="" width="18" height="18" class="me-2" />
                <span>Upload image</span>
            </a>
        </div>

        @if ($message = session('message'))
            <x-alert type="success" dismissible>
                {{ $message }}
            </x-alert>
        @endif

        @if ($images->isEmpty())
            <div class="card form-card mt-4">
                <div class="card-body text-center py-5">
                    <h2 class="h4">Your gallery is ready</h2>
                    <p class="text-muted">Upload your first image to start building your Visora collection.</p>
                    <a href="{{ route('images.create') }}" class="btn btn-primary">Upload an image</a>
                </div>
            </div>
        @else
            <div class="gallery-grid">
                @foreach ($images as $image)
                    <div class="gallery-item">
                        <article class="card gallery-card">
                            <a href="{{ $image->permalink() }}">
                                <img src="{{ $image->fileUrl() }}" alt="{{ $image->title }}" class="card-img-top">
                            </a>

                            @canany(['update', 'delete'], $image)
                                <div class="photo-buttons d-flex gap-2">
                                    @can('update', $image)
                                        <a class="btn btn-sm btn-info text-white" href="{{ $image->route('edit') }}">Edit</a>
                                    @endcan
                                    @can('delete', $image)
                                        <x-form action="{{ $image->route('destroy') }}" method="DELETE">
                                            <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Are you sure you want to delete this image?')">
                                                Delete
                                            </button>
                                        </x-form>
                                    @endcan
                                </div>
                            @endcanany
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $images->links() }}
            </div>
        @endif
    </div>
</x-layout>