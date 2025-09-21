@extends('layout.mainlayout')
@section('title', 'Vilab')
@section('styles')
    <style>
        .checkout-bar {
            position: relative;
            display: flex;
            width: 80%;
            height: 2px;
            margin: 0 auto 20px 10%;
            padding: 0;
            border-radius: 6px;
            background-size: 35px 35px;
        }

        ul.checkout-bar li {
            display: inline-block;
            position: relative;
            margin: 22px 0 0;
            padding: 0;
            background-color: transparent;
            font-size: var(--fs-secondary-text-1);
            font-weight: 400;
            text-align: center;
            vertical-align: top;
        }

        ul.checkout-bar li::before {
            position: absolute;
            z-index: 3;
            top: -40px;
            left: 50%;
            margin-left: -19px;
            width: 26px;
            height: 26px;
            border: 6px solid #fff;
            border-radius: 50%;
            color: #fff;
            background: #ddd;
            box-sizing: content-box;
            font-size: var(--fs-secondary-text-1);
            font-weight: 700;
            line-height: 26px;
            text-align: center;
        }

        ul.checkout-bar:before,
        ul.checkout-bar li.active:after,
        ul.checkout-bar li.visited:after {
            background-color: #3bb54a;
        }

        ul.checkout-bar li.visited::after,
        ul.checkout-bar::before {
            position: absolute;
            left: 0;
            width: 17%;
            height: 2px;
            border-radius: 6px;
            background-color: #3bb54a;
            background-size: 35px 35px;
            content: " ";
        }

        ul.checkout-bar li.active,
        ul.checkout-bar li.active {
            z-index: 3;
            color: #444;
            background: 0 0;
        }

        .checkout-bar {
            background-color: #ececec;
        }

        ul.checkout-bar li.active::before,
        ul.checkout-bar li.active::before,
        ul.checkout-bar li.next::before {
            z-index: 4;
            background: var(--black-offset-clr);
        }

        ul.checkout-bar li:nth-child(1)::before {
            content: "1";
        }

        ul.checkout-bar li:nth-child(2)::before {
            content: "2";
        }

        ul.checkout-bar li:nth-child(3)::before {
            content: "3";
        }
    </style>
@endsection
@section('main')

    <section class="section">
        <div class="container">
            <div class="section-padding">
                <div class="m-0 mb-5">
                    <div class="py-4">
                        <ul class="checkout-bar row m-0 mx-auto">
                            <li class="active first col-4"><span>
                                    <a href="{{ route('Cart') }}"
                                        class="text-decoration-none text-dark d-md-block d-none">Shopping Cart</a></span>
                            </li>
                            <li class="next col-4">
                                <span>
                                    @if (count($cartDetails->cart) > 0)
                                        <a href="{{ route('Checkout') }}"
                                            class="text-decoration-none text-dark d-md-block d-none checkoutBtn">Shipping
                                            and
                                            Checkout</a>
                                    @else
                                        <a href="javascript:void(0)"
                                            class="text-decoration-none text-dark d-md-block d-none checkoutBtn">Shipping
                                            and
                                            Checkout</a>
                                    @endif
                                </span>
                            </li>
                            <li class="col-4"><span class="d-md-block d-none">Confirmation</span></li>
                        </ul>
                    </div>
                </div>
                <div class="row mx-0 py-md-5 py-4 row-gap-4 ">
                    <div class="col-lg-7 border-bottom  py-md-5 py-4 ">
                        <div id='cartItems' class="position-relative">@include('include.cart_items')</div>
                    </div>
                    <div class="col-1 d-lg-block d-none"></div>
                    <div class="col-lg-4">
                        <div class="p-4 bg-light border  black_offset_clr">
                            <div class="d-flex justify-content-between align-items-center pb-4 border-bottom">
                                <h5 class="secondaryText m-0">Subtotal</h5>
                                <h5 class="secondaryText m-0" id="subTotal">₹{{ $cartDetails->subtotal }}</h5>
                            </div>
                            <div class="py-4 border-bottom">
                                <h5 class="secondaryText m-0">Shipping</h5>
                                <!-- radio input -->
                                <div class="form-check py-2 d-flex gap-3 align-items-center my-2">
                                    <input class="form-check shadow-none" type="radio" name="shippingType"
                                        id="shippingType1">
                                    <label class="form-check-label secondaryText m-0" for="shippingType1">
                                        Free Shipping
                                    </label>
                                </div>
                                {{-- <p class="secondaryText m-0">
                                    Shipping to Lorem ipsum dolor sit.
                                </p> --}}
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-4">
                                <h5 class="primaryText fw-600 m-0">Total</h5>
                                <h5 class="primaryText fw-600 m-0" id="total">₹{{ $cartDetails->total }}</h5>
                            </div>
                        </div>
                        <!-- proceed to check primary button -->
                        <div class="d-grid gap-2 mt-4">
                            @if (count($cartDetails->cart) > 0)
                                <a href="{{ route('Checkout') }}"
                                    class="primary_action_btn primaryText w-100 rounded text-center text-decoration-none py-3 checkoutBtn">Proceed
                                    to checkout</a>
                            @else
                                <a href="javascript:void(0)" 
                                    class="primary_action_btn primaryText w-100 rounded text-center text-decoration-none py-3 checkoutBtn">Proceed
                                    to checkout</a>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        $(document).ready(function() {
            $(document).on('click', '.plus-btn', function() {
                var $input = $(this).closest('.quantity').find('input');
                var value = parseInt($input.val()) || 0;
                $input.val(value + 1).trigger('change');
                console.log($input.val());
            });

            $(document).on('click', '.minus-btn', function() {
                var $input = $(this).closest('.quantity').find('input');
                var value = parseInt($input.val()) || 0;
                if (value > 1) {
                    $input.val(value - 1).trigger('change');
                }
                console.log($input.val());
            });



            $(document).on('click', '.updateQty', function() {
                var cartId = $(this).data('cart-id');
                var $input = $(this).closest('.quantity').find('input');
                var quantity = parseInt($input.val()) || 1;

                // console.log("Updating cart item " + cartId + " with quantity: " + quantity);

                // add spinner loader

                window.showLoader();
                $.ajax({
                    url: "{{ route('UpdateQty', '') }}/" + cartId,
                    type: 'POST',
                    data: {
                        cartId: cartId,
                        quantity: quantity,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        const cartDetails = response.data;

                        if (response.status == 200) {

                            $('#cartDetails').html(cartDetails.data);
                            $('#subTotal').text('₹' + cartDetails.subtotal);
                            $('#total').text('₹' + cartDetails.total);
                        }
                        window.hideLoader();

                    },
                    error: function(response) {
                        window.hideLoader();
                    }
                });
            });

            window.showLoader = function() {
                $('#cartItems').append(
                    '<div id="spinner" class="position-absolute top-50 start-50 translate-middle"><div class="spinner-border d-flex align-items-center justify-content-between" role="status"><span class="sr-only">Loading...</span></div></div>'
                );
                $('#cartItems')
                    .css({
                        'z-index': '1000',
                        'border': 'none',
                        'margin': '0px',
                        'padding': '0px',
                        'width': '100%',
                        'height': '100%',
                        'top': '0px',
                        'left': '0px',
                        'background': 'rgb(255, 255, 255)',
                        'opacity': '0.6',
                        'cursor': 'default',
                        'position': 'absolute'
                    });
            }
            window.hideLoader = function() {
                $('#cartItems').removeAttr('style');
                $('#cartItems').find('#spinner').remove();

            }

            $(document).on('click', '.removeFromCart', function() {
                var cartId = $(this).data('cart-id');
                // console.log("Removing cart item " + cartId);

                window.showLoader();
                $.ajax({
                    url: "{{ route('RemoveFromCart', '') }}/" + cartId,
                    type: 'POST',
                    data: {
                        cartId: cartId,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        const cartDetails = response.data;

                        window.hideLoader();
                        if (response.status == 200) {
                            $('#cartDetails').html(cartDetails.data);
                            $('#subTotal').text('₹' + cartDetails.subtotal);
                            $('#total').text('₹' + cartDetails.total);
                        } else if (response.status == 404) {
                            $('#cartDetails').empty().html(`<p class="secondaryText">${response.message}</p>
                            <a href="{{ route('AllProducts') }}" class=" smallText primary_clr">Go to Shop</a>`);
                            $('#subTotal').text('₹' + 0);
                            $('#total').text('₹' + 0);

                            // stop checkout redirection
                            $('.checkoutBtn').prop('disabled', true);
                            $('.checkoutBtn').attr('href', 'javascript:void(0)');

                        }
                    },
                    error: function(response) {
                        window.hideLoader();
                    }
                });
            });


        });
    </script>

@endsection
