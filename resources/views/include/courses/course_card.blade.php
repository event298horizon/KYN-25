<div class="rounded-4 shadow h-100  store_card bg-white d-flex flex-column">
    <div class="image-container">
        <img src="{{ isset($course->course_image) ? $course->course_image : asset('assets/images/carousel-image-1.jpg') }}" alt="course image">
    </div>
    <div class="px-4 py-3 pt-md-0  d-flex flex-column flex-grow-1">
        <div
            class="bg_primary_clr rounded text-white px-3 py-1 lh-1.5 d-inline-flex align-items-center mb-3 align-self-start">
            <p class="m-0 secondaryText1">{{isset($course->course_level_type) ? $course->course_level_type : 'N/A'}}</p>
        </div>
        <a href="{{ isset($course->category_sku) ? route('CourseDetail', ['category' => $course->category_sku, 'courseSku' => $course->course_sku ?? '']) : '#' }}" class="text-decoration-none text-dark">
            <h3 class="secondaryTitle2 lh-125 fw-600">{{ isset($course->course_name) ? $course->course_name : 'lorem ipsum' }}</h3>
        </a>
        <p class="secondaryText text-secondary m-0">
            {!! isset($course->course_short_description) ? Str::words($course->course_short_description, 12, '...') : 'Lorem ipsum dolor sit amet consectetur...' !!}
        </p>
        <div class="mb-3">
            {{-- rating --}}
            @if(isset($course->course_review_rating))
            <div class="d-flex gap-2 align-items-center mt-3 secondaryText">    
                <div class="">
                    @for($i = 0 ; $i < (int)$course->course_review_rating; $i++)
                        <i class="fa fa-star text-warning"></i>
                    @endfor
                    @for ($i = (int)$course->course_review_rating; $i < 5; $i++)
                        <i class="fa-regular fa-star text-secondary"></i>            
                    @endfor
                </div>
                <p class="m-0 text-secondary ">{{ isset($course->course_review_rating) ? $course->course_review_rating : 'NA' }}/5.0</p>
            </div>
            @endif
            {{-- rating end --}}
        </div>
        <div class="mt-auto">
            <div class="border-bottom"></div>
            <div class="d-flex justify-content-between align-items-center secondaryText p-0 mt-3">
                <div>
                    <span class="me-2">
                        {{-- clock icon --}}
                        <i class="fa fa-clock text-secondary"></i>
                    </span>
                    <span class="text-secondary">{{ isset($course->course_duration) ? $course->course_duration : 'N/A' }}</span>
                </div>
                <div class="text-end">
                    <span class="me-2">
                        {{-- lecture icon --}}
                        <i class="fa fa-users text-secondary"></i>
                    </span>
                    <span class="text-secondary">10 Lectures</span>
                </div>
            </div>
        </div>
    </div>
</div>