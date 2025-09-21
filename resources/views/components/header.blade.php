<style>
    .sandy_header_navbar {
        background-color: black;
        padding: 10px 0;
    }

    .sandy_header_topbar {
        background-color: #222;
        color: white;
        font-size: clamp(1.2rem, 1.5vw + .5rem, 1.45rem);
        text-align: center;
        padding: 5px 0;
    }

    .sandy_header_logo {
        min-width: 100px;
        width: 5%;
    }

    .sandy_header_logo_img {
        width: 100%;
        object-fit: contain;
    }

    .sandy_header_menu a {
        margin: 0 15px;
        text-decoration: none;
        font-weight: 500;
        font-size: clamp(1.4rem, 2vw, 1.8rem);
    }

    .sandy_header_menu li {
        cursor: pointer;
    }

    .sandy_header_menu span i {
        transition: all 0.3s ease-in-out;
    }

    .sandy_header_menu li:hover .sandy_header_menu_link,
    .sandy_header_menu li:hover span i {
        color: var(--brown) !important;
    }

    .sandy_header_menu li:hover span i {
        transform: rotate(180deg);
    }

    .sandy_header_icons i {
        color: white;
        font-size: 20px;
        margin: 0 10px;
    }


    .mega_menu_container {
        position: absolute;
        top: calc(100% + 1px);
        width: 100%;
        left: 0;
        height: 0;
        overflow-y: hidden;
        transition: all 0.5s ease-in-out;
        opacity: 0;
    }

    .sandy_header_menu a:hover~div.mega_menu_container {
        height: auto;
        opacity: 1;
        overflow-y: visible;
        transition: all 0.5s ease-in-out;
    }

    .sandy_header_menu li:hover .mega_menu_container,
    .sandy_header_menu li:hover .mega_menu_container:hover {
        height: auto;
        opacity: 1;
        overflow-y: visible;
        visibility: visible;
        transition: all 0.5s ease-in-out;
    }

    .sandy_header_menu:hover:before {
        position: fixed;
        top: 370px;
        left: 0;
        content: "";
        height: 100vh;
        width: 100%;
        background: #00000050;
        z-index: 10;
        pointer-events: none;
        -webkit-box-shadow: 0px 0px 96px 177px #00000050;
        -moz-box-shadow: 0px 0px 96px 177px #00000050;
        box-shadow: 0px 0px 96px 177px #00000050;
    }

    .mega_menu_content {
        height: 288px;
        overflow: hidden;
    }

    .mega_menu_content .category_detail h2 {
        font-size: 32px;
        font-weight: 600;
        line-height: 110%;
        margin-bottom: 0;
    }

    .mega_menu_content .category_detail p {
        font-size: 16px;
        line-height: 120%;
        font-weight: 400;
        display: block;
        flex: inherit;
        margin-bottom: 0;
        color: #000;
    }

    .mega_menu_content .subcategory_detail a {
        font-size: 18px;
        line-height: 19.8px;
    }

    .mega_menu_content .subcategory_detail img {
        height: calc(100% - 28px);
        object-fit: cover;
    }

    .mega_menu_content .subcategory_detail>div {
        max-width: max-content;
        text-align: center;
    }



    .primary_cta_btn {
        width: 100%;
        text-transform: uppercase;
        font-weight: 400;
        margin-top: auto;
        letter-spacing: 0.16px;
    }

    .primary_cta_btn a {
        color: white !important;
        font-size: 1.6rem;
    }

    @media (max-width: 992px) {
        .sandy_header_menu {
            flex-direction: column;
            align-items: center;
            display: none;
        }

        .sandy_header_menu.show {
            display: flex;
        }

        .sandy_header_toggle {
            display: block;
            color: white;
            font-size: 24px;
            cursor: pointer;
            order: -1;
            min-width: 61px;
        }

        .splideCategory span {
            font-size: clamp(1.2rem, 1.5vw + .5rem, 1.6rem);
            text-decoration: underline;
            text-underline-offset: 3px;
            font-weight: 600;
        }

    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@latest/dist/css/splide.min.css">

@php
    $lang = Session::get('lang') ?? 'en';

    if ($lang == 'ar') {
        $navCategory = DB::table('website_product_category')
            ->leftJoin('website_product_sub_category', function ($join) {
                $join
                    ->on('website_product_category.wpc_id', '=', 'website_product_sub_category.wpsc_category_id')
                    ->where('wpsc_status', 0);
            })
            ->select(
                'website_product_category.wpc_name_arabic as category_name',
                'website_product_category.wpc_desc_arabic as category_desc',
                'website_product_category.wpc_image_arabic as category_image',
                'website_product_category.wpc_sku as category_sku',
                DB::raw(
                    'COALESCE(JSON_ARRAYAGG(
                JSON_OBJECT(
                    "subcategory_name", website_product_sub_category.wpsc_name_arabic, 
                    "subcategory_desc", website_product_sub_category.wpsc_desc_arabic, 
                    "subcategory_image", website_product_sub_category.wpsc_image_arabic
                )
            ), JSON_ARRAY()) as subcategories',
                ),
            )
            ->where('website_product_category.wpc_nav_status', 0)
            ->where('website_product_category.wpc_status', 0)
            ->groupBy('website_product_category.wpc_id')
            ->get();

        $mobileNavCategory = DB::table('website_product_category')
            ->select(
                'wpc_image_arabic as category_image',
                'wpc_name_arabic as category_name',
                'wpc_id as category_id',
                'website_product_category.wpc_sku as category_sku',
            )
            ->where('wpc_mobile_nav_status', 0)
            ->where('wpc_status', 0)
            ->union(
                DB::table('website_product_sub_category')
                    ->select(
                        'wpsc_image_arabic as category_image',
                        'wpsc_name_arabic as category_name',
                        'wpsc_id as category_id',
                         'website_product_sub_category.wpsc_desc'
                    )
                    ->where('wpsc_mobile_nav_status', 0)
                    ->where('wpsc_status', 0),
            )
            ->get();

        $aboutUs = DB::table('website_about_page')
            ->select(
                'wap_hero_image_arabic as about_image',
                'wap_hero_description_arabic as about_desc',
                'wap_hero_heading_arabic as about_name',
            )
            ->first();

        $blogs = DB::table('blogs')
            ->select('blogTitle_arabic as blog_title', 'blogImage as blog_image')
            ->where('blogStatus', 0)
            ->first();

        $setting = DB::table('website_settings')
            ->select(
                'ws_logo_arabic as logo',
                'ws_header_title_arabic as title',
                'ws_mobile_header_title_arabic as heading',
                'ws_mobile_header_desc_arabic as description',
            )
            ->first();
    } elseif ($lang == 'en') {
        $navCategory = DB::table('website_product_category')
            ->leftJoin('website_product_sub_category', function ($join) {
                $join
                    ->on('website_product_category.wpc_id', '=', 'website_product_sub_category.wpsc_category_id')
                    ->where('wpsc_status', 0);
            })
            ->select(
                'website_product_category.wpc_name as category_name',
                'website_product_category.wpc_desc as category_desc',
                'website_product_category.wpc_image as category_image',
                'website_product_category.wpc_sku as category_sku',
                DB::raw(
                    'COALESCE(JSON_ARRAYAGG(
                JSON_OBJECT(
                    "subcategory_name", website_product_sub_category.wpsc_name, 
                    "subcategory_desc", website_product_sub_category.wpsc_desc, 
                    "subcategory_image", website_product_sub_category.wpsc_image
                )
            ), JSON_ARRAY()) as subcategories',
                ),
            )
            ->where('website_product_category.wpc_nav_status', 0)
            ->where('website_product_category.wpc_status', 0)
            ->groupBy('website_product_category.wpc_id')
            ->get();

        $mobileNavCategory = DB::table('website_product_category')
            ->select(
                'wpc_image as category_image',
                'wpc_name as category_name',
                'wpc_id as category_id',
                'website_product_category.wpc_sku as category_sku',
            )
            ->where('wpc_mobile_nav_status', 0)
            ->where('wpc_status', 0)
            ->union(
                DB::table('website_product_sub_category')
                    ->select('wpsc_image as category_image', 'wpsc_name as category_name', 'wpsc_id as category_id', 'website_product_sub_category.wpsc_desc' )
                    ->where('wpsc_mobile_nav_status', 0)
                    ->where('wpsc_status', 0),
            )
            ->get();

        $aboutUs = DB::table('website_about_page')
            ->select(
                'wap_hero_image as about_image',
                'wap_hero_description as about_desc',
                'wap_hero_heading as about_name',
            )
            ->first();

        $blogs = DB::table('blogs')
            ->select('blogTitle as blog_title', 'blogImage as blog_image')
            ->where('blogStatus', 0)
            ->first();

        $setting = DB::table('website_settings')
            ->select(
                'ws_logo as logo',
                'ws_header_title as title',
                'ws_mobile_header_title as heading',
                'ws_mobile_header_desc as description',
            )
            ->first();
    }

@endphp

{{-- <div class="position-fixed top-0 w-100 d-block"> --}}

<div class="sandy_header_topbar ff_mundialDemibold fw-600">
    <span>{{ $setting->title }}</span>
</div>
<nav class="sandy_header_navbar position-relative p-0">
    <div class="container d-flex justify-content-between align-items-stretch p-4 py-3 p-lg-0">
        <div class="sandy_header_logo py-lg-3">
            <a href="/"><img class="sandy_header_logo_img" src="{{ $setting->logo }}" alt=""></a>
        </div>
        <div class="sandy_header_toggle d-lg-none d-flex align-items-center" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"><i class="fas fa-bars"></i></div>

        <div class="offcanvas offcanvas-start w-100 section-padding new_section" tabindex="-1" id="offcanvasRight"
            aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header align-items-start">
                <h5 id="offcanvasRightLabel" class="primaryTitle text-uppercase fw-500">{{ $setting->heading }}</h5>
                <button type="button" class="btn-close secondaryTitle text-black" data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <div class="pb-4 border-bottom">
                    <p class="primaryText">{{ $setting->description }}</p>
                </div>

                <div>
                    <div class="accordion" id="accordionExample">
                        @foreach ($navCategory as $index => $category)
                            <div class="accordion-item mb-0 border-0 border-bottom border-secondary border-2">
                                <h2 class="accordion-header" id="heading{{ $index }}">
                                    <button class="accordion-button bg-white shadow-none py-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}"
                                        aria-expanded="true" aria-controls="collapse{{ $index }}">
                                        <div class="d-flex justify-content-between gap-3 align-items-center">
                                            <a style="color: var(--black-offset-clr-1) !important;"
                                                href="{{ route('CollectionsCategory', $category->category_sku) }}"
                                                class="secondaryTitle1 fw-500 m-0">
                                                <p class="secondaryTitle1 fw-500 m-0">
                                                    {{ $category->category_name }}
                                                </p>
                                            </a>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapse{{ $index }}" class="accordion-collapse collapse"
                                    aria-labelledby="heading{{ $index }}" data-bs-parent="#accordionExample">
                                    <div class="accordion-body pt-0">
                                        <div class="row m-0 mb-3">
                                            @for ($i = 0; $i < count(json_decode($category->subcategories)) && $i < 5; $i++)
                                                @php
                                                    $subcategory = json_decode($category->subcategories)[$i] ?? null;
                                                @endphp
                                                @if ($subcategory)
                                                    <div class="col-12">
                                                        <div class="secondaryTitle2 black_offset_clr_1 mb-2 fw-500">
                                                            <a style="color: var(--black-offset-clr-1) !important;"
                                                                href="{{ route('CollectionsCategory', $category->category_sku) }}"
                                                                class="secondaryTitle1 fw-500 m-0">{{ $subcategory->subcategory_name }}</a>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        {{-- <div class="accordion-item mb-0 border-0 border-bottom border-secondary border-2">
                            <h2 class="accordion-header" id="heading111">
                                <button class="accordion-button bg-white shadow-none py-4" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse111" aria-expanded="true"
                                    aria-controls="collapse111">
                                    <div class="d-flex justify-content-between gap-3 align-items-center">
                                        <p class="secondaryTitle1 fw-500 m-0">
                                            {{ $lang == 'en' ? 'About Us' : 'معلومات عنا' }}
                                        </p>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse111" class="accordion-collapse collapse" aria-labelledby="heading111"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body pt-0">
                                    <div class="row m-0 mb-3">
                                        <div class="col-12">
                                            <div class="mb-2 fw-500">
                                                <a class="secondaryTitle2 black_offset_clr_1 "
                                                    href="{{ route('About') }}">{{ $aboutUs->about_name }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-2 fw-500">
                                                <a class="secondaryTitle2 black_offset_clr_1 "
                                                    href="{{ route('Blogs') }}">{{ $blogs->blog_title }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div
                            class="d-flex p-4 justify-content-between gap-3 align-items-center border-bottom border-secondary border-2">
                            <a href="{{ route('About') }}" class="secondaryTitle1 fw-500 m-0 black_offset_clr_1">
                                {{ $lang == 'en' ? 'About Us' : 'معلومات عنا' }}
                            </a>
                        </div>
                        <div
                            class="d-flex p-4 justify-content-between gap-3 align-items-center border-bottom border-secondary border-2">
                            <a href="{{ route('Blogs') }}" class="secondaryTitle1 fw-500 m-0 black_offset_clr_1">
                                {{ $lang == 'en' ? 'Blogs' : 'مدونة' }}
                            </a>
                        </div>
                        <div class="d-flex p-4 justify-content-between gap-3 align-items-center">
                            <a href="{{ route('CollectionsCategory', ['category' => 'all-fragnance']) }}"
                                class="secondaryTitle1 fw-500 m-0 black_offset_clr_1">
                                {{ $lang == 'en' ? 'All Products' : ' جميع المنتجات ' }}
                            </a>
                        </div>
                        <div class="d-flex p-4 justify-content-between gap-3 align-items-center">
                            <p class="primaryText1 fw-500 m-0">
                                {{ $lang == 'en' ? 'Contact' : 'اتصال' }}
                            </p>
                            <p class="primaryText1 fw-500 m-0">
                                {{ $lang == 'en' ? 'FAQs' : 'الأسئلة الشائعة' }}
                            </p>
                            <p class="primaryText1 fw-500 m-0">
                                {{ $lang == 'en' ? 'Return & Shipping' : 'العودة والشحن' }}
                            </p>
                        </div>
                        <a href="{{ route('CollectionsCategory', ['category' => 'all-fragnance']) }}"
                            class="d-flex p-4 justify-content-center align-items-center primary_cta_btn bg-black">
                            <p class="text-white primaryText m-0">
                                {{ $lang == 'en' ? 'SHOP ALL FRANGRANCES' : 'تسوق جميع العطور' }}
                            </p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <ul
            class="p-0 d-lg-block d-none list-style-none sandy_header_menu d-lg-flex align-items-stretch m-0 new_section gap-1">
            @foreach ($navCategory as $category)
                <li class="d-flex align-items-center">
                    <a href="" class="text-white sandy_header_menu_link">{{ $category->category_name }} <span
                            class="smallText fw-400 text-white"><i class="fa fa-chevron-down mb-2"></i></span></a>
                    <div class="mega_menu_container z-10">
                        <div class="bg-white">
                            <div class="mega_menu_content p-3 d-flex flex-column">
                                <div class="row m-0 p-4 flex-grow-1 h-100">
                                    <div class="col-4 category_detail border-end border-2 pe-5 h-100">
                                        <div class="d-flex flex-column h-100">
                                            <h2 class="mb-3">{{ $category->category_name }}</h2>
                                            <p class="">{{ $category->category_desc }}</p>
                                            <div class="mt-auto">
                                                <button class="primary_cta_btn p-3 bg-black">
                                                    <a class="text-white"
                                                        href="{{ route('CollectionsCategory', ['category' => 'all-fragnance']) }}">SHOP
                                                        ALL {{ $category->category_name }}</a>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-8 subcategory_detail ps-5 d-flex gap-5 h-100">
                                        @for ($i = 0; $i < count(json_decode($category->subcategories)) && $i < 5; $i++)
                                            @php
                                                $subcategory = json_decode($category->subcategories)[$i] ?? null;
                                            @endphp
                                            @if ($subcategory)
                                                <div class="col">
                                                    <a class="text-dark"
                                                        href="{{ route('CollectionsCategory', $category->category_sku) }}">
                                                        <img class="mb-3" src="{{ $subcategory->subcategory_image }}"
                                                            alt="">
                                                        <div>
                                                            {{ $subcategory->subcategory_name }}
                                                        </div>
                                                    </a>
                                                </div>
                                            @endif
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            @endforeach

            {{-- <li class="d-flex align-items-center">
                <a href="#"
                    class="text-white sandy_header_menu_link">{{ $lang == 'en' ? 'About Us' : 'معلومات عنا' }} <span
                        class="smallText fw-400 text-white"><i class="fa fa-chevron-down"></i></span></a>


                <div class="mega_menu_container z-10">
                    <div class="bg-white">
                        <div class="mega_menu_content p-3 d-flex flex-column">
                            <div class="row flex-grow-1 p-4 m-0 h-100">
                                <div class="col-3 category_detail border-end border-2 pe-5 h-100">
                                    <div class="d-flex flex-column h-100">
                                        <h2 class="mb-3">{{ $lang == 'en' ? 'About Us' : 'معلومات عنا' }}</h2>
                                        <p class="">{{ $aboutUs->about_desc }}</p>
                                    </div>
                                </div>
                                <div class="col-9 subcategory_detail ps-5 d-flex gap-5 h-100">
                                    <div class="col-3">
                                        <img class="mb-3" src="{{ $aboutUs->about_image }}" alt="">
                                        <div>
                                            <a class="text-dark"
                                                href="{{ route('About') }}">{{ $aboutUs->about_name }}</a>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <img class="mb-3" src="{{ $blogs->blog_image }}" alt="">
                                        <div>
                                            <a
                                                class="text-dark"href="{{ route('Blogs') }}">{{ $blogs->blog_title }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li> --}}
            <li class="d-flex align-items-center"><a href="{{ route('About') }}"
                    class="text-white sandy_header_menu_link">{{ $lang == 'en' ? 'About us' : ' معلومات عنا' }} </a>
            </li>
            <li class="d-flex align-items-center"><a href="{{ route('Blogs') }}"
                    class="text-white sandy_header_menu_link">{{ $lang == 'en' ? 'Blogs' : 'مدونة' }} </a></li>
            <li class="d-flex align-items-center"><a
                    href="{{ route('CollectionsCategory', ['category' => 'all-fragnance']) }}"
                    class="text-white sandy_header_menu_link">{{ $lang == 'en' ? 'All Products' : 'جميع المنتجات' }}
                </a></li>

        </ul>

        <div class="sandy_header_icons d-flex align-items-center">
            {{-- <i class="fas fa-search"></i> --}}
            <a href="{{ route('StripeCheckout') }}"><i class="fas fa-shopping-cart"></i></a>
            <a href="#{{ $lang == 'en' ? 'ar' : 'en' }}" id="changeLanguage">
                @if ($lang == 'en')
                    <img src="{{ asset('assets/images/sa.png') }}" width="32" alt="العربية">
                @elseif($lang == 'ar')
                    <img src="{{ asset('assets/images/us.png') }}" width="32" alt="united state">
                @endif
            </a>
        </div>
    </div>
</nav>

<div class="p-3 d-md-none bg_brown_1 ff_mundialDemibold">
    <div class="splide splideCategory">
        <div class="splide__track">
            <div class="splide__list h-max-content">
                @foreach ($mobileNavCategory as $mobCategory)
                    <div class="splide__slide">
                        <a href="{{ route('CollectionsCategory', $mobCategory->category_sku) }}"
                            class=" text-decoration-none text-white d-flex gap-2 align-items-center">
                            <img src="{{ $mobCategory->category_image }}" width="26" height="26"
                                alt="{{ $mobCategory->category_name }}">
                            <span class="">{{ $mobCategory->category_name }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
{{-- </div> --}}

<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@latest/dist/js/splide.min.js"></script>

<script>
    $(document).ready(function() {

        $('#changeLanguage').on('click', function() {
            $.ajax({
                url: "{{ route('ChangeLanguage') }}",
                type: 'GET',
                success: function(data) {
                    if (data.status == 200) {
                        location.reload();
                    } else {
                        alert('Failed to change language.');
                    }
                },
                error: function() {
                    alert('An error occurred while changing the language.');
                }
            });
        });

        $('.splideCategory').each(function() {
            new Splide(this, {
                type: 'slide',
                perPage: 5,
                focus: 0,
                drag: true,
                autoWidth: true,
                snap: true,
                pagination: false,
                gap: '2rem',
                arrows: false,
                breakpoints: {
                    992: {
                        perPage: 4
                    },
                    576: {
                        perPage: 3,
                    },
                    400: {
                        perPage: 2,
                    }
                }
            }).mount();
        });
    });
</script>
