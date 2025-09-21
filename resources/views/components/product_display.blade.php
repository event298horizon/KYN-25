<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.3/dist/css/splide.min.css">
<link rel="stylesheet" href="{{asset('assets/styles/pages/product_card.css')}}?v={{ time() }}">
<style>
    .nav-pills .nav-link {
        color: var(--brown);
        /* font-family: Archivo_Bold; */
        /* font-size: 1.4rem; */
        text-transform: uppercase;
        padding: 8px 20px;
        border-bottom-left-radius: 0px;
        border-bottom-right-radius: 0px;
    }

    .nav-pills .nav-link.active {
        color: var(--black);
        background-color: transparent !important;
        border-bottom: 2px solid var(--brown) !important;
        border-bottom-left-radius: 0px;
        border-bottom-right-radius: 0px;
    }

    .tab-content {
        margin-top: 20px;
        padding: 20px;
    }

    /* .sandy_product_card_container section_container {
        width: 80%;
        margin: 0 auto;
    } */
</style>

{{-- product cards splide js style code  --}}
<style>
    .sandy_ctg_prod_container {
        max-width: 100%;
        margin: auto;
        position: relative;
    }

    /* Splide Arrows - Positioned Outside */
    .sandy_ctg_prod_slider .splide__arrows {
        position: absolute;
        width: 100%;
        top: 50%;
        left: 0;
        transform: translateY(-50%);
        display: flex;
        justify-content: space-between;
        pointer-events: none;
    }

    .sandy_ctg_prod_slider .splide__arrow {
        background-color: transparent !important;
        color: var(--black);
        border: 1px solid var(--black);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        font-size: 18px;
        pointer-events: auto;
    }

    .sandy_ctg_prod_slider .splide__arrow--prev {
        left: -70px;
    }

    .sandy_ctg_prod_slider .splide__arrow--next {
        right: -70px;
    }

    /* Hide arrows below 1200px */
    @media (max-width: 1200px) {
        .sandy_ctg_prod_slider .splide__arrows {
            display: none;
        }
    }

    /* Product Card Styling */
    .sandy_ctg_prod_card {
        background-color: var(--baby_pink);
        padding: 12px;
    }

    /* Splide Pagination */
    .sandy_ctg_prod_slider .splide__pagination {
        margin-top: 15px;
        left: 0;
        padding: 0 1em;
        position: absolute;
        right: 0;
        z-index: 1;
    }

    .splide .splide__pagination {
        bottom: -5em !important;

    }

    .sandy_ctg_prod_slider .splide__pagination .splide__pagination__page {
        background: var(--black);
        width: 8px;
        height: 8px;
    }
</style>


{{-- product card designing  --}}


<div class="section_container pb-5">

    <!-- Bootstrap Pills Navigation -->
    <ul class="nav nav-pills justify-content-center mb-3 row m-0 " id="categoryTabs">
        @foreach ($genders as $index=>$gender)
        <li class="nav-item col-4 text-center px-0">
            <a class="nav-link border-bottom secondaryText {{$index == 0 ? 'active' : ''}}" data-bs-toggle="pill" href="#{{$gender->name}}">{{$gender->name}}</a>
        </li>
        @endforeach
        {{-- <li class="nav-item col-4 text-center px-0">
            <a class="nav-link border-bottom" data-bs-toggle="pill" href="#sampleSets">{{ $lang == 'en' ? 'Women' : 'نحيف' }}</a>
        </li>
        <li class="nav-item col-4 text-center ps-0">
            <a class="nav-link border-bottom" data-bs-toggle="pill" href="#bathBody">{{ $lang == 'en' ? 'Unisex' : 'للجنسين' }}</a>
        </li> --}}
    </ul>

    <!-- Tab Content -->
{{-- @dd($products[0]) --}}

    <div class="tab-content py-md-4 py-2 px-0">
        <div id="{{$genders[0]->name}}" class="tab-pane fade show active">
            <div class="sandy_product_card_container section_container">
                <div class="sandy_ctg_prod_container">
                    <!-- Splide Slider -->
                    <div id="sandy_ctg_prod_slider" class="splide sandy_ctg_prod_slider">
                        <div class="splide__track">
                            <ul class="splide__list">
                                @include('include.products.product_cards',['products' => $products['menProducts']])
                            </ul>
                        </div>

                        <!-- Arrows Positioned Outside -->
                        <div class="splide__arrows">
                            <button class="splide__arrow splide__arrow--prev">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40"
                                    height="40" focusable="false">
                                    <path
                                        d="m15.5 0.932-4.3 4.38 14.5 14.6-14.5 14.5 4.3 4.4 14.6-14.6 4.4-4.3-4.4-4.4-14.6-14.6z">
                                    </path>
                                </svg>
                            </button>
                            <button class="splide__arrow splide__arrow--next">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40"
                                    height="40" focusable="false">
                                    <path
                                        d="m15.5 0.932-4.3 4.38 14.5 14.6-14.5 14.5 4.3 4.4 14.6-14.6 4.4-4.3-4.4-4.4-14.6-14.6z">
                                    </path>
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div id="{{$genders[1]->name}}" class="tab-pane fade">
            <div class="sandy_product_card_container section_container">
                <div class="sandy_ctg_prod_container">
                    <!-- Splide Slider -->
                    <div id="sandy_ctg_prod_slider" class="splide sandy_ctg_prod_slider">
                        <div class="splide__track">
                            <ul class="splide__list">
                                @include('include.products.product_cards',['products' => $products['womenProducts']])
                            </ul>
                        </div>

                        <!-- Arrows Positioned Outside -->
                        <div class="splide__arrows">
                            <button class="splide__arrow splide__arrow--prev">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40"
                                    height="40" focusable="false">
                                    <path
                                        d="m15.5 0.932-4.3 4.38 14.5 14.6-14.5 14.5 4.3 4.4 14.6-14.6 4.4-4.3-4.4-4.4-14.6-14.6z">
                                    </path>
                                </svg>
                            </button>
                            <button class="splide__arrow splide__arrow--next">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40"
                                    height="40" focusable="false">
                                    <path
                                        d="m15.5 0.932-4.3 4.38 14.5 14.6-14.5 14.5 4.3 4.4 14.6-14.6 4.4-4.3-4.4-4.4-14.6-14.6z">
                                    </path>
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div id="{{$genders[2]->name}}" class="tab-pane fade">
            <div class="sandy_product_card_container section_container">
                <div class="sandy_ctg_prod_container">
                    <!-- Splide Slider -->
                    <div id="sandy_ctg_prod_slider" class="splide sandy_ctg_prod_slider">
                        <div class="splide__track">
                            <ul class="splide__list">
                                @include('include.products.product_cards',['products' => $products['unisexProducts']])
                            </ul>
                        </div>

                        <!-- Arrows Positioned Outside -->
                        <div class="splide__arrows">
                            <button class="splide__arrow splide__arrow--prev">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40"
                                    height="40" focusable="false">
                                    <path
                                        d="m15.5 0.932-4.3 4.38 14.5 14.6-14.5 14.5 4.3 4.4 14.6-14.6 4.4-4.3-4.4-4.4-14.6-14.6z">
                                    </path>
                                </svg>
                            </button>
                            <button class="splide__arrow splide__arrow--next">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40"
                                    height="40" focusable="false">
                                    <path
                                        d="m15.5 0.932-4.3 4.38 14.5 14.6-14.5 14.5 4.3 4.4 14.6-14.6 4.4-4.3-4.4-4.4-14.6-14.6z">
                                    </path>
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="d-flex justify-content-center align-item-center sandy_ctg_prod_shop all mt-5 py-3 px-5">
    <a href="{{ route('CollectionsCategory', ['category' => 'all-fragnance']) }}">
        {{ $home->sec1_btn_text }}
    </a>
</div>



<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.3/dist/js/splide.min.js"></script>
<script>
    $(document).ready(function() {
        let splideElements = $('.sandy_ctg_prod_slider');
        splideElements.each(function() {
            new Splide(this, {
                perPage: 4,
                perMove: 1,
                gap: '10px',
                pagination: true,
                arrows: $(window).width() >= 1200, // Hide arrows below 1200px  
                breakpoints: {
                    1200: {
                        perPage: 3
                    },
                    992: {
                        perPage: 2
                    },
                    768: {
                        perPage: 2
                    },
                    320:{
                        perPage: 1
                    }
                }
            }).mount();
        });
    });

    // Handle resizing to hide/show arrows
    // window.addEventListener('resize', function() {
    //     let splideInstance = Splide.instances[0];
    //     if (splideInstance) {
    //         splideInstance.options = {
    //             arrows: window.innerWidth >= 1200
    //         };
    //         splideInstance.refresh();
    //     }
    // });
</script>

<script>
    window.ApiRoutes = window.ApiRoutes || {};
    window.ApiVariables = window.ApiVariables || {};

    ApiRoutes['addToCart'] = "{{ route('AddToCart') }}";

    ApiVariables['cartUrl'] = "{{ route('StripeCheckout') }}";
    ApiVariables['csrf_token'] = "{{ csrf_token() }}";
</script>
<script src="{{ asset('assets/scripts/add_to_cart.js') }}?v={{ time() }}" defer></script>