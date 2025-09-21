@foreach($blogs as $blog)
    <div class="splide__slide">
        @include('include.blog_card', ['type' => $blog->blogCategory, 'blog' => $blog])
    </div>
@endforeach
