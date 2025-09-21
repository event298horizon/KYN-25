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
                                        Course Reviews
                                    </div>
                                    <ul class="nav">
                                        <li class="nav-item"><a data-toggle="tab" href="#listTabs"
                                                class="active nav-link list"><i
                                                    class="fa-solid fa-table tabsIconsStyle"></i>List</a></li>
                                        {{-- <li class="nav-item"><a data-toggle="tab" href="#addTabs" class="nav-link add"><i
                                                    class="fa-solid fa-circle-plus tabsIconsStyle"></i>Add
                                            </a></li>
                                        <li class="nav-item"><a data-toggle="tab" href="#editTabs" class="nav-link edit"
                                                style="display: none"><i
                                                    class="fa-solid fa-pen-fancy tabsIconsStyle"></i>Edit
                                            </a></li> --}}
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
                                                                <th>Course ID</th>
                                                                <th>Name</th>
                                                                <th>Email</th>
                                                                <th>Rating</th>
                                                                <th>Text</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($GetCourseReview as $categories)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $categories->course_review_id }}</td>
                                                                    <td>{{ $categories->course_review_pId }}</td>
                                                                    <td>{{ $categories->course_review_name }}</td>
                                                                    <td>{{ $categories->course_review_email }}</td>
                                                                    <td>{{ $categories->course_review_rating }}</td>
                                                                    <td>{{ $categories->course_review_text }}</td>
                                                                    <td>{{ date('d-M-Y', (int) $categories->course_review_createdAt) }}
                                                                    </td>
                                                                    <td>
                                                                        @if ($categories->course_review_status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($categories->course_review_status == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-product-id="{{ $categories->course_review_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="productUpdateStatusBtn statusGreenBtn btn rounded {{ $categories->course_review_status == 0 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->course_review_id }}"
                                                                            data-product-status="1">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="productUpdateStatusBtn statusRedBtn btn rounded {{ $categories->course_review_status == 1 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->course_review_id }}"
                                                                            data-product-status="0">
                                                                            <i class="fa-regular fa-circle-xmark"></i>
                                                                        </button>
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

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>


    <!-- Script for Status Update -->
    <script>
        $(document).ready(function() {
            $('.productUpdateStatusBtn').on('click', function() {
                var productID = $(this).data('product-id');
                var productStatus = $(this).data('product-status');

                console.log(`Updating status for product ID: ${productID} to ${productStatus}`);

                $.ajax({
                    url: "{{ route('admin.updateCourseReviewStatusPanel', ':productID') }}"
                        .replace(
                            ':productID', productID),
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        productStatus: productStatus
                    },
                    success: function(response) {
                        console.log('Server response:', response);

                        if (response.status === 201) {
                            // Toggle the visibility of buttons based on productStatus
                            if (productStatus == 1) {
                                // Show 'Deactivate' button and hide 'Activate' button
                                $(`.productUpdateStatusBtn[data-product-id="${productID}"][data-product-status="0"]`)
                                    .removeClass('d-none');
                                $(`.productUpdateStatusBtn[data-product-id="${productID}"][data-product-status="1"]`)
                                    .addClass('d-none');
                            } else {
                                // Show 'Activate' button and hide 'Deactivate' button
                                $(`.productUpdateStatusBtn[data-product-id="${productID}"][data-product-status="1"]`)
                                    .removeClass('d-none');
                                $(`.productUpdateStatusBtn[data-product-id="${productID}"][data-product-status="0"]`)
                                    .addClass('d-none');
                            }
                        } else {
                            console.error('Error in response:', response.error);
                        }
                    },
                    error: function(error) {
                        console.error('AJAX error:', error);
                    },
                });
            });
        });
    </script>
@endsection
