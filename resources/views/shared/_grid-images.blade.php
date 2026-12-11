<div class="row" data-masonry='{"percentPosition": true }'>
    @foreach ($images as $image)
        <div class="col-sm-6 col-lg-4 mb-4">
            <article class="card gallery-card">
                <a href="{{ $image->permalink() }}">
                    <img src="{{ $image->fileUrl() }}" alt="{{ $image->title }}" class="card-img-top">
                </a>
            </article>
        </div>
    @endforeach
</div>
{{ $images->links() }}