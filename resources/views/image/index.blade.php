<h1>The gallery</h1>
<p>A collection of images worth keeping.</p>
<a href="{{ route('images.create') }}">Add an image</a>

@if ($message = session('message'))
    <div>{{ $message }}</div>
@endif

@foreach ($images as $image)
    <div>
        <a href="{{ $image->permalink() }}"><img src="{{ $image->fileUrl() }}" alt="{{ $image->title }}" width="300"></a>
        <div>
            <a href="{{ $image->route('edit') }}">Edit</a>
            <form action="{{ $image->route('destroy') }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Remove this image from the gallery?')">Remove</button>
            </form>
        </div>
    </div>
@endforeach