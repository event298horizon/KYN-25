<div class="rounded-4 shadow position-relative h-100 store_card bg-white d-flex flex-column">
    <div class="image-container">
        <img src="{{ isset($store->productKit_image) ? $store->productKit_image : asset('assets/images/carousel-image-1.jpg') }}"
            alt="course image">
    </div>
    <div class="px-4 py-3 d-flex flex-column flex-grow-1">
        <div
            class="bg_primary_clr rounded text-white px-3 py-1 lh-1.5 d-inline-flex align-items-center mb-3 align-self-start">
            <p class="m-0 smallText text-white">{{ isset($store->course_level_type) ? $store->course_level_type : 'N/A' }}</p>
        </div>
        <a href="{{route('Store',$store->productKit_Sku)}}" class="secondaryTitle2 lh-125 fw-600 text-dark text-decoration-none">
            {{ isset($store->productKit_Name) ? $store->productKit_Name : 'lorem ipsum' }}</a>

        <!-- Price Section -->
        <div class="mt-2">
            <span
                class="text-muted text-decoration-line-through me-2 secondaryText">₹{{ isset($store->productKit_mrp) ? $store->productKit_mrp : '13,999' }}</span>
            <span
                class="fw-bold text-dark primaryText">₹{{ isset($store->productKit_price) ? $store->productKit_price : '11,199' }}</span>
        </div>

        <div class="mt-auto">
            {{-- <div class="border-bottom"></div> --}}
            <div class="d-flex justify-content-between align-items-center secondaryText p-0 w-100" id='cartActionBtn'>
                @php
                $consumerId = Session::get('consumerId');
                @endphp
                @if($consumerId == null)
                <button class="btn w-100 primary_action_btn fs-3 rounded openLoginModal" data-original-price="{{$store->productKit_mrp}}" data-offer-price="{{$store->productKit_price}}" data-product-id="{{$store->productKit_id}}">Add to cart</button>
                @elseif(isset($store->cart_status) && $store->cart_status == 0)
                <button class="btn w-100 primary_action_btn fs-3 addToCart rounded" data-original-price="{{$store->productKit_mrp}}" data-offer-price="{{$store->productKit_price}}" data-product-id="{{$store->productKit_id}}">Add to cart</button>
                @elseif(isset($store->cart_status) && $store->cart_status == 1)
                <a href="{{route('Cart')}}" class="btn w-100 primary_action_btn text-white fs-3 rounded bg-dark">View Cart</a>
                @else
                <button class="btn w-100 primary_action_btn fs-3 addToCart rounded" data-original-price="{{$store->productKit_mrp}}" data-offer-price="{{$store->productKit_price}}" data-product-id="{{$store->productKit_id}}">Add to cart</button>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .price-section {
        font-size: 1rem;
    }

    .price-section .original-price {
        text-decoration: line-through;
        color: #888;
        margin-right: 8px;
    }

    .price-section .discount-price {
        color: #e67e22;
        font-weight: bold;
        font-size: 1.25rem;
    }
</style>