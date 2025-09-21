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

                                        <div class="tab-pane active" id="listTabs" role="tabpanel">
                                            <div class="main-card mb-3">
                                                <div class="">
                                                    <table style="width: 100%;" id="myDataTable"
                                                        class="table table-hover table-striped table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>ID</th>
                                                                <th>Name</th>
                                                                <th>Phone No</th>
                                                                <th>Purchase Amount</th>
                                                                <th>Payment Status</th>
                                                                <th>Date</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($GetOrdersLists as $order)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $order->pk_checkout_id }}</td>
                                                                    <td>{{ $order->pcd_first_name }}{{ $order->pcd_last_name }}
                                                                    </td>
                                                                    <td>{{ $order->pcd_phone_no }}</td>
                                                                    <td>${{ $order->pcd_final_order_price }}</td>
                                                                    <td>{{ $order->payment_status }}</td>
                                                                    <td>{{ date('d-M-Y h:i A', (int) $order->pcd_createdAt) }}
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="{{ route('admin.productKitOrdersListDetailsPanel', $order->pk_checkout_id) }}"
                                                                            class="rounded edit_btn_tab editBtnStyle">
                                                                            <i class="fa-regular fa-eye"></i>
                                                                        </a>

                                                                        <button href="" data-toggle="modal"
                                                                            data-target="#myModal"
                                                                            data-order-id="{{ $order->pk_checkout_id }}"
                                                                            class="rounded edit_btn_tab editBtnStyle">
                                                                            <i class="fa-solid fa-cart-shopping"></i>
                                                                        </button>
                                                                        <a target="{{ $order->pcd_shipping_label == '' ? '' : '_blank' }}"
                                                                            href="{{ $order->pcd_shipping_label != '' ? $order->pcd_shipping_label : '#' }}"
                                                                            class="rounded edit_btn_tab editBtnStyle {{ $order->pcd_shipping_label != '' ? '' : 'disabled' }}">
                                                                            {{-- print icon --}}
                                                                            <i class="fa-solid fa-print"></i>
                                                                        </a>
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

    <!-- The Modal -->
@endsection
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.updateOrderStatusPanel') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Change Order Status</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="order_id" id="order_id">

                    <div class="position-relative form-group">
                        <label for="pcd_order_status_update_time">Date</label>
                        <input name="pcd_order_status_update_time" id="pcd_order_status_update_time" type="date"
                            class="form-control">
                    </div>

                    <div class="position-relative form-group">
                        <label for="pcd_order_status">Select Status</label>
                        <select name="pcd_order_status" id="pcd_order_status" class="form-control" required>
                            <option value="4">Complete</option>
                            <option value="5">Cancel</option>
                        </select>
                    </div>

                    <div class="position-relative form-group">
                        <label for="pcd_order_status_remark">Comment</label>
                        <textarea name="pcd_order_status_remark" id="pcd_order_status_remark" class="form-control"></textarea>
                    </div>
                </div> <!-- End of modal-body -->

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div> <!-- End of modal-content -->
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

<script>
    $(document).ready(function() {
        $(document).on('click', '.editBtnStyle', function() {
            var order_id = $(this).data('order-id');
            $('#order_id').val(order_id);
        });
    })
</script>
