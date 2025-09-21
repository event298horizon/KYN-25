@extends('layout.mainlayout')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/styles/pages/testimonial.css') }}">   
@endsection
@section('main')
    <section class="section">
        <div class="container">
            <div class="section-padding text-center text-sm-start">
                <p class="primaryText">Welcome to NaivoTech</p>
                <h1 class="mainTitle fw-600">Known More About <span class="primary_clr">Innovatives</span></h1>
                <p class="primaryText black_offset_clr_1">
                    At NaivoTech, we embrace the diversity of learning paths for every child. While not every student may
                    become a coder, we recognize the invaluable role of STEM learning powered by futuristic technologies in
                    shaping the future of our world. Our mission is to empower students with the skills they need to thrive
                    in the digital age, and to inspire them to become the innovators and leaders of tomorrow.
                </p>
                <div class="img-fluid my-4 my-md-5">
                    <img src="https://vilab.co.in/assets/images/about-banner.jpg" width="400" alt="about us">
                </div>
            </div>
            <div class="section-padding">
                <h2 class="mainTitle fw-600 text-center mb-4">Whats makes us <span class="primary_clr">Different</span></h2>
                <div class="row m-0">
                    <div class="col-md-6">
                        <p class="primaryText black_offset_clr_1">
                            We are a team of passionate educators, engineers, and designers who are committed to creating a
                            world where every child has the opportunity to learn, create, and innovate. Our programs are
                            designed to be fun, engaging, and hands-on, so that students can develop the skills they need to
                            succeed in the 21st century. We believe that every child has the potential to change the world
                        </p>
                        <p class="primaryText black_offset_clr_1">
                            Our programs are designed to be fun, engaging, and hands-on, so that students can develop the
                            skills they need to succeed in the 21st century. We believe that every child has the potential
                            to change the world
                        </p>
                        <p class="primaryText black_offset_clr_1">
                            Our programs are designed to be fun, engaging, and hands-on, so that students can develop the
                            skills they need to succeed in the 21st century. We believe that every child has the potential
                            to change the world
                        </p>
                        <p class="primaryText black_offset_clr_1">
                            Our programs are designed to be fun, engaging, and hands-on, so that students can develop the
                            skills they need to succeed in the 21st century. We believe that every child has the potential
                            to change the world
                        </p>
                        <p class="primaryText black_offset_clr_1">
                            Our programs are designed to be fun, engaging, and hands-on, so that students can develop the
                            skills they need to succeed in the 21st century. We believe that every child has the potential
                            to change the world
                        </p>
                    </div>
                    <div class="col-md-6">
                        <img src="https://vilab.co.in/assets/images/about-banner.jpg" alt="">
                    </div>
                </div>
            </div>


            <div class="section-padding">
                @include('include.testimonial')
            </div>
        </div>
    </section>

    

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
@endsection
@endsection
