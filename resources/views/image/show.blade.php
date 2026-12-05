<h1>{{ $image->title }}</h1>
<p>View this image from the gallery.</p>
<img src="{{ $image->fileUrl() }}" alt="{{ $image->title }}">
