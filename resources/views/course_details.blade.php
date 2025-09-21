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
            font-size: var(--fs-primary-text-1) !important;
        }

        @media all and (max-width: 576px) {
            .course_sub_section .primaryText {
                font-size: clamp(1.25rem, 1.8vw + .65rem, 1.4rem);
            }
        }
    </style>
@endsection
@section('main')

    {{-- <div class="d-flex justify-content-center align-items-center mt-5 gap-3">
        <input type="number" name="" id="totalPrice" class="form-control w-25 primaryText" placeholder="Enter Amount"
            min="1">
        <input type="number" name="" id="courseId" class="form-control w-25 primaryText" placeholder="Courser Id"
            min="1">
        <button class="razorpay-button border rounded-4 border-1 p-2 px-md-4 px-3 primaryText d-flex justify-content-center align-items-center primary_action_btn " id="rzp-button1">Purchase</button>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        $('#rzp-button1').click(function(e) {
            e.preventDefault();

            let totalAmount = $("#totalPrice").val();
            let courseId = $("#courseId").val();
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
                                            'Payment verification failed. Please contact support.');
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
    </script>  --}}


    <main>
        <div class="section">
            <div class="container">
                <div class="section-padding">
                    <div class="breadcrumb secondaryText d-flex align-items-center gap-3">
                        <a class="text-decoration-none text-muted " href="{{ route('Home') }}">Home</a>
                        <span class="smallText"><i class="fa fa-chevron-right text-secondary"></i></span>
                        <a class="text-decoration-none text-muted " href="#">Course</a>
                        <span class="smallText"><i class="fa fa-chevron-right text-secondary"></i></span>
                        <a class="text-decoration-none text-dark" href="#">{{ isset($courseDetail->course_name) ? $courseDetail->course_name : 'Lorem ipsum dolor sit amet.' }}</a>
                    </div>

                    <header class="course_header">
                        <div class="row m-0 flex-column-reverse flex-lg-row position-relative">
                            <div class="col-lg-8 shadow rounded-5 p-md-5 p-4 bg-white z-1">
                                <div class="">
                                    <div class="col-lg-10">
                                        <div class="badge-new rounded-pill badge mb-2">
                                            <p class="m-0">{{ isset($courseDetail->course_tag) ? $courseDetail->course_tag : 'Lorem ipsum dolor sit amet.' }}</p>
                                        </div>
                                        @php
                                            $words = explode(' ', isset($courseDetail->course_name) ? $courseDetail->course_name : 'Lorem ipsum dolor sit amet.');
                                            $splitIndex = 2;
                                            $firstPart = implode(' ', array_slice($words, 0, $splitIndex));
                                            $secondPart = implode(' ', array_slice($words, $splitIndex));
                                        @endphp

                                        <h1 class="primaryTitle mb-2">
                                            {{ $firstPart }}
                                            @if ($secondPart)
                                                <span class="primary_clr">{{ $secondPart }}</span>
                                            @endif
                                        </h1>
                                        <div class="course_description text-secondary">
                                            {!! isset($courseDetail->course_description) ? $courseDetail->course_description : 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.' !!}
                                        </div>

                                        <div class="row m-0 py-md-5 py-4 course_sub_section">
                                            <div class="col-4 px-0 px-sm-3">
                                                <div>
                                                    <h3 class="primaryText1 mb-1">Duration</h3>
                                                    <p class="primaryText primary_clr fw-500">{{ isset($courseDetail->course_duration) ? $courseDetail->course_duration : 'N/A' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-4 px-0 px-sm-3">
                                                <div>
                                                    <h3 class="primaryText1 mb-1">Start Date</h3>
                                                    <p class="primaryText primary_clr fw-500">{{ isset($courseDetail->course_start_time) ? date('jS M, Y', strtotime($courseDetail->course_start_time)) : 'N/A' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div>
                                                    <h3 class="primaryText1 mb-1">Price</h3>
                                                    <p class="primaryText primary_clr fw-500">INR {{ isset($courseDetail->course_fee) ? number_format($courseDetail->course_fee, 0) : 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row m-0 gap-1 gap-sm-2">
                                            <div class="col">
                                                <div
                                                    class=" rounded-4  p-3 w-100 primaryText1 d-flex justify-content-center align-items-center primary_action_btn bg-dark">
                                                    Download Syllabus
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div
                                                    class=" rounded-4  p-3 w-100 primaryText1 d-flex justify-content-center align-items-center primary_action_btn ">
                                                    Buy Now
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                            <div
                                class="col-lg-4 d-none d-lg-block p-0 rounded-right-5 overflow-hidden position-absolute end-0 me-5 z-0 h-100">
                                <div class="">
                                    <img class="overflow-hidden object-cover" src="{{ isset($courseDetail->course_image) ? $courseDetail->course_image : 'default-image.jpg' }}"
                                        alt="{{ isset($courseDetail->course_image_alt) ? $courseDetail->course_image_alt : 'Course Image' }}">
                                </div>
                            </div>
                        </div>
                    </header>
                </div>
            </div>
        </div>


        <section class="section">
            <div class="container">
                <div class="section-padding">
                    <h2 class="secondaryTitle">
                        {{ isset($courseDetail->course_sec_1_title) ? $courseDetail->course_sec_1_title : 'Default Title' }}
                        
                    </h2>
                    <p class="primaryText1 text-secondary">
                    </p>
                    <div class="row m-0">
                        <div class="col-md-9">
                            <div class="section_description">
                                <ul>
                                    <li>Triple accredited college with AMBA, AACSB and EFMD accreditations</li>
                                    <li>Accredited by the French Ministry for Higher Education and Research</li>
                                    <li>First French school to get BGA (Business Graduates Association) accreditation</li>
                                    <li>10,000+ sq. meters campus in the heart of Paris</li>
                                    <li>Has over 18,000+ alumni base with learners from around the world</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3 d-none d-md-block">

                            <img src="{{ isset($courseDetail->course_sec_1_image) ? $courseDetail->course_sec_1_image : 'default-image.jpg' }}" width="500" class="w-100" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-padding">
                    <p class="secondaryText1 black_offset_clr fw-normal">FREE COURSES</p>
                    <h2 class="secondaryTitle mb-md-4">Similar <span class="primary_clr"> Courses</span></h2>

                    <div>
                        <div class="row m-0">
                            <div class="splide splideProduct">
                                <div class="splide__arrows">
                                    <button class="splide__arrow splide__arrow--prev text-black">
                                        <i class="fa fa-chevron-left text-black"></i>
                                    </button>
                                    <button class="splide__arrow splide__arrow--next text-black">
                                        <i class="fa fa-chevron-right text-black"></i>
                                    </button>
                                </div>

                                <div class="splide__track  py-4 py-md-5">
                                    <div class="splide__list">
                                        <div class="splide__slide">
                                            @include('include.product_card')
                                        </div>
                                        <div class="splide__slide">
                                            @include('include.product_card')
                                        </div>
                                        <div class="splide__slide">
                                            @include('include.product_card')
                                        </div>
                                        <div class="splide__slide">
                                            @include('include.product_card')
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div
                                class=" col-4 mx-auto border rounded-4 border-1 px-4 p-2 primaryText1 d-flex justify-content-center align-items-center primary_action_btn bg-dark">
                                <span class="flex-shrink-1">Explore All <i class="fa fa-chevron-right"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-padding">
                    <h2 class="secondaryTitle">
                        {{ isset($courseDetail->course_sec_2_title) ? $courseDetail->course_sec_2_title : 'Default Title' }}
                    </h2>
                    <div class="py-md-5 py-4 px-0">
                        <div class="row m-0 p-0 ">
                            <div class="col-lg-4 col-6 p-0">
                                <div class="highlight_card p-md-4 p-3 text-md-center">
                                    <div
                                        class="border rounded-4 border-2 shadow-sm border-secondary px-md-4 py-md-5 py-3 px-3 ">
                                        <div class="icon_box mb-md-4 mb-3 mx-md-auto">
                                            <img src="{{ asset('assets/images/sample-category-icon.png') }}"
                                                alt="hightlight">
                                        </div>
                                        <h4 class="primaryText1 m-0">Accelerate your career growth with a 1-year growth MBA
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-6 p-0">
                                <div class="highlight_card p-md-4 p-3 text-md-center">
                                    <div
                                        class="border rounded-4 border-2 shadow-sm border-secondary px-md-4 py-md-5 py-3 px-3 ">
                                        <div class="icon_box mb-md-4 mb-3 mx-md-auto">
                                            <img src="{{ asset('assets/images/sample-category-icon.png') }}"
                                                alt="hightlight">
                                        </div>
                                        <h4 class="primaryText1 m-0">Accelerate your career growth with a 1-year growth MBA
                                        </h4>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-4 col-6 p-0">
                                <div class="highlight_card p-md-4 p-3 text-md-center">
                                    <div
                                        class="border rounded-4 border-2 shadow-sm border-secondary px-md-4 py-md-5 py-3 px-3 ">
                                        <div class="icon_box mb-md-4 mb-3 mx-md-auto">
                                            <img src="{{ asset('assets/images/sample-category-icon.png') }}"
                                                alt="hightlight">
                                        </div>
                                        <h4 class="primaryText1 m-0">Accelerate your career growth with a 1-year growth MBA
                                        </h4>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-4 col-6 p-0">
                                <div class="highlight_card p-md-4 p-3 text-md-center">
                                    <div
                                        class="border rounded-4 border-2 shadow-sm border-secondary px-md-4 py-md-5 py-3 px-3 ">
                                        <div class="icon_box mb-md-4 mb-3 mx-md-auto">
                                            <img src="{{ asset('assets/images/sample-category-icon.png') }}"
                                                alt="hightlight">
                                        </div>
                                        <h4 class="primaryText1 m-0">Accelerate your career growth with a 1-year growth MBA
                                        </h4>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-4 col-6 p-0">
                                <div class="highlight_card p-md-4 p-3 text-md-center">
                                    <div
                                        class="border rounded-4 border-2 shadow-sm border-secondary px-md-4 py-md-5 py-3 px-3 ">
                                        <div class="icon_box mb-md-4 mb-3 mx-md-auto">
                                            <img src="{{ asset('assets/images/sample-category-icon.png') }}"
                                                alt="hightlight">
                                        </div>
                                        <h4 class="primaryText1 m-0">Accelerate your career growth with a 1-year growth MBA
                                        </h4>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-4 col-6 p-0">
                                <div class="highlight_card p-md-4 p-3 text-md-center">
                                    <div
                                        class="border rounded-4 border-2 shadow-sm border-secondary px-md-4 py-md-5 py-3 px-3 ">
                                        <div class="icon_box mb-md-4 mb-3 mx-md-auto">
                                            <img src="{{ asset('assets/images/sample-category-icon.png') }}"
                                                alt="hightlight">
                                        </div>
                                        <h4 class="primaryText1 m-0">Accelerate your career growth with a 1-year growth MBA
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <style>
            .splideInstructor .image-container {
                max-width: 100%;
                max-height: 20rem;

            }

            .splideInstructor .image-container img {
                object-fit: cover;

            }
        </style>
        <section class="section">
            <div class="container">
                <div class="section-padding">
                    <h2 class="secondaryTitle">
                        Meet Your Faculty
                    </h2>
                    <div class="py-md-5 py-4 px-0">
                        <div class="splide splideInstructor">
                            <div class="splide__arrows">
                                <button class="splide__arrow splide__arrow--prev text-black">
                                    <i class="fa fa-chevron-left text-black"></i>
                                </button>
                                <button class="splide__arrow splide__arrow--next text-black">
                                    <i class="fa fa-chevron-right text-black"></i>
                                </button>
                            </div>
                            <div class="splide__track">
                                <div class="splide__list">
                                    <div class="splide__slide">
                                        <div
                                            class="instructor_slide rounded-5 overflow-hidden border p-md-4 p-3 border-secondary shadow">
                                            <div class="image-container rounded-5 overflow-hidden mb-3">
                                                <img src="{{ asset('assets/images/instructor-image.png') }}"
                                                    alt="">
                                            </div>
                                            <div>
                                                <h4 class="primaryText mb-2">Dr. David</h4>
                                                <p class="secondaryText text-secondary mb-2">Director - Expert Programs</p>
                                                <div class="image-container mb-3">
                                                    <img src="{{ asset('assets/images/logo.png') }}" width="60"
                                                        alt="institute logo">
                                                </div>
                                                <p class="smallText text-muted fw-normal">Lorem ipsum, dolor sit amet
                                                    consectetur adipisicing elit. Soluta consectetur, commodi mollitia
                                                    debitis veniam vel id voluptatum ullam. Quasi autem veritatis quam
                                                    itaque nisi, aperiam culpa ipsa accusamus quaerat voluptates?</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="splide__slide">
                                        <div
                                            class="instructor_slide rounded-5 overflow-hidden border p-md-4 p-3 border-secondary shadow">
                                            <div class="image-container rounded-5 overflow-hidden mb-3">
                                                <img src="{{ asset('assets/images/instructor-image.png') }}"
                                                    alt="">
                                            </div>
                                            <div>
                                                <h4 class="primaryText mb-2">Dr. David</h4>
                                                <p class="secondaryText text-secondary mb-2">Director - Expert Programs</p>
                                                <div class="image-container mb-3">
                                                    <img src="{{ asset('assets/images/logo.png') }}" width="60"
                                                        alt="institute logo">
                                                </div>
                                                <p class="smallText text-muted fw-normal">Lorem ipsum, dolor sit amet
                                                    consectetur adipisicing elit. Soluta consectetur, commodi mollitia
                                                    debitis veniam vel id voluptatum ullam. Quasi autem veritatis quam
                                                    itaque nisi, aperiam culpa ipsa accusamus quaerat voluptates?</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="splide__slide">
                                        <div
                                            class="instructor_slide rounded-5 overflow-hidden border p-md-4 p-3 border-secondary shadow">
                                            <div class="image-container rounded-5 overflow-hidden mb-3">
                                                <img src="{{ asset('assets/images/instructor-image.png') }}"
                                                    alt="">
                                            </div>
                                            <div>
                                                <h4 class="primaryText mb-2">Dr. David</h4>
                                                <p class="secondaryText text-secondary mb-2">Director - Expert Programs</p>
                                                <div class="image-container mb-3">
                                                    <img src="{{ asset('assets/images/logo.png') }}" width="60"
                                                        alt="institute logo">
                                                </div>
                                                <p class="smallText text-muted fw-normal">Lorem ipsum, dolor sit amet
                                                    consectetur adipisicing elit. Soluta consectetur, commodi mollitia
                                                    debitis veniam vel id voluptatum ullam. Quasi autem veritatis quam
                                                    itaque nisi, aperiam culpa ipsa accusamus quaerat voluptates?</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="splide__slide">
                                        <div
                                            class="instructor_slide rounded-5 overflow-hidden border p-md-4 p-3 border-secondary shadow">
                                            <div class="image-container rounded-5 overflow-hidden mb-3">
                                                <img src="{{ asset('assets/images/instructor-image.png') }}"
                                                    alt="">
                                            </div>
                                            <div>
                                                <h4 class="primaryText mb-2">Dr. David</h4>
                                                <p class="secondaryText text-secondary mb-2">Director - Expert Programs</p>
                                                <div class="image-container mb-3">
                                                    <img src="{{ asset('assets/images/logo.png') }}" width="60"
                                                        alt="institute logo">
                                                </div>
                                                <p class="smallText text-muted fw-normal">Lorem ipsum, dolor sit amet
                                                    consectetur adipisicing elit. Soluta consectetur, commodi mollitia
                                                    debitis veniam vel id voluptatum ullam. Quasi autem veritatis quam
                                                    itaque nisi, aperiam culpa ipsa accusamus quaerat voluptates?</p>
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

        <style>
            #curriculum .nav-item {
                /* max-width: 280px; */
            }

            #curriculum .nav-link.active {
                border-color: var(--primary_clr);
            }

            .splideCurriculum {
                max-width: 100%;
                /* overflow: hidden; */
            }
        </style>

        <section class="section">
            <div class="container">
                <div class="section-padding">
                    <h2 class="secondaryTitle">
                        Program Curriculum
                    </h2>
                    <ul class="nav nav-pills pt-md-5 pt-4 pb-4 " id="curriculum" role="tablist">
                        <div class="splide splideCurriculum">
                            <div class="splide__arrows">
                                <button class="splide__arrow splide__arrow--prev text-black">
                                    <i class="fa fa-chevron-left text-black"></i>
                                </button>
                                <button class="splide__arrow splide__arrow--next text-black">
                                    <i class="fa fa-chevron-right text-black"></i>
                                </button>
                            </div>
                            <div class="splide__track">
                                <div class="splide__list">
                                    <div class="splide__slide">
                                        <div class="nav-item h-100" role="presentation">
                                            <button
                                                class="nav-link h-100 w-100 active text-center border rounded-4 px-md-5 py-4 px-4 py-3 bg-white"
                                                id="course1-tab" data-bs-toggle="pill" data-bs-target="#course1"
                                                type="button" role="tab">
                                                <p class="m-0 secondaryText1">Course 1</p>
                                                <p class="m-0 secondaryText fw-500">International Marketing</p>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="splide__slide">
                                        <div class="nav-item h-100" role="presentation">
                                            <button
                                                class="nav-link h-100 w-100 text-center border rounded-4 px-md-5 py-4 px-4 py-3 bg-white"
                                                id="course2-tab" data-bs-toggle="pill" data-bs-target="#course2"
                                                type="button" role="tab">
                                                <p class="m-0 secondaryText1">Course 2</p>
                                                <p class="m-0 secondaryText fw-500">Organizations & Leadership</p>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="splide__slide">
                                        <div class="nav-item h-100" role="presentation">
                                            <button
                                                class="nav-link h-100 w-100 text-center border rounded-4 px-md-5 py-4 px-4 py-3 bg-white"
                                                id="course3-tab" data-bs-toggle="pill" data-bs-target="#course3"
                                                type="button" role="tab">
                                                <p class="m-0 secondaryText1">Course 3</p>
                                                <p class="m-0 secondaryText fw-500">International Finance</p>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="splide__slide">
                                        <div class="nav-item h-100" role="presentation">
                                            <button
                                                class="nav-link h-100 w-100 text-center border rounded-4 px-md-5 py-4 px-4 py-3 bg-white"
                                                id="course4-tab" data-bs-toggle="pill" data-bs-target="#course4"
                                                type="button" role="tab">
                                                <p class="m-0 secondaryText1">Course 4</p>
                                                <p class="m-0 secondaryText fw-500">International Business Strategy</p>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="splide__slide">
                                        <div class="nav-item h-100" role="presentation">
                                            <button
                                                class="nav-link h-100 w-100 text-center border rounded-4 px-md-5 py-4 px-4 py-3 bg-white"
                                                id="course5-tab" data-bs-toggle="pill" data-bs-target="#course5"
                                                type="button" role="tab">
                                                <p class="m-0 secondaryText1">Course 5</p>
                                                <p class="m-0 secondaryText fw-500">Digital Business Strategies</p>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="splide__slide">
                                        <div class="nav-item h-100" role="presentation">
                                            <button
                                                class="nav-link h-100 w-100 text-center border rounded-4 px-md-5 py-4 px-4 py-3 bg-white"
                                                id="course6-tab" data-bs-toggle="pill" data-bs-target="#course6"
                                                type="button" role="tab">
                                                <p class="m-0 secondaryText1">Course 6</p>
                                                <p class="m-0 secondaryText fw-500">Change Management</p>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="splide__slide">
                                        <div class="nav-item h-100" role="presentation">
                                            <button
                                                class="nav-link h-100 w-100 text-center border rounded-4 px-md-5 py-4 px-4 py-3 bg-white"
                                                id="course6-tab" data-bs-toggle="pill" data-bs-target="#course6"
                                                type="button" role="tab">
                                                <p class="m-0 secondaryText1">Course 6</p>
                                                <p class="m-0 secondaryText fw-500">Change Management</p>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </ul>

                    <div class="tab-content mt-3" id="curriculumContent">
                        <div class="tab-pane fade show active primaryText1 rounded-5 shadow p-md-5 p-4" id="course1"
                            role="tabpanel" aria-labelledby="course1-tab">
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Corporis vero, cumque...</p>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Corporis vero, cumque...</p>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Corporis vero, cumque...</p>
                        </div>
                        <div class="tab-pane fade primaryText1 rounded-5 shadow p-md-5 p-4" id="course2"
                            role="tabpanel" aria-labelledby="course2-tab">
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis distinctio...</p>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis distinctio...</p>
                        </div>
                        <div class="tab-pane fade primaryText1 rounded-5 shadow p-md-5 p-4" id="course3"
                            role="tabpanel" aria-labelledby="course3-tab">
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolores ad consequatur...</p>
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolores ad consequatur...</p>
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolores ad consequatur...</p>
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolores ad consequatur...</p>
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolores ad consequatur...</p>
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolores ad consequatur...</p>
                        </div>
                        <div class="tab-pane fade primaryText1 rounded-5 shadow p-md-5 p-4" id="course4"
                            role="tabpanel" aria-labelledby="course4-tab">
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi vero modi...</p>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi vero modi...</p>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi vero modi...</p>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi vero modi...</p>
                        </div>
                        <div class="tab-pane fade primaryText1 rounded-5 shadow p-md-5 p-4" id="course5"
                            role="tabpanel" aria-labelledby="course5-tab">
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis distinctio...</p>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis distinctio...</p>
                        </div>
                        <div class="tab-pane fade primaryText1 rounded-5 shadow p-md-5 p-4" id="course6"
                            role="tabpanel" aria-labelledby="course6-tab">
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis distinctio...</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-padding">
                    <h2 class="secondaryTitle">
                        How To Apply
                    </h2>
                    <p class="secondaryText text-secondary col-lg-7 col-md-8 col-12">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi ratione possimus reprehenderit
                        obcaecati neque expedita vitae similique minus dolores! Sunt perferendis rem ex, neque dolores ullam
                        distinctio, sit nostrum fuga eius iure in. Consectetur libero quo velit architecto dolore corporis!
                    </p>
                    <div class="p-md-5 p-4">
                        <div class="splide splideInstructor">
                            <div class="splide__track">
                                <div class="splide__list">
                                    <div class="splide__slide">
                                        <div class="p-md-4 p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="">

                                                </div>
                                                <div>
                                                    <div class="image-container mb-3">
                                                        <img src="{{ asset('assets/images/sample-category-icon.png') }}"
                                                            alt="">
                                                    </div>
                                                    <h5 class="primaryText1 mb-1">Submit Application</h5>
                                                    <p class="secondaryText1 text-secondary">
                                                        Submit your application online through our portal.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="splide__slide">
                                        <div class="p-md-4 p-3">
                                            <div class="image-container mb-3">
                                                <img src="{{ asset('assets/images/sample-category-icon.png') }}"
                                                    alt="">
                                            </div>
                                            <h5 class="primaryText1 mb-1">Share SOP and Resume</h5>
                                            <p class="secondaryText1 text-secondary">
                                                Upload your sop and resume in google form.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="splide__slide">
                                        <div class="p-md-4 p-3">
                                            <div class="image-container mb-3">
                                                <img src="{{ asset('assets/images/sample-category-icon.png') }}"
                                                    alt="">
                                            </div>
                                            <h5 class="primaryText1 mb-1">Book Your Seat</h5>
                                            <p class="secondaryText1 text-secondary">
                                                Pay the block amount of INR 50,000
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

@section('scripts')
    {{-- scripts file --}}
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
@endsection
<script>
    $(document).ready(function() {
        new Splide('.splideCurriculum', {
            perPage: 6,
            perMove: 1,
            pagination: false,
            gap: 10,
            breakpoints: {
                1100: {
                    perPage: 5,
                },
                992: {
                    perPage: 4,
                },
                768: {
                    perPage: 3,
                },
                576: {
                    perPage: 2,
                    gap: 5,
                }
            }
        }).mount();
    })
</script>
@endsection
