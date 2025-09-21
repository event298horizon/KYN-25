<div id="cartDetails" class="text-center">
    @if(count($cartDetails->cart) > 0)
        @foreach($cartDetails->cart as $cart)
            @include('include.cart_item',['cart'=>$cart])
        @endforeach
    @else
    <p class="secondaryText">Your Cart is empty</p>
    <a href="{{ route('AllProducts') }}" class=" smallText primary_clr">Go to Shop</a>
    @endif
</div>