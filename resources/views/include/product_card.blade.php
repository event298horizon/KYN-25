<div
    class="product_card border border-secondary border-1 shadow p-4 rounded-4 mx-md-3 position-relative h-100 d-flex flex-column">
    @if (isset($product->status) && $product->status == '1')
        <div
            class="bg_primary_clr rounded-4 text-white px-2 py-1 lh-1.5 position-absolute end-0 top-0 m-4 d-flex align-items-center">
            <p class="m-0 secondaryText1">{{ $type }}</p>
        </div>
    @endif
    <div class="overflow-hidden rounded-4 image_container mb-lg-4 mb-3">
        <img src="{{ isset($product->course_image) ? asset($product->course_image) : asset('assets/images/default-course-image.jpg') }}" alt="product image">
    </div>
    <div class="d-flex flex-column flex-grow-1">
        <a href="{{ isset($product->category_sku) && isset($product->course_sku) ? route('CourseDetail', ['category' => $product->category_sku, 'courseSku' => $product->course_sku]) : '#' }}"
            class="text-decoration-none text-dark">
            <h3 class="secondaryTitle2 mb-4 fw-500">
                {{ isset($product->course_name) ? $product->course_name : 'Course Name Unavailable' }}</h3>
        </a>
        <div class="primaryText1">
            <div class="d-flex gap-3 align-items-center mb-2">
                <p class="text-muted m-0"><i class="fa fa-users"></i></p>
                <p class="fw-normal lh-sm mb-0">{{ isset($product->learners) ? $product->learners : 'N/A' }} learners
                </p>
            </div>
            <div class="d-flex gap-3 align-items-center mb-1">
                <p class="text-muted m-0"><i class="fa fa-clock"></i></p>
                <p class="fw-normal lh-sm mb-0">
                    {{ isset($product->course_duration) ? $product->course_duration : 'N/A' }} of learning</p>
            </div>
        </div>
    </div>
    <div class="mt-auto">
        <div class="row m-0 p-0 gap-3 pt-3">
            <div
                class="col border rounded-4 border-1 p-2 primaryText d-flex justify-content-center align-items-center secondary_action_btn fw-500">
                <a class="text-decoration-none text-dark"  href="{{ isset($product->category_sku) && isset($product->course_sku) ? route('CourseDetail', ['category' => $product->category_sku, 'courseSku' => $product->course_sku]) : '#' }}">View Program</a>
            </div>
            <div
                class="col border rounded-4 border-1 p-2 primaryText d-flex justify-content-center align-items-center primary_action_btn fw-500">
                <span class="">Enroll Now</span>
            </div>
        </div>
    </div>
</div>
