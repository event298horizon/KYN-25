@extends('layout.schoolLayout')
@section('title', 'Vilab School')
@section('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/styles/pages/product_card.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/pages/testimonial.css') }}">
    <link rel="preload" as="image" href="{{ asset('assets/images/carousel-image-1.webp') }}">

    <style>
        .course_category .image_container {
            width: 6rem;
            height: 6rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .course_category .course_category_card {
            background: var(--bg-secondary-1, #F5F4F4);
        }

        .course_category .course_category_card,
        .course_category .text-secondary,
        .course_category .image_container,
        .course_category .image_container span {
            transition: all 180ms ease;
        }

        .course_category .course_category_card:hover {
            background: var(--primary-clr);
            color: var(--white-clr);
        }

        .course_category .course_category_card:hover .text-secondary {
            color: var(--white-clr) !important;
        }

        .course_curriculum_card {
            transition: transform 0.3s ease-in-out;
        }

        .course_curriculum_card:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transform: scale(1.05);
            transition: transform 0.3s ease-in-out;
        }

        .popular_school_card {
            padding: 3em;
            box-shadow: rgba(50, 50, 93, 0.25) 0px 2px 5px -1px, rgba(0, 0, 0, 0.3) 0px 1px 3px -1px;
            transition: transform 0.3s;
        }

        .popular_school_card:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transform: scale(1.05);
        }

        .splideSchools .splide__track {
            overflow: hidden;
        }

        .splideSchools .splide__list {
            display: flex;
            animation: scroll 15s linear infinite;
            /* Infinite smooth scrolling */
        }

        @keyframes scroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-100%);
            }
        }


        @media all and (min-width: 768px) {

            .popular_school>div:nth-child(odd) {
                padding-right: 5em;
            }

            .popular_school>div:nth-child(even) {
                padding-left: 5em;
            }
        }

        @media all and (max-width: 576px) {
            .school_need .rounded-pill {
                border-radius: 0px !important;
            }

            .hero_section .secondary_action_btn, .hero_section .primary_action_btn{
                flex-grow: 1;
                justify-content: center;
            }
        }
    </style>
@endsection
@section('main')

    <main>
        <section class="hero_section section" id='home'>
            <div class="container">
                <div class="row m-0 section-padding flex-column-reverse flex-lg-row align-items-center">
                    <div class="col-lg-7">
                        <h2 class="primaryText mb-md-5 mb-3 text-lg-start text-center black_offset_clr_1 fw-500">Better
                            Learning Future With Us</h2>

                        <div class="mb-4 text-lg-start text-center">
                            <h1 class="mainTitle fw-bold">India's<span class="primary_clr"> No. 1 Programs</span></h1>
                        </div>
                        <p class="primaryText black_offset_clr_1 col-md-10 pb-3">India's No. 1 robotics programs offer
                            cutting-edge
                            curriculum and hands-on training, preparing students to excel in the rapidly evolving field
                            of robotics.</p>
                        <div class="d-flex align-items-center gap-4">
                            <a href="#meeting"
                                class="secondaryText1 text-decoration-none secondary_action_btn fw-500 p-3 px-4 d-flex align-items-center">
                                <span>Book a Demo</span>
                            </a>

                            <a href="{{ asset('assets/files/Prospectus_NT_25-26.pdf') }}" download
                                class="secondaryText1 text-decoration-none primary_action_btn fw-500 p-3 px-4 d-flex align-items-center text-white">
                                <span>Download PDF</span>
                            </a>

                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="hero_carousel z-0 carousel slide carousel-fade rounded-3 mx-auto mb-4 mb-md-0 "
                            data-bs-ride="carousel" data-bs-interval="2000">
                            <div class="carousel-inner">
                                <div class="carousel-item active rounded-3 overflow-hidden">
                                    <img class="d-block w-100" src="{{ asset('assets/images/carousel-image-1.jpg') }}"
                                        alt="First slide">
                                    {{-- <video class="rounded-5 hero_section_video" loop
                                            src="{{ asset('assets/videos/demo-video.mp4') }}" autoplay muted></video> --}}
                                </div>
                                {{-- <div class="carousel-item">
                                <img class="d-block w-100" src="{{ asset('assets/images/carousel-image-2.jpg') }}"
                                    alt="Second slide">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100" src="{{ asset('assets/images/carousel-image-3.jpg') }}"
                                    alt="Third slide">
                            </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id='top-skills'>
            <div class="container">
                <div class="section-padding">
                    <p class="primaryText mb-md-3 text-sm-center black_offset_clr_1 mb-2 lh-125 fw-500 text-uppercase">
                        Course Categories</p>
                    <h2 class="mb-2 mb-md-0 secondaryTitle1 text-sm-center m-0 fw-600">Top Trending Skills</h2>

                    <div class="section-padding">
                        <div class="row m-0 course_category row-gap-md-5 row-gap-2">
                            @if (count($trendingCategory) > 0)
                                @foreach ($trendingCategory as $category)
                                    <div class="col-md-4 col-xs-6 px-md-4 px-sm-3 p-2 text-center text-sm-start">
                                        <div
                                            class="course_category_card p-4 rounded-3 d-flex flex-column h-100 flex-md-row align-items-center gap-3 gap-md-4">
                                            <div class="bg-white rounded-3 image_container">
                                                <span class="secondaryTitle1 primary_clr">
                                                    {{-- bag icon --}}
                                                    {{-- <i class="fas fa-briefcase"></i> --}}
                                                    <img src="{{ $category->category_image }}"
                                                        alt="{{ $category->category_meta_title }}" width="60">
                                                </span>
                                            </div>
                                            <div class="mt-auto">
                                                <h3 class="fw-500 primaryText mb-1">{{ $category->category_name }}</h3>
                                                <p class="m-0 text-secondary secondaryText1">{{ $category->course_count }}
                                                    Course</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id='our-curriculum'>
            <div class="container">
                <div class="section-padding">
                    <p class="primaryText mb-md-3 text-sm-center black_offset_clr_1 mb-2 lh-125 fw-500 text-uppercase">Our
                        Curriculum</p>
                    <h2 class="mb-2 mb-md-0 secondaryTitle1 text-sm-center m-0 fw-600">We bring world-class STEM resources
                        to your school aligned with NEP 2020</h2>

                    <div class="section-padding">
                        <div class="row m-0 course_curriculum row-gap-md-5 row-gap-4">
                            <div class="col-lg-4 col-xl-3 col-sm-6 px-md-3 p-0">
                                <div
                                    class="p-md-4 p-3 py-md-5 py-4 bg_primary_clr course_curriculum_card h-100 rounded-3 row flex-column m-0">
                                    <h4 class="secondaryTitle2 fw-600 text-white mb-md-4 mb-3 m-0">Deployment of STEM &
                                        Innovation Lab</h4>

                                    <ul class="list-unstyled m-0">
                                        <li class='text-white primaryText1 mb-2'>Lab establishment</li>
                                        <li class='text-white primaryText1 mb-2'>STEM kits</li>
                                        <li class='text-white primaryText1 mb-2'>Trainers</li>
                                        <li class='text-white primaryText1 mb-2'>Daily lab consumables</li>
                                        <li class='text-white primaryText1 mb-2'>Lab upgrades</li>
                                        <li class='text-white primaryText1 mb-2'>Hackathons</li>
                                        <li class='text-white primaryText1 mb-2'>Challenges</li>
                                        <li class='text-white primaryText1 mb-0'>Certificate</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-3 col-sm-6 px-md-3 p-0">
                                <div
                                    class="p-md-4 p-3 py-md-5 py-4 bg_primary_clr course_curriculum_card h-100 rounded-3 row flex-column m-0">
                                    <h4 class="secondaryTitle2 fw-600 text-white mb-md-4 mb-3 m-0">STEM Curriculum with
                                        Continuous Tracking</h4>

                                    <ul class="list-unstyled m-0">
                                        <li class='text-white primaryText1 mb-2'>NEP Aligned</li>
                                        <li class='text-white primaryText1 mb-2'>Emerging Technology Focus</li>
                                        <li class='text-white primaryText1 mb-2'>Holistic Student Development</li>
                                        <li class='text-white primaryText1 mb-2'>Financial Literacy Integration</li>
                                        <li class='text-white primaryText1 mb-2'>Continuous Assessments</li>
                                        <li class='text-white primaryText1 mb-2'>Entrepreneurship</li>
                                        <li class='text-white primaryText1 mb-0'>Skill Modules</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-3 col-sm-6 px-md-3 p-0">
                                <div
                                    class="p-md-4 p-3 py-md-5 py-4 bg_primary_clr course_curriculum_card h-100 rounded-3 row flex-column m-0">
                                    <h4 class="secondaryTitle2 fw-600 text-white mb-md-4 mb-3 m-0">Industry 4.0 Technologies
                                    </h4>

                                    <ul class="list-unstyled m-0">
                                        <li class='text-white primaryText1 mb-2'>Robotics</li>
                                        <li class='text-white primaryText1 mb-2'>Artificial Intelligence</li>
                                        <li class='text-white primaryText1 mb-2'>Coding</li>
                                        <li class='text-white primaryText1 mb-2'>Design Thinking</li>
                                        <li class='text-white primaryText1 mb-2'>Space &amp; Rocketry</li>
                                        <li class='text-white primaryText1 mb-2'>Internet of Things</li>
                                        <li class='text-white primaryText1 mb-0'>Virtual &amp; Augmented Reality</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-3 col-sm-6 px-md-3 p-0">
                                <div
                                    class="p-md-4 p-3 py-md-5 py-4 bg_primary_clr course_curriculum_card h-100 rounded-3 row flex-column m-0">
                                    <h4 class="secondaryTitle2 fw-600 text-white mb-md-4 mb-3 m-0">Lab Upgradation &
                                        Showcases</h4>

                                    <ul class="list-unstyled m-0">
                                        <li class='text-white primaryText1 mb-2'>Continuous lab upgrades</li>
                                        <li class='text-white primaryText1 mb-2'>Tech-fests in school</li>
                                        <li class='text-white primaryText1 mb-2'>Participation in challenges</li>
                                        <li class='text-white primaryText1 mb-2'>National level presence</li>
                                        <li class='text-white primaryText1 mb-2'>Automate school campus</li>
                                        <li class='text-white primaryText1 mb-0'>Regular project presentations</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-padding">
                    <p class="primaryText mb-md-3 text-sm-center black_offset_clr_1 mb-2 lh-125 fw-500 text-uppercase">
                        POPULAR FOR SCHOOLS</p>
                    <h2 class="mb-2 mb-md-0 secondaryTitle1 text-sm-center m-0 fw-600">We Cover All The Costs to Get
                        Everything Set up for Your School</h2>

                    <div class="section-padding px-0">
                        <div class="row m-0 popular_school row-gap-md-5 row-gap-4">
                            <div class="col-sm-6">
                                <div
                                    class="h-100 rounded-4 bg-white popular_school_card border border-secondary  d-flex gap-md-4 gap-3 align-items-center flex-column flex-md-row">
                                    <div class="image_container p-3 bg_primary_clr flex-shrink-0 mb-3 mb-md-0">
                                        <img src="{{ asset('assets/images/school/innovation.jpeg') }}" alt="innovation"
                                            width="40" height="40">
                                    </div>
                                    <div>
                                        <h4 class="primaryText fw-500 mb-2">State-of-Art Innovation Lab Setup</h4>
                                        <p class="m-0 secondaryText1 black_offset_clr_1 col-md-10">NaivoTech’s cutting-edge
                                            STEM lab infrastructure and equipment
                                            Turnkey solution for seamless implementation</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div
                                    class="h-100 rounded-4 bg-white popular_school_card border border-secondary  d-flex gap-md-4 gap-3 align-items-center flex-column flex-md-row">
                                    <div class="image_container p-3 bg_primary_clr flex-shrink-0 mb-3 mb-md-0">
                                        <img src="{{ asset('assets/images/school/certified-trainers.jpeg') }}"
                                            alt="certified trainers" width="40" height="40">
                                    </div>
                                    <div>
                                        <h4 class="primaryText fw-500 mb-2">Certified Trainers</h4>
                                        <p class="m-0 secondaryText1 black_offset_clr_1 col-md-10">Experienced and
                                            qualified trainers from NaivoTech.
                                            Comprehensive training and capacity building programs</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div
                                    class="h-100 rounded-4 bg-white popular_school_card border border-secondary  d-flex gap-md-4 gap-3 align-items-center flex-column flex-md-row">
                                    <div class="image_container p-3 bg_primary_clr flex-shrink-0 mb-3 mb-md-0">
                                        <img src="{{ asset('assets/images/school/course-kits.jpeg') }}" alt="course kits"
                                            width="40" height="40">
                                    </div>
                                    <div>
                                        <h4 class="primaryText fw-500 mb-2">Complete Course Kits</h4>
                                        <p class="m-0 secondaryText1 black_offset_clr_1 col-md-10">NaivoTech’s curated kits
                                            for Robotics, IoT, Drones, AR/VR, Space-Tech, and more
                                            Aligned with the latest industry and curriculum standards</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div
                                    class="h-100 rounded-4 bg-white popular_school_card border border-secondary  d-flex gap-md-4 gap-3 align-items-center flex-column flex-md-row">
                                    <div class="image_container p-3 bg_primary_clr flex-shrink-0 mb-3 mb-md-0">
                                        <img src="{{ asset('assets/images/school/stem.jpeg') }}" alt="stem"
                                            width="40" height="40">
                                    </div>
                                    <div>
                                        <h4 class="primaryText fw-500 mb-2">STEM Learning Program</h4>
                                        <p class="m-0 secondaryText1 black_offset_clr_1 col-md-10">NaivoTech’s
                                            comprehensive learning content for grades 1-12
                                            Project-based activities and assessments</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div
                                    class="h-100 rounded-4 bg-white popular_school_card border border-secondary  d-flex gap-md-4 gap-3 align-items-center flex-column flex-md-row">
                                    <div class="image_container p-3 bg_primary_clr flex-shrink-0 mb-3 mb-md-0">
                                        <img src="{{ asset('assets/images/school/daily-labs.jpeg') }}" alt="daily labs"
                                            width="40" height="40">
                                    </div>
                                    <div>
                                        <h4 class="primaryText fw-500 mb-2">Daily Lab Consumables</h4>
                                        <p class="m-0 secondaryText1 black_offset_clr_1 col-md-10">Continuous supply of lab
                                            materials and consumables from NaivoTech
                                            No worries about damages or replacements</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div
                                    class="h-100 rounded-4 bg-white popular_school_card border border-secondary  d-flex gap-md-4 gap-3 align-items-center flex-column flex-md-row">
                                    <div class="image_container p-3 bg_primary_clr flex-shrink-0 mb-3 mb-md-0">
                                        <img src="{{ asset('assets/images/school/lab-upgrades.jpeg') }}"
                                            alt="lab upgrades" width="40" height="40">
                                    </div>
                                    <div>
                                        <h4 class="primaryText fw-500 mb-2">Continuous Lab Upgrades</h4>
                                        <p class="m-0 secondaryText1 black_offset_clr_1 col-md-10">NaivoTech’s regular
                                            technology and curriculum updates
                                            Ensuring relevance and keeping labs future-ready</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div
                                    class="h-100 rounded-4 bg-white popular_school_card border border-secondary  d-flex gap-md-4 gap-3 align-items-center flex-column flex-md-row">
                                    <div class="image_container p-3 bg_primary_clr flex-shrink-0 mb-3 mb-md-0">
                                        <img src="{{ asset('assets/images/school/student-ecosystem.jpeg') }}"
                                            alt="student system" width="40" height="40">
                                    </div>
                                    <div>
                                        <h4 class="primaryText fw-500 mb-2">Student Support Ecosystem</h4>
                                        <p class="m-0 secondaryText1 black_offset_clr_1 col-md-10">Guidance and mentorship
                                            for national/international challenges
                                            Connections with NaivoTech’s domain experts for further learning</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div
                                    class="h-100 rounded-4 bg-white popular_school_card border border-secondary  d-flex gap-md-4 gap-3 align-items-center flex-column flex-md-row">
                                    <div class="image_container p-3 bg_primary_clr flex-shrink-0 mb-3 mb-md-0">
                                        <img src="{{ asset('assets/images/school/management.jpeg') }}" alt="management"
                                            width="40" height="40">
                                    </div>
                                    <div>
                                        <h4 class="primaryText fw-500 mb-2">Complete Management & Accountability</h4>
                                        <p class="m-0 secondaryText1 black_offset_clr_1 col-md-10">NaivoTech’s end-to-end
                                            ownership and operational support
                                            Comprehensive performance tracking and reporting</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <section class="section">
            <div class="container">
                <div class="section-padding">
                    <p class="primaryText mb-md-3 text-sm-center black_offset_clr_1 mb-2 lh-125 fw-500 text-uppercase">
                        NEED FROM SCHOOLS</p>
                    <h2 class="mb-2 mb-md-0 secondaryTitle1 text-sm-center m-0 fw-600">WHAT WE NEED FROM SCHOOL</h2>

                    <div class="section-padding school_need px-0">
                        <div class="rounded-4 p-sm-4 bg_secondary_1">
                            <div
                                class="rounded-pill w-100 bg-white p-3 d-flex align-items-sm-center gap-sm-2 gap-3 flex-column flex-sm-row mb-sm-3 mb-1">
                                <div
                                    class="icon_box flex-shrink-0 p-md-3 p-2 primaryText1 bg_primary_clr text-white d-flex align-items-center justify-content-center">
                                    1
                                </div>
                                <div class="d-flex align-items-md-center flex-column flex-md-row gap-md-4 gap-1 ms-4 ms-sm-0">
                                    <h4 class="primaryText fw-600 m-0">Lab Space:</h4>
                                    <p class="m-0 secondaryText black_offset_clr_1">a minimum where 25-40 students can be
                                        accommodated comfortably</p>
                                </div>
                            </div>
                            <div
                                class="rounded-pill w-100 bg-white p-3 d-flex align-items-sm-center pt-sm-0 pt-5 gap-sm-2 gap-3 flex-column flex-sm-row mb-sm-3 mb-1">
                                <div
                                    class="icon_box flex-shrink-0 p-md-3 p-2 primaryText1 bg_primary_clr text-white d-flex align-items-center justify-content-center">
                                    2
                                </div>
                                <div class="d-flex align-items-md-center flex-column flex-md-row gap-md-4 gap-1 ms-4 ms-sm-0">
                                    <h4 class="primaryText fw-600 m-0">Basic Amenities:</h4>
                                    <p class="m-0 secondaryText black_offset_clr_1">Chairs, desks, board, access to
                                        computer lab with internet connectivity</p>
                                </div>
                            </div>
                            <div
                                class="rounded-pill w-100 bg-white p-3 d-flex align-items-sm-center pt-sm-0 pt-5 gap-sm-2 gap-3 flex-column flex-sm-row mb-sm-3 mb-1">
                                <div
                                    class="icon_box flex-shrink-0 p-md-3 p-2 primaryText1 bg_primary_clr text-white d-flex align-items-center justify-content-center">
                                    3
                                </div>
                                <div class="d-flex align-items-md-center flex-column flex-md-row gap-md-4 gap-1 ms-4 ms-sm-0">
                                    <h4 class="primaryText fw-600 m-0">STEM & Innovation Lab Fee:</h4>
                                    <p class="m-0 secondaryText black_offset_clr_1">Mandatory yearly fee for Innovation Lab
                                        from all your school's students.</p>
                                </div>
                            </div>
                            <div
                                class="rounded-pill w-100 bg-white p-3 d-flex align-items-sm-center pt-sm-0 pt-5 gap-sm-2 gap-3 flex-column flex-sm-row">
                                <div
                                    class="icon_box flex-shrink-0 p-md-3 p-2 primaryText1 bg_primary_clr text-white d-flex align-items-center justify-content-center">
                                    4
                                </div>
                                <div class="d-flex align-items-md-center flex-column flex-md-row gap-md-4 gap-1 ms-4 ms-sm-0">
                                    <h4 class="primaryText fw-600 m-0">Memorandum Of Association:</h4>
                                    <p class="m-0 secondaryText black_offset_clr_1">An MoU with the school for 3 years, and
                                        we can also renew mutually</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id='about'>
            <div class="container">
                <div class="section-padding">
                    <div class="row m-0">
                        <div class="col-md-6 pe-md-5">
                            <div class="rounded-3 overflow-hidden"><img src="https://new.vilab.co.in/assets/images/simple_steps.webp" alt=""></div>
                        </div>
                        <div class="col-md-6">
                            <h2 class="mb-2 mb-md-0 secondaryTitle m-0 fw-600">Benefits of Partnering with VIL</h2>
                            <div class="py-md-5 py-4">
                                <div class="row m-0 mb-4">
                                    <div class="col-2 col-md-1 d-flex justify-content-center mb-3">
                                        <div class="icon_box d-flex flex-shrink-0 align-items-center justify-content-center">
                                            {{-- industry expert icon --}}
                                            <span class="primaryText"><i class="fas fa-industry"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-11 ms-4 ms-sm-0">
                                        <h4 class="primaryText fw-600 mb-3">Industry Expert Instructor</h4>
                                        <p class="secondaryText black_offset_clr_2 me-md-5">
                                            An Industry Expert Instructor is a seasoned professional who brings extensive real-world experience to the classroom.
                                        </p>
                                    </div>
                                </div>
                                <div class="row m-0 mb-4">
                                    <div class="col-2 col-md-1 d-flex justify-content-center mb-3">
                                        <div class="icon_box d-flex flex-shrink-0 align-items-center justify-content-center">
                                            {{-- diary expert icon --}}
                                            <span class="primaryText"><i class="fas fa-book"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-11 ms-4 ms-sm-0">
                                        <h4 class="primaryText fw-600 mb-3">Up-to-Date Course Content</h4>
                                        <p class="secondaryText black_offset_clr_2 me-md-5">
                                            Up-to-date course content ensures students learn the latest advancements and best practices, equipping them with relevant skills for today’s professional environment.
                                        </p>
                                    </div>
                                </div>
                                <div class="row m-0 mb-4">
                                    <div class="col-2 col-md-1 d-flex justify-content-center mb-3">
                                        <div class="icon_box d-flex flex-shrink-0 align-items-center justify-content-center">
                                            {{-- medal icon --}}
                                            <span class="primaryText"><i class="fas fa-medal"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-11 ms-4 ms-sm-0">
                                        <h4 class="primaryText fw-600 mb-3">Hands-on Kit for Practical Learning</h4>
                                        <p class="secondaryText black_offset_clr_2 me-md-5">
                                            A hands-on kit for practical learning provides students with tangible tools and materials to apply theoretical knowledge through real-world, experiential activities.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <a href="#" class="secondaryText1 text-decoration-none primary_action_btn rounded-3 fw-500 p-3 px-4 d-flex align-items-center text-white">
                                <span>Know About Us</span>
                                <span class="ms-2">
                                    {{-- arrow right icon --}}
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-padding">
                    <h2 class="mb-2 mb-md 0 secondaryTitle1 text-sm-center m-0 fw-600">Schools that trust Us! Join Us today
                    </h2>
                    <div class="splide splideSchools py-4">
                        <div class="splide__track">
                            <div class="splide__list">
                                @foreach ($schoolIcons as $school)
                                    <div class="splide__slide">
                                        <img src="{{ asset($school->url) }}" alt="{{ $school->name }}" width="150">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section"  id="meeting">
            <div class="container">
                <div class="section-padding">
                    <p class="primaryText mb-md-3 text-sm-center black_offset_clr_1 mb-2 lh-125 fw-500 text-uppercase">
                        Contact</p>
                    <h2 class="mb-2 mb-md-0 secondaryTitle1 text-sm-center m-0 fw-600">Book a meeting</h2>
                    <div class="row m-0 py-md-5 py-4 ">
                        <div class="col-md-6 pe-md-5">
                            <div class="rounded-3 overflow-hidden mb-4"><img src="https://new.vilab.co.in/assets/images/contact-us.webp" alt=""></div>
                            <p class="secondaryTitle1 primary_clr mb-0 fw-500">Book an Intro Meeting</p>
                            <p class="primaryText black_offset_clr_1 col-md-10">Or Call us Today at
                                <a href="tel:+917007362892" class="text-decoration-none text-dark">(+91) 7007362892</a>, <a href="tel:+919653006686" class="text-decoration-none text-dark">9653006686</a></p>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded-2 bg_secondary_1">
                                <div class="p-4">
                                    <form action="{{route('CourseEnquiry')}}" method="post" autocomplete="off">
                                        @csrf
                                        <input type="hidden" name="enquiryType" value="1" id='enquiryType'>
                                        <div class="mb-3 mb-md-4">
                                            <label for="csd_name" class="form-label secondaryText1">School Name</label>
                                            <input type="text" class="form-control rounded secondaryText p-3" placeholder="Enter School Name" id="csd_name" name="csd_name"
                                                required>
                                        </div>
                                        <div class="mb-3 mb-md-4">
                                            <label for="csd_principal_name" class="form-label secondaryText1">Principal Name</label>
                                            <input type="text" class="form-control rounded secondaryText p-3" placeholder="Enter Principal Name" id="csd_principal_name" name="csd_principal_name"
                                                required>
                                        </div>
                                        <div class="mb-3 mb-md-4">
                                            <label for="csd_email" class="form-label secondaryText1">Email</label>
                                            <input type="email" class="form-control rounded secondaryText p-3" placeholder="Email" id="csd_email" name="csd_email"
                                                required>
                                        </div>
                                        <div class="mb-3 mb-md-4">
                                            <label for="csd_phoneNo" class="form-label secondaryText1">Phone</label>
                                            <input type="tel" class="form-control rounded secondaryText p-3" id="csd_phoneNo" placeholder="Phone" name="csd_phoneNo"
                                                required>
                                        </div>
                                        <button type="submit"
                                            class="primaryText text-center text-decoration-none primary_action_btn mt-md-5 mt-4 w-100 rounded border-0 fw-500 p-2 px-4 d-flex justify-content-center align-items-center text-white">
                                            Submit
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


    </main>

@endsection
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>

    <script>
        // create a splide infinite slider 
        document.addEventListener("DOMContentLoaded", function() {
            const splide = new Splide(".splideSchools", {
                type: "loop",
                perPage: 4,
                perMove: 1,
                gap: "1rem",
                autoplay: true,
                pauseOnHover: false,
                interval: 0,
                speed: 6000,
                pagination: false,
                arrows: false,
                drag: false,
                breakpoints: {
                    768: {
                        perPage: 3
                    },
                    576: {
                        perPage: 2
                    },
                },
            }).mount();


            const track = document.querySelector(".splide__list");


            track.addEventListener("mouseenter", () => {
                track.style.animationPlayState = "paused";
            });


            track.addEventListener("mouseleave", () => {
                track.style.animationPlayState = "running";
            });
        });
    </script>

@endsection
