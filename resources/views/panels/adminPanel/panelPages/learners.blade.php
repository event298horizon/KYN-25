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
                                        Learners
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

                                        @if (session('success'))
                                            <div class="alert alert-success">
                                                {{ session('success') }}
                                            </div>
                                        @endif

                                        @if (session('error'))
                                            <div class="alert alert-danger">
                                                {{ session('error') }}
                                            </div>
                                        @endif

                                        <div class="tab-pane active" id="listTabs" role="tabpanel">
                                            <div class="main-card mb-3">
                                                <div class="">
                                                    {{-- <table style="width: 100%;" id="myDataTable"
                                                        class="table table-hover table-striped table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>ID</th>
                                                                <th>Image</th>
                                                                <th>Name</th>
                                                                <th>About</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($GetEducator as $educatorData)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $educatorData->educator_id }}</td>
                                                                    <td>
                                                                        <img src="{{ $educatorData->educator_profile_picture }}"
                                                                            width="25" height="25"
                                                                            alt="Category Image">
                                                                    </td>
                                                                    <td>{{ $educatorData->educator_name }}</td>
                                                                    <td>{{ $educatorData->educator_about }}</td>
                                                                    <td>{{ date('d-M-Y', (int) $educatorData->created_at) }}
                                                                    </td>
                                                                    <td>
                                                                        @if ($educatorData->educator_status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($educatorData->educator_status == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-product-id="{{ $educatorData->educator_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="productUpdateStatusBtn statusGreenBtn btn rounded {{ $educatorData->educator_status == 0 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $educatorData->educator_id }}"
                                                                            data-product-status="1">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="productUpdateStatusBtn statusRedBtn btn rounded {{ $educatorData->educator_status == 1 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $educatorData->educator_id }}"
                                                                            data-product-status="0">
                                                                            <i class="fa-regular fa-circle-xmark"></i>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table> --}}
                                                </div>
                                            </div>
                                        </div>

                                        {{-- <div class="tab-pane" id="addTabs" role="tabpanel">
                                            <div class="main-card">
                                                <form method="POST" action="{{ route('admin.addEducatorPanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">
                                                        <div class="position-relative row form-group">
                                                            <label for="educator_profile_picture"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Educator
                                                                Profile<span class="label_astrisk">*</span></label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_educator_profile_picture"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="img_preview_educator_profile_picture"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="educator_profile_picture"
                                                                    id="educator_profile_picture" type="file" required
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>
                                                        <div class="position-relative row form-group">
                                                            <label for="educator_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Name <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_name" id="educator_name"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="position-relative row form-group">
                                                            <label for="educator_about"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator About <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_about" id="educator_about"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="position-relative row form-group">
                                                            <label for="educator_email"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Email <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_email" id="educator_email"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_password"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Password <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_password" id="educator_password"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_phone"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Phone No <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_phone" id="educator_phone"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_twitter_url"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Twitter Social Icon <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_twitter_url"
                                                                    id="educator_twitter_url" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_facebook_url"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Facebook Social Icon <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_facebook_url"
                                                                    id="educator_facebook_url" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_instagram_url"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Instagram Social Icon <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_instagram_url"
                                                                    id="educator_instagram_url" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_linkedin_url"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Linkedin Social Icon <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_linkedin_url"
                                                                    id="educator_linkedin_url" placeholder=""
                                                                    type="text" class="form-control" required>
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
                                        </div> --}}

                                        {{-- <div class="tab-pane" id="editTabs" role="tabpanel">
                                            <div class="main-card">
                                                <form method="POST" id="productEditForm" enctype="multipart/form-data">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <div class="formContainer py-3">
                                                        <div class="position-relative row form-group">
                                                            <label for="educator_profile_picture"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Educator
                                                                Profile</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_educator_profile_picture"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_educator_profile_picture"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="educator_profile_picture"
                                                                    id="edit_educator_profile_picture" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>
                                                        <div class="position-relative row form-group">
                                                            <label for="educator_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Name
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_name" id="edit_educator_name"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="position-relative row form-group">
                                                            <label for="educator_about"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator About
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_about" id="edit_educator_about"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="position-relative row form-group">
                                                            <label for="educator_email"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Email
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_email" id="edit_educator_email"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_password"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Password
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_password"
                                                                    id="edit_educator_password" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_phone"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Phone No
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_phone" id="edit_educator_phone"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_twitter_url"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Twitter Social Icon
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_twitter_url"
                                                                    id="edit_educator_twitter_url" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_facebook_url"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Facebook Social Icon
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_facebook_url"
                                                                    id="edit_educator_facebook_url" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_instagram_url"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Instagram Social Icon
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_instagram_url"
                                                                    id="edit_educator_instagram_url" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="educator_linkedin_url"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Educator Linkedin Social Icon
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="educator_linkedin_url"
                                                                    id="edit_educator_linkedin_url" placeholder=""
                                                                    type="text" class="form-control">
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
                                        </div> --}}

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

    {{-- <script>
        $(document).ready(function() {

            // add image product icon
            $('#educator_profile_picture').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_educator_profile_picture').attr('src', e.target.result);
                    $('#preview_educator_profile_picture').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_educator_profile_picture').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_educator_profile_picture').attr('src', e.target.result);
                    $('#edit_preview_educator_profile_picture').show();
                };
                reader.readAsDataURL(file);
            });
        });
    </script> --}}


    {{-- <script>
        $(document).ready(function() {

            $(document).on('click', '.edit_btn_tab', function() {
                var productID = $(this).attr('data-product-id');
                $('.list').removeClass('active');
                $('.edit').addClass('active');
                $('.edit').show();

                console.log(productID);
                var url = "{{ route('admin.fetchEducatorPanel', ':productID') }}";
                url = url.replace(':productID', productID);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_educator_name').val(editData.educator_name);
                        $('#edit_educator_about').val(editData.educator_about);
                        $('#edit_educator_email').val(editData.educator_email);
                        $('#edit_educator_password').val(editData.educator_password);
                        $('#edit_educator_phone').val(editData.educator_phone);
                        $('#edit_educator_twitter_url').val(editData.educator_twitter_url);
                        $('#edit_educator_facebook_url').val(editData.educator_facebook_url);
                        $('#edit_educator_instagram_url').val(editData.educator_instagram_url);
                        $('#edit_educator_linkedin_url').val(editData.educator_linkedin_url);

                        $('#edit_img_preview_educator_profile_picture').attr('src', editData
                            .educator_profile_picture);
                        $("#edit_preview_educator_profile_picture").show();

                        $('#productEditForm').attr('action',
                            "{{ route('admin.updateEducatorPanel', '') }}/" +
                            productID);

                    },
                    error: function(xhr, status, error) {
                        console.log('Some error occurred:', error);
                    }

                });
            });
        });
    </script> --}}


    <!-- Script for Status Update -->
    {{-- <script>
        $(document).ready(function() {
            $('.productUpdateStatusBtn').on('click', function() {
                var productID = $(this).data('product-id');
                var productStatus = $(this).data('product-status');

                console.log(`Updating status for product ID: ${productID} to ${productStatus}`);

                $.ajax({
                    url: "{{ route('admin.updateEducatorStatusPanel', ':productID') }}"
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
    </script> --}}
@endsection
