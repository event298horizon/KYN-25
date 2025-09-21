@extends('layout.mainlayout')
@php
    $Meta = DB::table('metaDetails')->first();
@endphp
@section('title', $Meta->metaTitleBlog)
@section('meta-description', $Meta->metaDescBlog)
@section('keywords', $Meta->metaKeywordsBlog)
@section('main')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@latest/dist/css/splide.min.css">


    @php

        $lang = Session()->get('lang') ?? 'en';
        // $Blogg = DB::table('blogs')->where('blogStatus', 0)->first();

        // $BlogBulk = DB::table('blogs')->where('blogStatus', 0)->paginate(3);

        // $BlogRecent = DB::table('blogs')->where('blogStatus', 0)->get();

    @endphp

    <style>
        .blog_container {
            width: 78%;
            margin: 0 auto;
        }

        .blog_container img {
            width: 100%;
            height: 100%;
        }

        .blog_content_section {
            display: flex;
            justify-content: start;
            align-items: center;
            height: 100%;
        }

        .blog_content_section h1 {
            font-family: Archivo_Medium;
            font-size: clamp(2.2rem, 2vw, 2.4rem);
            font-weight: bold;
            text-transform: uppercase;
            color: #333;
        }

        .blog_content_section p {
            font-family: Archivo_Regular;
            font-size: clamp(1.6rem, 2vw, 1.8rem);
            color: #333;
        }

        .blog_content_section a {
            font-family: Archivo_Regular;
            font-size: clamp(1.3rem, 2vw, 1.4rem);
            background-color: var(--black);
            color: var(--white);
            text-decoration: none;
            text-align: center;
            padding: 10px 30px;
            margin-top: 20px;
            display: inline-block;
            width: 80%;
        }

        .blog_stories_section {
            width: 72%;
            margin: 0 auto;
        }

        .blog_story_card {
            background-color: var(--baby_pink);
            min-height: 300px;
        }

        .blog_story_card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
        }

        .blog_story_card div span {
            font-family: Archivo_Regular;
            font-size: clamp(1.1rem, 2vw, 1.2rem);
            color: #757575;
        }

        .blog_story_card h2 {
            font-family: Archivo_Medium;
            font-size: clamp(1.6rem, 2vw, 2.0rem);
            color: var(--black);
        }

        .blog_story_card div a {
            font-family: Archivo_Bold;
            font-size: clamp(1.1rem, 2vw, 1.2rem);
            color: var(--black);
            text-decoration: underline;
            margin-top: 40px;
        }

        @media (max-width: 992px) {
            .blog_container {
                width: 95%;
            }

            .blog_stories_section {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .blog_content_section h1 {
                text-align: center;
            }

            .blog_content_section p {
                text-align: center;
            }

            .alignmenta {
                display: flex;
                justify-content: center;
                align-items: center;
            }
        }

        .bbBlogImg{
            max-height: 400px;
        }

        .bbBlogImg img{
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>

    <div class="blog_container py-5 mb-5">
        @foreach ($latestBlog as $Blogg)
            <div class="row m-0">
                <div class="col-md-6 bbBlogImg">
                    <img src="{{ $Blogg->blogImages }}" alt="{{ $Blogg->blogTitles }}" class="">
                </div>
                <div class="col-md-6 mt-5 mt-md-0">
                    <div class="blog_content_section px-0 px-md-5">
                        <div>
                            <h1 class="">
                                {{ $Blogg->blogTitles }}
                            </h1>
                            <p class="py-1 py-md-2">
                                {!! $Blogg->blogDescriptions !!}
                            </p>
                            <div class="alignmenta">
                                <a href="{{ route('BlogDetails', $Blogg->blogSKU) }}" class="">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="theme_heading pt-5">

        @if ($lang == 'en')
            Our Stories
        @else
            قصصنا
        @endif

    </div>

    <div class="blog_stories_section">
        <div class="row m-0">
            @foreach ($nextThreeBlogs as $blogs)
                <div class="col-md-4 gap-4 d-flex mt-5 mt-md-0">
                    {{-- <a href="{{ $blogs->blogSKU }}"> --}}
                    <div class="blog_story_card p-4 d-flex flex-column h-100 w-100">
                        <img src="{{ $blogs->blogImages }}" alt="{{ $blogs->blogImgAlts }}" class="img-fluid">
                        <div class="py-3 d-flex justify-content-between">
                            <span>
                                {{ date('M d, Y', (int) $blogs->blogCreatedTime) }}
                            </span>
                            <span>
                                {{ $blogs->blogKeywordss }}
                            </span>
                        </div>
                        <h2 class="flex-grow-1">
                            {{ $blogs->blogTitles }}
                        </h2>
                        <div class="pt-4">
                            <a href="{{ route('BlogDetails', $blogs->blogSKU) }}">
                                @if ($lang == 'en')
                                    Read More
                                @else
                                    اقرأ المزيد
                                @endif
                            </a>
                        </div>
                    </div>
                    {{-- </a> --}}
                </div>
            @endforeach
        </div>
    </div>

    <style>
        .blog_catg_cards {
            width: 75%;
            margin: 0 auto;
        }

        @media (max-width: 992px) {
            .blog_catg_cards {
                width: 95%;
            }
        }
    </style>
    <style>
        /* Adjust Pagination Style */
        .splide__pagination {
            bottom: -20px;
        }

        .splide__pagination__page {
            background: var(--brown);
            width: 10px;
            height: 10px;
            opacity: 0.5;
        }

        .splide__pagination__page.is-active {
            opacity: 1;
            background: #007bff;
        }

        /* Container for each blog card */
        .blogs_category_card {
            position: relative;
            /* border-radius: 10px; */
            overflow: hidden;
            text-align: left;
            height: 100%;
        }

        /* Image styling */
        .blog_image {
            width: 400px;
            height: 300px;
            /* Adjust for uniform image size */
            object-fit: cover;
            display: block;
        }

        /* Dark gradient overlay */
        .blogs_category_card::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent);
        }

        /* Overlay content (Title & Description) */
        .overlay_content {
            position: absolute;
            bottom: 20px;
            left: 20px;
            color: white;
            z-index: 2;
        }

        .blog_title {
            font-size: clamp(1.5rem, 2vw, 1.6rem);
            font-weight: bold;
            font-family: Archivo_Medium;
        }

        .blog_description p {
            font-size: clamp(1.2rem, 2vw, 1.2rem);
            margin-top: 10px !important;
            /* opacity: 0.9; */
            max-width: 90%;
            background-color: transparent !important;
            color: var(--white) !important;
        }

        .blog_description p span {
            font-size: clamp(1.2rem, 2vw, 1.2rem);
            margin-top: 10px !important;
            /* opacity: 0.9; */
            max-width: 90%;
            color: var(--white) !important;
            background-color: transparent !important;
        }
    </style>

    <div class="py-5 new_section" style="margin-top: 50px;">
        <div class="theme_heading mb-3 lh-110 new_section">
            Where Love Meets Luxury
        </div>
        <div class="theme_desc primaryText1">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda, minus asperiores! Nemo natus corporis
        </div>

        <div class="blog_catg_cards py-5">
            <section id="blogs_category_card_slider" class="splide" aria-label="Blog Category Slider">
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach ($remainingBlogs as $recent)
                            <li class="splide__slide">
                                <div class="blogs_category_card">
                                    <img src="{{ $recent->blogImages }}" alt="{{ $recent->blogImgAlts }}"
                                        class="blog_image">
                                    <div class="overlay_content">
                                        <h3 class="blog_title">{{ $recent->blogTitles }}</h3>
                                        <div class="blog_description">{!! Str::limit($recent->blogDescriptions, 100) !!}</div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        </div>

    </div>

    <!-- Splide.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@latest/dist/js/splide.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Splide('#blogs_category_card_slider', {
                type: 'slide',
                perPage: 4,
                perMove: 1,
                gap: '20px',
                pagination: false,
                arrows: false,
                speed: 600,
                breakpoints: {
                    1250: {
                        perPage: 3,
                        pagination: true

                    },
                    1024: {
                        perPage: 2
                    },
                    768: {
                        perPage: 1
                    }
                }
            }).mount();
        });
    </script>
@endsection
