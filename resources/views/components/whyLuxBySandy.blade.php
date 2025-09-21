<style>
    .why_lux_sandy_icon {
    }

    .why_lux_sandy_image {
        object-fit: contain;
        min-width: 5rem;
    }

    .why_lux_sandy_title h3 {
        font-size: clamp(1.8rem, 3vw, 1.8rem);
        /* font-family: Archivo_Bold; */
        color: var(--black);
    }

    .why_lux_sandy_title p {
        font-size: clamp(1.6rem, 3vw, 1.6rem);
        /* font-family: Archivo_Medium; */
        color: var(--black);
        margin-top: 1rem;
    }

    @media (max-width: 768px) {
        .why_lux_sandy_container {
            padding: 2rem;
            /* Reduced padding for small screens */
        }

        .why_lux_sandy_icon {
            width: 15%;
            max-width: 60px;
        }

        .why_lux_sandy_title h3 {
            font-size: 1.4rem;
        }

        .why_lux_sandy_title p {
            font-size: 1.2rem;
        }
    }
</style>

<div class="section_container container-fluid">
    <div class="row m-0">
        <div class="col-12 col-lg-4">
            <div class="why_lux_sandy_container py-4 py-md-5 px-3">
                <div class="d-flex gap-3 gap-md-4">
                    <div class="why_lux_sandy_icon">
                        <img class="why_lux_sandy_image" width="50" height="50"
                            src="{{$home->sec3_image1}}" alt="{{$home->sec3_title1}}">
                    </div>
                    <div class="why_lux_sandy_content ">
                        <div class="why_lux_sandy_title ">
                            <h3 class="fw-600 ff_mundialDemibold">{{$home->sec3_title1}}</h3>
                            <p class="fw-400 lh-125 primaryText1">
                                {{$home->sec3_desc1}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="why_lux_sandy_container py-4 py-md-5 px-3">
                <div class="d-flex gap-3 gap-md-4">
                    <div class="why_lux_sandy_icon">
                        <img class="why_lux_sandy_image" width="50" height="50"
                            src="{{$home->sec3_image2}}" alt="{{$home->sec3_title2}}">
                    </div>
                    <div class="why_lux_sandy_content ">
                        <div class="why_lux_sandy_title ">
                            <h3 class="fw-600 ff_mundialDemibold">{{$home->sec3_title2}}</h3>
                            <p class="fw-400 lh-125 primaryText1">
                                {{$home->sec3_desc2}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="why_lux_sandy_container py-4 py-md-5 px-3">
                <div class="d-flex gap-3 gap-md-4">
                    <div class="why_lux_sandy_icon">
                        <img class="why_lux_sandy_image" width="50" height="50"
                            src="{{$home->sec3_image3}}" alt="{{$home->sec3_title3}}">
                    </div>
                    <div class="why_lux_sandy_content ">
                        <div class="why_lux_sandy_title ">
                            <h3 class="fw-600 ff_mundialDemibold">{{$home->sec3_title3}}</h3>
                            <p class="fw-400 lh-125 primaryText1">
                                {{$home->sec3_desc3}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
