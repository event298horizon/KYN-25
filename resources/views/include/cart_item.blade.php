
<div class="cartList mb-4 row m-0 align-items-center">
    <div class="col-1 smallText text-end text-secondary removeFromCart cursor-pointer" data-cart-id="{{$cart->cartId}}">
        <i class="fas fa-trash"></i>
    </div>
    <div class="col-6">
        <div class="d-flex gap-3 align-items-center">
            <div class="image-container">
                <img width="50" src="{{$cart->productKit_image}}" alt="{{$cart->productKit_image_alt}}">
            </div>
            <a href="{{route('Store',$cart->productKit_Sku??'')}}" class="secondaryText text-decoration-none text-dark">{{$cart->productKit_Name}}</a>
        </div>
    </div>
    <div class="col-2">
        <div class="quantity d-flex py-1 px-2 justify-content-between align-items-center rounded border secondaryText">
            <button class="btn minus-btn border-0 updateQty" data-cart-id={{$cart->cartId}} type="button" name="button">
                <i class="fas fa-minus"></i>
            </button>
            <input type="text" name="name" class="form-control shadow-none border-0 text-center secondaryText" value="{{$cart->cartProductQuantity}}">
            <button class="btn plus-btn border-0 updateQty" data-cart-id={{$cart->cartId}} type="button" name="button">
                <i class="fas fa-plus"></i>
            </button>
        </div>

    </div>
    <div class="col-3">
        <h5 class="secondaryText text-end">₹{{$cart->cartOfferPrice}}</h5>
    </div>
</div>