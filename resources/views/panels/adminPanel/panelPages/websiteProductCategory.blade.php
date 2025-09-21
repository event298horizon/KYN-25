@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        /* Toggle Switch Style */
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 25px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.4s;
            border-radius: 25px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 4px;
            bottom: 3.5px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #4CAF50;
        }

        input:checked+.slider:before {
            transform: translateX(24px);
        }
    </style>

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
                                        Product Category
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
                                                                <th>Image</th>
                                                                <th>Name</th>
                                                                <th>Nav Toggle</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($ProductCategoryList as $categories)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $categories->wpc_id }}</td>
                                                                    <td>
                                                                        <img src="{{ $categories->wpc_image }}"
                                                                            width="25" height="25"
                                                                            alt="Category Image">
                                                                    </td>
                                                                    <td>{{ $categories->wpc_name }}</td>
                                                                    <td>
                                                                        <label class="switch">
                                                                            <input type="checkbox" class="toggle-switch"
                                                                                data-id="{{ $categories->wpc_id }}"
                                                                                {{ $categories->wpc_nav_status ? '' : 'checked' }}>
                                                                            <span class="slider round"></span>
                                                                        </label>
                                                                    </td>
                                                                    <td>{{ date('d-M-Y', (int) $categories->wpc_createdAt) }}
                                                                    </td>
                                                                    <td>
                                                                        @if ($categories->wpc_status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($categories->wpc_status == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-product-id="{{ $categories->wpc_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="productUpdateStatusBtn statusGreenBtn btn rounded {{ $categories->wpc_status == 1 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->wpc_id }}"
                                                                            data-product-status="0">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="productUpdateStatusBtn statusRedBtn btn rounded {{ $categories->wpc_status == 0 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->wpc_id }}"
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
                                                <form method="POST" action="{{ route('admin.addProductCategoryPanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">

                                                        <div class="position-relative row form-group">
                                                            <label for="wpc_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Category
                                                                Image </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wpc_image" style="display: none;">
                                                                    <img src="" id="img_preview_wpc_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wpc_image" id="wpc_image" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpc_image_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Category
                                                                Image Arabic </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wpc_image_arabic" style="display: none;">
                                                                    <img src="" id="img_preview_wpc_image_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wpc_image_arabic" id="wpc_image_arabic"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpc_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Name <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpc_name" id="wpc_name" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpc_name_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Name Arabic<span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpc_name_arabic" id="wpc_name_arabic"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpc_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Description <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpc_desc" id="wpc_desc" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpc_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Description Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpc_desc_arabic" id="wpc_desc_arabic"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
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
                                                            <label for="wpc_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Category
                                                                Image</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wpc_image" style="display: none;">
                                                                    <img src="" id="edit_img_preview_wpc_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wpc_image" id="edit_wpc_image"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpc_image_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Category
                                                                Image Arabic</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wpc_image_arabic"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_wpc_image_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wpc_image_arabic" id="edit_wpc_image_arabic"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpc_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Name
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpc_name" id="edit_wpc_name" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpc_name_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Name Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpc_name_arabic" id="edit_wpc_name_arabic"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpc_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Description
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpc_desc" id="edit_wpc_desc" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wpc_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Description Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wpc_desc_arabic" id="edit_wpc_desc_arabic"
                                                                    placeholder="" type="text" class="form-control">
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

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>
        $(document).ready(function() {

            // add image product icon
            $('#wpc_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wpc_image').attr('src', e.target.result);
                    $('#preview_wpc_image').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_wpc_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wpc_image').attr('src', e.target.result);
                    $('#edit_preview_wpc_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wpc_image_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wpc_image_arabic').attr('src', e.target.result);
                    $('#preview_wpc_image_arabic').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_wpc_image_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wpc_image_arabic').attr('src', e.target.result);
                    $('#edit_preview_wpc_image_arabic').show();
                };
                reader.readAsDataURL(file);
            });
        });
    </script>

    <script>
        $(document).ready(function() {

            $(document).on('click', '.edit_btn_tab', function() {
                var productID = $(this).attr('data-product-id');
                $('.list').removeClass('active');
                $('.edit').addClass('active');
                $('.edit').show();

                console.log(productID);
                var url = "{{ route('admin.fetchProductCategoryPanel', ':productID') }}";
                url = url.replace(':productID', productID);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_wpc_name').val(editData.wpc_name);
                        $('#edit_wpc_name_arabic').val(editData.wpc_name_arabic);
                        $('#edit_wpc_desc').val(editData.wpc_desc);
                        $('#edit_wpc_desc_arabic').val(editData.wpc_desc_arabic);

                        $('#edit_img_preview_wpc_image_arabic').attr('src', editData
                            .wpc_image_arabic);
                        $("#edit_preview_wpc_image_arabic").show();

                        $('#edit_img_preview_wpc_image').attr('src', editData
                            .wpc_image);
                        $("#edit_preview_wpc_image").show();


                        $('#productEditForm').attr('action',
                            "{{ route('admin.updateProductCategoryPanel', '') }}/" +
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
                    url: "{{ route('admin.updateProductCategoryStatusPanel', ':productID') }}"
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

    <script>
        $(document).ready(function() {
            $(".toggle-switch").on("change", function() {
                let categoryId = $(this).data("id"); // Get the category ID
                let status = $(this).prop("checked") ? 0 : 1; // Check if ON or OFF

                $.ajax({
                    url: "{{ route('admin.updateProductCategoryNavTogglePanel', ':id') }}".replace(':id',
                        categoryId),
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        status: status
                    },
                    success: function(response) {
                        alert("Status updated successfully!");
                    },
                    error: function(xhr) {
                        alert("Error updating status.");
                    }
                });
            });
        });
    </script>
@endsection
