@extends('layout.mainlayout')
@section('main')


    {{-- @csrf input token  --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://js.stripe.com/v3/"></script>

    <div class="container mt-5 d-none">
        <h2 class="text-center">Stripe Payment</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('stripe.payment') }}"method="POST" id="payment-form">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" name="email" required>
            </div>

            <div class="form-group">
                <label for="card-element">Credit or debit card</label>
                <div id="card-element" class="form-control"></div>
                <div id="card-errors" class="text-danger mt-2"></div>
            </div>

            <div class="form-group">
                <label for="amount">Amount ($)</label>
                <input type="number" class="form-control" name="amount" required>
            </div>

            <input type="hidden" name="stripeToken" id="stripeToken">
            <button type="submit" class="btn btn-primary mt-3" id="submit-button">Pay Now</button>
        </form>
    </div>

    <script>
        var stripe = Stripe("{{ env('STRIPE_KEY') }}");
        var elements = stripe.elements();
        var card = elements.create('card');
        card.mount('#card-element');

        card.addEventListener('change', function(event) {
            var displayError = document.getElementById('card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
        });

        var form = document.getElementById('payment-form');
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            stripe.createToken(card).then(function(result) {
                if (result.error) {
                    document.getElementById('card-errors').textContent = result.error.message;
                } else {
                    document.getElementById('stripeToken').value = result.token.id;
                    form.submit();
                }
            });
        });
    </script>



    @php
        $setting = DB::table('website_settings')->select('ws_logo as logo')->first();
    @endphp
    <style>
        .checkoutPage {
            width: 80%;
            margin: 0 auto;
        }

        .checkoutPageLeftContainer p {
            text-align: center;
            font-size: 1.4rem;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
            color: #888;
            font-size: 14px;
            font-weight: bold;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #ccc;
            margin: 0 10px;
        }

        .contactInfor .contactHead {
            font-size: 1.8rem;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .contactInfor .login {
            font-size: 1.4rem;
            color: var(--black);
            cursor: pointer;
            text-decoration: underline;
        }

        .OrderPosition1 {
            order: 1;
        }

        .OrderPosition2 {
            order: 2;
        }

        @media (max-width: 768px) {
            .OrderPosition1 {
                order: 2;
            }

            .OrderPosition2 {
                order: 1;
            }
        }
    </style>

    <div class="checkoutPage">
        <form id="checkoutForm">
            @csrf
            <div class="row m-0 py-5">
                <div class="col-md-6 OrderPosition1">
                    <div class="checkoutPageLeftContainer">
                        <p><b>Information</b> > Shipping > Payment</p>
                        {{-- <p class="mt-5">Express checkout</p> --}}
                        {{-- <div class="d-flex justify-content-between align-items-center">
                            <button class="checkoutShop" >Shop</button>
                        </div> --}}
                        {{-- <div class="divider">
                            <span>OR</span>
                        </div> --}}

                        <div class="d-flex justify-content-between contactInfor">
                            <span class="contactHead">
                                Contact
                            </span>
                            {{-- <span class="login">
                                Login
                            </span> --}}
                        </div>

                        <style>
                            .floating-label-group {
                                position: relative;
                                margin-bottom: 20px;
                            }

                            .floating-label-group input {
                                width: 100%;
                                padding: 14px;
                                font-size: 14px;
                                border: 1px solid #ccc;
                                border-radius: 8px;
                                outline: none;
                            }

                            .floating-label-group input:focus {
                                border-color: black;
                            }

                            .floating-label-group label {
                                position: absolute;
                                top: 40%;
                                left: 10px;
                                transform: translateY(-40%);
                                font-size: 12px;
                                color: #565656;
                                background: transparent;
                                padding: 0 5px;
                                transition: all 0.3s ease;
                                pointer-events: none;
                            }

                            .floating-label-group input:focus+label,
                            .floating-label-group input:not(:placeholder-shown)+label {
                                top: 10px;
                                left: 10px;
                                font-size: 11px;
                                color: black;
                            }
                        </style>

                        <div class="floating-label-group mt-3">
                            <input type="text" name="pcd_email" id="email" placeholder=" "
                                class="shipping-field GetConsumerEmail" required>
                            <label for="email">Email</label>
                        </div>

                        <style>
                            .checkbox {
                                display: flex;
                                align-items: center;
                                gap: 8px;
                                font-size: 16px;
                                color: #333;
                            }

                            .checkbox input {
                                width: 16px;
                                height: 16px;
                                cursor: pointer;
                            }

                            .checkbox label {
                                cursor: pointer;
                            }
                        </style>

                        <div class="checkbox">
                            <input type="checkbox" id="newsletter">
                            <label for="newsletter">Email me with news and offers</label>
                        </div>

                        <div class="d-flex justify-content-between contactInfor mt-5">
                            <span class="contactHead">
                                Shipping address
                            </span>
                        </div>

                        <div class="floating-label-group mt-3">
                            <input type="text" placeholder=" " id="pcd_country" required name="pcd_country"
                                class="shipping-field">
                            <label for="">Country/Region</label>
                        </div>

                        <div class="row m-0">
                            <div class="col-md-6 ps-md-0 p-sm-0">
                                <div class="floating-label-group">
                                    <input type="text" placeholder=" " id="pcd_first_name" name="pcd_first_name"
                                        class="shipping-field" required>
                                    <label for="">First Name</label>
                                </div>
                            </div>

                            <div class="col-md-6 pe-md-0">
                                <div class="floating-label-group">
                                    <input type="text" placeholder=" " id="pcd_last_name" name="pcd_last_name"
                                        class="shipping-field" required>
                                    <label for="">Last Name</label>
                                </div>
                            </div>
                        </div>

                        <div class="floating-label-group mt-3">
                            <input type="text" placeholder=" " id="pcd_address_line1" name="pcd_address_line1"
                                class="shipping-field" required>
                            <label for="">Address</label>
                        </div>

                        {{-- <p><i class="fa-solid fa-circle-info"></i> Add a house number if you have one</p> --}}

                        <div class="floating-label-group mt-3">
                            <input type="text" placeholder=" " name="pcd_address_line2">
                            <label for="">Apartment, suite, etc. (optional)</label>
                        </div>

                        <div class="row m-0">
                            <div class="col-md-4 ps-0">
                                <div class="floating-label-group">
                                    <input type="text" placeholder=" " class="shipping-field" id="pcd_city"
                                        name="pcd_city" required>
                                    <label for="">City</label>
                                </div>
                            </div>

                            <div class="col-md-4 px-0">
                                <div class="floating-label-group">
                                    <input type="text" placeholder=" " class="shipping-field" id="pcd_state"
                                        name="pcd_state" required>
                                    <label for="">State</label>
                                </div>
                            </div>

                            <div class="col-md-4 pe-0">
                                <div class="floating-label-group">
                                    <input type="number" class="shipping-field" placeholder=" " id="pcd_zip_code"
                                        name="pcd_zip_code" required>
                                    <label for="">ZIP code</label>
                                </div>
                            </div>
                        </div>

                        <div class="floating-label-group mt-3">
                            <input type="text" placeholder=" " id="pcd_phone_no" class="shipping-field"
                                name="pcd_phone_no" required>
                            <label for="">Phone (optional)</label>
                        </div>

                        <div class="checkbox">
                            <input type="checkbox" id="newsletter">
                            <label for="newsletter">Text me with news and offers</label>
                        </div>

                        <style>
                            .quality-section {
                                color: #333;
                            }

                            .quality-section h2 {
                                font-size: 16px;
                                font-weight: bold;
                                margin-bottom: 8px;
                            }

                            .quality-section p {
                                font-size: 14px;
                                color: #666;
                                line-height: 1.5;
                                text-align: start;
                            }

                            .shipping-container {
                                margin: 0 auto;
                                background: #fff;
                                padding: 20px;
                                border-radius: 12px;
                                font-size: 15px;

                            }

                            .shipping-container h2 {
                                font-size: 16px;
                                font-weight: bold;
                                margin-bottom: 8px;
                            }

                            .shipping-container input[type="radio"] {
                                accent-color: #000;
                            }

                            .shipping-option {
                                display: flex;
                                justify-content: space-between;
                                align-items: center;
                                border: 2px solid #ddd;
                                border-radius: 10px;
                                padding: 12px 16px;
                                margin-bottom: 12px;
                                transition: border 0.3s ease;
                            }

                            .shipping-option:hover {
                                border-color: #000;
                            }

                            .shipping-option:has(input[type="radio"]:checked) {
                                border-color: #000;
                            }

                            .shipping-option input[type="radio"] {
                                margin-right: 10px;
                            }

                            .shipping-details {
                                display: flex;
                                align-items: center;
                            }

                            .shipping-info {
                                display: flex;
                                flex-direction: column;
                            }

                            .shipping-price {
                                font-weight: bold;
                            }

                            @media (max-width: 480px) {
                                .shipping-option {
                                    flex-direction: column;
                                    align-items: flex-start;
                                }

                                .shipping-price {
                                    margin-top: 8px;
                                }
                            }
                        </style>

                        <div id="shippingWrapper"></div>


                        <div class="quality-section mt-5">
                            <h2>Commitment to Quality</h2>
                            <p>Each item is crafted with the highest standards. If it doesn’t meet your expectations, we
                                promise to make it right.</p>
                        </div>

                        <style>
                            .btn-container {
                                display: flex;
                                justify-content: flex-end;
                                padding: 20px;
                            }

                            .btnSubmit {
                                background-color: #000;
                                color: #fff;
                                font-size: 16px;
                                padding: 20px 20px;
                                border: none;
                                border-radius: 6px;
                                cursor: pointer;
                                transition: background 0.3s ease;
                            }
                        </style>

                        <div class="btn-container">
                            <button class="btnSubmit" type="submit" data-final-payment="{{ $total }}">Continue to
                                shipping</button>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 px-0 px-md-5 OrderPosition2">

                    <style>
                        .checkoutRightContainer {
                            width: 80%;
                            margin: 0 auto;
                        }

                        @media (max-width: 768px) {
                            .checkoutRightContainer {
                                width: 100% !important;
                            }
                        }

                        .product-list {
                            width: 100%;
                            /* Adjust width as needed */
                            max-height: 300px;
                            /* Set max height */
                            overflow-y: auto;
                            /* Enable vertical scrolling */
                            border: 1px solid #ddd;
                            padding: 10px;
                            border-radius: 6px;
                        }

                        .product {
                            display: flex;
                            align-items: center;
                            padding: 10px;
                            /* border-bottom: 1px solid #ddd; */
                        }

                        .product:last-child {
                            border-bottom: none;
                        }

                        .product img {
                            width: 60px;
                            height: 60px;
                            border-radius: 6px;
                            margin-right: 10px;
                        }

                        .product-info {
                            flex-grow: 1;
                        }

                        .product-title {
                            font-size: 14px;
                            font-weight: bold;
                        }

                        .product-price {
                            font-size: 14px;
                            color: black;
                        }

                        .old-price {
                            text-decoration: line-through;
                            color: gray;
                            font-size: 12px;
                        }

                        .free-tag {
                            font-size: 12px;
                            color: gray;
                        }

                        .remove {
                            color: red;
                            font-size: 12px;
                            cursor: pointer;
                        }

                        @media (max-width: 768px) {
                            .checkoutRightContainer {
                                width: 100% !important;
                            }
                        }
                    </style>

                    <div class="checkoutRightContainer">

                        <div class="d-flex justify-content-center align-items-center">
                            <img src="{{ $setting->logo }}" alt="lux by sandy" width="150">
                        </div>

                        <div class="product-list mt-5">
                            <div id="cartItems">
                                @include('include.carts.cart_items')
                            </div>
                            {{-- <div class="product">
                                <img src="https://luxbysandy.com/assets/images/luxbysandy_logo.jpeg" alt="Product">
                                <div class="product-info">
                                    <div class="product-title">Custom Sample Set</div>
                                    <div class="free-tag">FREE GIFT (-$45.00)</div>
                                </div>
                                <div class="product-price"><span class="old-price">$45.00</span> FREE</div>
                            </div>
                            <div class="product">
                                <img src="https://luxbysandy.com/assets/images/luxbysandy_logo.jpeg" alt="Product">
                                <div class="product-info">
                                    <div class="product-title">Fresh & Zesty set</div>
                                </div>
                                <div class="product-price">$260.00</div>
                            </div>
                            <div class="product">
                                <img src="https://luxbysandy.com/assets/images/luxbysandy_logo.jpeg" alt="Product">
                                <div class="product-info">
                                    <div class="product-title">Fresh & Zesty set</div>
                                </div>
                                <div class="product-price">$260.00</div>
                            </div>
                            <div class="product">
                                <img src="https://luxbysandy.com/assets/images/luxbysandy_logo.jpeg" alt="Product">
                                <div class="product-info">
                                    <div class="product-title">OUD Collection Sample Set</div>
                                    <div class="remove">Remove</div>
                                </div>
                                <div class="product-price">$35.00</div>
                            </div> --}}
                        </div>

                        <style>
                            .recommendations {
                                width: 100%;
                                border: 1px solid #ddd;
                                border-radius: 6px;
                                padding: 15px;
                                background: #fff;
                            }

                            .recommendations h3 {
                                font-size: 16px;
                                font-weight: bold;
                                margin-bottom: 10px;
                            }

                            .product {
                                display: flex;
                                align-items: center;
                                padding: 10px 0;
                            }

                            .product:last-child {
                                border-bottom: none;
                            }

                            .product img {
                                width: 50px;
                                height: 50px;
                                border-radius: 6px;
                                margin-right: 10px;
                            }

                            .product-info {
                                flex-grow: 1;
                            }

                            .product-title {
                                font-size: 14px;
                                font-weight: bold;
                            }

                            .product-price {
                                font-size: 14px;
                                color: #333;
                            }

                            .add-button {
                                background: transparent;
                                border: 1px solid #333;
                                padding: 5px 12px;
                                font-size: 14px;
                                border-radius: 5px;
                                cursor: pointer;
                            }

                            .add-button:hover {
                                background: #333;
                                color: #fff;
                            }
                        </style>

                        @if ($recommendations->isNotEmpty())
                            <div class="recommendations mt-5">
                                <h3>You may also like</h3>

                                @foreach ($recommendations as $recomd)
                                    <div class="product">
                                        <img src="{{ $recomd->product_images }}" alt="{{ $recomd->product_name }}">
                                        <div class="product-info">
                                            <div class="product-title">{{ $recomd->product_name }}</div>
                                            <div class="product-price">${{ $recomd->product_offred_price }} &nbsp; <del
                                                    class="m-0 secondaryText1">${{ $recomd->product_price }}</del>
                                            </div>
                                        </div>
                                        <div id="cartActionBtn">
                                            <button class="add-button addToCart"
                                                data-original-price="{{ isset($recomd->product_mrp) ? $recomd->product_mrp : '0' }}"
                                                data-product-id="{{ isset($recomd->product_id) ? $recomd->product_id : '' }}"
                                                data-offer-price="{{ $recomd->product_offred_price }}">Add</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif



                        <style>
                            .apply-button {
                                padding: 10px 15px;
                                background-color: #f5f5f5;
                                border: 1px solid #ccc;
                                cursor: pointer;
                                color: #666;
                                border-radius: 5px;
                                font-size: 1.5rem;
                            }

                            .apply-button:hover {
                                background-color: #ddd;
                            }
                        </style>

                        {{-- <div class="floating-label-group mt-5" style="display: flex; align-items: center; gap: 10px;">
                            <input type="text" id="coupon" placeholder=" ">
                            <label for="coupon">Discount code or gift card</label>
                            <button type="button" class="apply-button">Apply</button>
                        </div> --}}


                        <style>
                            .summary {
                                font-size: 14px;
                                color: #333;
                                margin-bottom: 10px;
                            }

                            .summary span {
                                float: right;
                                font-weight: bold;
                            }

                            .total {
                                font-size: 18px;
                                font-weight: bold;
                                margin-top: 15px;
                            }

                            .total span {
                                float: right;
                                color: #000;
                            }

                            .total .usd {
                                font-size: 12px;
                                font-weight: normal;
                                color: #666;
                            }

                            .savings {
                                display: flex;
                                align-items: center;
                                font-size: 14px;
                                font-weight: bold;
                                margin-top: 10px;
                            }

                            .savings i {
                                margin-right: 8px;
                                color: #000;
                            }
                        </style>

                        <div class="checkout-container mt-5">
                            @include('include.carts.cart_invoice')

                            {{-- <p class="d-none">Shipping Cost: <span id="shipping_cost_usps">$0.00</span></p> --}}

                            {{-- <div class="savings">
                                <i class="fas fa-tags"></i> TOTAL SAVINGS <span style="margin-left: auto;">$128.00</span>
                            </div> --}}

                        </div>

                        <div class="floating-label-group mt-5">
                            <input type="text" id="text" name="checkoutNotes" placeholder=" ">
                            <label for="">Write your note here...</label>
                        </div>

                    </div>


                </div>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    {{-- <script>
        document.getElementById('consumerZIP').addEventListener('change', function() {
            let zip = this.value;
            let weight = 22;
            // let weight = document.getElementById('weight').value;

            fetch("{{ route('calculate.shipping') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute(
                            "content")
                    },
                    body: JSON.stringify({
                        zip: zip,
                        weight: weight
                    })
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('shipping_cost_usps').innerText = "$" + data.shipping_rate;
                })
                .catch(error => console.log(error));
        });
    </script> --}}



    <script>
        $(document).ready(function() {


            // $(document).on('blur', '#consumerZIP', function() {
            //     let zip = $(this).val();
            //     let weight = 22; // Default weight, you can modify this

            //     // handle the valid zip code enter by user
            //     if (zip.length < 5) {
            //         alert("Please enter a valid zip code");
            //         return;
            //     }

            //     $.ajax({
            //         url: "{{ route('calculate.shipping') }}",
            //         type: 'POST',
            //         headers: {
            //             "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
            //         },
            //         data: {
            //             zip: zip,
            //             weight: weight
            //         },
            //         success: function(data) {
            //             $('#shipping_cost_usps').text("$" + data.shipping_rate);
            //         },
            //         error: function(xhr, status, error) {
            //             console.error("Error fetching shipping rate:", error);
            //         }
            //     });
            // });


            // shipping option rendering

            $(document).on('blur', '.shipping-field', function() {
                console.log('Payload : ', $(this));
                let email = $('#email').val();
                let country = $('#pcd_country').val();
                let name = $('#pcd_first_name').val() + ' ' + $('#pcd_last_name').val();
                let address = $('#pcd_address_line1').val();
                let city = $('#pcd_city').val();
                let state = $('#pcd_state').val();
                let zipcode = $('#pcd_zip_code').val();
                let phone = $('#pcd_phone_no').val();

                let addressTo = {
                    name: name,
                    street1: address,
                    city: city,
                    state: state,
                    zip: zipcode,
                    country: country,
                    phone: phone,
                    email: email
                };

                $('#shippingWrapper').empty();
                if (Boolean(email) && Boolean(country) && Boolean(name) && Boolean(address) && Boolean(
                        city) && Boolean(state) && Boolean(zipcode) && Boolean(phone)) {
                    // add loader
                    window.showLoader();

                    $.ajax({
                        url: "{{ route('Shipment') }}",
                        type: 'POST',
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            address_to: addressTo
                        },
                        success: function(data) {
                            $('#shippingWrapper').html(data);
                            // remove loader
                            window.hideLoader();


                            $('.shipping_option').on('change', function() {
                                // const shippedId = $(this).val();
                                // console.log('Selected shipping option:', shippedId);

                                const shippingFee = $(this).data('shipping-fee');
                                $('#shipping_fee').val(shippingFee);
                                console.log('Shipping fee:', shippingFee);

                                $.ajax({
                                    url: "{{ route('UpdateCartInvoice') }}",
                                    type: 'POST',
                                    headers: {
                                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                                            "content")
                                    },
                                    data: {
                                        shippingFee: shippingFee,
                                    },
                                    success: function(response) {

                                        $('body').append(`
                                            <div class="container text-center mt-5 d-none">
                                                <form id="stripePayment" action="{{ route('stripe.checkout') }}" method="POST">
                                                    @csrf
                                                        <input type="number" name="amount" id="amount" value="${response.total}" class="form-control" placeholder="Enter amount" required>
                                                        <input type="number" name="email" id="emailPassStripe" value=""  required>
                                                </form>
                                            </div>`);

                                        $('.checkout-container').empty().append(response.cartInvoice)

                                    },
                                    error: function(xhr, status, error) {
                                        console.error("Error updating shipping fee:", error);
                                    }
                                })
                            });

                            $('#toggle-more-options').on('click', function() {
                                const $moreOptions = $('#more-shipping-options');
                                const $btn = $(this);

                                $moreOptions.toggleClass('d-none');

                                if ($moreOptions.hasClass('d-none')) {
                                    $btn.text('View More');
                                } else {
                                    $btn.text('View Less');
                                }
                            });
                        },
                        error: function(xhr, status, error) {
                            console.error("Error fetching shipping options:", error);
                            // remove loader
                            window.hideLoader();

                        }
                    });
                }
            });

        });
    </script>

    <script>
        $(document).ready(function() {
            $(document).on('click', '.removeFromCartProduct', function() {
                let ProductIDCart = $(this).data('product-remove');
                let cartId = $(this).data('cart-id');

                $.ajax({
                    url: "{{ route('RemoveProductCart', '') }}/" + cartId,
                    type: 'POST',
                    data: {
                        cartId: cartId,
                        ProductIDCart: ProductIDCart,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        const cartDetails = response.data;

                        if (response.status == 200) {

                            window.location.reload();
                        }
                        // else if (response.status == 404) {
                        //     $('#cartDetails').empty().html(`<p class="secondaryText">${response.message}</p>
                    //             <a href="{{ route('AllProducts') }}" class=" smallText primary_clr">Go to Shop</a>`);
                        //     $('#subTotal').text('₹' + 0);
                        //     $('#total').text('₹' + 0);

                        //     // stop checkout redirection
                        //     $('.checkoutBtn').prop('disabled', true);
                        //     $('.checkoutBtn').attr('href', 'javascript:void(0)');

                        // }
                    },
                    error: function(response) {
                        window.hideLoader();
                    }
                });
            });
        });
    </script>

@endsection

<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#checkoutForm').submit(function(e) {
            e.preventDefault();
            var form = $(this);
            var finalPayment = form.find('button[type="submit"]').data('final-payment');
            var formData = form.serialize();
            var url = "{{ route('SaveBillingAddress') }}";



            $.ajax({
                url: url,
                type: 'GET',
                data: formData,
                success: function(response) {

                    if (response.status == 200) {

                        $('#stripePayment').submit();

                    } else {
                        alert(response.message);
                    }
                }
            });
        });


    });
</script>

<script>
    // i have to pick email id from class name GetConsumerEmail and append to id emailPassStripe
    // $(document).ready(function() {
    //     var email = $('.GetConsumerEmail').val();
    //     $('#emailPassStripe').val(email);
    //     console.log(email);

    // });
</script>

<script>
    $(document).ready(function() {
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
    });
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
</script>
<script>
    window.ApiRoutes = window.ApiRoutes || {};
    window.ApiVariables = window.ApiVariables || {};

    ApiRoutes['addToCart'] = "{{ route('AddToCart') }}";

    ApiVariables['cartUrl'] = "{{ route('StripeCheckout') }}";
    ApiVariables['csrf_token'] = "{{ csrf_token() }}";
</script>
<script src="{{ asset('assets/scripts/add_to_cart.js') }}?v={{ time() }}" defer></script>
