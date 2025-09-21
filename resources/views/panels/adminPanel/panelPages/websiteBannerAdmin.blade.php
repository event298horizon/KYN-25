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
                                        Website Banner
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
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($WebsiteBannerList as $categories)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $categories->wbanner_id }}</td>
                                                                    <td>
                                                                        <img src="{{ $categories->wbanner_image }}"
                                                                            width="25" height="25"
                                                                            alt="Category Image">
                                                                    </td>
                                                                    <td>{{ $categories->wbanner_title }}</td>
                                                                    <td>{{ date('d-M-Y', (int) $categories->wbanner_createdAt) }}


                                                                    </td>
                                                                    <td>
                                                                        @if ($categories->wbanner_status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($categories->wbanner_status == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-product-id="{{ $categories->wbanner_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="productUpdateStatusBtn statusGreenBtn btn rounded {{ $categories->wbanner_status == 1 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->wbanner_id }}"
                                                                            data-product-status="0">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="productUpdateStatusBtn statusRedBtn btn rounded {{ $categories->wbanner_status == 0 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->wbanner_id }}"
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
                                                <form method="POST" action="{{ route('admin.addBannerPanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Banner
                                                                Image</label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wbanner_image" style="display: none;">
                                                                    <img src="" id="img_preview_wbanner_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wbanner_image" id="wbanner_image"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_image_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Banner
                                                                Image Arabic</label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wbanner_image_arabic"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="img_preview_wbanner_image_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wbanner_image_arabic" id="wbanner_image_arabic"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_image_mobile"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Banner
                                                                Image Mobile</label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wbanner_image_mobile" style="display: none;">
                                                                    <img src="" id="img_preview_wbanner_image_mobile"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wbanner_image_mobile" id="wbanner_image_mobile"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_image_arabic_mobile"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Banner
                                                                Image Arabic Mobile</label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wbanner_image_arabic_mobile"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="img_preview_wbanner_image_arabic_mobile"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wbanner_image_arabic_mobile" id="wbanner_image_arabic_mobile"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_tagline"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner TagLine <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_tagline" id="wbanner_tagline"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_tagline_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner TagLine Arabic <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_tagline_arabic"
                                                                    id="wbanner_tagline_arabic" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Title <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_title" id="wbanner_title"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_title_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Title Arabic <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_title_arabic"
                                                                    id="wbanner_title_arabic" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Description <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_desc" id="wbanner_desc"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Description Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_desc_arabic" id="wbanner_desc_arabic"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_btn_text"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Button Text <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_btn_text" id="wbanner_btn_text"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_btn_text_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Button Text Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_btn_text_arabic"
                                                                    id="wbanner_btn_text_arabic" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_btn_url"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Button URL <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_btn_url" id="wbanner_btn_url"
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
                                                            <label for="wbanner_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Banner
                                                                Image</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wbanner_image"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_wbanner_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wbanner_image" id="edit_wbanner_image"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_image_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Banner
                                                                Image Arabic</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wbanner_image_arabic"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_wbanner_image_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wbanner_image_arabic"
                                                                    id="edit_wbanner_image_arabic" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_image_mobile"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Banner
                                                                Image Mobile</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wbanner_image_mobile" style="display: none;">
                                                                    <img src="" id="edit_img_preview_wbanner_image_mobile"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wbanner_image_mobile" id="edit_wbanner_image_mobile"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_image_arabic_mobile"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Banner
                                                                Image Arabic Mobile</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wbanner_image_arabic_mobile"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_wbanner_image_arabic_mobile"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wbanner_image_arabic_mobile" id="edit_wbanner_image_arabic_mobile"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_tagline"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner TagLine
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_tagline" id="edit_wbanner_tagline"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_tagline_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner TagLine Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_tagline_arabic"
                                                                    id="edit_wbanner_tagline_arabic" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Title
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_title" id="edit_wbanner_title"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_title_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Title Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_title_arabic"
                                                                    id="edit_wbanner_title_arabic" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Description
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_desc" id="edit_wbanner_desc"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Description Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_desc_arabic"
                                                                    id="edit_wbanner_desc_arabic" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_btn_text"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Button Text
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_btn_text" id="edit_wbanner_btn_text"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_btn_text_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Button Text Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_btn_text_arabic"
                                                                    id="edit_wbanner_btn_text_arabic" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wbanner_btn_url"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Button URL
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wbanner_btn_url" id="edit_wbanner_btn_url"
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
            $('#wbanner_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wbanner_image').attr('src', e.target.result);
                    $('#preview_wbanner_image').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_wbanner_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wbanner_image').attr('src', e.target.result);
                    $('#edit_preview_wbanner_image').show();
                };
                reader.readAsDataURL(file);
            });

            // add image product icon
            $('#wbanner_image_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wbanner_image_arabic').attr('src', e.target.result);
                    $('#preview_wbanner_image_arabic').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_wbanner_image_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wbanner_image_arabic').attr('src', e.target.result);
                    $('#edit_preview_wbanner_image_arabic').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wbanner_image_mobile').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wbanner_image_mobile').attr('src', e.target.result);
                    $('#preview_wbanner_image_mobile').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_wbanner_image_mobile').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wbanner_image_mobile').attr('src', e.target.result);
                    $('#edit_preview_wbanner_image_mobile').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wbanner_image_arabic_mobile').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wbanner_image_arabic_mobile').attr('src', e.target.result);
                    $('#preview_wbanner_image_arabic_mobile').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_wbanner_image_arabic_mobile').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wbanner_image_arabic_mobile').attr('src', e.target.result);
                    $('#edit_preview_wbanner_image_arabic_mobile').show();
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
                var url = "{{ route('admin.fetchBannerPanel', ':productID') }}";
                url = url.replace(':productID', productID);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_wbanner_tagline').val(editData.wbanner_tagline);
                        $('#edit_wbanner_tagline_arabic').val(editData
                            .wbanner_tagline_arabic);
                        $('#edit_wbanner_title').val(editData.wbanner_title);
                        $('#edit_wbanner_title_arabic').val(editData.wbanner_title_arabic);
                        $('#edit_wbanner_desc').val(editData
                            .wbanner_desc);

                        $('#edit_wbanner_desc_arabic').val(editData.wbanner_desc_arabic);
                        $('#edit_wbanner_btn_text').val(editData.wbanner_btn_text);
                        $('#edit_wbanner_btn_text_arabic').val(editData
                            .wbanner_btn_text_arabic);
                        $('#edit_wbanner_btn_url').val(editData.wbanner_btn_url);


                        $('#edit_img_preview_wbanner_image').attr('src', editData
                            .wbanner_image);
                        $("#edit_preview_wbanner_image").show();

                        $('#edit_img_preview_wbanner_image_arabic').attr('src', editData
                            .wbanner_image_arabic);
                        $("#edit_preview_wbanner_image_arabic").show();


                        $('#edit_img_preview_wbanner_image_mobile').attr('src', editData
                            .wbanner_image_mobile);
                        $("#edit_preview_wbanner_image_mobile").show();

                        $('#edit_img_preview_wbanner_image_arabic_mobile').attr('src', editData
                            .wbanner_image_arabic_mobile);
                        $("#edit_preview_wbanner_image_arabic_mobile").show();

                        $('#productEditForm').attr('action',
                            "{{ route('admin.updateBannerPanel', '') }}/" +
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
                    url: "{{ route('admin.updateBannerStatusPanel', ':productID') }}"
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
