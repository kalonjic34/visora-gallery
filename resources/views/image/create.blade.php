<x-layout title="upload new image ">

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-6 col-lg-5 offset-md-3 offset-lg-0 mx-lg-auto">
                <div class="card form-card">
                    <div class="card-header">Share a photo</div>

                    <div class="card-body">
                        <h1 class="h3">Add to the gallery</h1>
                        <p class="text-muted">Choose an image and give it a title.</p>

<x-form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data">
    <div class="mb-4">
        <label class="form-label" for="file">Image file</label>
        <input class="form-control @error('file') is-invalid @enderror" id="file" name="file" type="file" accept="image/*" required>
        @error('file')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="form-text">
            You can only upload your photo in following types: jpg & png
        </div>
        @enderror
    </div >
    <div class="mb-4">
        <label class="form-label" for="title">Title (optional)</label>
        <input class="form-control @error('title') is-invalid @enderror" id="title" name="title" type="text" value="{{ old('title') }}">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Upload</button>
                <a href="{{ route('images.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
</x-form>

                </div>
            </div>

        </div>
        </div>
    </div>

</x-layout>
