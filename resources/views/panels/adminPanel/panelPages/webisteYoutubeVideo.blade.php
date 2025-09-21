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
                                        Manage Youtube Videos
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
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($YoutubeVideo as $categories)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $categories->wyv_id }}</td>
                                                                    <td>
                                                                        <img src="{{ $categories->wyv_thumbnail }}"
                                                                            width="25" height="25"
                                                                            alt="Category Image">
                                                                    </td>
                                                                    <td>{{ date('d-M-Y', (int) $categories->wyv_createdAt) }}
                                                                    </td>
                                                                    <td>
                                                                        @if ($categories->wyv_status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($categories->wyv_status == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-product-id="{{ $categories->wyv_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="productUpdateStatusBtn statusGreenBtn btn rounded {{ $categories->wyv_status == 1 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->wyv_id }}"
                                                                            data-product-status="0">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="productUpdateStatusBtn statusRedBtn btn rounded {{ $categories->wyv_status == 0 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->wyv_id }}"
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
                                                <form method="POST" action="{{ route('admin.addYoutubeVideoPanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">

                                                        <div class="position-relative row form-group">
                                                            <label for="wyv_thumbnail"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Thumbnail
                                                                Image </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wyv_thumbnail" style="display: none;">
                                                                    <img src="" id="img_preview_wyv_thumbnail"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;">
                                                                    {{-- <small class="form-text text-muted">500 x 500 px</small> --}}
                                                                </div>
                                                                <input name="wyv_thumbnail" id="wyv_thumbnail"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wyv_embed_code"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Embed Code <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea name="wyv_embed_code" id="wyv_embed_code" cols="30" rows="10" class="form-control"></textarea>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="">
                                                        <hr>
                                                    </div>
                                                    <div class="formContainer position-relative row form-group">
                                                        <label for="exampleSelect" class="col-sm-3 col-form-label"></label>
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
                                                            <label for="wyv_thumbnail"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Thumbnail
                                                                Image</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wyv_thumbnail"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_wyv_thumbnail"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;">
                                                                </div>
                                                                <input name="wyv_thumbnail" id="edit_wyv_thumbnail"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wyv_embed_code"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Embed Code
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea name="wyv_embed_code" id="edit_wyv_embed_code" cols="30" rows="10" class="form-control"></textarea>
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
            $('#wyv_thumbnail').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wyv_thumbnail').attr('src', e.target.result);
                    $('#preview_wyv_thumbnail').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_wyv_thumbnail').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wyv_thumbnail').attr('src', e.target.result);
                    $('#edit_preview_wyv_thumbnail').show();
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
                var url = "{{ route('admin.fetchYoutubeVideoPanel', ':productID') }}";
                url = url.replace(':productID', productID);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_wyv_embed_code').val(editData.wyv_embed_code);

                        $('#edit_img_preview_wyv_thumbnail').attr('src', editData
                            .wyv_thumbnail);
                        $("#edit_preview_wyv_thumbnail").show();


                        $('#productEditForm').attr('action',
                            "{{ route('admin.updateYoutubeVideoPanel', '') }}/" +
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
                    url: "{{ route('admin.updateYoutubeVideoStatusPanel', ':productID') }}"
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
