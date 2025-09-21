@php
    $categories = DB::table('categories')
        ->select('category_id', 'category_name', 'category_image')
        ->where('category_status', 'active')
        ->get();

    $courses = DB::table('courses')
        ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
        ->leftJoin('sub_category', 'courses.course_subcategory_id', '=', 'sub_category.sub_category_id')
        ->select(
            'course_id',
            'course_image',
            'course_name',
            // 'course_institution_name',
            'categories.category_id',
            'categories.category_name',
            'sub_category.sub_category_id',
            'sub_category.sub_category_name',
        )
        ->where('categories.category_id', 1)
        ->where('sub_category.sub_category_id', 1)
        ->orderByDesc('course_subcategory_id')
        ->where('course_category_id', 1)
        ->get();

@endphp

<style>
    .sub_nav {
        /* margin-top: ; */
    }

    .sub_nav .sub_nav_item {
        cursor: pointer;
    }

    .sub_nav .sub_nav_item p {
        transition: color 180ms linear;
    }

    .sub_nav .sub_nav_item:hover p {
        color: var(--primary-clr);
    }

    .sub_nav_dropdown .dropdown-content {
        height: 0px;
    }

    .blur-effect *:not(.navbar):not(.navbar *):not(.sub_nav):not(.sub_nav *) {
        filter: blur(2px);
        background-color: rgba(0, 0, 0, 0.2);
        cursor: pointer;
    }

    .navbar,
    .navbar * {
        filter: none;
        pointer-events: auto;
    }

    .sub_nav,
    .sub_nav * {
        filter: none;
        pointer-events: auto;
    }

    .categoryItemSub.active * {
        color: var(--primary-clr);
    }

    .sub_nav_dropdown {
        z-index: 10;
    }


    .splideSubNav .splide__arrow {
        background: var(--white-clr) !important;
        border-radius: 50%;
        height: 3.5rem;
        width: 3.5rem;
        display: flex;
        font-size: 1.2rem;
        align-items: center;
        justify-content: center;
        transition: box-shadow 180ms;
        opacity: 0.86;
        color: var(--black-clr) !important;
    }

    .splideSubNav .splide__arrow:hover {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07), 0 2px 2px rgba(0, 0, 0, 0.06) !important;
    }

    .splideSubNav .splide__arrow--prev {
        left: -5%;
    }

    .splideSubNav .splide__arrow--next {
        right: -5%;
    }
</style>
@if ($categories->isNotEmpty())
    <section class="sub_nav shadow-sm d-none d-lg-block">
        <div class="container w-80">
            <div class="section py-lg-4 py-3">
                {{-- <div class="d-flex align-items-center text-center justify-content-between gap-5"> --}}
                <div class="splide splideSubNav">
                    <div class="splide__track">
                        <div class="splide__list align-items-center">
                            @foreach ($categories as $category)
                                <div class="splide__slide text-center">
                                    <div class="sub_nav_item d-flex gap-2 categoryItemSub mx-2 justify-content-center align-items-center"
                                        data-category-id="{{ $category->category_id }}">
                                        <div>
                                            <div class="mb-1">
                                                {{-- <i class="fa fa-box section_title"></i> --}}
                                                <img src="{{ asset($category->category_image) }}" width="50"
                                                    alt="">
                                            </div>
                                            <div class="smallText">
                                                <p class="m-0 lh-125">{{ $category->category_name }}</p>
                                            </div>
                                        </div>
                                        <div class="smallText align-self-end ms-2">
                                            <i class="fa fa-chevron-down"></i>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
            <div class="sub_nav_dropdown position-relative">
                <div class="row m-0 p-0 section position-absolute w-100 bg-white overflow-hidden rounded-bottom">
                    <div class="sidebar shadow-sm-e col-md-3 py-5 pe-lg-5  dropdown-content overflow-y-auto">
                        <ul class="list-group list-group-flush" id='subCategoryList'>
                            {{-- @foreach ($subCategory as $index => $category)
                            <li data-category-id="{{ $category->sub_category_id }}"
                                class="section_desc mb-3 list-group-item border-0 rounded-3 d-flex justify-content-between align-items-center {{ $index == 0 ? 'active' : '' }} categoryItem">
                                <p class="m-0">{{ $category->sub_category_name }}</p>
                                <!-- <span> -->
                                <i class=" fa fa-chevron-right fs-5"></i>
                                <!-- </span> -->
                            </li>
                        @endforeach --}}
                        </ul>
                    </div>
                    <div class="col-md-9 p-5 dropdown-content overflow-y-auto">
                        <div class="row pt-4 " id="coursesByCategory">
                            {{-- @foreach ($courses as $course)
                            <div class="col-4">
                                <div class="pt-2">
                                    <div class="d-flex gap-3">
                                        <div class="border rounded-3 align-self-start flex-shrink-0">
                                            <img class="square_image"
                                                src="{{ asset($course->course_image ?? 'assets/images/default_image.svg') }}"
                                                width="50" height="50" alt="program">
                                        </div>
                                        <div>
                                            <p class="smallText text-muted m-0 fw-normal">
                                                {{ $course->course_institution_name }}</p>
                                            <p class="smallText fw-normal lh-sm">{{ $course->course_name }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach --}}
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>
@endif