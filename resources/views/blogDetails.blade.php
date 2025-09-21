@extends('layout.mainlayout')
@section('main')
    <style>
        .blogDetailsContainer {
            width: 80%;
            margin: 0 auto;
        }

        .blogDetailsImage img {
            width: 100%;
            height: 100%;
        }

        .blogDetailsContent {
            width: 50%;
            margin: 0 auto;
        }

        .blogDetailsContent h1 {
            font-family: Archivo_Medium;
            font-size: clamp(2.8rem, 2vw, 4.2rem);
            font-weight: bold;
            color: #333;
        }

        .blogDetailsContent span {
            font-family: Archivo_Regular;
            font-size: clamp(1.2rem, 2vw, 1.2rem);
            color: #333;
        }

        .blogDetailsContent div p {
            font-family: Archivo_Medium;
            font-size: clamp(1.5rem, 2vw, 1.6rem);
            color: #333;
            margin-top: 20px;
        }

        .blogDetailsContent div p span {
            font-family: Archivo_Medium;
            font-size: clamp(1.5rem, 2vw, 1.6rem);
            color: #000000 !important;
            margin-top: 20px;
        }

        @media (max-width: 992px) {
            .blogDetailsContent {
                width: 80%;
            }
        }

        @media (max-width: 768px) {
            .blogDetailsContent {
                width: 80%;
            }
        }
    </style>

    <div class="blogDetailsContainer">
        <div class="blogDetailsImage">
            <img src="{{ $blog->blogImage }}" alt="{{ $blog->blogTitle }}">
        </div>
    </div>
    <div class="blogDetailsContent py-5">
        <h1>{{ $blog->blogTitle }}</h1>
        <span>{{ date('M d, Y', (int) $blog->blogCreatedTime) }}</span>
        <div class="py-3" >{!! $blog->blogDescription !!}</div>
        <div>{!! $blog->blogContent !!}</div>
    </div>
@endsection
