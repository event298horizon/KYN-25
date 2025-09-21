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
            object-fit: cover;
        }

        .store_card a {
            transition: color 230ms;
        }

        .store_card:hover a {
            color: var(--primary-clr) !important;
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
        /* .custom_pagination nav{
            display: flex;
            justify-content: end;
        }
        .custom_pagination nav > div:not(:first-child){
            display: none !important;
        }
        .custom_pagination nav > div:first-child{
            font-size: var(--fs-primary-text-1);
        }
        .custom_pagination nav > div:first-child span,.custom_pagination nav > div:first-child a{
            padding: .6em !important;
            background: none !important;
            border: 0;
        }

        .custom_pagination nav > div:first-child a{
            background: var(--primary-clr) !important;
            color: var(--white-clr) !important;
        } */
        .filterSectionMobile {
            position: fixed;
            bottom: 0;
            z-index: 10;
            background: rgb(255, 255, 255);
            width: 100%;
            right: 0;
            max-height: 70%;
            overflow-y: auto;
            opacity: 0;
            transform: translateY(100%);
            transition: transform 0.4s ease-in-out, opacity 0.4s ease-in-out;
        }

        .filterSectionMobile.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Overlay Effect */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9;
            display: none;
        }
    </style>

    <div class="position-relative">
        <div class="col-lg-3 p-0 filterSectionMobile d-lg-none d-block">
            <div class="px-4 pt-4">
                <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                    <h2 class="primaryText fw-500">Category</h2>
                    <div class="secondaryText text-secondary mt-3">
                        <ul class="list-unstyled m-0" id='categoryListMobile'>
                            @foreach ($categories as $index => $category)
                                <li class="{{ $index >= 8 ? 'more-categories' : 'mb-3 mb-md-4 ' }} cursor-pointer">
                                    <input type="checkbox" id="{{ $category->category_name }}_mobile" class="me-2">
                                    <label for="{{ $category->category_name }}_mobile"
                                        data-category-id="{{ $category->category_id }}">{{ $category->category_name }}</label>
                                    <span> ({{ $category->course_count }})</span>
                                </li>
                            @endforeach
                        </ul>
                        @if (count($categories) > 8)
                            <div class="text-center mt-3">
                                <button class="btn border-0 p-0 secondaryText1 primary_clr showMoreCategories">Show
                                    More</button>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                    <h2 class="primaryText fw-500">Price Level</h2>
                    <div class="secondaryText mt-3 d-flex gap-3 flex-wrap">
                        <div class="p-3 px-4 rounded filter_item priceLevelMobile">All</div>
                        <div class="p-3 px-4 rounded filter_item priceLevelMobile">Free</div>
                        <div class="p-3 px-4 rounded filter_item priceLevelMobile">Paid</div>
                    </div>
                </div>
                <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                    <h2 class="primaryText fw-500">Skill Level</h2>
                    <div class="secondaryText mt-3 d-flex gap-3 flex-wrap">
                        <div class="p-3 px-4 rounded filter_item multiple skillLevelMobile">Beginner</div>
                        <div class="p-3 px-4 rounded filter_item multiple skillLevelMobile">Intermediate</div>
                        <div class="p-3 px-4 rounded filter_item multiple skillLevelMobile">Advanced</div>
                        <div class="p-3 px-4 rounded filter_item multiple skillLevelMobile">Master</div>
                    </div>
                </div>
                <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                    <h2 class="primaryText fw-500">Language</h2>
                    <div class="secondaryText mt-3 d-flex gap-3 flex-wrap">
                        <div class="p-3 px-4 rounded filter_item multiple languageMobile">English</div>
                        <div class="p-3 px-4 rounded filter_item multiple languageMobile">Hindi</div>
                    </div>
                </div>
            </div>
            <div class="d-lg-none d-block position-sticky bottom-0 bg-light p-3">
                <div class="d-flex align-items-center h-100 justify-content-center py-3 primary_action_btn w-75 mx-auto rounded-3 bg_primary_clr"
                    id='applyFilter'>
                    <p class="secondaryText text-white m-0"><span class="primaryText me-2"><i
                                class="fa-solid fa-filter"></i></span>Apply Filters</p>
                </div>
            </div>
        </div>
    </div>
    <section class="section bg-light">
        <div class="container">
            <div class="section-padding">
                <h1 class="primaryTitle fw-600 primary_clr text-center mb-0">Our Top Courses</h1>
                <p class="secondaryTitle2 mb-md-5 mb-3 text-center text-secondary">Lorem ipsum dolor sit amet consectetur
                    adipisicing elit. Mollitia, culpa.</p>

                <div class="row m-0 py-3">
                    <div class="col-lg-3 p-0 filterSection d-lg-block d-none">
                        <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                            <h2 class="primaryText fw-500">Category</h2>
                            <div class="secondaryText text-secondary mt-3">
                                <ul class="list-unstyled m-0" id='categoryList'>
                                    @foreach ($categories as $index => $category)
                                        <li class="{{ $index >= 8 ? 'more-categories' : 'mb-3 mb-md-4 ' }} cursor-pointer">
                                            <input type="checkbox" id="{{ $category->category_name }}" class="me-2">
                                            <label for="{{ $category->category_name }}"
                                                data-category-id="{{ $category->category_id }}">{{ $category->category_name }}</label>
                                            <span> ({{ $category->course_count }})</span>
                                        </li>
                                    @endforeach
                                </ul>
                                @if (count($categories) > 8)
                                    <div class="text-center mt-3">
                                        <button class="btn border-0 p-0 secondaryText1 primary_clr showMoreCategories">Show
                                            More</button>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                            <h2 class="primaryText fw-500">Price Level</h2>
                            <div class="secondaryText mt-3 d-flex gap-3 flex-wrap">
                                <div class="p-3 px-4 rounded filter_item priceLevel">All</div>
                                <div class="p-3 px-4 rounded filter_item priceLevel">Free</div>
                                <div class="p-3 px-4 rounded filter_item priceLevel">Paid</div>
                            </div>
                        </div>
                        <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                            <h2 class="primaryText fw-500">Skill Level</h2>
                            <div class="secondaryText mt-3 d-flex gap-3 flex-wrap">
                                <div class="p-3 px-4 rounded filter_item multiple skillLevel">Beginner</div>
                                <div class="p-3 px-4 rounded filter_item multiple skillLevel">Intermediate</div>
                                <div class="p-3 px-4 rounded filter_item multiple skillLevel">Advanced</div>
                                <div class="p-3 px-4 rounded filter_item multiple skillLevel">Master</div>
                            </div>
                        </div>
                        <div class="shadow p-md-4 p-3 rounded-4 border border-secondary mb-md-5 mb-4 bg-white">
                            <h2 class="primaryText fw-500">Language</h2>
                            <div class="secondaryText mt-3 d-flex gap-3 flex-wrap">
                                <div class="p-3 px-4 rounded filter_item multiple language">English</div>
                                <div class="p-3 px-4 rounded filter_item multiple language">Hindi</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 p-0 px-md-5">
                        <div class="row m-0 row-gap-4">
                            <div class="col-md-6 col-12">
                                <form id='searchCourse' autocomplete="off">
                                    <div
                                        class="form-group py-2 px-3 flex-grow-1 bg-white border border-secondary rounded-4 shadow-none d-flex align-items-center h-100 primaryText1">
                                        <input type="text" name="course_name" class="form-control shadow-none border-0 p-3 secondaryText1"
                                            placeholder="Find your courses">
                                        <button type="submit"
                                            class="px-4 py-3 bg_primary_clr rounded d-flex align-items-center justify-content-center border-0 shadow-none">
                                            <i class="fa fa-search text-white"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div
                                    class="form-group p-2 bg-white border border-secondary rounded-4 shadow-none d-flex align-items-center h-100">
                                    {{-- create a select option  --}}
                                    <select class="form-select shadow-none secondaryText1 border-0 p-3">
                                        <option selected>Sort by</option>
                                        {{-- <option value="1">Most Viewed</option>
                                        <option value="2">Recently Search</option>
                                        <option value="3">Most Popular</option>
                                        <option value="4">Top Rated</option> --}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 d-block d-lg-none">
                                <div class="d-flex align-items-center h-100 justify-content-center py-3 primary_action_btn w-100 rounded-3 bg_primary_clr"
                                    id='showFilter'>
                                    <p class="secondaryText text-white m-0"><span class="primaryText me-2"><i
                                                class="fa-solid fa-filter"></i></span>Show Filters</p>
                                </div>
                            </div>
                            <div class="col ms-auto">
                                <div class="d-flex align-items-center h-100 justify-content-end">
                                    <p class="secondaryText text-secondary m-0" id='showingCount'>Showing
                                        {{ $courses->firstItem() }}-{{ $courses->lastItem() }} of {{ $courses->total() }}
                                        results</p>
                                </div>
                            </div>
                        </div>
                        <div class="position-relative h-100">
                            <div class="row m-0 py-4 row-gap-4 position-relative " id='filteredCourses'>
                                @include('include.courses.course_cards')
                            </div>
                            <!-- Pagination Links -->
                            {{-- <div class="custom_pagination">{{ $courses->links() }}</div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="overlay"></div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('.showMoreCategories').on('click', function() {
                let $categories = $(this).parent().siblings('ul').find('.more-categories');
                let isExpanded = $categories.hasClass('show');

                $categories.toggleClass('show');

                $(this).text(isExpanded ? 'Show More' : 'Show Less');

                if (isExpanded) {
                    setTimeout(() => {
                        $categories.removeClass('mb-3 mb-md-4');
                    }, 250);
                } else {
                    $categories.addClass('mb-3 mb-md-4');
                }
            });

            $('.filter_item').click(function() {
                if ($(this).hasClass('multiple')) {
                    $(this).toggleClass('active');
                } else {
                    $(this).addClass('active').siblings().removeClass('active');
                }
            });


            // Filter courses - DESKTOP ONLY
            let filter = {};

            $('#categoryList').on('click', 'li input', function() {
                let category = [];

                $('#categoryList li').each(function() {
                    if ($(this).find('input').is(':checked')) {
                        var categoryId = $(this).find('label').data('categoryId');
                        category.push(categoryId);
                    }
                });

                filter['category'] = category;

                filterCourse(filter);
            });

            $(document).on('click', '.priceLevel', function() {
                let priceLevel = '';
                priceLevel = $(this).hasClass('active') ? $(this).text().trim() : '';
                filter['priceLevel'] = priceLevel;
                filterCourse(filter);

            });


            $(document).on('click', '.skillLevel', function() {
                let skillLevel = [];
                $('.skillLevel.active').each(function() {
                    skillLevel.push($(this).text().trim());
                });
                filter['skillLevel'] = skillLevel;
                filterCourse(filter);

            });


            $(document).on('click', '.language', function() {
                let language = [];
                $('.language.active').each(function() {
                    language.push($(this).text().trim());
                });
                filter['language'] = language;
                filterCourse(filter);

            });

            // Filter MOBILE ONLY
            let filterMobile = {};
            $('#categoryListMobile').on('click', 'li input', function() {
                let category = [];

                $('#categoryListMobile li').each(function() {
                    if ($(this).find('input').is(':checked')) {
                        var categoryId = $(this).find('label').data('categoryId');
                        category.push(categoryId);
                    }
                });
                filterMobile['category'] = category;
            });

            $(document).on('click', '.priceLevelMobile', function() {
                let priceLevel = '';
                priceLevel = $(this).hasClass('active') ? $(this).text().trim() : '';
                filterMobile['priceLevel'] = priceLevel;
            });

            $(document).on('click', '.skillLevelMobile', function() {
                let skillLevel = [];
                $('.skillLevelMobile.active').each(function() {
                    skillLevel.push($(this).text().trim());
                    console.log(skillLevel);
                });
                filterMobile['skillLevel'] = skillLevel;
            });


            $(document).on('click', '.languageMobile', function() {
                let language = [];
                $('.languageMobile.active').each(function() {
                    language.push($(this).text().trim());
                });
                filterMobile['language'] = language;
            });

            $('#applyFilter').on('click', function() {
                filterCourse(filterMobile);
                closeFilter();
            });

            // search filter
            $('#searchCourse').on('submit',function(e){
                e.preventDefault();
                let search = $(this).find('input[name="course_name"]').val();
                filterCourse({search});
            })
            function filterCourse(filter) {
                console.log('**** Filter *****', filter);
                showLoader();
                if (filter) {
                    $.ajax({
                        url: "{{ route('FilterCourse') }}",
                        type: 'POST',
                        headers: {
                            'CSRF-X-TOKEN': "{{ csrf_token() }}"
                        },
                        data: {
                            ...filter
                        },
                        success: function(response) {
                            setTimeout(function() {
                                hideLoader();
                            }, 350);
                            if (response.status == 200) {
                                $('#filteredCourses').empty().html(response.data);
                            } else if (response.status == 404) {
                                $('#filteredCourses').empty().html(
                                    '<p class="secondaryText text-center py-5">No courses found</p>'
                                );
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.log('Error', errorThrown);
                            hideLoader();
                        }
                    });
                }
            }


            function showLoader() {
                $('#filteredCourses').append(
                    '<div id="spinner" class="position-absolute top-50 start-50 translate-middle"><div class="spinner-border d-flex align-items-center justify-content-between mx-auto" role="status"><span class="sr-only">Loading...</span></div></div>'
                );
                $('#filteredCourses')
                    .css({
                        'z-index': '0',
                        'border': 'none',
                        'margin': '0px',
                        'padding': '0px',
                        'width': '100%',
                        'height': '100%',
                        'top': '0px',
                        'left': '0px',
                        'background': 'rgb(248,249,250)',
                        'opacity': '0.6',
                        'cursor': 'default',
                        'position': 'absolute',
                        'backdrop-filter': 'blur(15px)'
                    });
            }

            function hideLoader() {
                $('#filteredCourses').removeAttr('style');
                $('#filteredCourses').find('#spinner').remove();

            }


            $("#showFilter").on("click", function() {
                let filterSection = $(".filterSectionMobile");
                let overlay = $(".overlay");

                if (!filterSection.hasClass("show")) {
                    filterSection.addClass("show");
                    overlay.fadeIn(300);
                    $("body").css("overflow", "hidden");
                }
            });

            // Close the filter when clicking on the overlay
            $(".overlay").on("click", function() {
                closeFilter();
            });

            function closeFilter() {
                let filterSection = $(".filterSectionMobile");
                filterSection.removeClass("show");
                $('.overlay').fadeOut(300);

                // Restore body scrolling after animation completes
                setTimeout(() => {
                    $("body").removeAttr("style");
                }, 400);
            }
        });
    </script>
@endsection
