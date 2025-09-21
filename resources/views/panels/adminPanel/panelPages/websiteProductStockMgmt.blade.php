@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="app-main__inner">

        <div class="">
            <div class="tab-content">
                <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="main-card mb-3 card">
                                <div class="card-header-tab card-header">
                                    <div class="card-header-title">
                                        <i class="header-icon fa-solid fa-bars-staggered icon-gradient bg-love-kiss"> </i>
                                        Shipping Orders Lists
                                    </div>
                                    <ul class="nav">
                                        <li class="nav-item"><a data-toggle="tab" href="#listTabs"
                                                class="active nav-link list"></a></li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">
                                        <style>
                                            input[type="number"]::-webkit-inner-spin-button,
                                            input[type="number"]::-webkit-outer-spin-button {
                                                opacity: 1;
                                                /* show the increment/decrement buttons */
                                            }

                                            input[type="number"] {
                                                text-align: center;
                                            }
                                        </style>
                                        <div class="tab-pane active" id="listTabs" role="tabpanel">
                                            <div class="main-card mb-3">
                                                <div class="">
                                                    <table style="width: 100%;" id="myDataTable"
                                                        class="table table-hover table-striped table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Name</th>
                                                                <th>Manage Stock</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($ProductStockList as $product)
                                                                <tr>
                                                                    <td>{{ $product->wp_name }}</td>
                                                                    <td>
                                                                        <input type="number"
                                                                            class="form-control text-center stock-input"
                                                                            min="0"
                                                                            data-product-id="{{ $product->wp_id }}"
                                                                            value="{{ $product->wp_stock_mgmt }}"
                                                                            style="width: 100px;">
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.stock-input').on('change', function() {
                let input = $(this);
                let productId = input.data('product-id');
                let stockValue = input.val();

                $.ajax({
                    url: "{{ route('admin.productStockManagementUpdatePanel') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: productId,
                        wp_stock_mgmt: stockValue
                    },
                    success: function(response) {
                        if (response.updated_stock !== undefined) {
                            input.val(response.updated_stock); // Update UI
                            console.log("Stock updated:", response.updated_stock);
                        } else {
                            console.log("Stock updated successfully.");
                        }
                    },
                    error: function(xhr) {
                        console.error("Error updating stock:", xhr.responseText);
                    }
                });
            });
        });
    </script>
@endsection
