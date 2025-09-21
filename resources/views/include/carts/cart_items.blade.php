<div id="cartDetails" class="text-center">
    @if (count($cartData) > 0)
        @foreach ($cartData as $data)
            @include('include.carts.cart_item',['data' => $data])
        @endforeach
    @else
        <p class="secondaryText">Your Cart is empty</p>
    @endif
</div>
