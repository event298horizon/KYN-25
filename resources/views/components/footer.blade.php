<style>
    .sandy_footer {
        background-color: var(--black);
        color: var(--white);
        /* padding: 50px 60px; */
    }

    .sandy_footer_section1_logo {
        width: min(50%, calc(10vw + 10rem));
        object-fit: contain;
    }

    .sandy_footer_social_icon {
        display: flex;
        justify-content: start;
        align-items: center;
        gap: 20px;
        margin-top: 20px;
    }

    .sandy_footer_social_icon i {
        font-size: clamp(1.8rem, 3vw, 2.2rem);
    }

    .hr_line {
        border-bottom: 1px solid var(--white);
        margin-top: 20px;
    }

    .sandy_footer_policy_page {
        /* display: flex;
        justify-content: space-between;
        align-items: center; */
        margin-top: 20px;
        flex-wrap: nowrap;
    }

    .sandy_footer_policy_page a {
        color: var(--white);
        font-size: clamp(1.2rem, 3vw, 1.2rem);
        text-decoration: none;
        padding-right: 15px;
    }

    .sandy_footer_policy_page a:hover {
        text-decoration: underline;
    }

    .sandy_footer_address {
        margin-top: 20px;
    }

    .sandy_footer_address p {
        font-size: clamp(1.2rem, 3vw, 1.2rem);
        color: var(--white);
    }

    .sandy_footer_copyright {
        margin-top: 20px;
    }

    .sandy_footer_copyright p {
        font-size: clamp(1.2rem, 3vw, 1.2rem);
        color: var(--white);
        text-align: center;
    }

    .sandy_footer_section2 h3 {
        font-size: clamp(2.1rem, 3vw, 3.2rem);
        /* font-family: Archivo_Bold; */
        color: var(--white);
    }

    .sandy_footer_section2 .sandy_footer_heading_spc {
        color: var(--brown);
    }

    .sandy_footer_section2 p {
        font-size: clamp(1.4rem, 3vw, 1.6rem);
        color: var(--white);
    }

    .sandy_footer_subscribe {
        border: 1px solid var(--white);
        margin-top: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;

    }

    .sandy_footer_subscribe input {
        width: 100%;
        padding: 10px;
        background-color: transparent;
        border: none;
        color: var(--white);
        font-size: medium;
    }

    .sandy_footer_subscribe input::placeholder {
        color: var(--white);
        font-size: 14px;
    }

    .sandy_footer_subscribe button {
        background-color: var(--white);
        color: var(--black);
        padding: 10px 20px;
        border: none;
        cursor: pointer;
        /* font-family: Archivo_Medium; */
        font-size: 1.6rem;
    }

    .sandy_footer_section3 p a {
        color: var(--white);
        font-size: clamp(1.5rem, 3vw, 1.6rem);
        text-decoration: none;
        padding-right: 15px;
        flex-wrap: nowrap;
    }
</style>
@php
$lang = Session::get('lang') ?? 'en';
if ($lang == 'ar') {
$setting = DB::table('website_settings')
->select(
'ws_logo_arabic as logo',
'ws_email as email',
'ws_snapchat_url as snapchat_url',
'ws_mobile_header_desc_arabic as description',
'ws_instagram_url as ws_instagram_url',
)
->first();
} elseif ($lang == 'en') {
$setting = DB::table('website_settings')
->select(
'ws_logo as logo',
'ws_email as email',
'ws_snapchat_url as snapchat_url',
'ws_mobile_header_desc as description',
'ws_instagram_url as ws_instagram_url',
)
->first();
}
@endphp
<footer class="px-md-5 bg-black new_section">
    <div class="sandy_footer section-padding">
        <div class="container mx-auto row m-0">
            <div class="col-md-3 pe-md-5">
                <div class="sandy_footer_section1">
                    <img class="sandy_footer_section1_logo" src="{{ $setting->logo }}" alt="">
                    <div class="sandy_footer_social_icon">
                        <a href="{{ $setting->snapchat_url }}" class="text-white" target="_blank"><i
                                class="fab fa-snapchat"></i></a>
                        <a href="{{ $setting->ws_instagram_url }}" class="text-white" target="_blank"><i
                                class="fa-brands fa-instagram"></i></a>
                    </div>
                    <div class="hr_line"></div>
                    <div class="sandy_footer_policy_page">
                        <a href="{{ route('Policy', 'privacy-policy') }}">Privacy Policy</a>
                        <a href="{{ route('Policy', 'cookies-policy') }}">Cookies Policy</a>
                        <a href="{{ route('Policy', 'terms-conditions') }}">Terms & Condition</a>
                        {{-- <a href="">WholeSale</a> --}}
                        <a href="{{ route('Policy', 'refund-policy') }}">Refund policy</a>
                    </div>
                    <div class="hr_line"></div>
                    <div class="sandy_footer_address">
                        <a href="mailto:{{ $setting->email }}" class="secondaryText1 text-white m-0 p-0">Email:
                            {{ $setting->email }}</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 ps-md-5">
                <div class="sandy_footer_section2">
                    <h3>

                        @if ($lang == 'en')
                        Join Our Insider List for Early Access & Special Offers
                        @else
                        انضم إلى قائمتنا الداخلية للحصول على الوصول المبكر والعروض الخاصة
                        @endif
                        {{-- <span class="sandy_footer_heading_spc">

                            @if ($lang == 'en')
                            15% OFF
                            @else
                            خصم 15%
                            @endif
                        </span> --}}

                        @if ($lang == 'en')
                        Your First Order
                        @else
                        على أول طلب لك
                        @endif
                    </h3>
                    <p>
                        {{ $setting->description }}
                    </p>
                    <form action="{{ route('SubscribeForm') }}" method="POST">
                        @csrf
                        <div class="sandy_footer_subscribe mt-5 p-3">
                            <input type="text" name="wsu_email" id="" placeholder="Email">
                            <button type="submit">
                                @if ($lang == 'en')
                                Subscribe
                                @else
                                يشترك
                                @endif
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-5 ">
                <div class="row m-0 row-gap-3">
                    <div class="col sandy_footer_section3 ps-md-4 pt-4 pt-md-0">
                        <p>
                            <a href="{{ route('CollectionsCategory', ['category' => 'all-fragnance']) }}"
                                class="text-uppercase">

                                @if ($lang == 'en')
                                Fragrances
                                @else
                                العطور
                                @endif
                            </a>
                        </p>

                        <p>
                            <a href="{{ route('CollectionsCategory', ['category' => 'all-fragnance']) }}">

                                @if ($lang == 'en')
                                Women’s Fragrances
                                @else
                                عطور نسائية
                                @endif
                            </a>
                        </p>

                        <p>
                            <a href="{{ route('CollectionsCategory', ['category' => 'all-fragnance']) }}">

                                @if ($lang == 'en')
                                Men’s Fragrances
                                @else
                                عطور رجالية
                                @endif
                            </a>
                        </p>

                        <p>
                            <a href="{{ route('CollectionsCategory', ['category' => 'all-fragnance']) }}">

                                @if ($lang == 'en')
                                Unisex Fragrances
                                @else
                                عطور للجنسين
                                @endif
                            </a>
                        </p>

                        <!-- <p>
                            <a href="">
                                Reserve Collection
                            </a>
                        </p>

                        <p>
                            <a href="">
                                Sample Sets
                            </a>
                        </p> -->
                    </div>

                    @php

                    $lang = Session::get('lang') ?? 'en';

                    if ($lang == 'ar') {
                    $CombinedCategory = DB::table('website_product_category')
                    ->where('wpc_nav_status', 0)
                    ->where('wpc_status', 0)
                    ->select('wpc_name_arabic as name', 'wpc_sku')
                    ->get()
                    ->union(
                    DB::table('website_product_sub_category')
                    ->where('wpsc_mobile_nav_status', 0)
                    ->where('wpsc_status', 0)
                    ->select('wpsc_name_arabic as SubName', 'wpsc_sku')
                    ->get(),
                    );
                    } elseif ($lang == 'en') {
                    $CombinedCategory = DB::table('website_product_category')
                    ->where('wpc_nav_status', 0)
                    ->where('wpc_status', 0)
                    ->select('wpc_sku', 'wpc_name as name')
                    ->get()
                    ->union(
                    DB::table('website_product_sub_category')
                    ->where('wpsc_mobile_nav_status', 0)
                    ->where('wpsc_status', 0)
                    ->select('wpsc_name as SubName', 'wpsc_sku')
                    ->get(),
                    );
                    }
                    @endphp

                    <div class="col-md-4 sandy_footer_section3 ps-md-4">
                        {{-- <p>
                            <a class="text-uppercase">

                                @if ($lang == 'en')
                                    Create bundle
                                @else
                                    اقرأ المزيد
                                @endif
                            </a>
                        </p> --}}

                        @foreach ($CombinedCategory as $footerCategory)
                        <p>
                            <a href="{{ route('CollectionsCategory', ['category' => 'all-fragnance']) }}">
                                {{ $footerCategory->name }}
                            </a>
                        </p>
                        @endforeach
                        {{--

                        <p>
                            <a href="">
                                Bath & Body
                            </a>
                        </p>

                        <p>
                            <a href="">
                                Gifting
                            </a>
                        </p> --}}
                    </div>

                    <div class="col-md-4 sandy_footer_section3 ps-md-4">
                        <p>
                            <a href="{{ route('About') }}" class="text-uppercase">

                                @if ($lang == 'en')
                                About Us
                                @else
                                معلومات عنا
                                @endif
                            </a>
                        </p>

                        {{-- <p>
                            <a href="{{ route('About') }}">
                        Our Story
                        </a>
                        </p> --}}

                        <p>
                            <a href="{{ route('Blogs') }}">

                                @if ($lang == 'en')
                                Blog
                                @else
                                مدونة
                                @endif
                            </a>
                        </p>

                        {{-- <p>
                            <a href="">
                                Reviews
                            </a>
                        </p> --}}
                    </div>
                </div>
            </div>
        </div>
        <div class="hr_line py-3"></div>
        <div class="sandy_footer_copyright">
            <p class="m-0 p-0 py-2">
                @if ($lang == 'en')
                © 2025 Lux By Sandy. All Rights Reserved.
                @else
                © 2025 لوكس بواسطة ساندي. كل الحقوق محفوظة.
                @endif
            </p>
        </div>
    </div>
</footer>