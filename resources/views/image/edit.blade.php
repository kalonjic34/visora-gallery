<x-layout title="Edit image">
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-6 col-lg-5 offset-md-3 offset-lg-0 mx-lg-auto">
                <div class="card form-card">
                    <div class="card-header">Edit image details</div>

                    <div class="card-body">
                        <h1 class="h3">Update your photo</h1>
                        <p class="text-muted">Change the title or keep the current one.</p>

                        <x-form action="{{ $image->route('update') }}" method="PUT">
                            <div class="mb-4">
                                <img src="{{ $image->fileUrl() }}" alt="{{ $image->title }}" class="img-fluid">
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="title">Title</label>
                                <input class="form-control @error('title') is-invalid @enderror" id="title" name="title" type="text" value="{{ old('title', $image->title) }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary">Save changes</button>
                                <a href="{{ route('images.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </x-form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
