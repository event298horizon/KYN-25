@extends('layout.mainlayout')
@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">
@endsection
@section('main')

    {{-- {!! $blogs->blogDetailSchema !!} --}}

    <style>
        #image-slider {
            max-width: 90%;
            margin: 0 auto;
            position: relative;
            /* Important to position arrows relative to the container */
        }

        @media (min-width: 992px) {
            #image-slider {
                height: auto;
                /* height: 80vh; */
            }
        }

        /* .padding-top {
            padding-top: 100px;
        }

        @media (max-width: 992px) {

            .padding-top {
                padding-top: 60px;
            }
        }
 */

        .splide__slide {
            /* padding-top: 100px !important; */
        }

        .splide__arrow {
            background-color: var(--white) !important;
            color: var(--darkYellow) !important;
            border: 1px solid var(--darkYellow) !important;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .splide__arrow:hover {
            background-color: var(--yellow) !important;
        }

        .splide__arrow:active {
            background-color: var(--yellow) !important;
        }

        .splide__arrow--prev {
            position: absolute;
            top: 50%;
            left: -50px;
            /* Move arrow outside the container */
            transform: translateY(-50%);
        }

        .splide__arrow--next {
            position: absolute;
            top: 50%;
            right: -50px;
            /* Move arrow outside the container */
            transform: translateY(-50%);
        }

        .splide__pagination__page.is-active {
            background-color: #007bff !important;
        }

        .splide__arrows .splide__arrows--ltr {
            height: 100% !important;
        }

        .splide__track .splide__track--loop {
            height: 100% !important;
        }

        .splide__track--ltr {
            height: 100% !important;
        }

        .splide__track--draggable {
            height: 100% !important;
        }

        .splide__slide .is-active .splide__slide--clone {
            height: 100% !important;
        }
    </style>
    <style>
        .blogPageSlider {
            width: 100%;
            height: 100%;
        }

        .blogPageSliderContainer {
            width: 100%;
            height: 100%;
        }

        .blogPageSliderImg {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url('{{ asset('assets/images/websiteImages/blogPage/blogPageSliderBG.jpg') }}');
            background-size: contain;
            background-position: center center;
            background-repeat: no-repeat;
        }

        .blogPageSliderBannerImg {
            /* width: 90% !important; */
            height: 100% !important;
            border-radius: 8px;
            object-fit: cover;
        }

        .blogPageContent {
            width: 80%;
            height: 100%;
            display: flex;
            justify-content: start;
            align-items: center;
        }

        .blogPageSliderContent {
            justify-content: start;
        }

        .blogPageSliderTitle {
            font-family: poppinsMedium;
            font-size: clamp(2.2rem, 3vw, 4rem);
            color: var(--lightBlack);
            font-weight: 600;
            text-align: start;
        }

        .blogPageSliderDesc {
            font-family: poppinsLight;
            font-size: clamp(1.2rem, 1.5vw, 1.6rem) !important;
            color: var(--descBlack);
            font-weight: 100;
            text-align: start;
        }

        .blogPageSliderBtnContainer {
            display: flex;
        }

        @media (max-width: 1300px) {
            .splide__arrow--prev {
                top: 50%;
                left: -30px;
            }

            .splide__arrow--next {
                top: 50%;
                right: -30px;
            }
        }

        @media (max-width: 769px) {

            .splide__slide {
                /* padding-top: 60px !important; */
            }

            .blogPageSliderBannerImg {
                /* width: calc(55vw + 2rem) !important; */
                height: calc(50vw + 1rem) !important;
            }

            .splide__arrow--prev {
                top: 30%;
                left: 0;
            }

            .splide__arrow--next {
                top: 30%;
                right: 0;
            }


            .blogPageSliderTitle {
                margin-top: 40px;
                text-align: center;
            }

            .blogPageSliderDesc {
                text-align: center;
            }

            .themeBtn {
                width: 100%;
            }

            .blogPageContent {
                width: 100%;
            }
        }

        @media (max-width: 450px) {
            .splide__arrow--prev {
                top: 20%;
                left: 0;
            }

            .splide__arrow--next {
                top: 20%;
                right: 0;
            }
        }

        .blogDetalDesc p span {
            color: gray !important;
        }

        .themeBtn {
            background-color: #fdd831;
            box-shadow: 0 0 1px 1px #e6c32a;
            color: #5a4a06;
            white-space: nowrap;
        }
    </style>

    <main class="section">
        <div class="container">
            <div class="section-padding">

                @if ($Latestblogs->count() > 0)
                    <div class="splide " id="image-slider">
                        <div class="splide__track">
                            <ul class="splide__list">
                                {{-- @foreach ($blogs->take(3) as $blog) --}}
                                @foreach ($Latestblogs as $blog)
                                    <li class="splide__slide">
                                        <div class="blogPageSlider">
                                            <div class="blogPageSliderContainer">
                                                <div class="row m-0 h-100">
                                                    <div class="col-md-6">
                                                        <div class="blogPageSliderImg mb-5">
                                                            <img class="blogPageSliderBannerImg w-100"
                                                                src="{{ $blog->blogImage ?? asset('assets/images/websiteImages/homePage/updateSliderBannerImg1.png') }}"
                                                                alt="{{ $blog->blogImgTitle ?? 'Blog Image' }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="blogPageContent">
                                                            <div class="blogPageSliderContent">
                                                                <h2 class="secondaryTitle">
                                                                    {{ $blog->blogTitle ?? 'Default Blog Title' }}</h2>
                                                                <div class="primaryText py-3 text-secondary blogDetalDesc">
                                                                    {!! Str::limit($blog->blogDescription, 400, '...') !!}
                                                                </div>
                                                                <div class="blogPageSliderBtnContainer pt-4">
                                                                    <a href="{{ route('BlogDetails', $blog->blogSKU) }}"
                                                                        class="themeBtn btn primaryText">Read More</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

            </div>
        </div>



        <style>
            .blogsSecHeadingContainer {
                padding: 30px 0;
                width: 40%;
                margin: auto;
                padding-top: 150px;
            }

            .blogsMainHead {
                font-family: poppinsBold;
                font-size: clamp(2.3rem, 2.5vw, 3rem);
                color: var(--black);
                font-weight: 600;
            }

            .blogsMainSpcHead {
                font-family: gloria;
                color: var(--yellow);
            }

            .blogsMainDesc {
                font-family: poppinsLight;
                font-size: clamp(1.2rem, 1.5vw, 1.6rem);
                font-weight: 400 !important;
                color: var(--descBlack);
            }

            @media (max-width: 769px) {
                .blogsSecHeadingContainer {
                    width: 90%;
                }
            }
        </style>
        <div class="section-padding  mt-5">
            <h2 class="mb-2 mb-md-0 secondaryTitle text-sm-center m-0 fw-600">Recent Blogs
            </h2>
            <p class="primaryText mb-md-5 text-sm-center text-secondary mb-4 lh-125">If you’re looking for positive stories
                of change that will make your
                day,
                you’ve come to the right place!</p>

            <style>
                .blogsCards {
                    background-color: var(--white);
                    border-radius: 10px;
                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                    border-bottom: 5px solid var(--yellow);
                    padding: 20px;
                }

                .blogsCardTitle {
                    font-family: poppinsMedium;
                    font-size: 2rem;
                    color: var(--black);
                    font-weight: 500;
                }

                .blogsCardPublishdate {
                    font-family: poppinsMedium;
                    font-size: 14px;
                    color: var(--lightBlack);
                    font-weight: 500;
                }

                .blogsCardSpcPublish {
                    font-family: poppinsBold !important;
                    color: var(--yellow);
                }

                .blogsCardDesc {
                    font-family: poppinsLight;
                    font-size: 13px;
                    color: var(--descBlack);
                    font-weight: 300;
                }

                .blogsCardBannerImg {
                    width: 100%;
                    height: 90%;
                    object-fit: cover;
                }

                .blogDetailLeftContainer {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                }

                .blogDetailRightContainer {
                    display: flex;
                    /* justify-content: center; */
                    align-items: center;
                }

                @media (max-width: 992px) {
                    .blogsCardTitle {
                        margin-top: 20px;
                    }
                }

                @media (max-width: 769px) {

                    .blogsCardBannerImg {
                        height: 90%;
                        border-radius: 10px;
                    }

                    .blogsCardTitle {
                        margin-top: 20px;
                        text-align: center;
                    }

                    .blogsCardDesc {
                        text-align: center;
                    }

                    .blogsCardPublishdate {
                        text-align: center;
                        font-size: 12px;
                    }

                    .blogsCardSpcPublish {
                        font-size: 12px;
                        text-align: center;
                    }

                    .blogsCards {
                        padding: 10px;
                    }

                    .themeBtn {
                        width: 100%;
                    }
                }

                .blogsCardDesc *{
                    color: var(--black-offset-1) !important;
                    font-size: var(--fs-secondary-text) !important;
                }
            </style>

            <div class="container">
                <div class="row mt-4">
                    @foreach ($blogs as $blog)
                        <div class="col-md-6 mb-4 p-3">
                            <div class="blogsCards">
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-6">
                                        <div class="blogDetailLeftContainer mb-3">
                                            <img src="{{ $blog->blogImage ?? asset('assets/images/websiteImages/homePage/updateSliderBannerImg1.png') }}"
                                                alt="{{ $blog->blogImgTitle ?? 'Blog Image' }}"
                                                class="blogsCardBannerImg rounded">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-12 col-lg-6 blogDetailRightContainer">
                                        <div class="secondaryText black_offset_clr_1">
                                            <div>
                                                <h3 class="secondaryTitle2 mb-4 fw-500 text-dark">
                                                    {{ $blog->blogTitle ?? 'Default Blog Title' }}</h3>
                                            </div>
                                            <div class="">
                                                <h4 class="fw-normal lh-sm mb-0 ">Published on
                                                    <span class="">{{ date('d-M-Y', $blog->blogCreatedTime) }}</span>
                                                </h4>
                                            </div>
                                            <div class="py-3 blogsCardDesc">
                                               {!! Str::limit($blog->blogDescription, 96, '...') !!}
                                            </div>
                                            <div class="">
                                                <a href="{{ route('BlogDetails', $blog->blogSKU) }}"
                                                    class="themeBtn btn secondaryText">Read
                                                    more</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </main>
@endsection
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Splide('#image-slider', {
                type: 'loop', // Enables infinite looping
                perPage: 1, // Number of slides to show per page
                perMove: 1, // Number of slides to move on navigation
                autoplay: false, // Automatically play the slides
                interval: 3000, // Time between slide transitions (ms)
                pauseOnHover: true, // Pause autoplay when the user hovers
                arrows: true, // Show next/prev arrows
                pagination: false, // Show pagination dots
                speed: 1000, // Speed of the transition
                breakpoints: {
                    1024: {
                        perPage: 1
                    }, // 2 slides per view for tablets
                    768: {
                        perPage: 1
                    }, // 1 slide per view for mobile devices
                }
            }).mount();
        });
    </script>
@endsection
