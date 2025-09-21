@extends('layout.mainlayout')
@section('title', $blog->blogMetaTitle)
@section('description', $blog->blogMetaDescription)
@section('keywords', $blog->blogMetaKeywords)
@section('main')

    <style>
        .shareBtn {
            line-height: 32px;
            height: 32px;
            min-width: 120px;
            border-radius: 4px;
        }

        .shareBtn.btn_blue {
            background-color: #0176b5 !important;
        }

        .blogDescription * {
            font-size: var(--fs-primary-text-1) !important;
            font-weight: 400 !important;
            color: var(--black-offset-2) !important;
        }
        .blogLongDescription * {
            font-size: var(--fs-primary-text-1) !important;
            font-weight: 400 !important;
            color: var(--black-offset-2) !important;
        }
        .blogLongDescription h1, .blogLongDescription h2, .blogLongDescription h3, .blogLongDescription h4, .blogLongDescription h5, .blogLongDescription h6 {
            font-size: var(--fs-secondary-title-2) !important;
            color: var(--black-offset-clr) !important ;
            font-weight: 500 !important;
        }
        .blogLongDescription h1, .blogLongDescription h2, .blogLongDescription h3{
            margin-top: 3.25em !important;
        }

        .blogLongDescription h4, .blogLongDescription h5, .blogLongDescription h6 {
            font-size: var(--fs-primary-text) !important;
            margin-top: 1em !important;
        }

        .blogImage img{
            max-width: 100%;
            height: auto;
        }
        @media all and (max-width: 567px) {
            .shareBtn {
                min-width: 40px;
            }
        }

    </style>
    <section class="section">
        <div class="container">
            <div class="section-padding">
                <div class="row m-0">
                    <div class="col-12 text-center">
                        {{-- <div class="overflow-hidden rounded-4 image_container mb-lg-4 mb-3">
                            <img src="{{ $blog->blogImage }}" alt="{{ $blog->blogImgAlt }}" title="{{ $blog->blogImgTitle }}">
                        </div> --}}
                        <h1 class="mainTitle fw-600">{{ $blog->blogTitle }}</h1>
                        <span class="primaryText fw-500">Published on <span
                                class="primary_clr">{{ date('d-M-Y h:i A', $blog->blogCreatedTime) }}</span></span>
                        <span class="primaryText fw-500 ms-5">Category: <span
                                class="primary_clr">{{ $blog->blogsCategory_name }}</span></span>
                        {{-- <div class="blogDescription">
                            <p class="primaryText black_offset_clr_1">{!! $blog->blogDescription !!}</p>
                        </div> --}}

                        <div class="shareIcons d-flex justify-content-center gap-2 mb-5 flex-wrap secondaryText my-4">

                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}"
                                class="d-flex align-items-center justify-content-center gap-3 px-2 shareBtn text-decoration-none btn_blue"
                                target="_blank" aria-label="Share on Facebook">
                                <div class="anchor text-white"> <i class="fa-brands fa-facebook "></i></div>
                                <p class="m-0 text-white d-none d-sm-block">Share</p>
                            </a>
                            <a href="https://twitter.com/intent/tweet?text=Check%20out%20this%20page%20{{ url()->current() }}"
                                class="d-flex align-items-center justify-content-center gap-3 bg-dark px-2 shareBtn text-decoration-none"
                                target="_blank" aria-label="Share on Twitter">
                                <div class="anchor text-white"> <i class="fa-brands fa-x-twitter"></i> </div>
                                <p class="m-0 text-white d-none d-sm-block">Tweet</p>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ url()->current() }}"
                                target="_blank" aria-label="Share on linkedin"
                                class="d-flex align-items-center justify-content-center gap-3 px-2 shareBtn text-decoration-none btn_blue">
                                <div class="anchor text-white"> <i class="fa-brands fa-linkedin"></i> </div>
                                <p class="m-0 text-white d-none d-sm-block">Share</p>
                            </a>
                            <a href="whatsapp://send?text={{ url()->current() }}" data-action="share/whatsapp/share"
                                target="_blank" aria-label="Share on whatsapp"
                                class="d-flex align-items-center justify-content-center gap-3 bg-success px-2 shareBtn text-decoration-none ">
                                <div class="anchor text-white"> <i class="fa-brands fa-whatsapp"></i></div>
                                <p class="m-0 text-white d-none d-sm-block">Share</p>
                            </a>
                            <a href="mailto:?subject=I wanted you to see this site&amp;body=Check out this site {{ url()->current() }}"
                                title="Share by Email" aria-label="Share on mail"
                                class="d-flex align-items-center justify-content-center gap-3 bg-secondary px-2 shareBtn text-decoration-none">
                                <div class="anchor text-white"> <i class="fa-solid fa-envelope"></i></div>
                                <p class="m-0 text-white d-none d-sm-block">Share</p>
                            </a>
                        </div>
                        <div class="img-fluid my-md-5 my-4 blogImage">
                            <picture>
                                @if (isset($blog->blogImageMobile))
                                    <source media="(max-width:769px)"
                                        srcset="{{ asset($blog->blogImageMobile == '' ? $blog->blogImage : $blog->blogImageMobile) }}">
                                @endif
                                <img class="" width="690" height="450" src="{{ asset($blog->blogImage) }}"
                                    alt="{{ $blog->blogImgAlt }}" title="{{ $blog->blogImgTitle }}"
                                    class="rounded responsive-image">
                            </picture>
                        </div>
                    </div>

                    <div class=" col-md-11 mx-auto blogDescription primaryText1 black_offset_clr_2">
                        {!! $blog->blogDescription !!}
                    </div>

                    <div class="col-md-11 mx-auto blogLongDescription primaryText1 black_offset_clr_2  py-2 py-md-3">
                        <div style="text-align: justify">{!! $blog->blogContent !!}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
