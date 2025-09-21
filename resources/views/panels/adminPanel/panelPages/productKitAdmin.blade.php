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
                                        Manage Product Kit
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
                                                    <table style="width: 100%;" id="myDataTable"
                                                        class="table table-hover table-striped table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>ID</th>
                                                                <th>Image</th>
                                                                <th>Name</th>
                                                                <th>Stock</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($GetProductKitList as $productKits)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $productKits->productKit_id }}</td>
                                                                    <td>
                                                                        <img src="{{ $productKits->productKit_image }}"
                                                                            width="25" height="25" alt="Course">
                                                                    </td>
                                                                    <td>{{ $productKits->productKit_Name }}</td>
                                                                    <td>
                                                                        @if ($productKits->productKit_Stock_Status == 1)
                                                                            <span>Stock</span>
                                                                        @elseif($productKits->productKit_Stock_Status == 2)
                                                                            <span>Out of Stock</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ date('d-M-Y', (int) $productKits->productKit_CreatedAt) }}
                                                                    </td>
                                                                    <td>
                                                                        @if ($productKits->productKit_Status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($productKits->productKit_Status == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-product-id="{{ $productKits->productKit_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="productUpdateStatusBtn statusGreenBtn btn rounded {{ $productKits->productKit_Status == 0 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $productKits->productKit_id }}"
                                                                            data-product-status="1">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="productUpdateStatusBtn statusRedBtn btn rounded {{ $productKits->productKit_Status == 1 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $productKits->productKit_id }}"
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

                                        <div class="tab-pane" id="addTabs" role="tabpanel">
                                            <div class="main-card">
                                                <form method="POST" action="{{ route('admin.addProductKitPanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Kit
                                                                Image <span class="label_astrisk">*</span></label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_productKit_image" style="display: none;">
                                                                    <img src="" id="img_preview_productKit_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="productKit_image" id="productKit_image"
                                                                    type="file" required class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_image_alt"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Image Alt <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_image_alt" id="productKit_image_alt"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Name <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Name" id="productKit_Name"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_mrp"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Offer Price <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_mrp" id="productKit_mrp"
                                                                    placeholder="" type="number" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_price"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit MRP Price <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_price" id="productKit_price"
                                                                    placeholder="" type="number" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_stock_qty"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Stock Quantity <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_stock_qty"
                                                                    id="productKit_stock_qty" placeholder=""
                                                                    type="number" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Short_Desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Short Desc <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="productKit_Short_Desc" id="productKit_Short_Desc" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Stock_Status"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Stock Status <span class="label_astrisk">*</span></label>
                                                            <div class="col-sm-9">
                                                                <select name="productKit_Stock_Status"
                                                                    id="productKit_Stock_Status" class="form-control">
                                                                    <option value="" selected disabled>Select Stock
                                                                        Status</option>
                                                                    <option value="1">Stock
                                                                    <option>
                                                                    <option value="2">Out Of Stock
                                                                    <option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Discount_Desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Discount Tagline <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Discount_Desc"
                                                                    id="productKit_Discount_Desc" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec1_Heading"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 1 Heading <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec1_Heading"
                                                                    id="productKit_Sec1_Heading" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>
                                                                <h5>Replicate Section 1</h5>
                                                            </legend>

                                                            <div id="section1-wrapper">

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec1_Image"
                                                                        class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                        1
                                                                        Image <span class="label_astrisk">*</span></label>
                                                                    <div class="col-sm-9">
                                                                        <div id="preview_productKit_Sec1_Image"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="img_preview_productKit_Sec1_Image"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;"><small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small>
                                                                        </div>
                                                                        <input name="productKit_Sec1_Image[]"
                                                                            id="productKit_Sec1_Image" type="file"
                                                                            required class="form-control-file pt-2">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec1_Image_Alt"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 1 Imgae Alt <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec1_Image_Alt[]"
                                                                            id="productKit_Sec1_Image_Alt" placeholder=""
                                                                            type="text" class="form-control" required>
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec1_Image_Title"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 1 Imgae Title <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec1_Image_Title[]"
                                                                            id="productKit_Sec1_Image_Title"
                                                                            placeholder="" type="text"
                                                                            class="form-control" required>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="item form-group">
                                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                                    for="course_sec_2_iconImageAlt">
                                                                </label>
                                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        id="add-section1">Add
                                                                        More Fields</button>
                                                                </div>
                                                            </div>
                                                        </fieldset>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec2_Heading"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 2 Heading <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec2_Heading"
                                                                    id="productKit_Sec2_Heading" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>
                                                                <h5>Replicate Section 2</h5>
                                                            </legend>

                                                            <div id="section2-wrapper">
                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec2_Image"
                                                                        class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                        2
                                                                        Image <span class="label_astrisk">*</span></label>
                                                                    <div class="col-sm-9">
                                                                        <div id="preview_productKit_Sec2_Image"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="img_preview_productKit_Sec2_Image"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;"><small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small>
                                                                        </div>
                                                                        <input name="productKit_Sec2_Image[]"
                                                                            id="productKit_Sec2_Image" type="file"
                                                                            required class="form-control-file pt-2">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec2_Image_Alt"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 2 Imgae Alt <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec2_Image_Alt[]"
                                                                            id="productKit_Sec2_Image_Alt" placeholder=""
                                                                            type="text" class="form-control" required>
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec2_Image_Title"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 2 Imgae Title <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec2_Image_Title[]"
                                                                            id="productKit_Sec2_Image_Title"
                                                                            placeholder="" type="text"
                                                                            class="form-control" required>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="item form-group">
                                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                                    for="course_sec_2_iconImageAlt">
                                                                </label>
                                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        id="add-section2">Add
                                                                        More Fields</button>
                                                                </div>
                                                            </div>
                                                        </fieldset>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec3_Heading"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 3 Heading <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec3_Heading"
                                                                    id="productKit_Sec3_Heading" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec3_Desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 3 Description <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec3_Desc"
                                                                    id="productKit_Sec3_Desc" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>
                                                                <h5>Replicate Section 3</h5>
                                                            </legend>

                                                            <div id="section3-wrapper">

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec3_Image"
                                                                        class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                        3
                                                                        Image <span class="label_astrisk">*</span></label>
                                                                    <div class="col-sm-9">
                                                                        <div id="preview_productKit_Sec3_Image"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="img_preview_productKit_Sec3_Image"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;"><small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small>
                                                                        </div>
                                                                        <input name="productKit_Sec3_Image[]"
                                                                            id="productKit_Sec3_Image" type="file"
                                                                            required class="form-control-file pt-2">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec3_Image_Alt"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 3 Imgae Alt <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec3_Image_Alt[]"
                                                                            id="productKit_Sec3_Image_Alt" placeholder=""
                                                                            type="text" class="form-control" required>
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec3_Image_Title"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 3 Imgae Title <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec3_Image_Title[]"
                                                                            id="productKit_Sec3_Image_Title"
                                                                            placeholder="" type="text"
                                                                            class="form-control" required>
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec3_Image_Desc"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 3 Imgae Desc <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec3_Image_Desc[]"
                                                                            id="productKit_Sec3_Image_Desc" placeholder=""
                                                                            type="text" class="form-control" required>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="item form-group">
                                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                                    for="course_sec_2_iconImageAlt">
                                                                </label>
                                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        id="add-section3">Add
                                                                        More Fields</button>
                                                                </div>
                                                            </div>
                                                        </fieldset>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec4_Heading"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 4 Heading <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec4_Heading"
                                                                    id="productKit_Sec4_Heading" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec4_Desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 4 Description <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec4_Desc"
                                                                    id="productKit_Sec4_Desc" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>
                                                                <h5>Replicate Section 4</h5>
                                                            </legend>

                                                            <div id="section4-wrapper">

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec4_Image"
                                                                        class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                        4
                                                                        Image <span class="label_astrisk">*</span></label>
                                                                    <div class="col-sm-9">
                                                                        <div id="preview_productKit_Sec4_Image"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="img_preview_productKit_Sec4_Image"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;"><small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small>
                                                                        </div>
                                                                        <input name="productKit_Sec4_Image[]"
                                                                            id="productKit_Sec4_Image" type="file"
                                                                            required class="form-control-file pt-2">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec4_Image_Alt"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 4 Imgae Alt <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec4_Image_Alt[]"
                                                                            id="productKit_Sec4_Image_Alt" placeholder=""
                                                                            type="text" class="form-control" required>
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec4_Image_Title"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 4 Imgae Title <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec4_Image_Title[]"
                                                                            id="productKit_Sec4_Image_Title"
                                                                            placeholder="" type="text"
                                                                            class="form-control" required>
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec4_Image_Desc"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 4 Imgae Desc <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec4_Image_Desc[]"
                                                                            id="productKit_Sec4_Image_Desc" placeholder=""
                                                                            type="text" class="form-control" required>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="item form-group">
                                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                                    for="course_sec_2_iconImageAlt">
                                                                </label>
                                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        id="add-section4">Add
                                                                        More Fields</button>
                                                                </div>
                                                            </div>
                                                        </fieldset>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec5_Heading"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 5 Heading <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec5_Heading"
                                                                    id="productKit_Sec5_Heading" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>
                                                                <h5>Replicate Link Section</h5>
                                                            </legend>

                                                            <div id="section5-wrapper">
                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec5__Youtube_links"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 5 Youtube Links <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec5__Youtube_links[]"
                                                                            id="productKit_Sec5__Youtube_links"
                                                                            placeholder="" type="text"
                                                                            class="form-control" required>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="item form-group">
                                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                                    for="course_sec_2_iconImageAlt">
                                                                </label>
                                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        id="add-section5">Add
                                                                        More Fields</button>
                                                                </div>
                                                            </div>
                                                        </fieldset>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sku"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sku <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sku" id="productKit_Sku"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Meta_Title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Title <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Meta_Title"
                                                                    id="productKit_Meta_Title" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Meta_Desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Desc <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Meta_Desc"
                                                                    id="productKit_Meta_Desc" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Meta_Keyword"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Keywords <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Meta_Keyword"
                                                                    id="productKit_Meta_Keyword" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="important-note text-center">
                                                            <strong>Important Note:</strong> Do not include the
                                                            <code>&lt;script&gt;</code> tag when uploading the schema.
                                                            The <code>&lt;script&gt;</code> tag is already provided.
                                                            Please upload only the main schema body within <code>{
                                                                }</code>.
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Schema"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Schema <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control" name="productKit_Schema" id="productKit_Schema" cols="30" rows="10"></textarea>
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
                                                            <label for="productKit_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Kit
                                                                Image</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_productKit_image"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_productKit_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="productKit_image" id="edit_productKit_image"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_image_alt"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Image Alt
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_image_alt"
                                                                    id="edit_productKit_image_alt" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Name
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Name" id="edit_productKit_Name"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_mrp"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Offer Price
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_mrp" id="edit_productKit_mrp"
                                                                    placeholder="" type="number" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_price"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit MRP Price
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_price" id="edit_productKit_price"
                                                                    placeholder="" type="number" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_stock_qty"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Stock Quantity
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_stock_qty"
                                                                    id="edit_productKit_stock_qty" placeholder=""
                                                                    type="number" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Short_Desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Short Desc
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="productKit_Short_Desc" id="edit_productKit_Short_Desc" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Stock_Status"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Stock Status</label>
                                                            <div class="col-sm-9">
                                                                <select name="productKit_Stock_Status"
                                                                    id="edit_productKit_Stock_Status"
                                                                    class="form-control">
                                                                    <option value="" selected disabled>Select Stock
                                                                        Status</option>
                                                                    <option value="1">Stock
                                                                    <option>
                                                                    <option value="2">Out Of Stock
                                                                    <option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Discount_Desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Kit Discount Tagline
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Discount_Desc"
                                                                    id="edit_productKit_Discount_Desc" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec1_Heading"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 1 Heading
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec1_Heading"
                                                                    id="edit_productKit_Sec1_Heading" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>
                                                                <h5>Replicate Section 1</h5>
                                                            </legend>

                                                            <div id="edit_section1-wrapper">

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec1_Image"
                                                                        class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                        1
                                                                        Image</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_productKit_Sec1_Image"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_productKit_Sec1_Image"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;"><small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small>
                                                                        </div>
                                                                        <input name="productKit_Sec1_Image[]"
                                                                            id="edit_productKit_Sec1_Image" type="file"
                                                                            class="form-control-file pt-2">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec1_Image_Alt"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 1 Imgae Alt
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec1_Image_Alt[]"
                                                                            id="edit_productKit_Sec1_Image_Alt"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec1_Image_Title"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 1 Imgae Title
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec1_Image_Title[]"
                                                                            id="edit_productKit_Sec1_Image_Title"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- <div class="item form-group">
                                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                                    for="course_sec_2_iconImageAlt">
                                                                </label>
                                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        id="edit_add-section1">Add
                                                                        More Fields</button>
                                                                </div>
                                                            </div> --}}
                                                        </fieldset>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec2_Heading"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 2 Heading
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec2_Heading"
                                                                    id="edit_productKit_Sec2_Heading" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>
                                                                <h5>Replicate Section 2</h5>
                                                            </legend>

                                                            <div id="edit_section2-wrapper">
                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec2_Image"
                                                                        class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                        2
                                                                        Image</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_productKit_Sec2_Image"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_productKit_Sec2_Image"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;"><small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small>
                                                                        </div>
                                                                        <input name="productKit_Sec2_Image[]"
                                                                            id="edit_productKit_Sec2_Image" type="file"
                                                                            class="form-control-file pt-2">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec2_Image_Alt"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 2 Imgae Alt
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec2_Image_Alt[]"
                                                                            id="edit_productKit_Sec2_Image_Alt"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec2_Image_Title"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 2 Imgae Title
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec2_Image_Title[]"
                                                                            id="edit_productKit_Sec2_Image_Title"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- 
                                                            <div class="item form-group">
                                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                                    for="course_sec_2_iconImageAlt">
                                                                </label>
                                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        id="edit_add-section2">Add
                                                                        More Fields</button>
                                                                </div>
                                                            </div> --}}
                                                        </fieldset>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec3_Heading"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 3 Heading
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec3_Heading"
                                                                    id="edit_productKit_Sec3_Heading" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec3_Desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 3 Description
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec3_Desc"
                                                                    id="edit_productKit_Sec3_Desc" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>
                                                                <h5>Replicate Section 3</h5>
                                                            </legend>

                                                            <div id="edit_section3-wrapper">

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec3_Image"
                                                                        class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                        3
                                                                        Image</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_productKit_Sec3_Image"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_productKit_Sec3_Image"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;"><small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small>
                                                                        </div>
                                                                        <input name="productKit_Sec3_Image[]"
                                                                            id="edit_productKit_Sec3_Image" type="file"
                                                                            class="form-control-file pt-2">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec3_Image_Alt"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 3 Imgae Alt
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec3_Image_Alt[]"
                                                                            id="edit_productKit_Sec3_Image_Alt"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec3_Image_Title"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 3 Imgae Title
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec3_Image_Title[]"
                                                                            id="edit_productKit_Sec3_Image_Title"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec3_Image_Desc"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 3 Imgae Desc
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec3_Image_Desc[]"
                                                                            id="edit_productKit_Sec3_Image_Desc"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- <div class="item form-group">
                                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                                    for="course_sec_2_iconImageAlt">
                                                                </label>
                                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        id="edit_add-section3">Add
                                                                        More Fields</button>
                                                                </div>
                                                            </div> --}}
                                                        </fieldset>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec4_Heading"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 4 Heading
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec4_Heading"
                                                                    id="edit_productKit_Sec4_Heading" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec4_Desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 4 Description
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec4_Desc"
                                                                    id="edit_productKit_Sec4_Desc" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>
                                                                <h5>Replicate Section 4</h5>
                                                            </legend>

                                                            <div id="edit_section4-wrapper">

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec4_Image"
                                                                        class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                        4
                                                                        Image</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_productKit_Sec4_Image"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_productKit_Sec4_Image"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;"><small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small>
                                                                        </div>
                                                                        <input name="productKit_Sec4_Image[]"
                                                                            id="edit_productKit_Sec4_Image" type="file"
                                                                            class="form-control-file pt-2">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec4_Image_Alt"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 4 Imgae Alt
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec4_Image_Alt[]"
                                                                            id="edit_productKit_Sec4_Image_Alt"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec4_Image_Title"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 4 Imgae Title
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec4_Image_Title[]"
                                                                            id="edit_productKit_Sec4_Image_Title"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec4_Image_Desc"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 4 Imgae Desc
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec4_Image_Desc[]"
                                                                            id="edit_productKit_Sec4_Image_Desc"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- <div class="item form-group">
                                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                                    for="course_sec_2_iconImageAlt">
                                                                </label>
                                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        id="edit_add-section4">Add
                                                                        More Fields</button>
                                                                </div>
                                                            </div> --}}
                                                        </fieldset>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sec5_Heading"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Section 5 Heading
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sec5_Heading"
                                                                    id="edit_productKit_Sec5_Heading" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>
                                                                <h5>Replicate Link Section</h5>
                                                            </legend>

                                                            <div id="edit_section5-wrapper">
                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec5__Youtube_links"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 5 Youtube Links
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec5__Youtube_links[]"
                                                                            id="edit_productKit_Sec5__Youtube_links"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- <div class="item form-group">
                                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                                    for="course_sec_2_iconImageAlt">
                                                                </label>
                                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        id="edit_add-section5">Add
                                                                        More Fields</button>
                                                                </div>
                                                            </div> --}}
                                                        </fieldset>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Sku"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sku
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Sku" id="edit_productKit_Sku"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Meta_Title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Title
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Meta_Title"
                                                                    id="edit_productKit_Meta_Title" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Meta_Desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Desc
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Meta_Desc"
                                                                    id="edit_productKit_Meta_Desc" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Meta_Keyword"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Keywords
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="productKit_Meta_Keyword"
                                                                    id="edit_productKit_Meta_Keyword" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="important-note text-center">
                                                            <strong>Important Note:</strong> Do not include the
                                                            <code>&lt;script&gt;</code> tag when uploading the schema.
                                                            The <code>&lt;script&gt;</code> tag is already provided.
                                                            Please upload only the main schema body within <code>{
                                                                }</code>.
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="productKit_Schema"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Schema
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control" name="productKit_Schema" id="edit_productKit_Schema" cols="30" rows="10"></textarea>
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
            $('#productKit_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_productKit_image').attr('src', e.target.result);
                    $('#preview_productKit_image').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_productKit_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_productKit_image').attr('src', e.target.result);
                    $('#edit_preview_productKit_image').show();
                };
                reader.readAsDataURL(file);
            });
        });
    </script>

    <script>
        document.getElementById('add-section1').addEventListener('click', function() {
            const faqWrapper = document.getElementById('section1-wrapper');

            // Create a container div for the new FAQ fields
            const newFaq = document.createElement('div');
            newFaq.classList.add('faq-item', 'py-3'); // Add spacing for better UI
            newFaq.innerHTML = `
<div class="position-relative row form-group">
                                                                    <label for="productKit_Sec1_Image"
                                                                        class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                        1
                                                                        Image <span class="label_astrisk">*</span></label>
                                                                    <div class="col-sm-9">
                                                                        <div id="preview_productKit_Sec1_Image"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="img_preview_productKit_Sec1_Image"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;"><small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small>
                                                                        </div>
                                                                        <input name="productKit_Sec1_Image[]"
                                                                            id="productKit_Sec1_Image" type="file" required
                                                                            class="form-control-file pt-2">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec1_Image_Alt"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 1 Imgae Alt <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec1_Image_Alt[]"
                                                                            id="productKit_Sec1_Image_Alt" placeholder=""
                                                                            type="text" class="form-control" required>
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="productKit_Sec1_Image_Title"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Section 1 Imgae Title <span
                                                                            class="label_astrisk">*</span>
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="productKit_Sec1_Image_Title[]"
                                                                            id="productKit_Sec1_Image_Title"
                                                                            placeholder="" type="text"
                                                                            class="form-control" required>
                                                                    </div>
                                                                </div>
    `;

            // Append the new FAQ fields to the wrapper
            faqWrapper.appendChild(newFaq);
        });
    </script>


    <script>
        document.getElementById('add-section2').addEventListener('click', function() {
            const faqWrapper = document.getElementById('section2-wrapper');

            // Create a container div for the new FAQ fields
            const newFaq = document.createElement('div');
            newFaq.classList.add('faq-item', 'py-3'); // Add spacing for better UI
            newFaq.innerHTML = `
<div class="position-relative row form-group">
                                                                <label for="productKit_Sec2_Image"
                                                                    class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                    2
                                                                    Image <span class="label_astrisk">*</span></label>
                                                                <div class="col-sm-9">
                                                                    <div id="preview_productKit_Sec2_Image"
                                                                        style="display: none;">
                                                                        <img src=""
                                                                            id="img_preview_productKit_Sec2_Image"
                                                                            alt="Uploaded Image"
                                                                            style="max-width: 100px; max-height: 100px;"><small
                                                                            class="form-text text-muted">500 x 500
                                                                            px</small>
                                                                    </div>
                                                                    <input name="productKit_Sec2_Image[]"
                                                                        id="productKit_Sec2_Image" type="file" required
                                                                        class="form-control-file pt-2">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="productKit_Sec2_Image_Alt"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Section 2 Imgae Alt <span
                                                                        class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="productKit_Sec2_Image_Alt[]"
                                                                        id="productKit_Sec2_Image_Alt" placeholder=""
                                                                        type="text" class="form-control" required>
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="productKit_Sec2_Image_Title"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Section 2 Imgae Title <span
                                                                        class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="productKit_Sec2_Image_Title[]"
                                                                        id="productKit_Sec2_Image_Title" placeholder=""
                                                                        type="text" class="form-control" required>
                                                                </div>
                                                            </div>
`;

            // Append the new FAQ fields to the wrapper
            faqWrapper.appendChild(newFaq);
        });
    </script>


    <script>
        document.getElementById('add-section3').addEventListener('click', function() {
            const faqWrapper = document.getElementById('section3-wrapper');

            // Create a container div for the new FAQ fields
            const newFaq = document.createElement('div');
            newFaq.classList.add('faq-item', 'py-3'); // Add spacing for better UI
            newFaq.innerHTML = `
<div class="position-relative row form-group">
                                                                <label for="productKit_Sec3_Image"
                                                                    class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                    3
                                                                    Image <span class="label_astrisk">*</span></label>
                                                                <div class="col-sm-9">
                                                                    <div id="preview_productKit_Sec3_Image"
                                                                        style="display: none;">
                                                                        <img src=""
                                                                            id="img_preview_productKit_Sec3_Image"
                                                                            alt="Uploaded Image"
                                                                            style="max-width: 100px; max-height: 100px;"><small
                                                                            class="form-text text-muted">500 x 500
                                                                            px</small>
                                                                    </div>
                                                                    <input name="productKit_Sec3_Image[]"
                                                                        id="productKit_Sec3_Image" type="file" required
                                                                        class="form-control-file pt-2">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="productKit_Sec3_Image_Alt"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Section 3 Imgae Alt <span
                                                                        class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="productKit_Sec3_Image_Alt[]"
                                                                        id="productKit_Sec3_Image_Alt" placeholder=""
                                                                        type="text" class="form-control" required>
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="productKit_Sec3_Image_Title"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Section 3 Imgae Title <span
                                                                        class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="productKit_Sec3_Image_Title[]"
                                                                        id="productKit_Sec3_Image_Title" placeholder=""
                                                                        type="text" class="form-control" required>
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="productKit_Sec3_Image_Desc"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Section 3 Imgae Desc <span
                                                                        class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="productKit_Sec3_Image_Desc[]"
                                                                        id="productKit_Sec3_Image_Desc" placeholder=""
                                                                        type="text" class="form-control" required>
                                                                </div>
                                                            </div>
`;

            // Append the new FAQ fields to the wrapper
            faqWrapper.appendChild(newFaq);
        });
    </script>

    <script>
        document.getElementById('add-section4').addEventListener('click', function() {
            const faqWrapper = document.getElementById('section4-wrapper');

            // Create a container div for the new FAQ fields
            const newFaq = document.createElement('div');
            newFaq.classList.add('faq-item', 'py-3'); // Add spacing for better UI
            newFaq.innerHTML = `
<div class="position-relative row form-group">
                                                                <label for="productKit_Sec4_Image"
                                                                    class="col-sm-3 col-form-label font-weight-bold ">Section
                                                                    4
                                                                    Image <span class="label_astrisk">*</span></label>
                                                                <div class="col-sm-9">
                                                                    <div id="preview_productKit_Sec4_Image"
                                                                        style="display: none;">
                                                                        <img src=""
                                                                            id="img_preview_productKit_Sec4_Image"
                                                                            alt="Uploaded Image"
                                                                            style="max-width: 100px; max-height: 100px;"><small
                                                                            class="form-text text-muted">500 x 500
                                                                            px</small>
                                                                    </div>
                                                                    <input name="productKit_Sec4_Image[]"
                                                                        id="productKit_Sec4_Image" type="file" required
                                                                        class="form-control-file pt-2">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="productKit_Sec4_Image_Alt"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Section 4 Imgae Alt <span
                                                                        class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="productKit_Sec4_Image_Alt[]"
                                                                        id="productKit_Sec4_Image_Alt" placeholder=""
                                                                        type="text" class="form-control" required>
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="productKit_Sec4_Image_Title"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Section 4 Imgae Title <span
                                                                        class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="productKit_Sec4_Image_Title[]"
                                                                        id="productKit_Sec4_Image_Title" placeholder=""
                                                                        type="text" class="form-control" required>
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="productKit_Sec4_Image_Desc"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Section 4 Imgae Desc <span
                                                                        class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="productKit_Sec4_Image_Desc[]"
                                                                        id="productKit_Sec4_Image_Desc" placeholder=""
                                                                        type="text" class="form-control" required>
                                                                </div>
                                                            </div>
`;

            // Append the new FAQ fields to the wrapper
            faqWrapper.appendChild(newFaq);
        });
    </script>


    <script>
        document.getElementById('add-section5').addEventListener('click', function() {
            const faqWrapper = document.getElementById('section5-wrapper');

            // Create a container div for the new FAQ fields
            const newFaq = document.createElement('div');
            newFaq.classList.add('faq-item', 'py-3'); // Add spacing for better UI
            newFaq.innerHTML = `
    <div id="section5-wrapper">
        <div class="position-relative row form-group">
            <label for="productKit_Sec5__Youtube_links"
                class="col-sm-3 col-form-label font-weight-bold">
                Section 5 Toutube Links <span
                    class="label_astrisk">*</span>
            </label>
            <div class="col-sm-9">
                <input name="productKit_Sec5__Youtube_links"
                    id="productKit_Sec5__Youtube_links"
                    placeholder="" type="text"
                    class="form-control" required>
            </div>
        </div>
    </div>
        `;

            // Append the new FAQ fields to the wrapper
            faqWrapper.appendChild(newFaq);
        });
    </script>



    <!-- ck editor -->

    <script type="importmap">
        {
                    "imports": {
                        "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/42.0.1/ckeditor5.js",
                        "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/42.0.1/"
                    }
        }
    </script>

    <script type="module">
        import {
            ClassicEditor,
            Essentials,
            Bold,
            Italic,
            Font,
            FontSize,
            FontFamily,
            FontColor,
            FontBackgroundColor,
            Underline,
            Strikethrough,
            Superscript,
            Subscript,
            Paragraph,
            Highlight,
            Code,
            Alignment,
            Indent,
            Link,
            BlockQuote,
            Table,
            TableToolbar,
            Image,
            ImageToolbar,
            ImageCaption,
            ImageStyle,
            ImageUpload,
            Base64UploadAdapter,
            SimpleUploadAdapter, // Add the SimpleUploadAdapter plugin
            ImageResize,
            List,
            MediaEmbed,
            PasteFromOffice,
            Heading,
            Autoformat,
            TodoList
        } from 'ckeditor5';

        var editors = document.querySelectorAll('.ck_editor');

        var config = {
            plugins: [
                Essentials,
                Bold,
                Italic,
                Font,
                FontSize,
                FontFamily,
                FontColor,
                FontBackgroundColor,
                Underline,
                Strikethrough,
                Superscript,
                Subscript,
                Paragraph,
                Highlight,
                Code,
                Alignment,
                Indent,
                Link,
                BlockQuote,
                Table,
                TableToolbar,
                Image,
                ImageToolbar,
                ImageCaption,
                ImageStyle,
                Base64UploadAdapter,
                ImageUpload,
                ImageResize,
                List,
                MediaEmbed,
                PasteFromOffice,
                Heading,
                Autoformat,
                TodoList
            ],
            heading: {
                options: [{
                        model: 'paragraph',
                        title: 'Paragraph',
                        class: 'ck-heading_paragraph'
                    },
                    {
                        model: 'heading1',
                        view: 'h1',
                        title: 'Heading 1',
                        class: 'ck-heading_heading1'
                    },
                    {
                        model: 'heading2',
                        view: 'h2',
                        title: 'Heading 2',
                        class: 'ck-heading_heading2'
                    },
                    {
                        model: 'heading3',
                        view: 'h3',
                        title: 'Heading 3',
                        class: 'ck-heading_heading3'
                    },
                    {
                        model: 'heading4',
                        view: 'h4',
                        title: 'Heading 4',
                        class: 'ck-heading_heading4'
                    },
                    {
                        model: 'heading5',
                        view: 'h5',
                        title: 'Heading 5',
                        class: 'ck-heading_heading5'
                    },
                    {
                        model: 'heading6',
                        view: 'h6',
                        title: 'Heading 6',
                        class: 'ck-heading_heading6'
                    }
                ]
            },
            toolbar: {
                items: [
                    'undo', 'redo', '|',
                    'bold', 'italic', 'underline', 'strikethrough',
                    '|',
                    'fontSize', 'fontFamily', 'fontColor',
                    'fontBackgroundColor', '|',
                    'superscript', 'subscript', '|',
                    'highlight', '|',
                    'code', '|',
                    'alignment', '|',
                    'indent', 'outdent', '|',
                    'link', '|',
                    'paragraph', '|',
                    'blockQuote', '|',
                    'insertTable', '|',
                    'imageUpload', '|',
                    'mediaEmbed', '|',
                    'bulletedList', 'numberedList', 'todoList', '|',
                    'heading'
                ],
                shouldNotGroupWhenFull: true,
                viewportTopOffset: 100 // 
            }
        };
        editors.forEach(element => {

            ClassicEditor
                .create(element, config)

        });

        $(document).ready(function() {

            $(document).on('click', '.edit_btn_tab', function() {
                var productID = $(this).attr('data-product-id');
                $('.list').removeClass('active');
                $('.edit').addClass('active');
                $('.edit').show();

                console.log(productID);
                var url = "{{ route('admin.fetchProductKitPanel', ':productID') }}";
                url = url.replace(':productID', productID);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_productKit_image_alt').val(editData.productKit_image_alt);
                        $('#edit_productKit_Name').val(editData.productKit_Name);

                        $('#edit_productKit_mrp').val(editData.productKit_mrp);
                        $('#edit_productKit_price').val(editData.productKit_price);
                        $('#edit_productKit_stock_qty').val(editData.productKit_stock_qty);

                        $('#edit_productKit_Stock_Status').val(editData
                            .productKit_Stock_Status);
                        $('#edit_productKit_Sec1_Heading').val(editData
                            .productKit_Sec1_Heading);
                        $('#edit_productKit_Sec2_Heading').val(editData
                            .productKit_Sec2_Heading);
                        $('#edit_productKit_Sec3_Heading').val(editData
                            .productKit_Sec3_Heading);
                        $('#edit_productKit_Sec3_Desc').val(editData.productKit_Sec3_Desc);
                        $('#edit_productKit_Sec4_Heading').val(editData
                            .productKit_Sec4_Heading);
                        $('#edit_productKit_Sec4_Desc').val(editData.productKit_Sec4_Desc);
                        $('#edit_productKit_Sec5_Heading').val(editData
                            .productKit_Sec5_Heading);
                        $('#edit_productKit_Sku').val(editData.productKit_Sku);
                        $('#edit_productKit_Meta_Title').val(editData.productKit_Meta_Title);
                        $('#edit_productKit_Meta_Desc').val(editData.productKit_Meta_Desc);
                        $('#edit_productKit_Meta_Keyword').val(editData
                            .productKit_Meta_Keyword);

                        $('#edit_course_category_id').val(editData.course_category_id);
                        $('#edit_course_subcategory_id').val(editData.course_subcategory_id);
                        $('#edit_course_short_description').val(editData
                            .course_short_description);
                        $('#edit_productKit_Discount_Desc').val(editData
                            .productKit_Discount_Desc);

                        $('#edit_img_preview_productKit_image').attr('src', editData
                            .productKit_image);
                        $("#edit_preview_productKit_image").show();


                        renderDynamicContent($('#edit_section1-wrapper'), JSON.parse(editData
                            .productKit_Sec1_Body));
                        renderDynamicContent($('#edit_section2-wrapper'), JSON.parse(editData
                            .productKit_Sec2_Body));
                        renderDynamicContent($('#edit_section3-wrapper'), JSON.parse(editData
                            .productKit_Sec3_Body));
                        renderDynamicContent($('#edit_section4-wrapper'), JSON.parse(editData
                            .productKit_Sec4_Body));
                        renderDynamicContent($('#edit_section5-wrapper'), JSON.parse(editData
                            .productKit_Sec5__Youtube_links));



                        ClassicEditor
                            .create(document.querySelector('#edit_productKit_Short_Desc'),
                                config)
                            .then(editor => {
                                editor.setData(editData.productKit_Short_Desc);
                            });

                        $('#productEditForm').attr('action',
                            "{{ route('admin.updateProductKitPanel', '') }}/" +
                            productID);

                    },
                    error: function(xhr, status, error) {
                        console.log('Some error occurred:', error);
                    }

                });
            });


            function renderDynamicContent(container, data) {
                if (!container || container.length === 0) {
                    console.error("Error: Container not found!");
                    return;
                }

                let existingHtml = container.html();

                let modifiedContent = $('<div>').html(existingHtml);

                container.empty();
                console.log("Parsed Data:", data);

                // 1. Appding container data.length times.
                data.forEach((content) => {
                    // console.log('Appending Existing Containers...')
                    container.append(existingHtml);
                });

                // 2. Replacing ids
                data.forEach((content) => {
                    let keys = Object.keys(content);
                    keys.forEach((key) => {
                        let idx = 1;
                        let element = container.find(`#edit_${key}`).attr('id');
                        // console.log('Multiple Edit Elements',document.querySelectorAll(`#${element}`))
                        document.querySelectorAll(`#${element}`).forEach((item) => {
                            item.setAttribute('id', `${element}_${idx}`);
                            // $(this).attr('id',`${element}_${idx}`);
                            idx++;
                        })
                    });
                });

                // console.log('Ids have been replaced...')

                // 3. Accsing unique ids to set value.
                data.forEach((content, idx) => {
                    console.log('Fetching ids to set values..;')
                    let keys = Object.keys(content);

                    keys.forEach((key, index) => {
                        console.log("Key: ", key);
                        let element = container.find(`#edit_${key}_${idx+1}`);

                        console.log("element: ", element);

                        if (element.length) {
                            if (element.attr('type') === 'file' && content[key]) {
                                element.eq(0).attr('src', content[key]);
                            } else {
                                element.eq(0).val(content[key]);
                            }
                        }

                    });

                });

            }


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
                    url: "{{ route('admin.updateProductKitStatusPanel', ':productID') }}"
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
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 3000); // Disappears after 3 seconds
    </script>
@endsection
