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
                                        Manage Reviews
                                    </div>
                                    <ul class="nav">
                                        <li class="nav-item"><a data-toggle="tab" href="#listTabs"
                                                class="active nav-link list"><i
                                                    class="fa-solid fa-table tabsIconsStyle"></i>List</a></li>
                                        <li class="nav-item"><a data-toggle="tab" href="#addTabs" class="nav-link add"><i
                                                    class="fa-solid fa-circle-plus tabsIconsStyle"></i>Add
                                            </a></li>
                                        <li class="nav-item"><a data-toggle="tab" href="#editTabs" class="nav-link edit"
                                                style="display: none"><i
                                                    class="fa-solid fa-pen-fancy tabsIconsStyle"></i>Edit
                                            </a></li>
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
                                                                <th>Product</th>
                                                                <th>Name</th>
                                                                <th>Email</th>
                                                                <th>Rating</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($GetReviews as $subcategories)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $subcategories->wpr_id }}</td>
                                                                    <td>{{ $subcategories->wpr_product_id }}</td>
                                                                    <td>{{ $subcategories->wpr_name }}</td>
                                                                    <td>{{ $subcategories->wpr_email }}</td>
                                                                    <td>{{ $subcategories->wpr_rating }}</td>
                                                                    <td>{{ date('d-M-Y', (int) $subcategories->wpr_createdAt) }}
                                                                    </td>
                                                                    <td>
                                                                        @if ($subcategories->wpr_status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($subcategories->wpr_status == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-product-id="{{ $subcategories->wpr_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="productUpdateStatusBtn statusGreenBtn btn rounded {{ $subcategories->wpr_status == 1 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $subcategories->wpr_id }}"
                                                                            data-product-status="0">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="productUpdateStatusBtn statusRedBtn btn rounded {{ $subcategories->wpr_status == 0 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $subcategories->wpr_id }}"
                                                                            data-product-status="1">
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

                                        <div class="tab-pane" id="addTabs" role="tabpanel">
                                            <div class="main-card">
                                                <form method="POST" action="{{ route('admin.addReviewPanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_review_type"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Review Type
                                                                <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wpr_review_type" id="wpr_review_type"
                                                                    class="form-control" required>
                                                                    <option value="">Select Type</option>
                                                                    <option value="1">Website</option>
                                                                    <option value="2">Product</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_product_id"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Product (Optional)
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wpr_product_id" id="wpr_product_id"
                                                                    class="form-control">
                                                                    <option value="">Select Product</option>
                                                                    @foreach ($ProductLists as $plists)
                                                                        <option value="{{ $plists->wp_id }}">
                                                                            {{ $plists->wp_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Name <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_name" id="wpr_name" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_name_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Name Arabic <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_name_arabic" id="wpr_name_arabic"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_email"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Email <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_email" id="wpr_email" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_email_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Email Arabic <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_email_arabic" id="wpr_email_arabic"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_rating"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Rating (1-5) <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_rating" id="wpr_rating" placeholder=""
                                                                    type="number" class="form-control" required min="1" max="5">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Title <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_title" id="wpr_title" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_title_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Title Arabic <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_title_arabic" id="wpr_title_arabic"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea name="wpr_desc" id="wpr_desc" cols="30" rows="10" class="form-control"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description Arabic <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea name="wpr_desc_arabic" id="wpr_desc_arabic" cols="30" rows="10" class="form-control"></textarea>
                                                            </div>
                                                        </div>




                                                    </div>
                                                    <div class="">
                                                        <hr>
                                                    </div>
                                                    <div class="formContainer position-relative row form-group">
                                                        <label for="exampleSelect"
                                                            class="col-sm-3 col-form-label"></label>
                                                        <div class="col-sm-9 d-flex p-0 m-0">
                                                            <div class="col-sm-9" style="padding: 5px;">
                                                                <a href="#" class="btn btn-outline-secondary"
                                                                    type="button">Cancle</a>

                                                                <button class="btn btn-secondary"
                                                                    type="submit">Submit</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="tab-pane" id="editTabs" role="tabpanel">
                                            <div class="main-card">
                                                <form method="POST" id="productEditForm" enctype="multipart/form-data">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <div class="formContainer py-3">

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_review_type"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Review Type
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wpr_review_type" id="edit_wpr_review_type"
                                                                    class="form-control">
                                                                    <option value="">Select Type</option>
                                                                    <option value="1">Website</option>
                                                                    <option value="2">Product</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_product_id"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Product
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wpr_product_id" id="edit_wpr_product_id"
                                                                    class="form-control">
                                                                    <option value="">Select Product</option>
                                                                    @foreach ($ProductLists as $plists)
                                                                        <option value="{{ $plists->wp_id }}">
                                                                            {{ $plists->wp_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Name
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_name" id="edit_wpr_name" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_name_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Name Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_name_arabic" id="edit_wpr_name_arabic"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_email"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Email
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_email" id="edit_wpr_email"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_email_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Email Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_email_arabic" id="edit_wpr_email_arabic"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_rating"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Rating (1-5)
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_rating" id="edit_wpr_rating" placeholder=""
                                                                    type="number" class="form-control" min="1" max="5">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Title
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_title" id="edit_wpr_title" placeholder=""
                                                                    type="text" class="form-control" >
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_title_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Title Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpr_title_arabic" id="edit_wpr_title_arabic"
                                                                    placeholder="" type="text" class="form-control"
                                                                    >
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea name="wpr_desc" id="edit_wpr_desc" cols="30" rows="10" class="form-control"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpr_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea name="wpr_desc_arabic" id="edit_wpr_desc_arabic" cols="30" rows="10" class="form-control"></textarea>
                                                            </div>
                                                        </div>


                                                    </div>
                                                    <div class="">
                                                        <hr>
                                                    </div>
                                                    <div class="formContainer position-relative row form-group">
                                                        <label for="exampleSelect"
                                                            class="col-sm-3 col-form-label"></label>
                                                        <div class="col-sm-9 d-flex p-0 m-0">
                                                            <div class="col-sm-9" style="padding: 5px;">
                                                                <button class="btn btn-outline-secondary"
                                                                    type="reset">Cancle</button>

                                                                <button class="btn btn-secondary"
                                                                    type="submit">Update</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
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
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        $(document).ready(function() {

            $(document).on('click', '.edit_btn_tab', function() {
                var productID = $(this).attr('data-product-id');
                $('.list').removeClass('active');
                $('.edit').addClass('active');
                $('.edit').show();

                console.log(productID);
                var url = "{{ route('admin.fetchReviewPanel', ':productID') }}";
                url = url.replace(':productID', productID);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_wpr_review_type').val(editData.wpr_review_type);
                        $('#edit_wpr_name').val(editData.wpr_name);
                        $('#edit_wpr_name_arabic').val(editData.wpr_name_arabic);
                        $('#edit_wpr_email').val(editData
                            .wpr_email);
                        $('#edit_wpr_email_arabic').val(editData.wpr_email_arabic);
                        $('#edit_wpr_product_id').val(editData.wpr_product_id);
                        $('#edit_wpr_desc').val(editData.wpr_desc);
                        $('#edit_wpr_desc_arabic').val(editData.wpr_desc_arabic);
                        $('#edit_wpr_rating').val(editData.wpr_rating);
                        $('#edit_wpr_title').val(editData.wpr_title);
                        $('#edit_wpr_title_arabic').val(editData.wpr_title_arabic);



                        $('#productEditForm').attr('action',
                            "{{ route('admin.updateReviewPanel', '') }}/" +
                            productID);

                    },
                    error: function(xhr, status, error) {
                        console.log('Some error occurred:', error);
                    }

                });
            });
        });
    </script>


    <!-- Script for Status Update -->
    <script>
        $(document).ready(function() {
            $('.productUpdateStatusBtn').on('click', function() {
                var productID = $(this).data('product-id');
                var productStatus = $(this).data('product-status');

                console.log(`Updating status for product ID: ${productID} to ${productStatus}`);

                $.ajax({
                    url: "{{ route('admin.updateReviewStatusPanel', ':productID') }}"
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
