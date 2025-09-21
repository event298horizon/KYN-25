<style>
    .blogDescription * {
        font-size: var(--fs-secondary-text-1) !important;
    }
</style>
<div class="product_card border border-secondary border-1 shadow p-4 rounded-4 mx-md-3 position-relative">
    <a href="{{route('BlogDetails',$blog->blogSKU)}}" class="text-decoration-none text-dark">
        @if (isset($type))
            <div
                class="bg_primary_clr rounded-4 text-white px-2 py-1 lh-1.5 position-absolute end-0 top-0 m-4 d-flex align-items-center">
                <p class="m-0 secondaryText1">{{ $type }}</p>
            </div>
        @endif
        <div class="overflow-hidden rounded-4 image_container mb-lg-4 mb-3">
            <img src="{{ $blog->blogImage }}" alt="{{ $blog->blogImgAlt }}" title="{{ $blog->blogImgTitle }}">
        </div>
        <div>
            <h3 class="secondaryTitle1 mb-3">{{ $blog->blogTitle }}</h3>
            <div class="blogDescription">
                <p class="secondaryText1">{{ Str::words(strip_tags($blog->blogDescription), 25) }}</p>
            </div>
            <div>
                <span class="smallText primary_clr" >Read More <i class="fa-solid fa-arrow-right-long"></i></span>
            </div>
        </div>
    </a>
</div>
