<style>
    @media (min-width: 768px) {
        .sandy_hero_sec {
            background-image: url('{{ $HomePageBanner->banner_image }}');
            background-size: cover;
            background-position: center;
            height: 77vh;
        }
    }

    @media (max-width: 768px) {
        .sandy_hero_sec {
            background-image: url('{{$HomePageBanner->banner_mobile_image}}');
            background-size: cover;
            background-position: center;
            height: 75vh;
        }
    }

    .sandy_hero_content {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 75vh;
        text-align: center;
        max-width: 80%;
        margin: 0 auto;
    }

    .hero_sec_tagline h2 {
        color: white;
        font-size: clamp(1.4rem, 2vw, 1.7rem);
        padding: 4px 14px;
        border-radius: 1000px;
        width: auto;
    }

    .bg-color-brown {
        background-color: var(--brown);
    }

    .hero_sec_heading h1 {
        /* font-size: clamp(3.0rem, 5vw, 5.4rem); */
        text-transform: uppercase;
        width: 90%;
        margin: 0 auto;
    }

    .hero_sec_desc p {
        padding: 0;
    }

    .hero_sec_cta {
        margin-top: 20px;
    }

    .hero_sec_cta a {
        background-color: var(--white);
        font-size: 1.6rem;
        text-transform: uppercase;
        padding: 16px;
        color: var(--black);
        width: 80%;
        display: inline-block;
        margin: 0 auto;
    }

    @media (max-width: 768px) {
        .sandy_hero_content {
            align-items: flex-start;
            max-width: 96%;
            margin-top: 20px;
        }
        
        .hero_sec_cta a {
            padding: 12px;
            width: 80%;
        }
    }
    @media (max-width: 576px) {
        .hero_sec_cta a {
            width: 95%;
        }
    }
    </style>

<div class="sandy_hero_sec m-0 p-0">
    <div class="row m-0">
        <div class="col-12 col-md-6 m-0 p-0">
            <div class="sandy_hero_content new_section">
                <div class="">
                    <div class="hero_sec_tagline pb-2">
                        <h2 class="bg-color-brown d-inline-flex">{{ $HomePageBanner->banner_tagline }}</h2>
                    </div>
                    <div class="hero_sec_heading">
                        <h1 class="text-white mainTitle my-3 lh-110">
                            {{ $HomePageBanner->banner_title }}
                    </div>
                    <div class="hero_sec_desc">
                        <p class="text-white secondaryText lh-125 pt-3 pb-2">
                            {{ $HomePageBanner->banner_desc }}
                        </p>
                    </div>
                    <div class="hero_sec_cta">
                        <a href="{{ $HomePageBanner->banner_btn_url }}">
                            {{ $HomePageBanner->banner_btn_text }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
