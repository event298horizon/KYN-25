@extends('layout.mainlayout')
@php
        $Meta = DB::table('metaDetails')->first();
@endphp
@section('title', $Meta->metaTitleHome)
@section('meta-description', $Meta->metaDescHome)
@section('keywords', $Meta->metaKeywordsHome)
@section('main')
    @include('components.homeHeroSec', ['HomePageBanner' => $HomePageBanner])

    <div class="py-md-5 new_section  mt-md-4 mt-5">
        <div class="container mx-auto">
            <div class="theme_heading mb-md-5 mb-4 lh-125">
                {{ $home->sec1_heading}}
            </div>
            @include('components.product_display')
        </div>
    </div>




    <style>
        .sandy_category_sec {
            width: 85%;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            /* gap: 15px; */
        }

        .sandy_category_card {
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease-in-out;
        }

        .sandy_category_card img {
            width: 100%;
            height: 280px;
            filter: brightness(0.5);
            transition: 0.3s ease-in-out;
        }

        .sandy_category_card_content {
            position: absolute;
            bottom: 10px;
            left: 0;
            right: 0;
            color: white;
            padding: 12px;
            text-align: start;
            font-size: clamp(1.2rem, 2vw, 1.4rem);
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 0 0 10px 10px;
        }

        @media all and (max-width: 576px){
            .sandy_category_sec{
                display: grid !important;
                grid-template-columns: 1fr 1fr;
                place-items: center;
                row-gap: .8rem;
            }
            .sandy_category_sec > div{
                width: 100%;
                height: 17.5rem;
            }
            .sandy_category_sec img{
                object-fit: cover;
            }
        }
    </style>

    <div class="py-5">
        <div class="theme_heading">
            {{$home->sec2_heading}}
        </div>
        <div class="sandy_category_sec container mx-auto row m-0 w-100">
            @foreach ($ProductTopCategory as $ProdCategory)
                <div class="col-6 col-md-3">
                    <div class="sandy_category_card py-2 py-md-0 h-100 overflow-hidden">
                        <img src="{{ $ProdCategory->product_image }}" alt="{{ $ProdCategory->product_name }}">
                        <div class="sandy_category_card_content">{{ $ProdCategory->product_name }}</div>
                    </div>
                </div>
            @endforeach
            {{-- <div class="col-6 col-md-3 ">
                <div class="sandy_category_card py-2 py-md-0">
                    <img src="assets/images/Bath_Body.webp" alt="Fragrances">
                    <div class="sandy_category_card_content">Fragrances</div>
                </div>
            </div>
            <div class="col-6 col-md-3 ">
                <div class="sandy_category_card py-2 py-md-0">
                    <img src="assets/images/Bath_Body.webp" alt="Sample Sets">
                    <div class="sandy_category_card_content">Sample Sets</div>
                </div>
            </div>
            <div class="col-6 col-md-3 ">
                <div class="sandy_category_card py-2 py-md-0">
                    <img src="assets/images/Bath_Body.webp" alt="Home Aroma">
                    <div class="sandy_category_card_content">Home Aroma</div>
                </div>
            </div>
            <div class="col-6 col-md-3 ">
                <div class="sandy_category_card py-2 py-md-0">
                    <img src="assets/images/Bath_Body.webp" alt="Bath & Body">
                    <div class="sandy_category_card_content">Bath & Body</div>
                </div>
            </div> --}}
        </div>
    </div>


    <div class="py-5 new_section">
        <div class="container mx-auto section-padding px-0 pb-0">
            <div class="theme_heading mb-3 lh-110">
                {{$home->sec3_heading}}
            </div>
            @include('components.whyLuxBySandy')
        </div>
    </div>

    <style>
        .discover {
            background-color: var(--baby_pink);
            padding: 50px 0;
        }

        .discover .theme_heading {
            margin-bottom: 10px !important;
        }

        .discover .theme_desc {
            margin-bottom: 80px !important;
        }


        .discouver_ingrediantImage {
            width: 100px;
        }

        .discouver_ingrediantImageCards p {
            font-size: 1.6rem;
            font-weight: bold;
            text-align: center;
        }
    </style>

    <div class="discover py-5 new_section">
        <div class="container mx-auto">
            <div class="theme_heading lh-110 mb-md-5 mb-4">
                {{$home->sec5_heading}}
            </div>
            <div class="theme_desc primaryText1">
                {{$home->sec5_desc}}
            </div>
            <div class="section_container">
                <div class="row m-0 flex-wrap row-gap-3 justify-content-center">
                    @foreach($ingredients as $ingredient)
                        <div class="col">
                            <div class="discouver_ingrediantImageCards">
                                <div class="d-flex justify-content-center align-items-center">
                                    <img class="discouver_ingrediantImage"
                                        src="{{$ingredient->image}}"
                                        alt="{{$ingredient->name}}">
                                </div>
                                <p class="text-capitalize">{{$ingredient->name}}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="discover py-5">
        <div class="container mx-auto">
            <div class="theme_heading">
                {{$home->sec6_heading}}
            </div>
            @include('components.fiveStarReviews')
        </div>
    </div>


    <style>
        .loverSandy_title h3 {
            color: var(--brown);
            font-size: clamp(1.8rem, 3vw, 2.0rem);
            text-align: center;
            margin-bottom: 20px;
        }
    </style>

    <div class="discover py-5">
        <div class="container mx-auto">
            <div class="loverSandy_title">
                <h3>
                    @luxbysandy
                </h3>
            </div>
            <div class="theme_heading mb-3">
               {{$home->sec7_tagline}}
            </div>
            @include('components.youtubeLovers')
        </div>
    </div>


    <style>
        .section_banner_love {
            background-image: url('{{ $home->sec8_image }}');
            background-size: cover;
            background-position: center;
            height: 75vh;
        }

        .section_banner_love_content h3 {
            font-size: clamp(2.4rem, 3vw, 3.0rem);
            font-family: Archivo_Medium;
            color: var(--white);
            text-align: center;
        }

        .section_banner_love_content p {
            font-size: clamp(1.6rem, 3vw, 1.8rem);
            font-family: Archivo_Regular;
            color: var(--white);
            text-align: center;
        }

        .section_banner_love_content a {
            font-size: clamp(1.6rem, 3vw, 1.8rem);
            font-family: Archivo_Medium;
            color: var(--black);
            text-align: center;
            margin-top: 20px;
            background-color: var(--white);
            padding: 10px 30px;
            text-transform: uppercase;
        }
    </style>

    <div class="section_banner_love">
        <div class="container mx-auto row m-0 h-100">
            <div class="col-md-6 px-3">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="section_banner_love_content justify-content-center">
                        <h3>{{$home->sec8_heading}}</h3>
                        <p>{{$home->sec8_desc}}</p>
                        <div class="d-flex justify-content-center align-items-center"><a href="{{$home->sec8_btn_url}}">{{$home->sec8_btn_text}}</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
