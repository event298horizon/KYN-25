@extends('layout.mainlayout')
@php
        $Meta = DB::table('metaDetails')->first();
@endphp
@section('title', $Meta->metaTitleAbout)
@section('meta-description', $Meta->metaDescAbout)
@section('keywords', $Meta->metaKeywordsAbout)
@section('main')
    @php


        $lang = Session::get('lang') ?? 'en';

        if ($lang == 'ar') {
            $AboutContent = DB::table('website_about_page')
                ->select(
                    'wap_hero_image_arabic as wap_hero_image',
                    'wap_hero_heading_arabic as wap_hero_heading',
                    'wap_hero_description_arabic as wap_hero_description',
                    'wap_sec1_image_arabic as wap_sec1_image',
                    'wap_sec1_heading_arabic as wap_sec1_heading',
                    'wap_sec1_desc_arabic as wap_sec1_desc',
                    'wap_sec2_heading_arabic as wap_sec2_heading',
                    'wap_sec2_title_arabic as wap_sec2_title',
                    'wap_sec2_sub_title_arabic as wap_sec2_sub_title',
                    'wap_sec2_desc_arabic as wap_sec2_desc',
                    'wap_sec3_heading_arabic as wap_sec3_heading',
                    'wap_sec3_desc_arabic as wap_sec3_desc',
                    'wap_sec3_icon1_heading_arabic as wap_sec3_icon1_heading',
                    'wap_sec3_icon1_desc_arabic as wap_sec3_icon1_desc',
                    'wap_sec3_icon2_heading_arabic as wap_sec3_icon2_heading',
                    'wap_sec3_icon2_desc_arabic as wap_sec3_icon2_desc',
                    'wap_sec3_icon3_heading_arabic as wap_sec3_icon3_heading',
                    'wap_sec3_icon3_desc_arabic as wap_sec3_icon3_desc',
                    'wap_sec3_icon4_heading_arabic as wap_sec3_icon4_heading',
                    'wap_sec3_icon4_desc_arabic as wap_sec3_icon4_desc',
                    'wap_sec4_image_arabic as wap_sec4_image',
                    'wap_sec4_heading_arabic as wap_sec4_heading',
                    'wap_sec4_desc_arabic as wap_sec4_desc',
                    'wap_sec5_heading_arabic as wap_sec5_heading',
                    'wap_sec5_desc_arabic as wap_sec5_desc',
                    'wap_sec6_heading_arabic as wap_sec6_heading',
                    'wap_sec7_heading_arabic as wap_sec7_heading',
                    'wap_sec7_desc_arabic as wap_sec7_desc',
                    'wap_sec2_signature_image',
                    'wap_sec3_icon1',
                    'wap_sec3_icon2',
                    'wap_sec3_icon3',
                    'wap_sec3_icon4',
                    'wap_sec2_image',
                )
                ->first();
        } elseif ($lang == 'en') {
            $AboutContent = DB::table('website_about_page')
                ->select(
                    'wap_hero_image',
                    'wap_hero_heading',
                    'wap_hero_description',
                    'wap_sec1_heading',
                    'wap_sec1_image',
                    'wap_sec1_desc',
                    'wap_sec2_heading',
                    'wap_sec2_image',
                    'wap_sec2_title',
                    'wap_sec2_sub_title',
                    'wap_sec2_desc',
                    'wap_sec2_signature_image',
                    'wap_sec3_heading',
                    'wap_sec3_desc',
                    'wap_sec3_icon1',
                    'wap_sec3_icon1_heading',
                    'wap_sec3_icon1_desc',
                    'wap_sec3_icon2',
                    'wap_sec3_icon2_heading',
                    'wap_sec3_icon2_desc',
                    'wap_sec3_icon3',
                    'wap_sec3_icon3_heading',
                    'wap_sec3_icon3_desc',
                    'wap_sec3_icon4',
                    'wap_sec3_icon4_heading',
                    'wap_sec3_icon4_desc',
                    'wap_sec4_image',
                    'wap_sec4_heading',
                    'wap_sec4_desc',
                    'wap_sec5_heading',
                    'wap_sec5_desc',
                    'wap_sec6_heading',
                    'wap_sec7_heading',
                    'wap_sec7_desc',
                    'wap_sec7_image1',
                    'wap_sec7_image2',
                    'wap_sec7_image3',
                    'wap_sec7_image4',
                )
                ->first();
        }

    @endphp

    <style>
        .aboutPageHeroSec {
            width: 100%;
            height: 64vh;
            background: url('{{ $AboutContent->wap_hero_image }}') no-repeat center/cover;
            position: relative;
            display: flex;
            align-items: center;
            /* justify-content: center; */
            padding: 20px;
        }

        /* Optional Overlay for Better Readability */
        .aboutPageHeroSec::before {
            content: "";
            position: absolute;
            inset: 0;
            /* background: rgba(0, 0, 0, 0.4); */
            /* Dark overlay */
        }

        .aboutPageContent {
            position: relative;
            background-color: var(--white);
            padding: 40px;
            /* border-radius: 10px; */
            max-width: 40%;
            text-align: center;
            /* box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); */
        }

        .aboutPageContent h1 {
            /* font-family: Archivo_Medium, sans-serif; */
            font-size: clamp(2.4rem, 4vw, 4rem);
            font-weight: bold;
            /* color: var(--secondary-clr); */
            margin-bottom: 15px;
        }

        .aboutPageContent p {
            /* font-family: Archivo_Regular, sans-serif; */
            font-size: clamp(1.4rem, 2vw, 1.6rem);
            /* color: var(--black); */
            color: #1e1e1e;
            line-height: 1.3;
        }

        /* Responsive Tweaks */
        @media (max-width: 768px) {
            .aboutPageHeroSec {
                height: auto;
                padding: 60px 20px;
            }

            .aboutPageContent {
                max-width: 90%;
                padding: 10px;
            }
        }
    </style>

    <div class="aboutPageHeroSec new_section">
        <div class="aboutPageContent">
            <h1>{{ $AboutContent->wap_hero_heading }}</h1>
            <p>{{ $AboutContent->wap_hero_description }}</p>
        </div>
    </div>

    <style>
        .aboutSection1 {
            background-color: #F2EAE3;
        }

        .aboutSec1Container {
            width: 80%;
            margin: 0 auto;
            padding: 40px 0;
        }

        .aboutSec1ContainerContent h3 {
            font-family: Archivo_Medium;
            font-size: clamp(2.8rem, 4vw, 3.2rem);
            font-weight: bold;
            color: var(--black);
            margin-bottom: 15px;
            text-transform: unset;
        }

        .aboutSec1ContainerContent p {
            font-family: Archivo_Regular;
            font-size: clamp(1.4rem, 2vw, 1.6rem);
            color: var(--black);
            line-height: 1.3;
            max-width: 88%;
        }

        .aboutSec1ContainerImage {
            width: 100%;
            height: 100%;
        }

        .aboutSec1ContainerImage img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @media (max-width: 1024px) {
            .aboutSec1Container {
                width: 90%;
                margin: 0 auto;
                padding: 40px 0;
            }
        }

        @media (max-width: 769px) {
            .aboutSec1Container {
                width: 98%;
                margin: 0 auto;
                padding: 40px 0;
            }

            .aboutSec1ContainerContent h3 {
                text-align: center;
            }

            .aboutSec1ContainerContent p {
                max-width: 100%;
                margin-bottom: 20px;
            }
        }
    </style>

    <div class="aboutSection1">
        <div class="aboutSec1Container">
            <div class="row m-0">
                <div class="col-md-6 d-flex align-items-center">
                    <div class="aboutSec1ContainerContent">
                        <h3>
                            {{ $AboutContent->wap_sec1_heading }}
                        </h3>
                        <p>
                            {{ $AboutContent->wap_sec1_desc }}
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="aboutSec1ContainerImage">
                        <img src="{{ $AboutContent->wap_sec1_image }}" alt="{{ $AboutContent->wap_sec1_heading }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .aboutSec2ImageContainer img {
            width: 100%;
            height: 500px;
            object-fit: contain;
        }

        .aboutSec2ContentContainer {
            background-color: var(--black);
            padding: 40px;
        }

        .aboutSec2ContentContainer h3 {
            font-family: Archivo_Medium;
            font-size: clamp(2.4rem, 4vw, 3.2rem);
            font-weight: bold;
            color: var(--brown);
            margin-bottom: 15px;
            max-width: 55%;
            margin: 0 auto;
            text-align: center;
        }

        .aboutSec2ContentContainer .aboutSec2ContentSubTitle {
            font-family: Archivo_Regular;
            font-size: clamp(1.4rem, 2vw, 1.6rem);
            color: var(--white);
            /* line-height: 1.3; */
            /* margin-bottom: 15px; */
            text-align: center;
        }

        .aboutSec2ContentContainer p {
            font-family: Archivo_Regular;
            font-size: clamp(1.4rem, 2vw, 1.6rem);
            color: var(--white);
            line-height: 1.3;
        }

        .aboutSec2ContentContainer img {
            width: 220px;
            height: 140px;
            object-fit: contain;
            border-radius: 2%;
        }
    </style>

    <div class="aboutSection1">
        <div class="aboutSec1Container">
            <div class="theme_heading">
                {{ $AboutContent->wap_sec2_heading }}
            </div>
            <div class="row m-0">
                <div class="col-md-6">
                    <div class="aboutSec2ImageContainer">
                        <img src="{{ $AboutContent->wap_sec2_image }}" alt="{{ $AboutContent->wap_sec1_heading }}">
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-center px-5 px-md-5">
                    <div class="aboutSec2ContentContainer">
                        <h3>{{ $AboutContent->wap_sec2_title }}</h3>
                        <p class="m-0 p-0 py-2 aboutSec2ContentSubTitle">{{ $AboutContent->wap_sec2_sub_title }}</p>
                        <p class="m-0 p-0 py-3">{{ $AboutContent->wap_sec2_desc }}</p>
                        <div class="d-flex align-items-center justify-content-center mt-3">
                            <img src="{{ $AboutContent->wap_sec2_signature_image }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .aboutSec3 .theme_heading {
            color: var(--brown) !important;
            margin: 15px 0 !important;
        }

        .aboutSec3Card h3 {
            font-family: Archivo_Bold;
            font-size: clamp(1.6rem, 2vw, 2rem);
            font-weight: bold;
            color: var(--black);
            margin: 15px 0;
            text-align: center;
        }

        .aboutSec3Card p {
            font-family: Archivo_Regular;
            font-size: 1.4rem;
            color: var(--black);
            line-height: 1.3;
            text-align: center;
        }

        /* @media (max-width: 768px) {
                                                                .aboutSec3Card h3 {
                                                                    text-align: start !important;
                                                                }

                                                                .aboutSec3Card p {
                                                                    text-align: start !important;
                                                                }
                                                            } */
    </style>

    <div class="aboutSection1">
        <div class="aboutSec1Container aboutSec3">
            <div class="theme_heading">
                {{ $AboutContent->wap_sec3_heading }}
            </div>
            <div class="theme_desc primaryText1">
                {{ $AboutContent->wap_sec3_desc }}
            </div>
            <div class="row m-0 py-5 mt-5 d-flex justify-content-center">
                <div class="col-6 col-md-3 aboutSec3Card">
                    <div class="aboutSec3IconContainer d-flex align-items-center justify-content-center">
                        <img src="{{ $AboutContent->wap_sec3_icon1 }}" alt="">
                    </div>
                    <h3>{{ $AboutContent->wap_sec3_icon1_heading }}</h3>
                    <p>{{ $AboutContent->wap_sec3_icon1_desc }}</p>
                </div>

                <div class="col-6 col-md-3 aboutSec3Card">
                    <div class="aboutSec3IconContainer d-flex align-items-center justify-content-center">
                        <img src="{{ $AboutContent->wap_sec3_icon2 }}" alt="">
                    </div>
                    <h3>{{ $AboutContent->wap_sec3_icon2_heading }}</h3>
                    <p>{{ $AboutContent->wap_sec3_icon2_desc }}</p>
                </div>

                <div class="col-6 col-md-3 aboutSec3Card">
                    <div class="aboutSec3IconContainer d-flex align-items-center justify-content-center">
                        <img src="{{ $AboutContent->wap_sec3_icon3 }}" alt="">
                    </div>
                    <h3>{{ $AboutContent->wap_sec3_icon3_heading }}</h3>
                    <p>{{ $AboutContent->wap_sec3_icon3_desc }}</p>
                </div>

                <div class="col-6 col-md-3 aboutSec3Card">
                    <div class="aboutSec3IconContainer d-flex align-items-center justify-content-center">
                        <img src="{{ $AboutContent->wap_sec3_icon4 }}" alt="">
                    </div>
                    <h3>{{ $AboutContent->wap_sec3_icon4_heading }}</h3>
                    <p>{{ $AboutContent->wap_sec3_icon4_desc }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="aboutSection1">
        <div class="aboutSec1Container">
            <div class="row m-0">
                <div class="col-md-6 d-flex align-items-center">
                    <div class="aboutSec1ContainerContent">
                        <h3>
                            {{ $AboutContent->wap_sec4_heading }}
                        </h3>
                        <p>
                            {{ $AboutContent->wap_sec4_desc }}
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="aboutSec1ContainerImage">
                        <img src="{{ $AboutContent->wap_sec4_image }}" alt="{{ $AboutContent->wap_sec4_heading }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .aboutSec5Card {
            position: relative;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .aboutSec5CardImage {
            position: relative;
            width: 100%;
            height: 280px;
        }

        .aboutSec5CardImage img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .overlay {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
            text-transform: uppercase;
            transition: 0.3s ease-in-out;
        }

        .aboutSec5CardImage:hover .overlay {
            background: rgba(0, 0, 0, 0.6);
        }
    </style>

    {{-- <div class="aboutSection1">
        <div class="aboutSec1Container aboutSec3">
            <div class="theme_heading">
                {{ $AboutContent->wap_sec5_heading }}
            </div>
            <div class="theme_desc primaryText1">
                {{ $AboutContent->wap_sec5_desc }}
            </div>
            <div class="aboutSec5Container">
                <div class="row m-0">
                    <div class="col-md-4 col-6">
                        <div class="aboutSec5Card">
                            <div class="aboutSec5CardImage">
                                <img src="{{ $AboutContent->wap_sec3_icon4 }}" alt="Spicy">
                                <div class="overlay">SPICY</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="aboutSec5Card">
                            <div class="aboutSec5CardImage">
                                <img src="{{ $AboutContent->wap_sec3_icon4 }}" alt="Floral">
                                <div class="overlay">FLORAL</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="aboutSec5Card">
                            <div class="aboutSec5CardImage">
                                <img src="{{ $AboutContent->wap_sec3_icon4 }}" alt="Woody">
                                <div class="overlay">WOODY</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="aboutSec5Card">
                            <div class="aboutSec5CardImage">
                                <img src="{{ $AboutContent->wap_sec3_icon4 }}" alt="Citrus">
                                <div class="overlay">CITRUS</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="aboutSec5Card">
                            <div class="aboutSec5CardImage">
                                <img src="{{ $AboutContent->wap_sec3_icon4 }}" alt="Oud">
                                <div class="overlay">OUD</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="aboutSec5Card">
                            <div class="aboutSec5CardImage">
                                <img src="{{ $AboutContent->wap_sec3_icon4 }}" alt="Fruity">
                                <div class="overlay">FRUITY</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="aboutSec5Card">
                            <div class="aboutSec5CardImage">
                                <img src="{{ $AboutContent->wap_sec3_icon4 }}" alt="Fresh">
                                <div class="overlay">FRESH</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}


    <style>
        .aboutSec6ImageContainer {
            overflow: hidden;
            position: relative;
        }

        .aboutSec6ImageContainer img {
            transition: transform 0.3s ease-in-out;
            /* black color opcaity; */

        }

        .aboutSec6ImageContainer:hover img {
            transform: scale(1.05);
        }

        .explore-btn {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            text-align: center;
            font-weight: bold;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.9);
            /* border-radius: 5px; */
            text-decoration: none;
            color: #000;
            display: block;
            text-transform: uppercase;
            font-size: 14px;
        }

        /* .explore-btn:hover {
                                                                    background: #000;
                                                                    color: #fff;
                                                                } */
    </style>

    {{-- <div class="aboutSection1 py-5">
        <div class="aboutSec1Container text-center mb-4">
            <h2 class="theme_heading">
                {{ $AboutContent->wap_sec6_heading }}
            </h2>
        </div>
        <div class="">
            <div class="row g-4 m-0">
                <div class="col-md-4">
                    <div class="aboutSec6ImageContainer position-relative">
                        <img src="{{ $AboutContent->wap_sec7_image1 }}" class="img-fluid w-100" alt="">
                        <a href="#" class="explore-btn">Explore Signature Fragrances</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="aboutSec6ImageContainer position-relative">
                        <img src="{{ $AboutContent->wap_sec7_image2 }}" class="img-fluid w-100" alt="">
                        <a href="#" class="explore-btn">Explore the Reserve Collection</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="aboutSec6ImageContainer position-relative">
                        <img src="{{ $AboutContent->wap_sec7_image3 }}" class="img-fluid w-100" alt="">
                        <a href="#" class="explore-btn">Explore Our Sample Sets</a>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
@endsection
