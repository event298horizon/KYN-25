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

        .checkout-bar li.active::after,
        .checkout-bar li.next::after {
            position: absolute;
            z-index: 0;
            top: -22px;
            left: 50%;
            width: 100%;
            height: 2px;
            background-color: #ccc;
            background-size: 35px 35px;
            content: "";
        }

        ul.checkout-bar li.active::before,
        ul.checkout-bar li.active::before,
        ul.checkout-bar li.next::before {
            z-index: 4;
            background: var(--black-offset-clr);
        }

        ul.checkout-bar:before,
        ul.checkout-bar li.active:after,
        ul.checkout-bar li.visited:after {
            background-color: #3bb54a;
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
                                    <a href="{{ route('Checkout') }}"
                                        class="text-decoration-none text-dark d-md-block d-none">Shipping and
                                        Checkout</a></span>
                            </li>
                            <li class="col-4"><span class="d-md-block d-none">Confirmation</span></li>
                        </ul>
                    </div>
                </div>
                <form id="checkoutSubmitForm" class="row m-0 py-5 row-gap-4 justify-content-between">
                    @csrf
                    <div class="col-md-6">
                        <h2 class="secondaryTitle1 fw-600">Billing Details</h2>
                        <div class="row row-gap-4 m-0 primaryText1 py-4">
                            {{-- first name, lastname, country, --}}
                            <div class="col-md-6">
                                <label for="pcd_first_name" class="form-label">First Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control p-2 secondaryText shadow-none" id="pcd_first_name"
                                    name="pcd_first_name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="pcd_last_name" class="form-label">Last Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control p-2 secondaryText shadow-none" id="pcd_last_name"
                                    name="pcd_last_name" required>
                            </div>
                            {{-- email, phone --}}
                            <div class="col-md-6">
                                <label for="pcd_email" class="form-label">Email <span class="text-danger">*</span> </label>
                                <input type="email" class="form-control p-2 secondaryText shadow-none" id="pcd_email"
                                    name="pcd_email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="pcd_phone_no" class="form-label">Phone <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control p-2 secondaryText shadow-none" id="pcd_phone_no"
                                    name="pcd_phone_no" required>
                            </div>
                            {{-- address, city, state, zip --}}
                            <div class="col-md-12">
                                <label for="pcd_address_line1" class="form-label">Address Line 1 <span
                                        class="text-danger">*</span> </label>
                                <input type="text" class="form-control p-2 secondaryText shadow-none"
                                    id="pcd_address_line1" name="pcd_address_line1" required>
                            </div>
                            <div class="col-md-12">
                                <label for="pcd_address_line2" class="form-label">Address Line 2</label>
                                <input type="text" class="form-control p-2 secondaryText shadow-none"
                                    id="pcd_address_line2" name="pcd_address_line2" >
                            </div>
                            <div class="col-md-6">
                                <label for="pcd_city" class="form-label">City <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control p-2 secondaryText shadow-none" id="pcd_city"
                                    name="pcd_city" required>
                            </div>
                            <div class="col-md-6">
                                <label for="pcd_state" class="form-label">State <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control p-2 secondaryText shadow-none" id="pcd_state"
                                    name="pcd_state" required>
                            </div>
                            <div class="col-md-6">
                                <label for="pcd_country" class="form-label">Country <span class="text-danger">*</span>
                                </label>
                                {{-- select option --}}
                                <select class="form-select secondaryText p-2" id="pcd_country" name="pcd_country" required>
                                    <option value="India">India</option>
                                    <option value="USA">USA</option>
                                    <option value="UK">UK</option>
                                    <option value="Australia">Australia</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="pcd_zip_code" class="form-label">Zip <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control p-2 secondaryText shadow-none" id="pcd_zip_code"
                                    name="pcd_zip_code" required>
                            </div>
                            {{-- order note --}}
                            <div class="col-md-12">
                                <label for="pcd_order_notes" class="form-label">Order Note (optional)</label>
                                <textarea class="form-control p-2 secondaryText shadow-none" id="pcd_order_notes" name="pcd_order_notes"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 ">
                        <h2 class="secondaryTitle1 fw-600">Your Order</h2>
                        <div class="py-3">

                            @if (count($orderDetails->orders) > 0)
                                @foreach ($orderDetails->orders as $order)
                                    <div class="mb-md-4 mb-3 d-flex justify-content-between align-items-center">
                                        <div class="d-flex gap-4 align-items-center">
                                            <div class="image-container">
                                                <img src="{{ $order->productKit_image }}"
                                                    alt="{{ $order->productKit_image_alt }}" width="50">
                                            </div>
                                            <p class="m-0 secondaryText">
                                                {{ $order->productKit_Name }}
                                                <span class="quantity smallText">x {{ $order->cartProductQuantity }}</span>
                                            </p>
                                        </div>
                                        <div class="secondaryText">
                                            ₹{{ $order->cartOfferPrice }}
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                            <div class="p-4 bg-light border mb-md-5 mb-4 black_offset_clr">
                                <div class="d-flex justify-content-between align-items-center pb-4 border-bottom">
                                    <h5 class="secondaryText m-0">Subtotal</h5>
                                    <h5 class="secondaryText m-0" id="subTotal">₹{{ $orderDetails->subtotal }}</h5>
                                </div>
                                <div class="py-4 border-bottom">
                                    <h5 class="secondaryText m-0">Shipping</h5>
                                    <!-- radio input -->
                                    <div class="form-check py-2 d-flex gap-3 align-items-center my-2 secondaryText">
                                        <input class="form-check shadow-none" type="radio" checked name="shippingType"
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
                                    <h5 class="primaryText fw-600 m-0" id="total">₹{{ $orderDetails->total }}</h5>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button data-price="{{ $orderDetails->total }}" type="submit"
                                    class="rzp-button1 primary_action_btn border-0 primaryText w-100 rounded text-center text-decoration-none py-3">Place
                                    Order</button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </section>

@endsection
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
        $(document).ready(function() {

            var checkoutId = 0;
            $('#checkoutSubmitForm').on('submit', function(e) {
                e.preventDefault();
                // use form serialize to pass payload
                let formData = $(this).serialize();

                console.log(formData);
                $.ajax({
                    url: "{{ route('SaveBillingAddress') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    data: formData,
                    success: function(response) {
                        if (response.status == '200') {

                            checkoutId = response.checkoutId;
                            console.log('checkout id ...', checkoutId);

                            $('.rzp-button1').attr('type', 'button');
                            razorpayment(checkoutId);
                        } else {
                            alert("Something went wrong! Please try again.");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                })
            })

            function razorpayment(checkoutId) {

                console.log('checkout id ...', checkoutId);

                // let totalAmount = $("#totalPrice").val();
                let totalAmount = $('.rzp-button1').data('price');


                // Validate total amount
                if (!totalAmount || totalAmount <= 0) {
                    alert("Please enter a valid amount.");
                    return;
                }

                $.post("{{ route('razorpay.order') }}", {
                        amount: totalAmount,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    })
                    .done(function(response) {
                        console.log(response); // Log the entire response for inspection
                        if (response.order_id) {
                            var options = {
                                "prefill": {
                                    "name": response.consumerDetails.customer_name,
                                    "email": response.consumerDetails.customer_email,
                                    "contact": response.consumerDetails.consumer_phone_no
                                },
                                "key": "{{ env('RAZORPAY_KEY') }}",
                                "amount": totalAmount * 100,
                                "currency": "INR",
                                "name": "NaivoTech",
                                "description": "NaivoTech (C:12345)",
                                "order_id": response.order_id,
                                "handler": function(paymentResponse) {
                                    console.log(paymentResponse); // Log the response from Razorpay
                                    // alert("Payment successful! Payment ID: " + paymentResponse
                                    //     .razorpay_payment_id);

                                    $.post("{{ route('razorpay.success') }}", {
                                            razorpay_payment_id: paymentResponse
                                                .razorpay_payment_id,
                                            razorpay_order_id: paymentResponse.razorpay_order_id,
                                            razorpay_signature: paymentResponse.razorpay_signature,
                                            _token: $('meta[name="csrf-token"]').attr('content')
                                        })
                                        .done(function(res) {
                                            // alert('Payment processed successfully!');
                                            $.ajax({
                                                url: "{{ route('razorpay.checkout') }}",
                                                type: 'POST',
                                                headers: {
                                                    'X-CSRF-TOKEN': $(
                                                            'meta[name="csrf-token"]')
                                                        .attr('content')
                                                },
                                                data: {
                                                    checkoutId: checkoutId,
                                                    paymentId: paymentResponse
                                                        .razorpay_payment_id,
                                                    orderId: paymentResponse
                                                        .razorpay_order_id,
                                                    signature: paymentResponse
                                                        .razorpay_signature,
                                                    totalAmount: totalAmount
                                                },
                                                success: function(response) {
                                                    console.log('Stored successfully:',
                                                        response);

                                                    // Redirect to confirm page
                                                    window.location.href = "{{ route('OrderConfirm') }}";
                                                    // $('#tab-update-home').tab('show');
                                                },
                                                error: function(err) {
                                                    console.log(
                                                        'Error storing details:',
                                                        err);
                                                }
                                            });
                                        })
                                        .fail(function(err) {
                                            alert(
                                                'Payment verification failed. Please contact support.'
                                            );
                                            console.log(err);
                                        });
                                },
                                "theme": {
                                    "color": "#528FF0"
                                }
                            };
                            var rzp1 = new Razorpay(options);
                            rzp1.open();
                        } else {
                            alert('Failed to create Razorpay order');
                        }
                    })
                    .fail(function(err) {
                        alert('Error creating order: ' + (err.responseJSON ? err.responseJSON.error :
                            'Unknown error'));
                    });

            };
        })
    </script>
@endsection
