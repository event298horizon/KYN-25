@extends('layout.mainlayout')
@section('title', $product->meta_title)
@section('main')
    {{-- @csrf --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- scripts file --}}

    {{-- styles file --}}
@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/styles/pages/product_card.css') }}?v={{ time() }}">

    {{-- meta tags --}}
    <style>
        .splideKitGallery .splide__slide.active,
        .splideKitGallery .splide__slide:hover {
            opacity: 1;
        }

        .splideKitGallery .splide__slide {
            opacity: 0.5;
            transition: all 0.2s;
            cursor: pointer;
            max-height: 100px;
            overflow: hidden;
        }

        .splideKitGallery .splide__slide img {
            width: 100%;
            object-fit: contain;
        }

        .galleryPreivewContainer {
            /* max-height: 405px; */
            overflow: hidden;
        }

        .galleryPreivew .img {
            width: 100%;
            object-fit: contain;

        }

        .storeDetail * {
            color: var(--black-offset-clr) !important;
        }

        .storeDetail strong {
            color: var(--black-clr) !important;
            font-weight: 500 !important;
        }

        .section1_body .image-container img {
            width: 100%;
            /* max-width: 250px; */
        }

        .section2_body .image-container img {
            width: 100%;
            /* max-width: 150px; */
        }

        .section3_body .image-container img {
            width: 100%;
            /* max-width: 250px; */
        }

        .section5 iframe {
            max-width: 100%;
        }
    </style>

@endsection

@php
    $consumerId = Session::get('consumerId');
    $lang = Session::get('lang') ?? 'en';

@endphp
<section class="section bg-light new_section">
    <div class="container">
        <div class="section-padding">
            <div class="row m-0 row-gap-4">
                <div class="col-md-6">
                    <div class="row m-0 flex-md-row-reverse galleryPreivewContainer">
                        <div class="col-md-9">
                            <div class="galleryPreivew mb-4 overflow-hidden">
                                <img src="{{ $product->product_image }}" alt="{{ $product->product_name }}">
                            </div>
                        </div>
                        {{-- Gallery for ecommerce --}}
                        <div class="col-md-3">
                            <div class="splide splideKitGallery">
                                <div class="splide__track">
                                    <ul class="splide__list h-auto align-items-center">
                                        <li class="splide__slide px-3 active">
                                            <img src="{{ $product->product_image }}" alt="">
                                        </li>
                                        @if ($product->product_image2)
                                            <li class="splide__slide px-3">
                                                <img src="{{ $product->product_image2 }}" alt="">
                                            </li>
                                        @endif
                                        @if ($product->product_image3)
                                            <li class="splide__slide px-3">
                                                <img src="{{ $product->product_image3 }}" alt="">
                                            </li>
                                        @endif
                                        @if ($product->product_image4)
                                            <li class="splide__slide px-3">
                                                <img src="{{ $product->product_image4 }}" alt="">
                                            </li>
                                        @endif
                                        @if ($product->product_image5)
                                            <li class="splide__slide px-3">
                                                <img src="{{ $product->product_image5 }}" alt="">
                                            </li>
                                        @endif
                                        {{-- <li class="splide__slide px-3">
                                                <img src="{{ asset('assets/images/perfume.jpg') }}" alt="">
                                            </li>
                                            <li class="splide__slide px-3">
                                                <img src="{{ asset('assets/images/perfume.jpg') }}" alt="">
                                            </li>
                                            <li class="splide__slide px-3">
                                                <img src="{{ asset('assets/images/perfume.jpg') }}" alt="">
                                            </li> --}}
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 ps-md-5">
                    <h1 class="primaryTitle fw-400">
                        {{ isset($product->product_name) ? $product->product_name : 'Product Name' }}</h1>
                    <div class="d-flex gap-3 align-items-center">
                        <p class="secondaryTitle2">
                            ${{ isset($product->product_offred_price) ? $product->product_offred_price : '0' }}
                            <del
                                class="px-2">${{ isset($product->product_price) ? $product->product_price : '0' }}</del>

                        </p>

                        @if (isset($product->coupon_name) && $product->coupon_name != null)
                            @php
                                $discount = $product->coupon_amount;
                                if (isset($product->product_price) && $product->product_price != 0) {
                                    $discountPercentage = ($discount / $product->product_price) * 100;
                                }
                            @endphp
                            @if (isset($discountPercentage))
                                <p class="smallText fw-500 rounded-pill bg-success text-white p-1 px-3 rounded">
                                    {{ round($discountPercentage) . '% OFF' }}
                                </p>
                            @endif
                        @endif

                    </div>
                    <p class="secondaryText fw-500 primary_clr">
                        {{ isset($product->product_tagline) ? $product->product_tagline : '' }}</p>
                    <div>
                        @if (isset($product->coupon_name) && $product->coupon_name != null)
                            <p class="primaryText fw-600">Use Code <span
                                    class="fw-400 border border-primary border-dashed p-2">{{ $product->coupon_name }}</span>
                                at checkout to Get $<strong>{{ $product->coupon_amount }}</strong> off</p>
                        @endif
                    </div>
                    <div class="secondaryText storeDetail">
                        {!! isset($product->product_short_desc) ? $product->product_short_desc : '' !!}
                    </div>
                    <div class="border-bottom pt-2 mb-4 border-2"></div>
                    @if ($product->stock_mgmt < 1)
                        <span class="text-danger secondaryText fw-500 primary_clr"> Out of Stock </span>
                    @else
                        <div class="d-flex row">
                            <div
                                class="d-flex align-items-center justify-content-center border rounded bg-white p-md-2 p-0 flex-grow-0 col-3 col-lg-2">
                                <input type="text"
                                    class="form-control text-center p-3 border-0 shadow-none secondaryText"
                                    id='quantity' value="{{ isset($product->quantity) ? $product->quantity : 1 }}">

                                <div class="d-flex flex-column justify-content-center">
                                    <button class="btn bg-white border-0 rounded-0"
                                        data-cart-id='{{ isset($product->cartId) ? $product->cartId : '' }}'
                                        id="qtyUp">
                                        <i class="fa-solid fa-chevron-up"></i>
                                    </button>
                                    <button class="btn bg-white border-0 rounded-0"
                                        data-cart-id='{{ isset($product->cartId) ? $product->cartId : '' }}'
                                        id="qtyDown">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="flex-grow-1 w-100 border rounded border-1 p-0 primaryText d-flex justify-content-center align-items-center primary_action_btn fw-500 col ms-4"
                                id='cartActionBtn'>
                                {{-- @if ($consumerId == null)
                                    <button
                                        class="border-0 shadow-none btn w-100 primary_action_btn fs-3 rounded openLoginModal"
                                        data-original-price="{{ isset($product->product_mrp) ? $product->product_mrp : '0' }}"
                                        data-offer-price="{{ isset($product->product_price) ? $product->product_price : '0' }}"
                                        data-product-id="{{ isset($product->product_id) ? $product->product_id : '' }}">Add
                                        to cart - ${{ $product->product_price }}</button>
                                @elseif(isset($product->cart_status) && $product->cart_status == 0)
                                    <button class="border-0 shadow-none btn w-100 primary_action_btn fs-3 addToCart rounded"
                                        data-original-price="{{ isset($product->product_mrp) ? $product->product_mrp : '0' }}"
                                        data-offer-price="{{ isset($product->product_price) ? $product->product_price : '0' }}"
                                        data-product-id="{{ isset($product->product_id) ? $product->product_id : '' }}">Add
                                        to cart - ${{ $product->product_price }}</button> --}}
                                @if (isset($product->cart_status) && $product->cart_status == 1)
                                    <a href="{{ route('StripeCheckout') }}"
                                        class="btn w-100 primary_action_btn bg-dark rounded text-white fs-3 h-100 d-flex align-items-center justify-content-center">View
                                        Cart</a>
                                @else
                                    <button
                                        class="border-0 shadow-none btn w-100 primary_action_btn fs-3 addToCart rounded"
                                        data-original-price="{{ isset($product->product_mrp) ? $product->product_mrp : '0' }}"
                                        data-offer-price="{{ $product->product_offred_price }}"
                                        data-product-id="{{ isset($product->product_id) ? $product->product_id : '' }}">Add
                                        to cart - ${{ $product->product_offred_price }}</button>
                                @endif
                            </div>
                        </div>
                    @endif
                    {{-- <p class="secondaryText1 my-3 text-center">
                            {{ isset($product->product_Discount_Desc) ? $product->product_Discount_Desc : 'Discount description not available.' }}
                        </p> --}}
                </div>
            </div>
        </div>
</section>



<section class="section new_section bg_secondary_1">
    <div class="container">
        <div class="section-padding">
            <div class="primaryText1 text-center d-flex align-items-center flex-column">
                <h2 class="primaryTitle text-uppercase fw-400">{{ $lang == 'en' ? 'In This Set' : 'في هذه المجموعة' }}
                </h2>
            </div>

            {{-- @if (isset($product->product_Sec1_Body) && count(json_decode($product->product_Sec1_Body)) != 0) --}}
            <div class="d-flex py-md-5 py-4 justify-content-center flex-wrap row row-gap-4 m-0">
                {{-- @foreach (json_decode($product->product_Sec1_Body) as $section1) --}}
                <div class="col-sm-6">
                    <div class="p-3 rounded-4 border shadow-sm section1_body text-center bg-white">
                        <div class="image-container rounded-4 overflow-hidden mb-3">
                            <img src="{{ isset($product->desc1_image) ? $product->desc1_image : 'https://thestempedia.com/wp-content/uploads/2023/06/Programming-1.png' }}"
                                alt="{{ isset($product->desc1_title) ? $product->desc1_title : 'Image Alt' }}">
                        </div>
                        {{-- <p class="secondaryText m-0">{{ isset($product->product_Sec1_Image_Title) ? $product->product_Sec1_Image_Title : 'Image Title' }}</p> --}}
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-4 border shadow-sm product_body text-center bg-white">
                        <div class="image-container rounded-4 overflow-hidden mb-3">
                            <img src="{{ isset($product->desc2_image) ? $product->desc2_image : 'https://thestempedia.com/wp-content/uploads/2023/06/Programming-1.png' }}"
                                alt="{{ isset($product->desc2_title) ? $product->desc2_title : 'Image Alt' }}">
                        </div>
                        {{-- <p class="secondaryText m-0">{{ isset($section1->product_Sec1_Image_Title) ? $section1->product_Sec1_Image_Title : 'Image Title' }}</p> --}}
                    </div>
                </div>
                {{-- @endforeach --}}
            </div>
            {{-- @endif --}}

        </div>
        <div class="section-padding h-max-content">
            <h2 class="primaryTitle text-uppercase fw-400 text-center">
                {{ $lang == 'en' ? '10,000+ Five Star Reviews' : 'أكثر من 10,000 تقييم بخمس نجوم' }}
            </h2>
            @include('components.fiveStarReviews')
        </div>

    </div>
</section>

<section class="section new_section">
    <div class="container">

        @if (isset($recommendation) && count($recommendation) != 0)
            <div class="section-padding h-max-content">
                <div class="primaryText1 text-center d-flex align-items-center flex-column">
                    <h2 class="primaryTitle text-uppercase fw-400">
                        {{ $lang == 'en' ? 'You may also like' : 'قد ترغب أيضا' }}</h2>
                </div>

                <div class="splide splideRecommendProduct">
                    <div class="splide__track">
                        <div class="splide__list h-max-content">
                            @foreach ($recommendation as $recomd)
                                <div class="splide__slide">
                                    @include('include.products.product_card', [
                                        'product' => $recomd,
                                    ])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection


@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
<script>
    $(document).ready(function() {
        if (document.querySelector('.splideKitGallery')) {
            new Splide('.splideKitGallery', {
                perPage: 5,
                direction: 'ttb',
                height: '100%',
                pagination: false,
                arrows: false,
                drag: false,
                touch: false,
                autoplay: false,
                rewind: false,
                breakpoints: {
                    576: {
                        direction: 'ltr',
                        height: 'auto',
                    }
                }
            }).mount();
        }

        if (document.querySelector('.splideRecommendProduct')) {
            new Splide('.splideRecommendProduct', {
                perPage: 4,
                pagination: false,
                arrows: true,
                gap: '20px',
                breakpoints: {
                    992: {
                        perPage: 3,
                    },
                    768: {
                        perPage: 2,
                    },
                    576: {
                        perPage: 1,
                        arrows: false,
                    }
                }
            }).mount();
        }




        $('.splideKitGallery .splide__slide').on('click', function() {
            $('.splideKitGallery .splide__slide').removeClass('active');
            $(this).addClass('active');
            $('.galleryPreivew img').attr('src', $(this).find('img').attr('src'));
        })

        // 
        $('.galleryPreivew').on('mousemove', function(event) {
            let img = $(this).find('img');
            let offsetX = (event.pageX - $(this).offset().left) / $(this).width() * 100;
            let offsetY = (event.pageY - $(this).offset().top) / $(this).height() * 100;

            // 
            img.css({
                'transform-origin': `${offsetX}% ${offsetY}%`,
                'transform': 'scale(1.5)',
                'transition': 'transform 0.2s ease-out'
            });
        });

        $('.galleryPreivew').mouseleave(function() {
            $(this).find('img').css({
                'transform': 'scale(1)',
                'transform-origin': 'center center',
                'transition': 'transform 0.3s ease-out'
            });
        });

        // Increment the quantity when the up button is clicked
        $('#qtyUp').click(function() {
            let currentQty = parseInt($('#quantity').val());
            $('#quantity').val(currentQty + 1);
            updateQuantity($(this), $('#quantity').val());
        });

        // Decrement the quantity when the down button is clicked
        $('#qtyDown').click(function() {
            let currentQty = parseInt($('#quantity').val());
            if (currentQty > 1) { // Prevent going below 1
                $('#quantity').val(currentQty - 1);
            }
            updateQuantity($(this), $('#quantity').val());
        });

        function updateQuantity(that, quantity) {
            console.log(that);
            var cartId = that.data('cart-id');
            // console.log("Updating cart item " + cartId + " with quantity: " + quantity);

            if (cartId) {
                $.ajax({
                    url: "{{ route('UpdateQty', '') }}/" + cartId,
                    type: 'POST',
                    data: {
                        cartId: cartId,
                        quantity: quantity,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        const cartDetails = response.data;

                        if (response.status == 200) {

                            $('#cartDetails').html(cartDetails.data);
                            $('#subTotal').text('₹' + cartDetails.subtotal);
                            $('#total').text('₹' + cartDetails.total);
                        }

                    }
                });
            }

        };

    })
</script>
<script>
    window.ApiRoutes = window.ApiRoutes || {};
    window.ApiVariables = window.ApiVariables || {};

    ApiRoutes['addToCart'] = "{{ route('AddToCart') }}";

    ApiVariables['cartUrl'] = "{{ route('StripeCheckout') }}";
    ApiVariables['csrf_token'] = "{{ csrf_token() }}";
</script>
<script src="{{ asset('assets/scripts/add_to_cart.js') }}?v={{ time() }}" defer></script>
@endsection
