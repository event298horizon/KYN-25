@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <div class="app-main__inner">

        <style>
            .form-control {
                background-color: transparent !important;
            }
        </style>

        <div class="">
            <div class="tab-content">
                <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="main-card mb-3 card">
                                <div class="card-header-tab card-header">
                                    <div class="card-header-title">
                                        <i class="header-icon fa-solid fa-bars-staggered icon-gradient bg-love-kiss"> </i>
                                        Product Kit Order Detail
                                    </div>
                                    <ul class="nav">
                                        <li class="nav-item"></li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">

                                        <div class="tab-pane active" id="listTabs" role="tabpanel">
                                            <div class="main-card mb-3">
                                                <div class="formContainer py-3">

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Order ID
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="#{{ $GetOrdersDetailData->pk_checkout_id }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            User Detail
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_user_id }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <fieldset class="custom-fieldset py-4">
                                                        <legend>Product Kit Detail</legend>

                                                        @php
                                                            // Decode the JSON string
                                                            $productDetails = json_decode(
                                                                $GetOrdersDetailData->pcd_product_details,
                                                                true,
                                                            );
                                                        @endphp

                                                        @if (!empty($productDetails) && is_array($productDetails))
                                                            @foreach ($productDetails as $product)
                                                                @foreach ($product as $key => $value)
                                                                    <div class="position-relative row form-group">
                                                                        <label class="col-sm-3 col-form-label font-weight-bold">
                                                                            {{ $key === 'product_offred_price' ? 'Product offered price' : ucfirst(str_replace('_', ' ', $key)) }}
                                                                        </label>
                                                                        
                                                                        <div class="col-sm-9">
                                                                            @if ($key === 'product_images')
                                                                                <img src="{{ $value }}"
                                                                                    alt="Product Image"
                                                                                    class="img-fluid rounded"
                                                                                    style="max-width: 150px; height: auto;">
                                                                            @else
                                                                                <input type="text" class="form-control"
                                                                                    value="{{ is_array($value) ? json_encode($value) : $value }}"
                                                                                    readonly>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            @endforeach
                                                        @else
                                                            <p>No product details available.</p>
                                                        @endif
                                                    </fieldset>



                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Shipping Name
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input
                                                                value="{{ $GetOrdersDetailData->pcd_first_name }} {{ $GetOrdersDetailData->pcd_last_name }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Shipping Phone No
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_phone_no }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Shipping Email
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_email }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Shipping Address Line 1
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_address_line1 }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Shipping Address Line 2
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_address_line2 }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Shipping City
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_city }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Shipping State
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_state }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Shipping Country
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_country }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Shipping ZIP Code
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_zip_code }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Order Notes
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input
                                                                value="{{ $GetOrdersDetailData->pcd_order_notes ? $GetOrdersDetailData->pcd_order_notes : 'No Notes' }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Coupon ID
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="#{{ $GetOrdersDetailData->pcd_coupon_id }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Coupon Name
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_coupon_name }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Coupon Discount Amount
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input
                                                                value="{{ $GetOrdersDetailData->pcd_coupon_discount_amt }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Shipping Type
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_shipping_type }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Shipping Amount
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_shipping_amount }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Tax Amount
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $GetOrdersDetailData->pcd_tax_amount }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Order Final Price
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input
                                                                value="{{ $GetOrdersDetailData->pcd_final_order_price }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Order Date & Time
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input
                                                                value="{{ date('d-M-Y h:i:s a', (int) $GetOrdersDetailData->pcd_createdAt) }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    @php
                                                        $statusText = '';
                                                        if ($GetOrdersDetailData->pcd_order_status == 1) {
                                                            $statusText = 'New';
                                                            $badgeClass = 'badge-info';
                                                        } elseif ($GetOrdersDetailData->pcd_order_status == 2) {
                                                            $statusText = 'Confirm';
                                                            $badgeClass = 'badge-success';
                                                        } elseif ($GetOrdersDetailData->pcd_order_status == 3) {
                                                            $statusText = 'Shipping';
                                                            $badgeClass = 'badge-primary';
                                                        } elseif ($GetOrdersDetailData->pcd_order_status == 4) {
                                                            $statusText = 'Complete';
                                                            $badgeClass = 'badge-success';
                                                        } elseif ($GetOrdersDetailData->pcd_order_status == 5) {
                                                            $statusText = 'Cancel';
                                                            $badgeClass = 'badge-danger';
                                                        }
                                                    @endphp

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Order Current Status
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input value="{{ $statusText }}" type="text"
                                                                class="form-control" readonly>
                                                        </div>
                                                    </div>


                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Order Status Change on
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <input
                                                                value="{{ $GetOrdersDetailData->pcd_order_status_update_time ?  date('d-M-Y h:i:s a', (int) $GetOrdersDetailData->pcd_order_status_update_time) : 'No Status Change' }}"
                                                                type="text" class="form-control" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="position-relative row form-group">
                                                        <label for="category_name"
                                                            class="col-sm-3 col-form-label font-weight-bold">
                                                            Order Status Remark
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <textarea name="" id="" cols="30" rows="10" class="form-control" readonly>{{ $GetOrdersDetailData->pcd_order_status_remark }}</textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
