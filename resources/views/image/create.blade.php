<h1>Add to the gallery</h1>
<p>Choose an image and give it a title.</p>

<form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div>
        <label for="file">Image file</label>
        <input id="file" name="file" type="file" accept="image/*" required>
        @error('file')
            <div>{{ $message }}</div>
        @enderror
    </div>
    <div>
        <label for="title">Title (optional)</label>
        <input id="title" name="title" type="text" value="{{ old('title') }}">
        @error('title')
            <div>{{ $message }}</div>
        @enderror
    </div>
    <button type="submit">Upload image</button>
</form>
