<h1>Update image details</h1>
<p>Change the title or keep it as it is.</p>

<form action="{{ $image->route('update') }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <img src="{{ $image->fileUrl() }}" alt="{{ $image->title }}" width="400">
    </div>
    <div>
        <label for="title">Image title</label>
        <input id="title" name="title" type="text" value="{{ old('title', $image->title) }}">
        @error('title')
            <div>{{ $message }}</div>
        @enderror
    </div>
    <button type="submit">Save changes</button>
</form>
