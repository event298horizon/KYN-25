@extends('layout.mainlayout')
@section('main')
    <section class="hero-section section">
        <div class="container">
            <div class="heading-wrapper text-center">
                <h1 class="section-heading text-white mainTitle fw-600">How Can We Help You?</h1>
                <p class="section-subheadings text-white secondaryTitle2">We offer affordable and reliable transport services
                    that bring
                    convenience and satisfaction to your face every time you choose our services.</p>
            </div>
        </div>
    </section>
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <style>
        :root {
            /* --primary-color: #ff9933; */
            --secondary-color: #003055;
            --text-color: #333;
            --background-color: #f5f5f5;
        }

        body {
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
            font-family: 'Poppins', sans-serif;
        }

        .hero-section {
            background: linear-gradient(rgba(0, 48, 85, 0.95), rgba(0, 48, 85, 0.95)),
                url('/placeholder.svg?height=600&width=1600');
            background-size: cover;
            background-position: center;
            padding: 6rem 2rem;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
            z-index: -1;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M54.627 0l.83.828-1.415 1.415L51.8 0h2.827zM5.373 0l-.83.828L5.96 2.243 8.2 0H5.374zM48.97 0l3.657 3.657-1.414 1.414L46.143 0h2.828zM11.03 0L7.372 3.657 8.787 5.07 13.857 0H11.03zm32.284 0L49.8 6.485 48.384 7.9l-7.9-7.9h2.83zM16.686 0L10.2 6.485 11.616 7.9l7.9-7.9h-2.83zM22.344 0L13.858 8.485 15.272 9.9l7.9-7.9h-.828zm5.656 0L19.515 8.485 17.343 10.657 28 0h-2.83zM32.656 0L41.142 8.485 39.728 9.9l-7.9-7.9h.828zm5.656 0l8.485 8.485-1.414 1.414-7.9-7.9h.83zm5.657 0l8.485 8.485-1.414 1.414L41.8 0h2.83zM22.344 0L13.858 8.485 15.272 9.9l7.9-7.9h-.828zm-5.657 0L8.202 8.485 9.616 9.899l7.9-7.9h-.828zm5.657 0L13.858 8.485 15.272 9.9l7.9-7.9h-.828zM0 0l8.485 8.485-1.414 1.414L0 2.828V0zm0 5.657l8.485 8.485-1.414 1.414L0 8.485V5.657zm0 5.657l8.485 8.485-1.414 1.414L0 14.142v-2.828zm0 5.657l8.485 8.485-1.414 1.414L0 19.799v-2.828zm0 5.657l8.485 8.485-1.414 1.414L0 25.456v-2.828zm0 5.657l8.485 8.485-1.414 1.414L0 31.113v-2.828zm0 5.657l8.485 8.485-1.414 1.414L0 36.77v-2.828zm0 5.657l8.485 8.485-1.414 1.414L0 42.427v-2.828zm0 5.657l8.485 8.485-1.414 1.414L0 48.084v-2.828zm0 5.657l8.485 8.485-1.414 1.414L0 53.741v-2.828zm0 5.657l8.485 8.485-1.414 1.414L0 59.398v-2.828zm0 5.657l8.485 8.485-1.414 1.414L0 65.055v-2.828zm0 5.657l8.485 8.485-1.414 1.414L0 70.712v-2.828z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .hero-title {
            font-family: 'Poppins', sans-serif;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
            padding-bottom: 1.5rem;
            z-index: 1;
        }

        .hero-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background-color: var(--yellow);
        }

        .hero-subtitle {
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
            font-size: 1.1rem;
            font-weight: 400;
            z-index: 1;
            position: relative;
            font-family: Poppins, sans-serif;
        }

        .contact-section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: space-between;
            font-family: Poppins, sans-serif;
        }

        .sr-only {}

        .contact-form,
        .contact-info {
            flex: 1 1 400px;
            background: white;
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.05);
        }

        .text-msg-area {
            height: 100px !important;
        }

        .form-title {
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 2rem;
            color:
                rgb(51, 51, 51);
            line-height: 26px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        /* .form-control {
            background: #f3f3f3;
            border: none;
            color: #666;
            box-shadow: none;
            height: 50px;
            border-radius: 5px;
            width: 100%;
            font-weight: 400;
            font-family: Poppins, sans-serif;
        }

        .form-control:focus {
            border-color: var(--yellow);
            box-shadow: 0 0 0 3px rgba(255, 153, 51, 0.1);
            outline: none;
        } */

        .phone-input {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 0.75rem;
        }

        .submit-btn {
            text-transform: capitalize;
            font-size: 16px !important;
            font-weight: 600;
            background-color: var(--yellow) !important;
            color: var(--white) !important;
            /* color: #302f2d !important; */
            box-shadow: none !important;
            padding: 11px 40px !important;
            text-align: center;
            border-radius: 150px !important;
            max-width: 180px;
            margin: 30px auto 20px;
            display: block;
            transition: all 0.6s;
            border: none !important;
        }

        .submit-btn:hover {
            background-color: var(--yellow);
            transform: translateY(-1px);
        }

        .contact-info-item {
            margin-bottom: 1.75rem;
            display: flex;
            gap: 2.5rem;
            align-items: flex-start;
        }

        .contact-info-item i {
            color: var(--yellow);
            font-size: 1.25rem;
        }

        .contact-info-item p {
            margin: 0;
            line-height: 1.6;
        }

        .contact-info-item a {
            color: var(--text-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-info-item a:hover {
            color: var(--yellow);
        }

        .social-links {
            display: flex;
            gap: 2.25rem;
            margin-top: 4.5rem;
        }

        .social-links a {
            color: var(--yellow) !important;
            /* color: var(--secondary-color); */
            text-decoration: none;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            color: var(--yellow);
            transform: translateY(-2px);
        }

        .contactinfo-hover:hover {
            color: var(--yellow);

        }

        .disclaimer {
            font-size: 0.875rem;
            color: #666;
            text-align: center;
            margin-top: 1.5rem;
            line-height: 1.6;
        }

        .mail-ims {
            max-width: 30px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 2px solid var(--yellow);
            color: #002f5f;
            border-radius: 50%;
            margin: 0 5px;
            text-decoration: none;
            font-size: 20px;
            transition: color 0.3s ease, border-color 0.3s ease;
        }

        .social-links a:hover {
            color: var(--black);
            border-color: var(--yellow);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .contact-section {
                flex-direction: column;
                padding: 2rem 1.5rem;
            }

            .contact-form,
            .contact-info {
                flex-basis: 100%;
                padding: 1.5rem;
            }

            .phone-input {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
                padding-bottom: 1rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .form-title {
                font-size: 1.5rem;
            }

            .submit-btn {
                width: 100%;
            }

            .contact-section {
                padding: 1.5rem 1rem;
            }

            .flex_column_cssStyle {
                display: flex;
                flex-direction: column;
            }
        }
    </style>

    <div class="section contact-section ">
        <div class="container">

            <div class="row row-gap-4 m-0">
                <div class="col-lg-7 pe-md-5">
                    <div class="contact-form">
                        <p class="form-title">Send us a Message
                            {{-- message icon --}}
                            <span class="ms-3"><i class="fas fa-envelope text-warning"></i></span>
                        </p>
                        <form action="{{ route('ContactDetail') }}" method="POST" id="contactForm" clas autocomplete="off">
                            @csrf
                            <div class="form-group">
                                <label for="contact_name" class="sr-only">Name</label>
                                <input type="text" id="contact_name" name="contact_name"
                                    class="form-control p-3 secondaryText px-4 bg-white border" placeholder="Name*" required>
                            </div>
                            <div class="form-group">
                                <label for="contact_email" class="sr-only">Email</label>
                                <input type="email" id="contact_email" name="contact_email"
                                    class="form-control p-3 secondaryText px-4 bg-white border" placeholder="Email*" required>
                            </div>
                            <div class="form-group phone-input">
                                <label for="contact_country" class="sr-only">Country</label>
                                <select id="contact_country" name="contact_country"
                                    class="form-control p-3 secondaryText px-4 bg-white border h-100">
                                    <option value="IN">India (भारत)</option>
                                    <option value="US">United States</option>
                                    <option value="UK">United Kingdom</option>
                                    <option value="CA">Canada</option>
                                    <option value="AU">Australia</option>
                                </select>
                                <label for="contact_phone_no" class="sr-only">Phone</label>
                                <input type="tel" id="contact_phone_no" name="contact_phone_no"
                                    class="form-control p-3 secondaryText px-4 bg-white border" placeholder="Phone number*" required>
                            </div>
                            <div class="form-group">
                                <label for="contact_message" class="sr-only ">Message</label>
                                <textarea id="contact_message" name="contact_message" class="form-control p-3 secondaryText px-4 bg-white border text-msg-area" rows="4"
                                    placeholder="Message*" required></textarea>
                            </div>
                            <button type="submit"
                                class="border-0 rounded px-5 secondaryText mb-4  ms-auto text-decoration-none  primary_action_btn px-4 header_cta d-flex align-items-center text-white">Submit</button>
                            <p class="secondaryText1 text-secondary">We make it as easy as possible for our beloved
                                customers to reach us and get their
                                problems solved quickly.</p>
                        </form>
                    </div>
                </div>
                <div class="col-lg-5 secondaryText1">
                    <div class="contact-info">
                        <h2 class="form-title">Contact Information</h2>
                        <div class="contact-info-item d-flex align-items-center mb-3 flex_column_cssStyle">
                            <div>
                                {{-- <img src="{{ asset('assets/images/ContactPage/location-icon.webp') }}" alt="location"> --}}
                                {{-- location icon --}}
                                <span class="me-3 "><i class="fs-2 fas fa-map-marker-alt text-warning"></i></span>
                            </div>
                            <div class="ps-md-3 ps-0">
                                <p>Ram Ram bank Chauraha Aliganj Lucknow</p>
                            </div>
                        </div>
                        <div class="contact-info-item d-flex align-items-center mb-3 flex_column_cssStyle">
                            {{-- <img src="{{ asset('assets/images/ContactPage/call.webp') }}" alt="telephone" class="me-3"> --}}
                            {{-- call icon --}}
                            <span class="me-3 "><i class="fs-2 fas fa-phone-alt text-warning"></i></span>
                            <div>
                                <a href="tel:+91 7007362892" class="text-blue text-decoration-none" aria-label="phone">
                                    <span class="contactinfo-hover contactinfo">+91 7007362892</span>
                                </a>
                            </div>
                        </div>
                        <div class="contact-info-item d-flex align-items-center mb-3 flex_column_cssStyle">
                            {{-- <img src="{{ asset('assets/images/ContactPage/mail-add.webp') }}" alt="mailicon" class="me-3"> --}}
                            {{-- mail icon --}}
                            <span class="me-3 "><i class="fs-2 fas fa-envelope text-warning"></i></span>
                            <div>
                                <a href="mailto:info@vilab.co.in" class="text-dark text-decoration-none" aria-label="email">
                                    <p class="contactinfo-hover contactinfo" style="flex-wrap: wrap">info@vilab.co.in</p>
                                </a>
                            </div>
                        </div>
                        <div class="social-links d-flex flex-wrap justify-content-center gap-3 py-3">
                            <div class="icon ">
                                <a target="_blank" href="https://www.facebook.com/NaivoTech/">
                                    <img src="{{asset('assets/icons/facebook.svg')}}" alt="">
                                </a>
                            </div>
                            <div class="icon ">
                                <a target="_blank" href="https://www.linkedin.com/company/naivotech/mycompany/">
                                    <img src="{{asset('assets/icons/linkedin.svg')}}" alt="">
                                </a>
                            </div>
                            <div class="icon ">
                                <a target="_blank" href="https://www.instagram.com/naivotech/">
                                        <img src="{{asset('assets/icons/instagram.svg')}}" alt="">
                                </a>
                            </div>
                            <div class="icon ">
                                <a target="_blank" href="https://www.youtube.com/@NaivoTech">
                                        <img src="{{asset('assets/icons/youtube.svg')}}" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- <style>
        .goproject .setup-row h2.section-headings {
            background: #fff;
            padding: 60px 30px 50px 30px;
            box-shadow: 0px 0px 22px #00000014;
            position: relative;
            font-weight: 500;
            border-top: 2px solid var(--yellow);
            font-size: 20px;
            color: #000;
            line-height: 1.5;
            max-width: 470px;
            font-family: poppinsSemiBold, sans-serif;
        }

        .goproject .setup-row h2.section-headings span.heading {
            position: absolute;
            top: -22px;
            background: #008bff;
            padding: 6px 30px;
            color: #ffffff;
            border-radius: 30px;
            font-weight: 700;
            left: 0;
            right: 0;
            margin: 0 auto;
            display: inline-table;
            font-family: Poppins, sans-serif !important;
            line-height: 30px;
        }

        .subHeadFont {
            font-family: poppinsMedium !important;
            font-size: clamp(1.1rem, 2.5vw, 1.2rem) !important;
        }

        .goproject .setup-row .images-graphic {
            width: 190px;
            min-width: 170px;
        }

        .goproject .width-150 {
            width: 150px !important;
        }

        .goproject .badge {
            background-color: var(--yellow) !important;
        }

        .goproject .setup-row .content p {
            color: #6d6d6d;
        }

        .goproject .setup-team-box {
            border: 1px solid #eaf5ff;
            border-radius: 8px;
            padding: 12px;
            background: #ffffff6b;
        }

        .text-disc {
            font-Weight: 400 !important;
            color: rgb(109, 109, 109) !important;
            line-height: 29px !important;
            font-size: 16px !important;
        }

        .setup-row {
            background-color: rgb(255 255 255 / 79%);
            padding: 50px;
        }

        /* @media only screen and (max-width: 991px) {
                .goproject .setup-team-box {
                    flex-flow: column;
                }
            } */

        @media (max-width: 769px) {
            .setup-row {
                padding: 15px !important;
            }
        }

        @media (max-width: 400px) {
            .goproject .setup-row h2.section-headings {
                padding: 60px 20px 20px 20px !important;
                font-size: 15px !important;
            }
        }
    </style> --}}


    {{-- <div
        class="row-fluid-wrapper row-depth-1 row-number-4 dnd_area-row-2-background-layers dnd_area-row-2-padding dnd_area-row-2-background-color dnd-section">
        <div class="row-fluid">
            <div class="span12 widget-span widget-type-custom_widget dnd-module" data-widget-type="custom_widget"
                data-x="0" data-w="12">
                <div id="goproject" class="goproject hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_module"
                    data-hs-cos-general-type="widget" data-hs-cos-type="module">
                    <div class="setup-row">
                        <div class="container">
                            <div class="offshore-team-grid-row row align-items-center">
                                <div class="col-lg-5 mb-lg-0 mb-4 d-flex justify-content-center">
                                    <h2 class="section-headings text-center">
                                        <span class="heading">Easy Solutions, Just a Click Away</span>
                                        We make it as easy as possible for our beloved customers to reach us and get their
                                        problems solved quickly.
                                    </h2>
                                </div>
                                <div class="col-lg-7 mt-md-3">
                                    <div class="setup-team-box d-flex align-items-center">
                                        <div class="images-graphic">
                                            <img class="h-auto width-150" alt="Put Forward Your Requirement"
                                                src="{{ asset('assets/images/Select service.png') }}" width="130">
                                        </div>
                                        <div class="content text-left pl-sm-3">
                                            <span class="step-ui badge d-inline-block">Step 1</span>
                                            <h3 class="text-left mt-2 text-black fw-700 subHeadFont">Select Service
                                            </h3>
                                            <p class="text-left text-disc  pl-2">Select the transport service according to
                                                your
                                                needs - taxi service, traveller service, luxury car rental, transport
                                                service and logistic solutions. </p>
                                        </div>
                                    </div>
                                    <div class="setup-team-box d-flex align-items-center my-4">
                                        <div class="images-graphic">
                                            <img class="h-auto" alt="Analyzing Your Requirement"
                                                src="{{ asset('assets/images/Enter detail.png') }}" width="130">
                                        </div>
                                        <div class="content text-left pl-sm-3">
                                            <span class="step-ui badge d-inline-block">Step 2</span>
                                            <h3 class="text-left mt-2 text-black fw-700 subHeadFont">Enter details
                                            </h3>
                                            <p class="text-left text-disc  pl-2">Fill in your pickup and drop-off
                                                locations,
                                                choose your vehicle, and select the date and time.</p>
                                        </div>
                                    </div>
                                    <div class="setup-team-box d-flex align-items-center my-4">
                                        <div class="images-graphic">
                                            <img class="h-auto" alt="Analyzing Your Requirement"
                                                src="{{ asset('assets/images/Confirm Booking.png') }}" width="130">
                                        </div>
                                        <div class="content text-left pl-sm-3">
                                            <span class="step-ui badge d-inline-block">Step 3</span>
                                            <h3 class="text-left mt-2 text-black fw-700 subHeadFont">Confirm Booking
                                            </h3>
                                            <p class="text-left text-disc  pl-2">Review your details and confirm your
                                                transport
                                                booking.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
@endsection
