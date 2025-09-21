@extends('layout.mainlayout')
@section('title', 'Vilab')
@section('styles')

    {{-- @csrf --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- scripts file --}}

    {{-- styles file --}}
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/styles/pages/product_card.css') }}">
    <style>
        .course_header .course_description * {
            font-size: var(--fs-secondary-text) !important;
        }

        @media all and (max-width: 576px) {
            .course_sub_section .primaryText {
                font-size: clamp(1.25rem, 1.8vw + .65rem, 1.4rem);
            }
        }
    </style>
    <!-- Internal CSS for Styling -->
    <style>
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: #fff;
            width: 90%;
            max-width: 800px;
            position: relative;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .close-modal {
            position: absolute;
            top: 10px;
            right: -30px;
            font-size: 24px;
            cursor: pointer;
        }

        .level-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #d9534f;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 12px;
        }

        .modelEnquiryImageContainer {
            position: relative;
            width: 100%;
            overflow: hidden;
            border-radius: 0 15px 15px 0;
        }

        .modelEnquiryImage {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        .enquiryModelHeading {
            color: black;
            font-size: 20px;
            font-weight: 600;
            text-align: center;
        }

        .enquiryModelTagLine {
            color: #6c757d;
            font-size: 14px;
            text-align: center;
        }

        .modelHrLine {
            border: 1px solid #b0acac;
            margin: 10px 0;
        }

        .enquiryModelContentBody label {
            font-weight: 500;
            margin-top: 10px;
            display: block;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .send-btn {
            width: 100%;
            padding: 12px;
            background-color: #e57373;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
            cursor: pointer;
        }

        .send-btn:hover {
            background-color: #d9534f;
        }

        @media (max-width: 768px) {
            .modal-content {
                flex-direction: column;
            }

            .modelEnquiryImageContainer {
                border-radius: 0 0 15px 15px;
            }
        }
    </style>
    <style>
        /* .course_details_tab button {
                                    border-radius: .6rem .6rem 0 0 !important;
                                }

                                .course_details_tab .nav-link.active {
                                    background-color: var(--primary-clr) !important;
                                    color: white !important;
                                } */

        .course_detail_tab::-webkit-scrollbar {
            display: none;
        }

        #courseBuyTabs .nav-link.active {
            background-color: var(--primary-clr) !important;
            color: white !important;
        }

        @media all and (max-width: 578px) {
            .course_detail_tab .nav-link {
                /* font-size: var(--fs-secondary-text-1) !important; */
                /* margin-right: 0px !important; */
            }

            .course_detail_tab .nav-link:not(:first-child) {
                margin: 0 auto;
            }

            .course_detail_tab .nav-item {
                flex-grow: 1;
            }

        }
    </style>
@endsection
@section('main')

    <main>
        <div class="section">
            <div class="container">
                <div class="section-padding">
                    <div class="breadcrumb secondaryText d-flex align-items-center gap-3">
                        <a class="text-decoration-none text-muted " href="{{ route('Home') }}">Home</a>
                        <span class="smallText"><i class="fa fa-chevron-right text-secondary"></i></span>
                        <a class="text-decoration-none text-muted " href="{{route('AllCourses')}}">Course</a>
                        <span class="smallText"><i class="fa fa-chevron-right text-secondary"></i></span>
                        <a class="text-decoration-none text-dark"
                            href="#">{{ isset($courseDetail->course_name) ? $courseDetail->course_name : 'Lorem ipsum dolor sit amet.' }}</a>
                    </div>

                    <header class="course_header">
                        <div class="row m-0 flex-column-reverse flex-lg-row position-relative">
                            <div class="col-lg-7 shadow rounded-5 p-md-5 p-4 bg-white z-1">
                                <div class="">
                                    <div class="col-lg-10">
                                        @if(isset($courseDetail->course_tag) && $courseDetail->course_tag != null)
                                        <div class="badge-new rounded-3 badge mb-2 p-2">
                                            <p class="m-0 smallText text-white">
                                                {{ isset($courseDetail->course_tag) ? $courseDetail->course_tag : 'Lorem ipsum.' }}
                                            </p>
                                        </div>
                                        @endif
                                        @php
                                            $words = explode(
                                                ' ',
                                                isset($courseDetail->course_name)
                                                    ? $courseDetail->course_name
                                                    : 'Lorem ipsum dolor sit amet.',
                                            );
                                            $splitIndex = 2;
                                            $firstPart = implode(' ', array_slice($words, 0, $splitIndex));
                                            $secondPart = implode(' ', array_slice($words, $splitIndex));
                                        @endphp

                                        <h1 class="secondaryTitle1 mb-2 fw-600">
                                            {{ $firstPart }}
                                            @if ($secondPart)
                                                <span class="primary_clr">{{ $secondPart }}</span>
                                            @endif
                                        </h1>
                                        <div class="course_description text-secondary secondaryText">
                                            {!! isset($courseDetail->course_short_description)
                                                ? $courseDetail->course_short_description
                                                : 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quis magni excepturi, maxime similique, dicta, eos quia repudiandae numquam itaque assumenda recusandae maiores placeat voluptate non. Incidunt inventore ex dicta minus.' !!}
                                        </div>

                                        <div
                                            class="d-flex gap-md-4 gap-3 flex-wrap align-items-center m-0 pt-4 course_sub_section justify-content-between justify-content-md-start">
                                            <div class="px-0 px-sm-3">
                                                <div class="d-flex gap-3 align-items-center">
                                                    {{-- star icon with rating --}}
                                                    <span class="secondaryText1"><i
                                                            class="fa fa-star text-warning"></i></span>
                                                    <span
                                                        class="secondaryText1 fw-600">{{ isset($courseDetail->course_rating) ? $courseDetail->course_rating : '4.5/5' }}</span>
                                                </div>
                                            </div>
                                            <div class="px-0 px-sm-3">
                                                <div class="d-flex gap-3 align-items-center">
                                                    {{-- graduate  icon with student counting --}}
                                                    <span class="secondaryText1"><i
                                                            class="fa fa-graduation-cap text-primary"></i></span>
                                                    <span
                                                        class="secondaryText1 fw-600">{{ isset($courseDetail->course_students) ? $courseDetail->course_students : '1000+' }}
                                                        Students</span>
                                                </div>
                                            </div>
                                            <div class="px-0 px-sm-3">
                                                <div class="d-flex gap-3 align-items-center">
                                                    {{-- tower icon with course level - beginner --}}
                                                    <span class="secondaryText1"><i
                                                            class="fa-solid fa-signal text-success"></i></i></span>
                                                    <span
                                                        class="secondaryText1 fw-600">{{ isset($courseDetail->course_level_type) ? $courseDetail->course_level_type : 'N/A' }}</span>

                                                </div>
                                            </div>

                                            <div class="px-0 px-sm-3">
                                                <div class="d-flex gap-3 align-items-center">
                                                    {{-- tower icon with course level - beginner --}}
                                                    <span class="secondaryText1"><i
                                                            class="fa-solid fa-globe text-primary"></i></span>
                                                    <span
                                                        class="secondaryText1 fw-600">{{ isset($courseDetail->course_languages) ? $courseDetail->course_languages : 'N/A' }}</span>

                                                </div>
                                            </div>

                                        </div>

                                        <ul class="nav nav-tabs mt-5" id="tabs" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active  primaryText fw-500" id="online-tab"
                                                    data-bs-toggle="tab" data-bs-target="#online" type="button"
                                                    role="tab" aria-controls="online"
                                                    aria-selected="true">Online</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link primaryText fw-500" id="offline-tab"
                                                    data-bs-toggle="tab" data-bs-target="#offline" type="button"
                                                    role="tab" aria-controls="offline"
                                                    aria-selected="false">Offline</button>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="tabContent">
                                            <div class="tab-pane fade" id="offline" role="tabpanel"
                                                aria-labelledby="offline-tab">
                                                <div class="row m-0 gap-1 gap-sm-2 pt-4">
                                                    <div class="col-12 mb-3">
                                                        <div class="row m-0 align-items-center">
                                                            <div class="col-md-4 col-2">
                                                                {{-- university icon --}}
                                                                <span class="secondaryTitle1"><i
                                                                        class="fa fa-university text-dark"></i></span>
                                                            </div>
                                                            <div class="col-md-4 col-4">
                                                                <p class="primaryText1 fw-600 m-0">School</p>
                                                            </div>
                                                            <div class="col-md-4 col-6">
                                                                {{-- rounded-pill primary button  --}}
                                                                <a href="#" data-type='1'
                                                                    class="open-modal secondaryText1 primary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center">Book
                                                                    Enquiry</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <div class="row m-0 align-items-center">
                                                            <div class="col-md-4 col-2">
                                                                {{-- group icon --}}
                                                                <span class="secondaryTitle1"><i
                                                                        class="fa fa-users text-dark"></i></span>
                                                            </div>
                                                            <div class="col-md-4 col-4">
                                                                <p class="primaryText1 fw-600 m-0">₹
                                                                    {{ isset($courseDetail->course_group_class_offline_fees) ? $courseDetail->course_group_class_offline_fees : 'N/A' }}/class
                                                                </p>
                                                            </div>
                                                            <div class="col-md-4 col-6">
                                                                {{-- rounded-pill primary button  --}}
                                                                <a href="#"
                                                                    data-price="{{ $courseDetail->course_group_class_offline_fees }}"
                                                                    class="secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center rzp-button1">Buy
                                                                    Now</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <div class="row m-0 align-items-center">
                                                            <div class="col-md-4 col-2">
                                                                {{-- single user icon --}}
                                                                <span class="secondaryTitle1"><i
                                                                        class="fa fa-user text-dark"></i></span>
                                                            </div>
                                                            <div class="col-md-4 col-4">
                                                                <p class="primaryText1 fw-600 m-0">₹
                                                                    {{ isset($courseDetail->course_1V1_offline_fees) ? $courseDetail->course_1V1_offline_fees : 'N/A' }}/class
                                                                </p>
                                                            </div>
                                                            <div class="col-md-4 col-6">
                                                                {{-- rounded-pill primary button  --}}
                                                                <a href="#"
                                                                    data-price="{{ $courseDetail->course_1V1_offline_fees }}"
                                                                    class="secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center rzp-button1 ">Buy
                                                                    Now</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="row m-0 align-items-center">
                                                            <div class="col-md-4 col-2">
                                                                {{-- free demo iconn --}}

                                                                <span class="secondaryTitle1"><i
                                                                        class="fa-solid fa-display text-dark"></i></span>
                                                            </div>
                                                            <div class="col-md-4 col-4">
                                                                <p class="primaryText1 fw-600 m-0">Free</p>
                                                            </div>
                                                            <div class="col-md-4 col-6">
                                                                {{-- rounded-pill primary button  --}}
                                                                <a href="#" data-type='0'
                                                                    class="open-modal secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center">
                                                                    Book Enquiry
                                                                </a>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade show active" id="online" role="tabpanel"
                                                aria-labelledby="online-tab">
                                                <div class="row m-0 gap-1 gap-sm-2 pt-4">
                                                    <div class="col-12 mb-3">
                                                        <div class="row m-0 align-items-center">
                                                            <div class="col-md-4 col-2">
                                                                {{-- university icon --}}
                                                                <span class="secondaryTitle1"><i
                                                                        class="fa fa-university text-dark"></i></span>
                                                            </div>
                                                            <div class="col-md-4 col-4">
                                                                <p class="primaryText1 fw-600 m-0">School</p>
                                                            </div>
                                                            <div class="col-md-4 col-6">
                                                                {{-- rounded-pill primary button  --}}
                                                                <a href="#" data-type='1'
                                                                    class="open-modal secondaryText1 primary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center">Book
                                                                    Enquiry</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <div class="row m-0 align-items-center">
                                                            <div class="col-md-4 col-2">
                                                                {{-- group icon --}}
                                                                <span class="secondaryTitle1"><i
                                                                        class="fa fa-users text-dark"></i></span>
                                                            </div>
                                                            <div class="col-md-4 col-4">
                                                                <p class="primaryText1 fw-600 m-0">₹
                                                                    {{ isset($courseDetail->course_group_class_fees) ? $courseDetail->course_group_class_fees : 'N/A' }}/class
                                                                </p>
                                                            </div>
                                                            <div class="col-md-4 col-6">
                                                                {{-- rounded-pill primary button  --}}
                                                                <a href="#"
                                                                    data-price="{{ $courseDetail->course_group_class_fees }}"
                                                                    class="secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center rzp-button1">Buy
                                                                    Now</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <div class="row m-0 align-items-center">
                                                            <div class="col-md-4 col-2">
                                                                {{-- single user icon --}}
                                                                <span class="secondaryTitle1"><i
                                                                        class="fa fa-user text-dark"></i></span>
                                                            </div>
                                                            <div class="col-md-4 col-4">
                                                                <p class="primaryText1 fw-600 m-0">₹
                                                                    {{ isset($courseDetail->course_1V1_fees) ? $courseDetail->course_1V1_fees : 'N/A' }}/class
                                                                </p>
                                                            </div>
                                                            <div class="col-md-4 col-6">
                                                                {{-- rounded-pill primary button  --}}
                                                                <a href="#"
                                                                    data-price="{{ $courseDetail->course_1V1_fees }}"
                                                                    class="secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center rzp-button1 ">Buy
                                                                    Now</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="row m-0 align-items-center">
                                                            <div class="col-md-4 col-2">
                                                                {{-- free demo iconn --}}

                                                                <span class="secondaryTitle1"><i
                                                                        class="fa-solid fa-display text-dark"></i></span>
                                                            </div>
                                                            <div class="col-md-4 col-4">
                                                                <p class="primaryText1 fw-600 m-0">Free</p>
                                                            </div>
                                                            <div class="col-md-4 col-6">
                                                                {{-- rounded-pill primary button  --}}
                                                                <a href="#" data-type='0'
                                                                    class="open-modal secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center">
                                                                    Book Enquiry
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                            <div
                                class="col-lg-5 d-none d-lg-block p-0 rounded-right-5 overflow-hidden position-absolute end-0 me-5 z-0 h-100">
                                <div class="h-100">
                                    {{-- <img class="overflow-hidden object-cover" src="{{ isset($courseDetail->course_image) ? $courseDetail->course_image : 'default-image.jpg' }}"
                                alt="{{ isset($courseDetail->course_image_alt) ? $courseDetail->course_image_alt : 'Course Image' }}"> --}}
                                    <video class="rounded-5 hero_section_video h-100 object-cover" loop
                                        src="{{ asset('assets/videos/demo-video.mp4') }}" autoplay muted></video>
                                </div>
                            </div>
                        </div>
                    </header>
                </div>
            </div>
        </div>


        <!-- Modal Structure -->
        <div class="modal-overlay d-none">
            <div class="modal-content p-4">
                <span class="close-modal text-white">&times;</span>
                <div class="row m-0">
                    <div class="col-md-8 p-3">
                        <h4 class="enquiryModelHeading">Vilab</h4>
                        <h6 class="enquiryModelTagLine">Enhance
                        </h6>
                        <hr class="modelHrLine">
                        <div class="enquiryModelContentBody">
                            <h5 class="primaryText fw-600 mb-3">
                                Enquiry
                                Detail</h5>
                            <form  
                                action="{{ route('CourseEnquiry') }}"
                                method="POST"
                                class="secondaryText">
                                @csrf
                                <input type="hidden"
                                    name="courseId"
                                    value="{{ $courseDetail->course_id }}">
                                <input type="hidden"
                                    name="enquiryType"
                                    id='enquiryType'>
                                <div class="row m-0">
                                    <div class="col-md-6 p-0">
                                        <label
                                            for="csd_name">Name</label>
                                        <input type="text"
                                            name="csd_name"
                                            placeholder="Your Name"
                                            class="p-3 form-control secondaryText shadow-none"
                                            id="">
                                    </div>
                                    <div class="col-md-6 pe-0">
                                        <label
                                            for="csd_phoneNo">Contact</label>
                                        <input type="tel"
                                            name="csd_phoneNo"
                                            placeholder="Your Number"
                                            class="p-3 form-control secondaryText shadow-none"
                                            id="">
                                    </div>
                                </div>
                                <div class="row m-0 gap-3">
                                    <div class="p-0 d-none col" id='principalNameDiv'>
                                        <label
                                            for="csd_principal_name">Principal Name</label>
                                        <input type="text"
                                            name="csd_principal_name"
                                            id="csd_principal_name"
                                            placeholder="Principal Name">
                                    </div>
                                    <div class="col p-0">
                                        <label
                                            for="preferredDate">Preferred
                                            Date</label>
                                        <input type="datetime-local"
                                            name="preferredDate"
                                            id="preferredDate"
                                            placeholder="Please select date time"
                                            required>
                                    </div>
                                </div>
                                <label for="comment">Any
                                    Comment</label>
                                <textarea id="comment" name="commentsEnquiry" placeholder="Any Comment" rows="2"></textarea>
                                <button type="submit"
                                    class="send-btn">Send</button>
                            </form>
                        </div>
                    </div>
                    <div
                        class="col-md-4 position-relative d-md-block d-none">
                        <div class="modelEnquiryImageContainer">
                            <span class="level-badge">Level
                                2</span>
                            <img src="https://new.vilab.co.in/assets/images/carousel-image-1.jpg"
                                class="modelEnquiryImage"
                                alt="More about the Universe">
                        </div>
                    </div>
                </div>
            </div>
        </div>

       

        <section class="section  bg-light course_detail_tabs">
            <div class="container">
                <div class="section-padding">
                    {{-- create a tab pills  --}}
                    <div class="row m-0 row-gap-4">
                        <div class="col-lg-8 pe-md-5">
                            <div class="bg-white h-100">
                                <ul class="nav nav-pills m-0 p-0 course_detail_tab overflow-x-scroll flex-nowrap bg-light"
                                    id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button
                                            class="nav-link bg-white  me-4 px-md-5 px-4 active primaryText1 fw-500 py-3"
                                            id="pills-course-tab" data-bs-toggle="pill" data-bs-target="#pills-course"
                                            type="button" role="tab" aria-controls="pills-course"
                                            aria-selected="true">Overview</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link  bg-white me-4 px-md-5 px-4 primaryText1 fw-500 py-3"
                                            id="pills-curriculum-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-curriculum" type="button" role="tab"
                                            aria-controls="pills-curriculum" aria-selected="false">Curriculum</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link  bg-white me-4 px-md-5 px-4 primaryText1 fw-500 py-3"
                                            id="pills-educator-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-educator" type="button" role="tab"
                                            aria-controls="pills-educator" aria-selected="false">Educator</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link  bg-white me-4 px-md-5 px-4 primaryText1 fw-500 py-3"
                                            id="pills-review-tab" data-bs-toggle="pill" data-bs-target="#pills-review"
                                            type="button" role="tab" aria-controls="pills-review"
                                            aria-selected="false">Review</button>
                                    </li>
                                </ul>
                                {{-- create a tab pills  --}}

                                {{-- create a tab content  --}}
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active " id="pills-course" role="tabpanel"
                                        aria-labelledby="pills-course-tab">
                                        <div class="row m-0">
                                            <div class="col-12 p-0 pe-md-5">
                                                <div class="">
                                                    <div class="section-padding">
                                                        <div class="primaryText1 fw-600 mb-3">Course Description</div>
                                                        <div class="secondaryText text-secondary">
                                                            {!! isset($courseDetail->course_long_desc)
                                                                ? $courseDetail->course_long_desc
                                                                : 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quis magni excepturi, maxime similique, dicta, eos quia repudiandae numquam itaque assumenda recusandae maiores placeat voluptate non. Incidunt inventore ex dicta minus.' !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade show" id="pills-curriculum" role="tabpanel">
                                        <div class="row m-0">
                                            <div class="col-12 p-0 pe-md-5">
                                                <div class="">
                                                    <div class="section-padding">
                                                        {{-- <div class="primaryText1 fw-600 mb-3">Curriculum</div> --}}
                                                        {{-- accordion of course cirriculum --}}
                                                        <div class="accordion" id="accordionExample">
                                                            @foreach ($courseCirriculum as $index => $section)
                                                                <div
                                                                    class="accordion-item mb-3 border-0 border-bottom border-secondary border-2">
                                                                    <h2 class="accordion-header"
                                                                        id="heading{{ $index }}">
                                                                        <button
                                                                            class="accordion-button bg-white shadow-none {{ $index != 0 ? 'collapsed' : '' }}"
                                                                            type="button" data-bs-toggle="collapse"
                                                                            data-bs-target="#collapse{{ $index }}"
                                                                            aria-expanded="{{ $index == 0 ? 'true' : 'false' }}"
                                                                            aria-controls="collapse{{ $index }}">
                                                                            <div
                                                                                class="d-flex justify-content-between gap-3 align-items-center">
                                                                                <p class="primaryText1 fw-600 m-0">
                                                                                    {{ $section->curriculum_heading }}
                                                                                </p>

                                                                                <p class="secondaryText1 fw-600 m-0">
                                                                                    ({{ $section->lectures_count }}
                                                                                    Lectures)
                                                                                </p>
                                                                            </div>
                                                                        </button>
                                                                    </h2>
                                                                    <div id="collapse{{ $index }}"
                                                                        class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}"
                                                                        aria-labelledby="heading{{ $index }}"
                                                                        data-bs-parent="#accordionExample">
                                                                        <div class="accordion-body pt-0">
                                                                            @foreach (json_decode($section->lectures, true) as $lecture)
                                                                                <div class="row m-0 mb-3">
                                                                                    <div class="col-12">
                                                                                        <div
                                                                                            class="primaryText1 black_offset_clr_1 mb-2 fw-500">
                                                                                            {{ $lecture['cclectures_name'] }}
                                                                                        </div>
                                                                                        @if (!empty($lecture['cclectures_description']))
                                                                                            <div
                                                                                                class="secondaryText text-secondary">
                                                                                                {!! $lecture['cclectures_description'] !!}
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                        {{-- accordion of course cirriculum --}}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade show" id="pills-educator" role="tabpanel">
                                        <div class="row m-0">
                                            <div class="col-12 p-0 pe-md-5">
                                                <div class="">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <div
                                                                class="rounded-full w-150 h-150 overflow-hidden img-fluid mx-auto my-4">
                                                                <img src="{{ $courseDetail->educator_profile_picture }}"
                                                                    class="object-cover" width="150" height="150"
                                                                    alt="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="section-padding">
                                                                <h4 class="secondaryTitle1 fw-600">
                                                                    {{ $courseDetail->educator_name }}
                                                                </h4>
                                                                <div class="d-flex gap-4">
                                                                    {{-- social media icons with dynamic urls --}}
                                                                    <a href="{{ $courseDetail->educator_facebook_url }}"
                                                                        class="text-decoration-none secondaryText1"><i
                                                                            class="fa-brands fa-facebook"></i></a>
                                                                    <a href="{{ $courseDetail->educator_twitter_url }}"
                                                                        class="text-decoration-none secondaryText1"><i
                                                                            class="fa-brands fa-x-twitter"></i></a>
                                                                    <a href="{{ $courseDetail->educator_linkedin_url }}"
                                                                        class="text-decoration-none secondaryText1"><i
                                                                            class="fa-brands fa-linkedin"></i></a>
                                                                    <a href="{{ $courseDetail->educator_instagram_url }}"
                                                                        class="text-decoration-none secondaryText1"><i
                                                                            class="fa-brands fa-square-instagram"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            {{-- about instructor --}}
                                                            <div class="section-padding">
                                                                <div class="primaryText fw-600 mb-3">About Instructor</div>
                                                                <div class="secondaryText text-secondary fw-400">
                                                                    {!! $courseDetail->educator_about !!}
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade show" id="pills-review" role="tabpanel">
                                        <div class="row m-0">
                                            <div class="col-12 p-0 pe-md-5">
                                                <div class="">

                                                    <div class="section-padding">
                                                        @if (isset($reviews) && $reviews->isNotEmpty())
                                                            <h4 class="secondaryTitle2 fw-600 mb-3">Reviews</h4>
                                                            <div class="reviews">
                                                                @foreach ($reviews as $review)
                                                                    <div class="d-flex gap-md-5 gap-4 align-items-start">
                                                                        <div
                                                                            class="rounded-full w-8 h-8 overflow-hidden img-fluid">
                                                                            <img src="https://new.vilab.co.in/assets/panelImagesUpload/Educators/instructor-image.png"
                                                                                class="object-cover" width="85"
                                                                                height="85" alt="">
                                                                        </div>
                                                                        <div class="text-secondary">
                                                                            <div class="d-flex gap-3 align-items-center">
                                                                                <div
                                                                                    class="secondaryTitle2 fw-600 text-dark">
                                                                                    {{ isset($review->course_review_name) ? $review->course_review_name : 'Lorem Ipsum' }}
                                                                                </div>
                                                                                <div class="">
                                                                                    {{-- 2 star icons --}}
                                                                                    <span class="primaryText1"><i
                                                                                            class="fa fa-star text-warning"></i></span>
                                                                                    <span class="primaryText1"><i
                                                                                            class="fa fa-star text-warning"></i></span>
                                                                                    {{-- empty star icon --}}
                                                                                    <span class="primaryText1"><i
                                                                                            class="fa-regular fa-star text-warning"></i></span>
                                                                                    <span class="primaryText1"><i
                                                                                            class="fa-regular fa-star text-warning"></i></span>
                                                                                    <span class="primaryText1"><i
                                                                                            class="fa-regular fa-star text-warning"></i></span>
                                                                                </div>
                                                                            </div>
                                                                            <p class="secondaryText1">
                                                                                {{ isset($review->course_review_createdAt) ? date('d-m-y h:i A', $review->course_review_createdAt) : 'N/A' }}
                                                                            </p>
                                                                            <p class="secondaryText">
                                                                                {{ isset($review->course_review_text) ? $review->course_review_text : 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Optio id, quae atque accusantium sequi odio!' }}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @endif

                                                        <style>
                                                            .star {
                                                                cursor: pointer;
                                                            }
                                                        </style>
                                                        <div>
                                                            <h4 class="secondaryTitle2 fw-600">Leave a Review</h4>
                                                            <div class="row m-0 py-4">
                                                                <div class="col-12">
                                                                    {{-- selecting review section --}}
                                                                    <div class="text-center mb-3 primaryText">
                                                                        <div class="stars">
                                                                            <span class="star text-warning secondaryTitle1"
                                                                                data-value="1"><i
                                                                                    class="fa-regular fa-star"></i></span>
                                                                            <span class="star text-warning secondaryTitle1"
                                                                                data-value="2"><i
                                                                                    class="fa-regular fa-star"></i></span>
                                                                            <span class="star text-warning secondaryTitle1"
                                                                                data-value="3"><i
                                                                                    class="fa-regular fa-star"></i></span>
                                                                            <span class="star text-warning secondaryTitle1"
                                                                                data-value="4"><i
                                                                                    class="fa-regular fa-star"></i></span>
                                                                            <span class="star text-warning secondaryTitle1"
                                                                                data-value="5"><i
                                                                                    class="fa-regular fa-star"></i></span>
                                                                        </div>
                                                                        {{-- <p>Your rating: <span id="rating">0</span> / 5</p> --}}
                                                                    </div>
                                                                </div>
                                                                <form action="{{ route('CourseReview') }}" method="POST"
                                                                    class="row m-0">
                                                                    @csrf
                                                                    <input type="hidden" name="courseId"
                                                                        value="{{ $courseDetail->course_id }}">
                                                                    <input type="hidden" name="course_rating_star"
                                                                        value="" id="course_rating_star">
                                                                    <div class="col-6">
                                                                        {{-- name input  --}}
                                                                        <div class="bg-light rounded p-2 px-4">
                                                                            <input type="text"
                                                                                class="form-control bg-light shadow-none border-0 primaryText1"
                                                                                name="review_name" id="review_name"
                                                                                placeholder="Name">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="bg-light rounded p-2 px-4">
                                                                            <input type="email"
                                                                                class="form-control bg-light shadow-none border-0 primaryText1"
                                                                                name="review_email" id="review_email"
                                                                                placeholder="Email">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12 mt-3">
                                                                        <div class="bg-light rounded p-2 px-4">
                                                                            <textarea class="form-control bg-light shadow-none border-0 primaryText1" id="review_text" name="review_text"
                                                                                placeholder="Write your review here" rows="3"></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <button
                                                                        class="col mt-4 border rounded border-1 p-2 px-4 primaryText d-flex justify-content-center align-items-center primary_action_btn fw-500">
                                                                        <span class="">Post Review</span>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- create a tab content  --}}

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <ul class="nav nav-tabs mt-5" id="courseBuyTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link  active primaryText fw-500" id="onlineSidebar-tab"
                                        data-bs-toggle="tab" data-bs-target="#onlineSidebar" type="button"
                                        role="tab" aria-controls="onlineSidebar" aria-selected="true">Online</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link primaryText fw-500" id="offlineSidebar-tab"
                                        data-bs-toggle="tab" data-bs-target="#offlineSidebar" type="button"
                                        role="tab" aria-controls="offlineSidebar"
                                        aria-selected="false">Offline</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="tabContent">
                                <div class="tab-pane fade show active" id="onlineSidebar" role="tabpanel"
                                    aria-labelledby="onlineSidebar-tab">
                                    <div class="p-0">
                                        <div class="">
                                            <div
                                                class="row m-0 gap-1 gap-sm-2 p-4 bg-white mb-md-5 mb-4 rounded-3 shadow-sm">
                                                <div class="col-12 rounded-3 p-0 overflow-hidden mb-3">
                                                    <img src="{{ $courseDetail->course_image }}"
                                                        alt="{{ $courseDetail->course_image_alt }}">
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="row m-0 align-items-center">
                                                        <div class="col-1">
                                                            {{-- university icon --}}
                                                            <span class="primaryText"><i
                                                                    class="fa fa-university text-dark"></i></span>
                                                        </div>
                                                        <div class="col-5">
                                                            <p class="primaryText1 text-center fw-600 m-0">School</p>
                                                        </div>
                                                        <div class="col-6">
                                                            {{-- rounded-pill primary button  --}}
                                                            <a href="#" data-type='1'
                                                                class="open-modal secondaryText1 primary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center">Book
                                                                Enquiry</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="row m-0 align-items-center">
                                                        <div class="col-1">
                                                            {{-- group icon --}}
                                                            <span class="primaryText"><i
                                                                    class="fa fa-users text-dark"></i></span>
                                                        </div>
                                                        <div class="col-5">
                                                            <p class="primaryText1 text-center fw-600 m-0">₹
                                                                {{ isset($courseDetail->course_group_class_fees) ? $courseDetail->course_group_class_fees : 'N/A' }}/class
                                                            </p>
                                                        </div>
                                                        <div class="col-6">
                                                            {{-- rounded-pill primary button  --}}
                                                            <a href="#"
                                                                data-price="{{ $courseDetail->course_group_class_fees }}"
                                                                class="secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center rzp-button1">Buy
                                                                Now</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="row m-0 align-items-center">
                                                        <div class="col-1">
                                                            {{-- single user icon --}}
                                                            <span class="primaryText"><i
                                                                    class="fa fa-user text-dark"></i></span>
                                                        </div>
                                                        <div class="col-5">
                                                            <p class="primaryText1 text-center fw-600 m-0">₹
                                                                {{ isset($courseDetail->course_1V1_fees) ? $courseDetail->course_1V1_fees : 'N/A' }}/class
                                                            </p>
                                                        </div>
                                                        <div class="col-6">
                                                            {{-- rounded-pill primary button  --}}
                                                            <a href="#"
                                                                data-price="{{ $courseDetail->course_1V1_fees }}"
                                                                class="secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center rzp-button1">Buy
                                                                Now</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="row m-0 align-items-center">
                                                        <div class="col-1">
                                                            {{-- free demo iconn --}}

                                                            <span class="primaryText"><i
                                                                    class="fa-solid fa-display text-dark"></i></span>
                                                        </div>
                                                        <div class="col-5">
                                                            <p class="primaryText1 text-center fw-600 m-0">Free</p>
                                                        </div>
                                                        <div class="col-6">
                                                            {{-- rounded-pill primary button  --}}
                                                            <a href="#" data-type='0'
                                                                class="open-modal secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center">Book
                                                                Enquiry</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bg-white p-4 rounded-3 shadow-sm">
                                                <div class="primaryText1 fw-600 mb-3">Course Includes</div>
                                                <div class="secondaryText">
                                                    <div class="d-flex mb-3 justify-content-between align-items-center">
                                                        <div class="secondaryText1 fw-600">
                                                            {{-- book icon --}}
                                                            <span class='me-2'><i
                                                                    class="fa fa-book text-primary"></i></span>
                                                            <span class="">Lectures</span>
                                                        </div>
                                                        <div class="secondaryText text-secondary">
                                                            {{ isset($courseDetail->classes) ? $courseDetail->classes : '10 Classes' }}
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mb-3 justify-content-between align-items-center">
                                                        {{-- clock icon --}}
                                                        <div class="secondaryText1 fw-600">
                                                            <span class='me-2'><i
                                                                    class="fa fa-clock text-primary"></i></span>
                                                            <span class="">Duration</span>
                                                        </div>
                                                        <div class="secondaryText text-secondary">
                                                            {{ isset($courseDetail->duration) ? $courseDetail->duration : 'N/A Hours' }}
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mb-3 justify-content-between align-items-center">
                                                        {{-- signal icon --}}
                                                        <div class="secondaryText1 fw-600">
                                                            <span class='me-2'><i
                                                                    class="fa-solid fa-signal text-primary"></i></span>
                                                            <span class="">Level</span>
                                                        </div>
                                                        <div class="secondaryText text-secondary">
                                                            {{ isset($courseDetail->course_level) ? $courseDetail->course_level : 'Beginner' }}
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mb-3 justify-content-between align-items-center">
                                                        {{-- globe icon --}}
                                                        <div class="secondaryText1 fw-600">
                                                            <span class='me-2'><i
                                                                    class="fa-solid fa-globe text-primary"></i></span>
                                                            <span class="">Language </span>
                                                        </div>
                                                        <div class="secondaryText text-secondary">
                                                            {{ isset($courseDetail->course_language) ? $courseDetail->course_language : 'English' }}
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mb-3 justify-content-between align-items-center">
                                                        {{-- Medal icon --}}
                                                        <div class="secondaryText1 fw-600">
                                                            <span class='me-2'><i
                                                                    class="fa fa-medal text-primary"></i></span>
                                                            <span class="">Certificate</span>
                                                        </div>
                                                        <div class="secondaryText text-secondary">
                                                            {{ isset($courseDetail->certificate) ? $courseDetail->certificate : 'Yes' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="offlineSidebar" role="tabpanel"
                                    aria-labelledby="offlineSidebar-tab">
                                    <div class="p-0">
                                        <div class="">
                                            <div
                                                class="row m-0 gap-1 gap-sm-2 p-4 bg-white mb-md-5 mb-4 rounded-3 shadow-sm">
                                                <div class="col-12 rounded-3 p-0 overflow-hidden mb-3">

                                                    <div id="map" style="height: 300px; width: 100%;"></div>
                                                    <script>
                                                        function initMap() {
                                                            var location = {
                                                                lat: -34.397,
                                                                lng: 150.644
                                                            };
                                                            var map = new google.maps.Map(document.getElementById('map'), {
                                                                zoom: 8,
                                                                center: location
                                                            });
                                                            var marker = new google.maps.Marker({
                                                                position: location,
                                                                map: map
                                                            });
                                                        }
                                                    </script>
                                                    <script async defer src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap"></script>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="row m-0 align-items-center">
                                                        <div class="col-1">
                                                            {{-- university icon --}}
                                                            <span class="primaryText"><i
                                                                    class="fa fa-university text-dark"></i></span>
                                                        </div>
                                                        <div class="col-5">
                                                            <p class="primaryText1 text-center fw-600 m-0">School</p>
                                                        </div>
                                                        <div class="col-6">
                                                            {{-- rounded-pill primary button  --}}
                                                            <a href="#" data-type='1'
                                                                class="open-modal secondaryText1 primary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center">Book
                                                                Enquiry</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="row m-0 align-items-center">
                                                        <div class="col-1">
                                                            {{-- group icon --}}
                                                            <span class="primaryText"><i
                                                                    class="fa fa-users text-dark"></i></span>
                                                        </div>
                                                        <div class="col-5">
                                                            <p class="primaryText1 text-center fw-600 m-0">₹
                                                                {{ isset($courseDetail->course_group_class_offline_fees) ? $courseDetail->course_group_class_offline_fees : 'N/A' }}/class
                                                            </p>
                                                        </div>
                                                        <div class="col-6">
                                                            {{-- rounded-pill primary button  --}}
                                                            <a href="#"
                                                                data-price="{{ $courseDetail->course_group_class_offline_fees }}"
                                                                class="secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center rzp-button1">Buy
                                                                Now</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <div class="row m-0 align-items-center">
                                                        <div class="col-1">
                                                            {{-- single user icon --}}
                                                            <span class="primaryText"><i
                                                                    class="fa fa-user text-dark"></i></span>
                                                        </div>
                                                        <div class="col-5">
                                                            <p class="primaryText1 text-center fw-600 m-0">₹
                                                                {{ isset($courseDetail->course_1V1_offline_fees) ? $courseDetail->course_1V1_offline_fees : 'N/A' }}/class
                                                            </p>
                                                        </div>
                                                        <div class="col-6">
                                                            {{-- rounded-pill primary button  --}}
                                                            <a href="#"
                                                                data-price="{{ $courseDetail->course_1V1_offline_fees }}"
                                                                class="secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center rzp-button1">Buy
                                                                Now</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="row m-0 align-items-center">
                                                        <div class="col-1">
                                                            {{-- free demo iconn --}}

                                                            <span class="primaryText"><i
                                                                    class="fa-solid fa-display text-dark"></i></span>
                                                        </div>
                                                        <div class="col-5">
                                                            <p class="primaryText1 text-center fw-600 m-0">Free</p>
                                                        </div>
                                                        <div class="col-6">
                                                            {{-- rounded-pill primary button  --}}
                                                            <a href="#" data-type='0'
                                                                class="open-modal secondaryText1 secondary_action_btn text-decoration-none w-100 py-3 px-4 rounded-pill d-flex align-items-center justify-content-center">Book
                                                                Enquiry</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bg-white p-4 rounded-3 shadow-sm">
                                                <div class="primaryText1 fw-600 mb-3">Course Includes</div>
                                                <div class="secondaryText">
                                                    <div class="d-flex mb-3 justify-content-between align-items-center">
                                                        <div class="secondaryText1 fw-600">
                                                            {{-- book icon --}}
                                                            <span class='me-2'><i
                                                                    class="fa fa-book text-primary"></i></span>
                                                            <span class="">Lectures</span>
                                                        </div>
                                                        <div class="secondaryText text-secondary">
                                                            {{ isset($courseDetail->classes) ? $courseDetail->classes : '10 Classes' }}
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mb-3 justify-content-between align-items-center">
                                                        {{-- clock icon --}}
                                                        <div class="secondaryText1 fw-600">
                                                            <span class='me-2'><i
                                                                    class="fa fa-clock text-primary"></i></span>
                                                            <span class="">Duration</span>
                                                        </div>
                                                        <div class="secondaryText text-secondary">
                                                            {{ isset($courseDetail->duration) ? $courseDetail->duration : 'N/A Hours' }}
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mb-3 justify-content-between align-items-center">
                                                        {{-- signal icon --}}
                                                        <div class="secondaryText1 fw-600">
                                                            <span class='me-2'><i
                                                                    class="fa-solid fa-signal text-primary"></i></span>
                                                            <span class="">Level</span>
                                                        </div>
                                                        <div class="secondaryText text-secondary">
                                                            {{ isset($courseDetail->course_level) ? $courseDetail->course_level : 'Beginner' }}
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mb-3 justify-content-between align-items-center">
                                                        {{-- globe icon --}}
                                                        <div class="secondaryText1 fw-600">
                                                            <span class='me-2'><i
                                                                    class="fa-solid fa-globe text-primary"></i></span>
                                                            <span class="">Language </span>
                                                        </div>
                                                        <div class="secondaryText text-secondary">
                                                            {{ isset($courseDetail->course_language) ? $courseDetail->course_language : 'English' }}
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mb-3 justify-content-between align-items-center">
                                                        {{-- Medal icon --}}
                                                        <div class="secondaryText1 fw-600">
                                                            <span class='me-2'><i
                                                                    class="fa fa-medal text-primary"></i></span>
                                                            <span class="">Certificate</span>
                                                        </div>
                                                        <div class="secondaryText text-secondary">
                                                            {{ isset($courseDetail->certificate) ? $courseDetail->certificate : 'Yes' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </section>

        {{-- Requirements --}}
        <section class="section">
            <div class="container">
                <div class="section-padding">
                    <div class="border rounded-3 section-padding">
                        <h4 class="secondaryTitle1 fw-600 primary_clr">Requirements</h4>
                        <div class="p-3 pb-0">
                            <div class="row m-0 row-gap-md-5 row-gap-4">
                                <div class="col-md-4">
                                    <div class="d-flex gap-md-4 justify-content-md-center gap-3">
                                        <div class="">
                                            {{-- globe icon --}}
                                            <span class="primaryText"><i
                                                    class="fa-solid fa-globe text-primary"></i></span>
                                        </div>
                                        <div>
                                            <h5 class="secondaryTitle2 m-0 fw-600">English</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex gap-md-4 justify-content-md-center gap-3">
                                        <div class="">
                                            {{-- zoom video call icon --}}
                                            <span class="primaryText"><i
                                                    class="fa-solid fa-video text-primary"></i></span>
                                        </div>
                                        <div>
                                            <h5 class="secondaryTitle2 m-0 fw-600">Zoom</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex gap-md-4 justify-content-md-center gap-3">
                                        <div class="">
                                            {{-- internet icon --}}
                                            <span class="primaryText"><i class="fa-solid fa-wifi text-primary"></i></span>
                                        </div>
                                        <div>
                                            <h5 class="secondaryTitle2 m-0 fw-600">Internet</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <style>
            @media all and (max-width: 576px){
                .learning_path img{
                    max-width: calc(100px - 5vw);
                }
                .learning_path .secondaryTitle2{
                    font-size: var(--fs-secondary-text-1);
                }
            }
        </style>
        <section class="section new_section">
            <div class="container">
                <div class="section-padding">

                    <h2 class="mb-2 mb-md-0 secondaryTitle1 m-0  fw-600">Learning <span class="primary_clr"> Path</span>
                    </h2>

                    <div class="row m-0 py-md-5 py-4 row-gap-md-4 row-gap-3 learning_path">
                        <div class="col-md-3 col-3">
                            <div class="d-flex gap-3 align-items-center flex-column">
                                <div class="secondaryTitle2  {{strtolower($courseDetail->course_level_type) == 'beginner' ? 'primary_clr fw-500' : 'text-secondary'}}">
                                    Beginner
                                </div>
                                <div class="">
                                    {!! strtolower($courseDetail->course_level_type) == 'beginner' ? '<img src="' . asset('assets/images/arrow.png') . '" alt="beginner" width="200">' : '<img src="' . asset('assets/images/arrow-dimmed.png') . '" alt="beginner" width="200">' !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-3">
                            <div class="d-flex gap-3 align-items-center flex-column">
                                <div class="secondaryTitle2  {{strtolower($courseDetail->course_level_type) == 'intermediate' ? 'primary_clr fw-500' : 'text-secondary'}}">
                                    Intermediate
                                </div>
                                <div class="">
                                    {!! strtolower($courseDetail->course_level_type) == 'intermediate' ? '<img src="' . asset('assets/images/arrow.png') . '" alt="intermediate" width="200">' : '<img src="' . asset('assets/images/arrow-dimmed.png') . '" alt="intermediate" width="200">' !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-3">
                            <div class="d-flex gap-3 align-items-center flex-column">
                                <div class="secondaryTitle2  {{strtolower($courseDetail->course_level_type) == 'advanced' ? 'primary_clr fw-500' : 'text-secondary'}}">
                                    Advanced
                                </div>
                                <div class="">
                                    {!! strtolower($courseDetail->course_level_type) == 'advanced' ? '<img src="' . asset('assets/images/arrow.png') . '" alt="advanced" width="200">' : '<img src="' . asset('assets/images/arrow-dimmed.png') . '" alt="advanced" width="200">' !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-3">
                            <div class="d-flex gap-3 align-items-center flex-column">
                                <div class="secondaryTitle2  {{strtolower($courseDetail->course_level_type) == 'master' ? 'primary_clr fw-500' : 'text-secondary'}}">
                                    Master
                                </div>
                                <div class="">
                                    {!! strtolower($courseDetail->course_level_type) == 'master' ? '<img src="' . asset('assets/images/arrow.png') . '" alt="master" width="200">' : '<img src="' . asset('assets/images/arrow-dimmed.png') . '" alt="master" width="200">' !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <style>
            .certificate_image {
                width: 500px;
            }
        </style>

        @if($courseDetail->course_certificate_status == 'Yes')
        <section class="section new_section">
            <div class="container">
                <div class="section-padding">
                    <p class="primaryText mb-md-3  black_offset_clr_1 mb-2 lh-125 fw-500">Get Your Certificate and Stay
                        Ahead!</p>
                    <h2 class="mb-2 mb-md-0 secondaryTitle1 m-0  fw-600">Finish your assignments and get your course
                        certificate right away</span>
                    </h2>


                    <div class="row align-items-center w-100 justify-content-center py-4 py-md-5 certificate_image">
                        <div class="col-auto"><img src="{{ asset('assets/images/certificate.jpg') }}" width="500"
                                alt="certification"></div>
                    </div>

                </div>
            </div>

        </section>
        @endif

        {{-- Similar product card carousel --}}
        <section class="section new_section">
            <div class="container">
                <div class="section-padding">

                    {{-- <p class="secondaryText1 black_offset_clr fw-normal">TRENDING COURSES</p> --}}
                    <h2 class="mb-2 mb-md-0 secondaryTitle1 m-0  fw-600">Similar <span class="primary_clr"> Product</span>
                    </h2>
                    <p class="secondaryText mb-md-5 text-secondary mb-4 lh-125">Lorem, ipsum dolor sit amet
                        consectetur
                        adipisicing elit. Lorem ipsum dolor sit amet consectetur adipisicing.</p>

                    @if ($relatedCourses->isNotEmpty())
                        <div>
                            <div class="row m-0 row-gap-4 py-2">
                                <div class="splide splideProduct">
                                    <div class="splide__arrows">
                                        <button class="splide__arrow splide__arrow--prev text-black">
                                            <i class="fa fa-chevron-left text-black"></i>
                                        </button>
                                        <button class="splide__arrow splide__arrow--next text-black">
                                            <i class="fa fa-chevron-right text-black"></i>
                                        </button>
                                    </div>

                                    <div class="splide__track py-4 py-md-5">
                                        <div class="splide__list">
                                            @foreach ($relatedCourses as $course)
                                                <div class="splide__slide">
                                                    @include('include.product_card', [
                                                        'product' => $course,
                                                    ])
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

            </div>

        </section>


        @if (count($courseFaq) > 0)
            <div class="section-padding">
                <div class="primaryText1 text-center d-flex align-items-center flex-column">
                    <h2 class="secondaryTitle fw-600">FAQs on <span
                            class="primary_clr">{{ $courseDetail->course_name }}</span></h2>
                    {{-- faq accordian --}}
                    <div class="row m-0 w-100">
                        <div class="col-sm-10 mx-auto">
                            <div class="accordion accordion-flush w-100 py-4" id="accordionFlushExample">
                                @foreach ($courseFaq as $faq)
                                    <div class="accordion-item border-0 mb-3">
                                        <h2 class="accordion-header" id="flush-heading{{ $loop->index }}">
                                            <button class="accordion-button collapsed secondaryTitle2 shadow-none bg-white"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#flush-collapse{{ $loop->index }}" aria-expanded="false"
                                                aria-controls="flush-collapse{{ $loop->index }}">
                                                {{ $faq->courses_faqs_ques }}
                                            </button>
                                        </h2>
                                        <div id="flush-collapse{{ $loop->index }}" class="accordion-collapse collapse"
                                            aria-labelledby="flush-heading{{ $loop->index }}"
                                            data-bs-parent="#accordionFlushExample">
                                            <div class="accordion-body text-start primaryText1">
                                                {{ $faq->courses_faqs_answer }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        @endif

    </main>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>

    <script>
        $(document).ready(function() {
            // Open Modal using class name
            $(".open-modal").click(function(e) {
                $('#enquiryType').val($(this).data('type'));
                console.log('EnquiryType',$(this).data('type'));
                if($(this).data('type') == 1){
                    $('#principalNameDiv').removeClass('d-none');
                    $('#principalEmailDiv').find('input').prop('required', true);
                }else{
                    $('#principalNameDiv').addClass('d-none');
                    $('#principalEmailDiv').find('input').prop('required', false);
                }

                e.preventDefault();
                $(".modal-overlay").removeClass("d-none");
            });

            // Close Modal on Cross Button Click
            $(".close-modal").click(function() {
                $(".modal-overlay").addClass("d-none");
            });

            // Close Modal on Clicking Outside the Modal Content
            $(window).click(function(e) {
                if ($(e.target).hasClass("modal-overlay")) {
                    $(".modal-overlay").addClass("d-none");
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            let selectedRating = 0;

            $(".star").hover(
                function() {
                    let hoverValue = $(this).data("value");

                    $(".star i").removeClass("fa").addClass("fa-regular");

                    $(".star").each(function() {
                        if ($(this).data("value") <= hoverValue) {
                            $(this).find("i").removeClass("fa-regular").addClass("fa");
                        }
                    });
                },
                function() {
                    $(".star i").removeClass("fa").addClass("fa-regular");
                    $(".star").each(function() {
                        if ($(this).data("value") <= selectedRating) {
                            $(this).find("i").removeClass("fa-regular").addClass("fa");
                        }
                    });
                }
            );

            $(".star").click(function() {
                selectedRating = $(this).data("value");
                // $("#rating").text(selectedRating);

                $("#course_rating_star").val(selectedRating);

                $(".star i").removeClass("fa").addClass("fa-regular");

                $(".star").each(function() {
                    if ($(this).data("value") <= selectedRating) {
                        $(this).find("i").removeClass("fa-regular").addClass("fa");
                    }
                });
            });
        });
    </script>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        $('.rzp-button1').click(function(e) {
            e.preventDefault();

            // let totalAmount = $("#totalPrice").val();

            let totalAmount = $(this).data('price');
            let courseId = "{{ $courseDetail->course_id }}";
            console.log(totalAmount, courseId);


            // Validate total amount
            if (!totalAmount || totalAmount <= 0) {
                alert("Please enter a valid amount.");
                return;
            }

            $.post("{{ route('razorpay.order') }}", {
                    amount: totalAmount,
                    course_id: courseId,
                    _token: $('meta[name="csrf-token"]').attr('content')
                })
                .done(function(response) {
                    console.log(response); // Log the entire response for inspection
                    if (response.order_id) {
                        var options = {
                            "key": "{{ env('RAZORPAY_KEY') }}",
                            "amount": totalAmount * 100,
                            "currency": "INR",
                            "name": "NaivoTech",
                            "description": "NaivoTech (C:12345)",
                            "order_id": response.order_id,
                            "handler": function(paymentResponse) {
                                console.log(paymentResponse); // Log the response from Razorpay
                                alert("Payment successful! Payment ID: " + paymentResponse
                                    .razorpay_payment_id);

                                $.post("{{ route('razorpay.success') }}", {
                                        razorpay_payment_id: paymentResponse.razorpay_payment_id,
                                        razorpay_order_id: paymentResponse.razorpay_order_id,
                                        razorpay_signature: paymentResponse.razorpay_signature,
                                        _token: $('meta[name="csrf-token"]').attr('content')
                                    })
                                    .done(function(res) {
                                        alert('Payment processed successfully!');
                                        $.ajax({
                                            url: "{{ route('razorpayDetailsStore') }}",
                                            type: 'POST',
                                            headers: {
                                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                                    .attr('content')
                                            },
                                            data: {
                                                courseId: courseId,
                                                paymentId: paymentResponse
                                                    .razorpay_payment_id,
                                                orderId: paymentResponse.razorpay_order_id,
                                                signature: paymentResponse
                                                    .razorpay_signature,
                                                totalAmount: totalAmount
                                            },
                                            success: function(response) {
                                                console.log('Stored successfully:',
                                                    response);
                                                $('#tab-update-home').tab('show');
                                            },
                                            error: function(err) {
                                                console.log('Error storing details:',
                                                    err);
                                            }
                                        });
                                    })
                                    .fail(function(err) {
                                        alert(
                                            'Payment verification failed. Please contact support.'
                                        );
                                        console.log(err);
                                    });
                            },
                            "theme": {
                                "color": "#528FF0"
                            }
                        };
                        var rzp1 = new Razorpay(options);
                        rzp1.open();
                    } else {
                        alert('Failed to create Razorpay order');
                    }
                })
                .fail(function(err) {
                    alert('Error creating order: ' + (err.responseJSON ? err.responseJSON.error :
                        'Unknown error'));
                });

        });
    </script>

@endsection
