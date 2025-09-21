@extends('layout.mainlayout')
@section('main')
    {{-- csrf input token  without session --}}

    <meta name="csrf-token" content="{{ csrf_token() }}">


    <style>
        .filter-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .filter-label {
            font-size: 12px;
            font-weight: 600;
            color: #a36a3a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .custom-dropdown,
        .custom-button {
            border: 1px solid #a36a3a;
            background-color: white;
            /* padding: 6px 14px; */
            font-weight: 600;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 140px;
        }

        .custom-dropdown {
            cursor: pointer;
        }

        .custom-button {
            min-width: 160px;
            cursor: pointer;
        }

        .custom-dropdown select {
            border: none;
            background: transparent;
            font-weight: 600;
            outline: none;
            appearance: none;
            width: 100%;
            cursor: pointer;
        }

        .custom-dropdown::after {
            content: '▼';
            font-size: 12px;
            margin-left: auto;
            color: black;
        }


        .filter-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .filter-label {
            font-size: 12px;
            font-weight: 600;
            color: #a36a3a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .custom-dropdown,
        .custom-button {
            border: 1px solid #a36a3a;
            background-color: white;
            padding: 6px 14px;
            font-weight: 600;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 140px;
        }

        .custom-dropdown {
            cursor: pointer;
        }

        .custom-button {
            min-width: 160px;
            cursor: pointer;
        }

        .custom-dropdown select {
            border: none;
            background: transparent;
            font-weight: 600;
            outline: none;
            appearance: none;
            width: 100%;
            cursor: pointer;
        }

        .custom-dropdown::after {
            content: '▼';
            font-size: 12px;
            margin-left: auto;
            color: black;
        }

        .category_tab.active {
            background: var(--black-clr);
            color: var(--white-clr) !important;
        }

        /* .splideCategory .splide__slide{
                                                    width: 100%;
                                                } */
        .category_tab {
            width: 100%;
            background: var(--brown-2);
        }
    </style>

    @php
        $lang = Session::get('lang') ?? 'en';
    @endphp

    <link rel="stylesheet" href="{{ asset('assets/styles/pages/product_card.css') }}">

    <section class="section new_section">
        <div class="container">
            <div class="section-padding">
                <div class="text-center ff_mundialRegular">
                    <h1 class="secondaryTitle text-black text-uppercase fw-500">
                        @if ($lang == 'en')
                            All Fragrances
                        @else
                            جميع العطور
                        @endif
                    </h1>
                    <h2 class="primaryText1 mx-md-5">
                        @if ($lang == 'en')
                            Elegant & Luxury-Focused: “Indulge in luxury with Lux by Sandy’s
                            exclusive fragrance collection. From bold oud to delicate floral notes, find your
                            signature scent today.
                        @else
                            أناقة وفخامة: "دللي نفسكِ بفخامة مع مجموعة عطور لوكس باي ساندي الحصرية. من العود الجريء إلى
                            النفحات الزهرية الرقيقة، اكتشفي عطركِ المميز اليوم."
                        @endif
                    </h2>
                </div>
                <div class="py-md-5 py-3">
                    <div class="filter-container d-flex align-items-stretch flex-wrap">
                        <span class="filter-label align-self-center" closs>
                            @if ($lang == 'en')
                                Filter By
                            @else
                                تصفية حسب
                            @endif
                        </span>

                        <select class="custom-dropdown secondaryText fw-400  p-3 px-4">
                            <option class="secondaryText" value="featured">
                                @if ($lang == 'en')
                                    Featured
                                @else
                                    مميز
                                @endif
                            </option>
                            {{-- <option class="secondaryText">
                                @if ($lang == 'en')
                                    Best Selling
                                @else
                                    الأكثر مبيعا
                                @endif
                            </option> --}}
                            <option class="secondaryText" value="price_asc">
                                @if ($lang == 'en')
                                    Price, Low To High
                                @else
                                    السعر، من الأدنى إلى الأعلى
                                @endif
                            </option>
                            <option class="secondaryText" value="price_desc">
                                @if ($lang == 'en')
                                    Price, High To Low
                                @else
                                    السعر من الأعلى إلى الأدنى
                                @endif
                            </option>
                        </select>

                        <select class="custom-dropdown secondaryText fw-400  p-3 px-4 category-dropdown">
                            <option class="secondaryText" value="ALLSubCategory">
                                All Category</option>
                            @foreach ($SubCategoryList as $subCategory)
                                <option class="secondaryText" value="{{ $subCategory->wpsc_id }}">
                                    {{ $subCategory->sb_ctg_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="splide splideCategory">
                    <div class="splide__track">
                        <div class="splide__list h-max-content">
                            <div class="splide__slide flex-grow-1">
                                <div class="p-4 active primaryText1 py-3 cursor-pointer text-center category_tab rounded text-dark"
                                    id="all">
                                    @if ($lang == 'en')
                                        All
                                    @else
                                        الجميع
                                    @endif
                                </div>
                            </div>

                            <div class="splide__slide flex-grow-1">
                                <div class="p-4 text-center primaryText1 py-3 cursor-pointer category_tab rounded text-dark"
                                    id="Women">
                                    @if ($lang == 'en')
                                        Women
                                    @else
                                        النساء
                                    @endif
                                </div>
                            </div>
                            <div class="splide__slide flex-grow-1">
                                <div class="p-4 text-center primaryText1 py-3 cursor-pointer category_tab rounded text-dark"
                                    id="Men">

                                    @if ($lang == 'en')
                                        Men
                                    @else
                                        الرجال
                                    @endif
                                </div>
                            </div>
                            <div class="splide__slide flex-grow-1">
                                <div class="p-4 text-center primaryText1 py-3 cursor-pointer category_tab rounded text-dark"
                                    id="Unisex">

                                    @if ($lang == 'en')
                                        Unisex
                                    @else
                                        للجنسين
                                    @endif
                                </div>
                            </div>
                            {{-- <div class="splide__slide flex-grow-1">
                                <div
                                    class="p-4 text-center primaryText1 py-3 cursor-pointer category_tab rounded text-dark">

                                    @if ($lang == 'en')
                                        Reserve
                                    @else
                                        احتياطي
                                    @endif
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>


                <div class="section-padding d-flex row-gap-4 row m-0" id="product-list">
                    @include('include.products.product_cards', ['products' => $products])
                </div>
            </div>
        </div>
    </section>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        function applyFilter() {
            let selectedFilter = $(".custom-dropdown").val(); // Get selected dropdown value
            let subCategory = $(".category-dropdown").val(); // Get selected category dropdown value
            let selectedCategory = $(".category_tab.active").attr("id"); // Get active category tab
            let csrfToken = $('meta[name="csrf-token"]').attr('content'); // Get CSRF token

            // showLoader();
            $.ajax({
                url: "{{ route('FilterProducts') }}", // Update with your Laravel route
                method: "POST",
                data: {
                    _token: csrfToken, // Include CSRF token here
                    filter: selectedFilter,
                    category: selectedCategory,
                    subCategory: subCategory
                },
                beforeSend: function() {
                    // You can add a loading animation here
                },
                success: function(response) {
                    // Update the products list dynamically
                    console.log(response);

                    if (response.status == 200) {
                        $("#product-list").html(response.data);
                        // hideLoader();
                    }

                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText); // Log error for debugging
                    alert("Something went wrong!");
                }
            });
        }

        // Trigger filter change on dropdown selection
        $(".custom-dropdown").change(function() {
            applyFilter();
        });

        // Trigger filter change on category tab click
        $(".category_tab").click(function() {
            $(".category_tab").removeClass("active"); // Remove active class from all
            $(this).addClass("active"); // Add active class to the selected one
            applyFilter();
        });

        // Trigger filter change on category dropdown selection
        $(".category-dropdown").change(function() {
            applyFilter();
        });
    });
</script>


<script>
    window.ApiRoutes = window.ApiRoutes || {};
    window.ApiVariables = window.ApiVariables || {};

    ApiRoutes['addToCart'] = "{{ route('AddToCart') }}";

    ApiVariables['cartUrl'] = "{{ route('StripeCheckout') }}";
    ApiVariables['csrf_token'] = "{{ csrf_token() }}";
</script>
<script src="{{ asset('assets/scripts/add_to_cart.js') }}?v={{ time() }}" defer></script>
