<div class="product">    
    <img src="{{ $data->product_images }}" alt="Product">
    <div class="product-info">
        <div class="product-title">{{ $data->product_name }} <i class="fa-solid fa-xmark"></i> {{ $data->cartProductQuantity }}</div>
        <div class="free-tag me-3">{{ Str::words($data->product_tagline, 8) }}</div>
        {{-- @dd($data) --}}
        {{-- <div class="productQuantity">x </div> --}}
    </div>
    <div class="product-price d-flex flex-column">
        <div class="flex">
            <p class="m-0">${{ $data->product_offred_price }} &nbsp; <del class="m-0 secondaryText1">${{ $data->product_price }}</del></p>
            
        </div>
        <p class="m-0 smallText text-danger cursor-pointer removeFromCartProduct"
            data-cart-id="{{ $data->cartId }}" data-product-remove="{{ $data->product_id }}">Remove</p>
        {{-- <p class="m-0 smallText text-danger removeFromCart cursor-pointer"
            data-cart-id="{{ $data->cartId }}">Remove</p> --}}  
    </div>
</div>