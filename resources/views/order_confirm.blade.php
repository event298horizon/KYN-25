@extends('layout.mainlayout')
@section('title', 'Vilab')
@section('styles')
    <style>
        .checkout-bar {
            position: relative;
            display: flex;
            width: 100%;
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
            <div class="section-padding overflow-hidden">
                <div class="m-0 pb-5  overflow-hidden">
                    <div class="py-4 ">
                        <ul class="checkout-bar row m-0 mx-auto">
                            <li class="active first col-4 col-md-4"><span>
                                    <a href="#" class="text-decoration-none text-dark d-md-block d-none">Shopping
                                        Cart</a></span>
                            </li>
                            <li class="next active col-4 col-md-4">
                                <span>
                                    <a href="#" class="text-decoration-none text-dark d-md-block d-none">Shipping and
                                        Checkout</a></span>
                            </li>
                            <li class="col-4 col-md-4 active"><span class="d-md-block d-none">Confirmation</span></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="section-padding mb-5">
                <div class="row m-0 align-items-center">
                    <div class="col-md-6 secondaryText">
                        <div class="text-center mb-3">
                            <img src="{{ asset('assets/icons/order-confirm.png') }}" alt="order confirm" width="100">
                        </div>
                        <h1 class="mainTitle fw-600 text-md-center"><span class="primary_clr">Thank you</span> for your
                            purchase</h1>
                        <h2 class="primaryText mb-md-5 mb-4 text-secondary text-md-center">Your order will be processed
                            within 24 hours
                            during working days. We will notify you by email once your order has been shipped.</h2>

                        <h3 class="fw-bold secondaryTitle2">Billing address</h3>
                        <div class="py-3 w-100">
                            <div class="d-flex justify-content-between align-items-center row m-0 mb-3">
                                <div class="col-2"><strong>Name</strong></div>
                                <div class="col-10">
                                    <p class="m-0 text-secondary">
                                        {{ isset($orderDetail->consumer_name) ? $orderDetail->consumer_name : 'John Doe' }}
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center row m-0 mb-3">
                                <div class="col-2"><strong>Address</strong></div>
                                <div class="col-10">
                                    <p class="m-0 text-secondary">
                                        {{ isset($orderDetail->pcd_address_line1) ? $orderDetail->pcd_address_line1 : 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sint.' }}
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center row m-0 mb-3">
                                <div class="col-2"><strong>Phone</strong></div>
                                <div class="col-10">
                                    <p class="m-0 text-secondary">
                                        {{ isset($orderDetail->consumer_phone_no) ? $orderDetail->consumer_phone_no : '123 456 7890' }}
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center row m-0 mb-3">
                                <div class="col-2"><strong>Email</strong></div>
                                <div class="col-10">
                                    <p class="m-0 text-secondary">
                                        {{ isset($orderDetail->consumer_email) ? $orderDetail->consumer_email : 'john_doe@gmail.com' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 ps-md-5">
                        <div class="bg-light rounded-4 p-4 pb-0">
                            <h2 class="secondaryTitle fw-600 border-bottom border-2 pb-3 primary_clr">Order Summary</h2>

                            <div class="row m-0 py-4 border-bottom border-bottom-dashed border-2 pb-3">
                                <div class="col secondaryText">
                                    <p class="mb-1 text-secondary">Date</p>
                                    <p class="fw-500">
                                        {{ isset($orderDetail->pcd_createdAt) ? date('d-m-Y', $orderDetail->pcd_createdAt) : '01 Jan 1997' }}
                                    </p>
                                </div>
                                <div class="col secondaryText">
                                    <p class="mb-1 text-secondary">Order Number</p>
                                    <p class="fw-500">
                                        {{ isset($orderDetail->pk_checkout_id) ? $orderDetail->pk_checkout_id : '1' }}</p>
                                </div>
                                <div class="col secondaryText">
                                    <p class="mb-1 text-secondary">Payment Method</p>
                                    <p class="fw-500">
                                        {{ isset($orderDetail->payement_method) ? $orderDetail->payement_method : 'Razorpay' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-light rounded-4 p-4 pt-0">

                            @if (isset($orderDetail) && count($orderDetail->orders) > 0)
                                <div class="row m-0 py-4 border-bottom  border-2 pb-3">
                                    @foreach ($orderDetail->orders as $index => $order)
                                        @php $order = (object) $order; @endphp
                                        <div
                                            class="mb-md-4 mb-3 d-flex justify-content-between align-items-center {{ $index >= 3 ? 'd-none more-items' : '' }}">
                                            <div class="d-flex gap-4 align-items-center">
                                                <div class="image-container">
                                                    <img src="{{ $order->productKit_image }}"
                                                        alt="{{ $order->productKit_image_alt }}" width="50">
                                                </div>
                                                <p class="m-0 secondaryText">
                                                    {{ $order->productKit_Name }}
                                                    <span class="quantity smallText">x
                                                        {{ $order->cartProductQuantity }}</span>
                                                </p>
                                            </div>
                                            <div class="secondaryText">
                                                ₹{{ $order->cartOfferPrice }}
                                            </div>
                                        </div>
                                    @endforeach
                                    @if (count($orderDetail->orders) > 3)
                                        <div class="text-center secondaryText primary_clr text-decoration-underline cursor-pointer"
                                            id="showMoreItems">
                                            +{{ count($orderDetail->orders) - 3 }} more items
                                        </div>
                                    @endif
                                </div>
                            @endif


                            <div class="py-4 border-bottom border-bottom-dotted border-2">
                                <div class="d-flex justify-content-between align-items-center pb-4 ">
                                    <h5 class="secondaryText m-0">Subtotal</h5>
                                    <h5 class="secondaryText m-0" id="subTotal">
                                        ₹{{ isset($orderDetail->subtotal) ? $orderDetail->subtotal : 'N/A' }}</h5>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="secondaryText m-0">Shipping</h5>
                                    <h5 class="secondaryText m-0" id="subTotal">
                                        ₹{{ isset($orderDetail->pcd_shipping_amount) ? $orderDetail->pcd_shipping_amount . ' ' . $orderDetail->pcd_shipping_type : 'N/A' }}
                                    </h5>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-4 text-success">
                                <h5 class="primaryText fw-600 m-0">Order Total</h5>
                                <h5 class="primaryText fw-600 m-0" id="total">
                                    ₹{{ isset($orderDetail->total) ? $orderDetail->total : 'N/A' }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        if ($('#showMoreItems')) {
            $('#showMoreItems').on('click', function() {
                $('.more-items').toggleClass('d-none');
                $(this).hide();
            });
        }
    </script>

@endsection
