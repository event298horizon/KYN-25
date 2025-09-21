@extends('layout.mainlayout')
@section('title', 'Vilab')
@section('styles')

@endsection
@section('main')
    <style>
        .store_card .image-container {
            border-radius: 1rem 1rem 0 0;
            overflow: hidden;
            height: 170px
        }

        .store_card .image-container img {
            object-fit: cover
        }

        .more-categories {
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: max-height 0.45s ease, opacity 0.45s ease-out;
        }

        .more-categories.show {
            max-height: 1000px;
            opacity: 1;
        }

        .filter_item {
            cursor: pointer;
            background-color: #F8F9FA;
            transition: all 0.15s;
        }

        .filter_item:hover {
            color: var(--primary-clr);
        }

        .filter_item.active {
            background-color: var(--primary-clr);
            color: var(--primary-offset-clr);
        }

        .filterSection input[type="checkbox"]:checked {
            accent-color: var(--primary-clr) !important;
        }


        #cartActionBtn {
            /* max-height: 0;
                height: auto;
                overflow: hidden;
                margin: 0;
                padding: 0; */
            /* visibility: hidden; */
            /* transition: all 0.4s ease;
                opacity: 0; */
            /* position: absolute;
                                    bottom: 0;
                                    left: 0;
                                    rigth: 0; */
        }

        #cartActionBtn a {
            /* background: #0f172acd !important; */
        }

        #cartActionBtn button {
            /* background: #d62736ce !important; */
        }

        .store_card:hover #cartActionBtn {
            /* visibility: visible; */
            /* max-height: 100px; */
            /* opacity: 1;
                padding: 5px; */
        }

        .store_card .btn-check:checked+.btn,
        .store_card .btn.active,
        .store_card .btn.show,
        .store_card .btn:first-child:active,
        :not(.btn-check)+.store_card.btn:active {
            color: unset !important;
            background-color: unset !important;
            border-color: unset !important;
        }
    </style>

    @php
        $consumerId = Session::get('consumerId');
    @endphp
    <section class="section bg-light">
        <div class="container">
            <div class="section-padding">
                <h1 class="primaryTitle fw-600 primary_clr text-center mb-0">Our Top Product Kits</h1>
                <p class="secondaryTitle2 mb-md-5 mb-3 text-center text-secondary">Lorem ipsum dolor sit amet consectetur
                    adipisicing elit. Mollitia, culpa.</p>

                <div class="row m-0 py-3">
                    <div class="col-lg-3 p-0 filterSection d-lg-block d-none">
                        <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                            <h2 class="primaryText fw-500">Category</h2>
                            <div class="secondaryText text-secondary mt-3">
                                <ul class="list-unstyled m-0">
                                    {{-- @foreach ($categories as $index => $category)
                                        <li class="{{ $index >= 8 ? 'more-categories' : 'mb-3 mb-md-4 ' }} cursor-pointer">
                                <input type="checkbox" id="{{ $category->category_name }}" class="me-2">
                                <label
                                    for="{{ $category->category_name }}">{{ $category->category_name }} ({{$category->course_count}})</label>
                                </li>
                                @endforeach --}}
                                </ul>
                                {{-- @if (count($categories) > 8)
                                    <div class="text-center mt-3">
                                        <button class="btn border-0 p-0 secondaryText1 primary_clr"
                                            id="showMoreCategories">Show More</button>
                                    </div>
                                @endif --}}
                            </div>
                        </div>
                        <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                            <h2 class="primaryText fw-500">Price Level</h2>
                            <div class="secondaryText mt-3 d-flex gap-3 flex-wrap">
                                <div class="p-3 px-4 rounded filter_item">All</div>
                                <div class="p-3 px-4 rounded filter_item">Free</div>
                                <div class="p-3 px-4 rounded filter_item">Paid</div>
                            </div>
                        </div>
                        <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                            <h2 class="primaryText fw-500">Skill Level</h2>
                            <div class="secondaryText mt-3 d-flex gap-3 flex-wrap">
                                <div class="p-3 px-4 rounded filter_item multiple">Beginner</div>
                                <div class="p-3 px-4 rounded filter_item multiple">Intermediate</div>
                                <div class="p-3 px-4 rounded filter_item multiple">Advanced</div>
                            </div>
                        </div>
                        <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                            <h2 class="primaryText fw-500">Language</h2>
                            <div class="secondaryText mt-3 d-flex gap-3 flex-wrap">
                                <div class="p-3 px-4 rounded filter_item multiple">English</div>
                                <div class="p-3 px-4 rounded filter_item multiple">Hindi</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 p-0 px-md-5">
                        <div class="row m-0 row-gap-4">
                            <div class="col-md-6 col-12">
                                <div
                                    class="form-group py-2 px-3 flex-grow-1 bg-white border border-secondary rounded-4 shadow-none d-flex align-items-center h-100 primaryText1">
                                    <input type="text" class="form-control shadow-none border-0 p-3 secondaryText1"
                                        placeholder="Find your courses">
                                    <div
                                        class="px-4 py-3 bg_primary_clr rounded d-flex align-items-center justify-content-center">
                                        <i class="fa fa-search text-white"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div
                                    class="form-group p-2 bg-white border border-secondary rounded-4 shadow-none d-flex align-items-center h-100">
                                    {{-- create a select option  --}}
                                    <select class="form-select shadow-none secondaryText1 border-0 p-3">
                                        <option selected>Sort by</option>
                                        <option value="1">Most Viewed</option>
                                        <option value="2">Recently Search</option>
                                        <option value="3">Most Popular</option>
                                        <option value="4">Top Rated</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 d-block d-lg-none">
                                <div
                                    class="d-flex align-items-center h-100 justify-content-center py-3 primary_action_btn w-100 rounded-3 bg_primary_clr">
                                    <p class="secondaryText text-white m-0"><span class="primaryText me-2"><i
                                                class="fa-solid fa-filter"></i></span>Show Filters</p>
                                </div>
                            </div>
                            <div class="col ms-auto">
                                <div class="d-flex align-items-center h-100 justify-content-end">
                                    <p class="secondaryText text-secondary m-0">Showing 1-7 of 32 result</p>
                                </div>
                            </div>
                        </div>
                        <div class="row m-0 py-4 row-gap-4">
                            @foreach ($AllProductKits as $course)
                                <div class="col-lg-4 col-xs-6 ">
                                    @include('include.productKits_card', ['store' => $course])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    @include('include.login_signup_modal')


@endsection

@section('scripts')
    <script>
        window.ApiRoutes = window.ApiRoutes || {};
        window.ApiVariables = window.ApiVariables || {};

        ApiRoutes['userLogin'] = "{{ route('UserLogin') }}";
        ApiRoutes['userSignup'] = "{{ route('UserSignup') }}";
        ApiRoutes['addToCart'] = "{{ route('AddToCart') }}";

        ApiVariables['consumerId'] = "{{ $consumerId }}";
        ApiVariables['cartUrl'] = "{{ route('Cart') }}";
        ApiVariables['csrf_token'] = "{{ csrf_token() }}";
    </script>
    <script src="{{ asset('assets/scripts/store.js') }}?v={{ time() }}" defer></script>
    <script src="{{ asset('assets/scripts/add_to_cart.js') }}?v={{ time() }}" defer></script>
    <script src="{{ asset('assets/scripts/login_signup.js') }}?v={{ time() }}" defer></script>
@endsection
