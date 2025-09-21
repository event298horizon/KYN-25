@extends('layout.mainlayout')
@section('main')
    <style>
        .singleProduct {
            background-color: #F2EAE3;
            padding: 40px 0;
        }

        .singleProductContainer {
            width: 80%;
            margin: 0 auto;
        }

        .singleProductContainerLeft {
            display: flex;
            align-items: center;
            height: 100%;
        }

        .singleProductContainerLeft h3 {
            font-size: clamp(2.0rem, 3vw, 3.2rem);
            font-weight: bold;
            margin-bottom: 30px;
        }

        .singleProductContainerLeft p {
            font-size: clamp(1.6rem, 3vw, 1.8rem);
            color: #555;
        }

        .singleProductContainerRight img {
            max-width: 80%;
            height: auto;
            margin: 0 auto;
        }

        @media (max-width: 768px) {
            .singleProductContainer {
                width: 95%;
            }

            .singleProductContainerLeft h3 {
                margin-bottom: 20px;
                text-align: start
            }

            .singleProductContainerLeft p {
                text-align: start;
            }

            .singleProductContainerRight {
                display: flex;
                justify-content: center;
            }

            .singleProductContainerRight img {
                max-width: 100%;
                height: auto;
                margin: 0 auto;
            }
        }
    </style>

    <div class="singleProduct">
        <div class="singleProductContainer">
            <div class="row m-0 align-items-center">
                <div class="col-md-6 col-12 text-md-start text-center">
                    <div class="singleProductContainerLeft">
                        <div>
                            <h3 class="new_section">
                                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                            </h3>
                            <p class="new_section">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Reiciendis labore facilis itaque
                                porro.
                                Magnam ex optio sunt neque ratione placeat adipisci perferendis provident sit assumenda.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-12">
                    <div class="singleProductContainerRight d-flex justify-content-center">
                        <img src="https://luxbysandy.com/assets/luxbysandyPanel/BlogsImages/WhatsApp%20Image%202025-03-20%20at%202.26.00%20AM.jpeg"
                            alt="Product Image">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .singleProdPerfumeNote {
            background-color: var(--black);
        }

        .singleProdPerfumeNoteContainer {
            width: 85%;
            margin: 0 auto;
            padding: 40px 0;
        }

        .singleProdPerfumeNoteContainer h3 {
            color: var(--brown) !important;
        }

        .singleProdPerfumeNoteContainer p {
            color: var(--white) !important;
        }

        .singleProdCardSec {
            color: var(--white);
            align-items: center;
            font-size: clamp(1.4rem, 3vw, 1.8rem);
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
        }

        .singleProdPerfumeNoteCards {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .singleProdPerfumeNoteContainer hr {
            border: 1px solid var(--white);
            margin-top: 30px;
        }

        .singleProdPerfumeNoteContainer h4 {
            color: var(--white);
            font-size: clamp(1.6rem, 3vw, 1.8rem);
            margin-top: 30px;
            display: flex;
            justify-content: center;
            align-content: center;
        }

        .singleProdSmell h5 {
            color: var(--white);
            font-size: clamp(1.5rem, 3vw, 1.6rem);
        }

        .singleProdSmell p {
            color: var(--white);
            font-size: clamp(1.4rem, 3vw, 1.5rem);
        }

        @media (max-width: 768px) {
            .singleProdPerfumeNoteContainer {
                width: 95%;
            }

            .singleProdPerfumeNoteCards {
                width: 90%;
                margin: 0 auto;
            }
        }
    </style>

    <div class="singleProdPerfumeNote">
        <div class="singleProdPerfumeNoteContainer">
            <h3 class="theme_heading">
                Perfume Notes
            </h3>
            <p class="theme_desc primaryText1">
                Where Luxury Meets Beauty
            </p>

            <div class="singleProdPerfumeNoteCards py-5">
                <div class="row m-0 gap-5">
                    <div class="col">
                        <div class="singleProdCardSec d-flex">
                            <img src="https://luxbysandy.com/assets/luxbysandyPanel/ProductIngredientsImages/mirchi.png"
                                alt="" width="60">
                            <h4 class="new_section">
                                Rose
                            </h4>
                        </div>
                    </div>

                    <div class="col">
                        <div class="singleProdCardSec d-flex">
                            <img src="https://luxbysandy.com/assets/luxbysandyPanel/ProductIngredientsImages/mirchi.png"
                                alt="" width="60">
                            <h4 class="new_section">
                                Rose
                            </h4>
                        </div>
                    </div>

                    <div class="col">
                        <div class="singleProdCardSec d-flex">
                            <img src="https://luxbysandy.com/assets/luxbysandyPanel/ProductIngredientsImages/mirchi.png"
                                alt="" width="60">
                            <h4 class="new_section">
                                Rose
                            </h4>
                        </div>
                    </div>

                    <div class="col">
                        <div class="singleProdCardSec d-flex">
                            <img src="https://luxbysandy.com/assets/luxbysandyPanel/ProductIngredientsImages/mirchi.png"
                                alt="" width="60">
                            <h4 class="new_section">
                                Rose
                            </h4>
                        </div>
                    </div>

                    <div class="col">
                        <div class="singleProdCardSec d-flex">
                            <img src="https://luxbysandy.com/assets/luxbysandyPanel/ProductIngredientsImages/mirchi.png"
                                alt="" width="60">
                            <h4 class="new_section">
                                Rose
                            </h4>
                        </div>
                    </div>

                    <div class="col">
                        <div class="singleProdCardSec d-flex">
                            <img src="https://luxbysandy.com/assets/luxbysandyPanel/ProductIngredientsImages/mirchi.png"
                                alt="" width="60">
                            <h4 class="new_section">
                                Rose
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <h4 class="new_section text-center">SMELLS LIKE</h4>

            <div class="row m-0 singleProdSmell">
                <div class="col-12 col-md-4">
                    <h5 class="new_section">Top:</h5>
                    <p class="new_section">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Architecto odio ex eligendi.
                    </p>
                </div>

                <div class="col-12 col-md-4">
                    <h5 class="new_section">Top:</h5>
                    <p class="new_section">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Architecto odio ex eligendi.
                    </p>
                </div>

                <div class="col-12 col-md-4">
                    <h5 class="new_section">Top:</h5>
                    <p class="new_section">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Architecto odio ex eligendi.
                    </p>
                </div>
            </div>

            <style>
                .pickContainer {
                    overflow: hidden;
                }

                .pickContainerImg .pickContainerImgcont {
                    width: 100%;
                    height: 350px !important;
                    object-fit: cover;
                }

                .text-content {
                    padding: 40px;
                    background: #fff;
                }

                .text-content h3 {
                    font-size: 18px;
                    font-weight: bold;
                    color: #333;
                    text-transform: uppercase;
                }

                .text-content h1 {
                    font-size: 32px;
                    font-weight: bold;
                    color: #8B5E3C;
                }

                .text-content hr {
                    border: 0;
                    height: 1px;
                    background: #848383;
                    margin: 10px 0;
                }

                .text-content h4 {
                    font-size: 18px;
                    font-weight: bold;
                    margin-top: 20px;
                    color: #333;
                    text-align: start !important;
                    justify-content: start !important;
                }

                .text-content p {
                    font-size: 16px;
                    color: black !important;
                    text-align: start !important;
                    line-height: 1.6;
                }

                /* Responsive */
                @media (max-width: 768px) {
                    .pickContainer .row {
                        flex-direction: column;
                    }

                    .pickContainerImg .pickContainerImgcont {
                        border-radius: 10px 10px 0 0;
                    }
                }
            </style>

            <div class="pickContainer my-5">
                <div class="row m-0 align-items-center">
                    <!-- Image Section -->
                    <div class="col-md-6 p-0">
                        <div class="pickContainerImg">
                            <img class="pickContainerImgcont" src="https://luxbysandy.com/assets/luxbysandyPanel/ProductCategoryImages/WhatsApp%20Image%202025-03-20%20at%202.25.50%20AM%20(1).jpeg"
                                alt="Rose">
                        </div>
                    </div>
                    <!-- Text Content Section -->
                    <div class="col-md-6 p-4">
                        <div class="text-content">
                            <h3 class="text-center">Perfumer's Pick</h3>
                            <h1 class="text-center">ROSE</h1>
                            <hr>
                            <h4 class="text-start" style="">Why We Use It</h4>
                            <p>Rose is the epitome of romance and elegance. Its timeless beauty and multi-faceted aroma are
                                essential in creating a captivating, feminine essence.</p>

                            <h4>What It Smells Like</h4>
                            <p>A rich floral bouquet with fruity, honeyed nuances and subtle spicy undertones, offering
                                warmth and complexity to any fragrance.</p>

                            <h4>Global Origin Source</h4>
                            <p>Harvested in Turkey and Bulgaria, where the finest Rosa Damascena blooms are collected for
                                their exquisite scent.</p>
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </div>


    <style>
        .aboutSec2ImageContainer img {
            width: 100%;
            height: 350px;
            object-fit: cover;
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

        .aboutSec2ContentContainer img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .aboutSec2ContentContainer h5 {
            font-family: Archivo_Medium;
            font-size: clamp(1.4rem, 2vw, 1.6rem);
            color: var(--white);
            text-align: center;
        }
    </style>

    <div class="aboutSection1 pb-5">
        <div class="aboutSec1Container">
            <div class="row m-0">
                <div class="col-md-6 p-0">
                    <div class="aboutSec2ImageContainer">
                        <img src="https://luxbysandy.com/assets/luxbysandyPanel/ProductCategoryImages/WhatsApp%20Image%202025-03-20%20at%202.25.50%20AM%20(1).jpeg"
                            alt="">
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-center px-5 px-md-5">
                    <div class="aboutSec2ContentContainer">
                        <h3>The Art Of Lux By Sandy</h3>
                        <p class="m-0 p-0 py-2 aboutSec2ContentSubTitle">Lorem ipsum dolor sit, amet consectetur adipisicing
                            elit. Veniam eum illo iste.</p>
                        <div class="row m-0 pt-md-3">
                            <div class="col-6 col-md-3">
                                <div>
                                    <div class="d-flex align-items-center justify-content-center mt-3">
                                        <img src="https://habibiny.com/cdn/shop/files/Capa_1_2d4201e2-fed9-484c-a18d-e12738a63c3f.svg?v=1733981113&width=34"
                                            alt="" width="20">
                                    </div>
                                    <h5 class="text-center">Packing</h5>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div>
                                    <div class="d-flex align-items-center justify-content-center mt-3">
                                        <img src="https://habibiny.com/cdn/shop/files/Capa_1_2d4201e2-fed9-484c-a18d-e12738a63c3f.svg?v=1733981113&width=32"
                                            alt="" width="20">
                                    </div>
                                    <h5 class="text-center">Packing</h5>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div>
                                    <div class="d-flex align-items-center justify-content-center mt-3">
                                        <img src="https://habibiny.com/cdn/shop/files/Capa_1_2d4201e2-fed9-484c-a18d-e12738a63c3f.svg?v=1733981113&width=32"
                                            alt="" width="20">
                                    </div>
                                    <h5 class="text-center">Packing</h5>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div>
                                    <div class="d-flex align-items-center justify-content-center mt-3">
                                        <img src="https://habibiny.com/cdn/shop/files/Capa_1_2d4201e2-fed9-484c-a18d-e12738a63c3f.svg?v=1733981113&width=32"
                                            alt="" width="20">
                                    </div>
                                    <h5 class="text-center">Packing</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
