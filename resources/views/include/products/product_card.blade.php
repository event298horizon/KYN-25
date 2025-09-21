<div class="d-flex flex-column h-100">
    <div class="sandy_ctg_prod_image_container">
        <img class="sandy_ctg_prod_image" src="{{ $product->product_image }}" alt="{{ $product->product_name }}">
    </div>
    <div class="sandy_ctg_prod_name">
        <h3>
            <a class="primary_clr"
                href="{{ route('ProductDetail', ['category' => $product->category_sku, 'product' => $product->product_sku]) }}">
                {{ $product->product_name }}
            </a>
        </h3>

    </div>
    <div class="sandy_ctg_prod_desc">
        <p class="my-2 d-md-block d-none lh-125">
            {{ Str::words($product->product_short_desc, 5, '') }}
        </p>
        @php
            $rating = isset($product->rating) && $product->rating != 0 ? $product->rating : rand(5, 5); // Use product rating if set, else random
            $reviews = isset($product->reviews) && $product->reviews != 0 ? $product->reviews : rand(10, 20); // Use product reviews if set, else random
        @endphp

        <p class="secondaryText my-2 my-md-3 ">
            @for ($i = 1; $i <= 5; $i++)
                @if ($i <= $rating)
                    <i class="fas fa-star text-warning"></i> {{-- Filled star --}}
                @else
                    <i class="far fa-star text-warning"></i> {{-- Outline star --}}
                @endif
            @endfor
            ({{ $reviews }} reviews) <!-- Show actual reviews if set, otherwise random -->
        </p>
    </div>
    @php
        $productIngredients = json_decode($product->ingredients);
    @endphp
    @if ($product->ingredient_id != null)
        <div class="sandy_ctg_prod_ingredient d-flex gap-3 justify-content-center">
            @foreach ($productIngredients as $index => $ingredient)
                @if ($index < 3)
                    <div class="sandy_ctg_prod_ingredient_container d-flex align-items-center">
                        <img class="sandy_ctg_prod_ingredient_img" height="32"
                            src="{{ $ingredient->ingredient_image }}" alt="">
                        <span class="ms-1">{{ $ingredient->ingredient_name }}</span>
                    </div>
                @endif
            @endforeach

        </div>
    @endif

    <div class="sandy_ctg_prod_name">
        <h3>
            <span class="primary_clr">

                @if ($product->stock_mgmt < 1)
                    <span class="text-danger"> Out of Stock </span>
                @endif

            </span>
        </h3>

    </div>

    <div class="sandy_ctg_prod_price">
        ${{ isset($product->product_offred_price) ? $product->product_offred_price : '0' }}
        <del class="px-2">${{ $product->product_price }}</del>
    </div>

    <div class="sandy_ctg_prod_btn py-3 px-md-5 mt-auto {{ $product->stock_mgmt < 1 ? 'btn btn-secondary disabled' : '' }}" id='cartActionBtn'>
        @if ($product->stock_mgmt < 1)
        <a href="javascript:void(0)" 
            class="" 
            tabindex="-1" 
            aria-disabled="true">
                @if (session()->get('lang') == 'en' || session()->get('lang') == null)
                    Out Of Stock
                @else
                    إنتهى من المخزن 
                @endif
            </a>
        @elseif ($product->cart_status == 1)
            <a href="{{ route('StripeCheckout') }}" class="">
                @if (session()->get('lang') == 'en' || session()->get('lang') == null)
                    View Cart
                @else
                    أضف إلى السلة
                @endif
            </a>
        @else
            <button class="addToCart secondaryText bg-black border-0 outline-0 shadow-none text-white"
                data-original-price="{{ $product->product_price }}"
                data-offer-price="{{ $product->product_offred_price }}" data-product-id="{{ $product->product_id }}">
                @if (session()->get('lang') == 'en' || session()->get('lang') == null)
                    Add To Cart
                @else
                    أضف إلى السلة
                @endif
            </button>
        @endif
    </div>
</div>
