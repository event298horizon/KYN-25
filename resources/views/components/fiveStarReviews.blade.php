<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@latest/dist/css/splide.min.css">
<style>
    /* Custom styling for slider */
    .fiveStarReview_slider-container {
        position: relative;
        max-width: 100%;
        margin: auto;
        padding: 20px;
    }

    .fiveStarReview_slider {
        padding: 20px 0;
    }

    .fiveStarReview_slide {
        background: var(--black);
        padding: 24px 20px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 250px;
        /* Ensures equal slide height */
    }

    .fiveStarReview_slide_heading h3 {
        /* font-family: Archivo_Bold; */
        color: var(--light_brown);
        font-size: clamp(1.8rem, 3vw, 2.4rem);
        min-height: 50px;
        /* Ensures equal heading height */
        display: flex;
        /* align-items: center; */
        justify-content: center;
    }

    .fiveStarReview_slide_desc p {
        /* font-family: Archivo_Regular; */
        color: var(--white);
        font-size: clamp(1.3rem, 3vw, 1.4rem);
        min-height: 70px;
        /* Ensures equal description height */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .fiveStarReview_slide_name h4 {
        /* font-family: Archivo_Bold; */
        color: var(--white);
        font-size: clamp(1.4rem, 3vw, 1.5rem);
        padding-top: 3rem;
    }

    #fiveStarReview_splide .splide__arrow--prev {
        left: -5em !important;
    }

    #fiveStarReview_splide .splide__arrow--next {
        right: -5em !important;
    }

    #fiveStarReview_splide .splide__arrow {
        align-items: center;
        background: transparent !important;
        border: 1px solid var(--black) !important;
        border-radius: 50%;
        cursor: pointer;
        display: -ms-flexbox;
        display: flex;
        height: 4em !important;
        justify-content: center;
        opacity: .7;
        padding: 0 !important;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 4em !important;
        z-index: 1;
    }

    .fiveStarReview_slider-container .splide__pagination__page.is-active{
        background: var(--black-clr);
    }
</style>

<div class="section_container">
    <div class="fiveStarReview_slider-container new_section">
        <section id="fiveStarReview_splide" class="splide">
            <div class="splide__track">
                <ul class="splide__list">
                    <li class="splide__slide fiveStarReview_slide">
                        <div class="">
                            {{-- <p class="secondaryText">⭐⭐⭐⭐⭐</p> --}}
                            <div class="fiveStarReview_slide_heading">
                                <h3 class="ff_mundialDemibold">
                                    A Fragrance That Turns Heads
                                </h3>
                            </div>
                            <div class="fiveStarReview_slide_desc py-4">
                                <p>
                                I have never received so many compliments on a fragrance before! The scent is elegant, long-lasting, and truly unique. Lux by Sandy offers luxury at its finest! I feel confident and sophisticated every time I wear it!
                                </p>
                            </div>
                            <div class="fiveStarReview_slide_name">
                                <h4>
                                    Amira K.
                                </h4>
                            </div>
                        </div>
                    </li>
                    <li class="splide__slide fiveStarReview_slide">
                        <div class="">
                            {{-- <p class="secondaryText">⭐⭐⭐⭐⭐</p> --}}
                            <div class="fiveStarReview_slide_heading">
                                <h3 class="ff_mundialDemibold">
                                    Exceptional Quality & Lasting Scent
                                </h3>
                            </div>
                            <div class="fiveStarReview_slide_desc py-4">
                                <p>
                                The quality of these perfumes is unmatched. I purchased Magenta Eau De Parfum, and it lasts all day without fading. The rich blend of notes creates an irresistible aura. Lux by Sandy has become my go to for luxury fragrances!
                                </p>
                            </div>
                            <div class="fiveStarReview_slide_name">
                                <h4>
                                    Sara R.
                                </h4>
                            </div>
                        </div>
                    </li>
                    <li class="splide__slide fiveStarReview_slide">
                        <div class="">
                            {{-- <p class="secondaryText">⭐⭐⭐⭐⭐</p> --}}
                            <div class="fiveStarReview_slide_heading">
                                <h3 class="ff_mundialDemibold">
                                    The Perfect Gift for Any Occasion
                                </h3>
                            </div>
                            <div class="fiveStarReview_slide_desc py-4">
                                <p>
                                I bought Queen of Arabia as a gift, and it was an absolute hit! The scent is both warm and inviting, with just the right balance of spice and sweetness. It’s packaged beautifully, making it a perfect luxury gift
                                </p>
                            </div>
                            <div class="fiveStarReview_slide_name">
                                <h4>
                                    Sophia M.
                                </h4>
                            </div>
                        </div>
                    </li>
                    <li class="splide__slide fiveStarReview_slide">
                        <div class="">
                            {{-- <p class="secondaryText">⭐⭐⭐⭐⭐</p> --}}
                            <div class="fiveStarReview_slide_heading">
                                <h3 class="ff_mundialDemibold">
                                    Luxurious & Unique Scents
                                </h3>
                            </div>
                            <div class="fiveStarReview_slide_desc py-4">
                                <p>
                                I love how unique the fragrances from Lux by Sandy are! Blossom Khamriya is my absolute favorite—it’s floral, warm, and makes me feel so elegant. If you’re looking for a signature scent, you’ll find it here!
                                </p>
                            </div>
                            <div class="fiveStarReview_slide_name">
                                <h4>
                                    Hana S.
                                </h4>
                            </div>
                        </div>
                    </li>
                    <li class="splide__slide fiveStarReview_slide">
                        <div class="">
                            {{-- <p class="secondaryText">⭐⭐⭐⭐⭐</p> --}}
                            <div class="fiveStarReview_slide_heading">
                                <h3 class="ff_mundialDemibold">
                                    A Must-Have for Perfume Lovers
                                </h3>
                            </div>
                            <div class="fiveStarReview_slide_desc py-4">
                                <p>
                                Lux by Sandy has exceeded my expectations! Infinite Love Khamriya is unlike anything I’ve ever tried—fresh, rich, and absolutely addictive. I can’t wait to try more scents from their collection!
                                </p>
                            </div>
                            <div class="fiveStarReview_slide_name">
                                <h4>
                                    Mariam A.
                                </h4>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </section>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@latest/dist/js/splide.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Splide('#fiveStarReview_splide', {
            type: 'loop',
            perPage: 3,
            perMove: 1,
            autoplay: true,
            interval: 3000,
            pagination: true,
            gap: '1.5rem',
            arrows: true,
            breakpoints: {
                1024: {
                    perPage: 2
                },
                992: {
                    arrows: false,
                },
                768: {
                    perPage: 1
                }
            }
        }).mount();
    });
</script>
