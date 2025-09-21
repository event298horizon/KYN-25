@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .select2-container {
            width: 100% !important;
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
                                        Manage Products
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
                                                            @foreach ($ProductList as $categories)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $categories->wp_id }}</td>
                                                                    <td>
                                                                        <img src="{{ $categories->wp_images }}"
                                                                            width="25" height="25"
                                                                            alt="Category Image">
                                                                    </td>
                                                                    <td>{{ $categories->wp_name }}</td>
                                                                    <td>{{ date('d-M-Y', (int) $categories->wp_createdAt) }}
                                                                    </td>
                                                                    <td>
                                                                        @if ($categories->wp_status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($categories->wp_status == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-product-id="{{ $categories->wp_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="productUpdateStatusBtn statusGreenBtn btn rounded {{ $categories->wp_status == 1 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->wp_id }}"
                                                                            data-product-status="0">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="productUpdateStatusBtn statusRedBtn btn rounded {{ $categories->wp_status == 0 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->wp_id }}"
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
                                                <form method="POST" action="{{ route('admin.addProductPanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_category_id"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Category
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_category_id" id="wp_category_ids"
                                                                    class="form-control" required>
                                                                    @foreach ($categoryList as $item)
                                                                        <option value="{{ $item->wpc_id }}"
                                                                            id="PickCategoryid"
                                                                            data-category-id="{{ $item->wpc_id }}">
                                                                            {{ $item->wpc_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_sub_category_id"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Sub-Category
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_sub_category_id" id="wp_sub_category_id"
                                                                    class="form-control" required>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wp_images" style="display: none;">
                                                                    <img src="" id="img_preview_wp_images"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images" id="wp_images" type="file"
                                                                    class="form-control-file pt-2" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image Arabic </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wp_images_arabic" style="display: none;">
                                                                    <img src="" id="img_preview_wp_images_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images_arabic" id="wp_images_arabic"
                                                                    required type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images2"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image2 </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wp_images2" style="display: none;">
                                                                    <img src="" id="img_preview_wp_images2"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images2" id="wp_images2" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images3"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image3 </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wp_images3" style="display: none;">
                                                                    <img src="" id="img_preview_wp_images3"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images3" id="wp_images3" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images4"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image4 </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wp_images4" style="display: none;">
                                                                    <img src="" id="img_preview_wp_images4"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images4" id="wp_images4" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images5"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image5 </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wp_images5" style="display: none;">
                                                                    <img src="" id="img_preview_wp_images5"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images5" id="wp_images5" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Product Name <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_name" id="wp_name" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_name_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Product Name Arabic<span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_name_arabic" id="wp_name_arabic"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_short_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Short-Description <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_short_desc" id="wp_short_desc"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_short_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Short-Description Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_short_desc_arabic"
                                                                    id="wp_short_desc_arabic" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_price"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Product Price <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_price" id="wp_price" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_offred_price"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Product Offered Price <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_offred_price" id="wp_offred_price"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_tagline"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Parcel Detail <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <div class="row my-3">
                                                                    <!-- Length -->
                                                                    <label for="length"
                                                                        class="col col-form-label">Length</label>
                                                                    <div class="col">
                                                                        <input name="wp_lenght" id="length"
                                                                            type="text" class="form-control"
                                                                            value="" required>
                                                                    </div>
                                                                    <!-- Width -->
                                                                    <label for="width"
                                                                        class="col col-form-label">Width</label>
                                                                    <div class="col">
                                                                        <input name="wp_width" id="width"
                                                                            type="text" class="form-control"
                                                                            value="" required>
                                                                    </div>
                                                                    <!-- Height -->
                                                                    <label for="height"
                                                                        class="col col-form-label">Height</label>
                                                                    <div class="col">
                                                                        <input name="wp_height" id="height"
                                                                            type="text" class="form-control"
                                                                            value="" required>
                                                                    </div>
                                                                </div>

                                                                <div class="row my-3">
                                                                    <!-- Distance Unit -->
                                                                    <label for="distance_unit"
                                                                        class="col col-form-label">Unit</label>
                                                                    <div class="col">
                                                                        <input name="wp_unit" id="distance_unit"
                                                                            type="text" class="form-control"
                                                                            value="" required>
                                                                    </div>
                                                                    <!-- Weight -->
                                                                    <label for="weight"
                                                                        class="col col-form-label">Weight</label>
                                                                    <div class="col">
                                                                        <input name="wp_weight" id="weight"
                                                                            type="text" class="form-control"
                                                                            value="" required>
                                                                    </div>
                                                                    <!-- Mass Unit -->
                                                                    <label for="mass_unit" class="col col-form-label">Mass
                                                                        Unit</label>
                                                                    <div class="col">
                                                                        <select name="wp_mass" id="mass_unit"
                                                                            class="form-control" required>
                                                                            <option value="">Select Unit</option>
                                                                            <option value="mg">Milligram (mg)</option>
                                                                            <option value="g">Gram (g)</option>
                                                                            <option value="kg">Kilogram (kg)</option>
                                                                            <option value="oz">Ounce (oz)</option>
                                                                            <option value="lb">Pound (lb)</option>
                                                                            <option value="ton">Ton (ton)</option>
                                                                        </select>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_tagline"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Tag-Line <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_tagline" id="wp_tagline" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_tagline_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Tag-Line Arabic <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_tagline_arabic" id="wp_tagline_arabic"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_coupon_id"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Coupons
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_coupon_id" id="wp_coupon_id"
                                                                    class="form-control">
                                                                    <option value="">Select Coupon</option>
                                                                    @foreach ($CouponList as $item)
                                                                        <option value="{{ $item->wpc_coupon_id }}">
                                                                            {{ $item->wpc_coupon_name }} - Discount Amount
                                                                            {{ $item->wpc_coupon_discount_amt }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_ingredient_id"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Ingredients
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_ingredient_id[]" id="wp_ingredient_id"
                                                                    class="form-control wp_ingredient_id" multiple>
                                                                    @foreach ($IngredientList as $item)
                                                                        <option value="{{ $item->wpi_id }}">
                                                                            {{ $item->wpi_name }} </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Description
                                                                Image 1 </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wp_desc1_image" style="display: none;">
                                                                    <img src="" id="img_preview_wp_desc1_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_desc1_image" id="wp_desc1_image" required
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_image_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Description
                                                                Image 1 Arabic </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wp_desc1_image_arabic"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="img_preview_wp_desc1_image_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_desc1_image_arabic"
                                                                    id="wp_desc1_image_arabic" type="file" required
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description 1 Title <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_desc1_title" id="wp_desc1_title"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_title_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description 1 Title Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_desc1_title_arabic"
                                                                    id="wp_desc1_title_arabic" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Content Description 1 <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="wp_desc1_desc" id="wp_desc1_desc" cols="30" rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Content Description 1 Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="wp_desc1_desc_arabic" id="wp_desc1_desc_arabic" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Description
                                                                Image 2 </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wp_desc2_image" style="display: none;">
                                                                    <img src="" id="img_preview_wp_desc2_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_desc2_image" id="wp_desc2_image" required
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_image_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Description
                                                                Image 2 Arabic </label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_wp_desc2_image_arabic"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="img_preview_wp_desc2_image_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_desc2_image_arabic"
                                                                    id="wp_desc2_image_arabic" type="file" required
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description 2 Title <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_desc2_title" id="wp_desc2_title"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_title_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description 2 Title Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_desc2_title_arabic"
                                                                    id="wp_desc2_title_arabic" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Content Description 2 <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="wp_desc2_desc" id="wp_desc2_desc" cols="30" rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Content Description 2 Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="wp_desc2_desc_arabic" id="wp_desc2_desc_arabic" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_gender"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Gender
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_gender" id="wp_gender" required
                                                                    class="form-control">
                                                                    <option value="">Select Gender</option>
                                                                    @foreach ($SelectGender as $gender)
                                                                        <option value="{{ $gender->wg_id }}"
                                                                            id="PickCategoryid">
                                                                            {{ $gender->wg_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_product_type"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Product Type <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_product_type" id="wp_product_type"
                                                                    required class="form-control">
                                                                    <option value="">Select Product Type</option>
                                                                    <option value="1">Single Product</option>
                                                                    <option value="2">Combo Product</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_sku"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Product Sku <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_sku" id="wp_sku" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_meta_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Title <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_meta_title" id="wp_meta_title"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_meta_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Description <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_meta_desc" id="wp_meta_desc"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_meta_keyword"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Keyword <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_meta_keyword" id="wp_meta_keyword"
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
                                                            <label for="wp_category_id"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Category
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_category_id" id="edit_wp_category_id"
                                                                    class="form-control">
                                                                    @foreach ($categoryList as $item)
                                                                        <option value="{{ $item->wpc_id }}"
                                                                            id="PickCategoryid"
                                                                            data-category-id="{{ $item->wpc_id }}">
                                                                            {{ $item->wpc_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_sub_category_id"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Sub-Category
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_sub_category_id"
                                                                    id="edit_wp_sub_category_id" class="form-control">
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wp_images" style="display: none;">
                                                                    <img src="" id="edit_img_preview_wp_images"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images" id="edit_wp_images"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image Arabic </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wp_images_arabic"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_wp_images_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images_arabic" id="edit_wp_images_arabic"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images2"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image2 </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wp_images2" style="display: none;">
                                                                    <img src="" id="edit_img_preview_wp_images2"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images2" id="edit_wp_images2"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images3"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image3 </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wp_images3" style="display: none;">
                                                                    <img src="" id="edit_img_preview_wp_images3"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images3" id="edit_wp_images3"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images4"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image4 </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wp_images4" style="display: none;">
                                                                    <img src="" id="edit_img_preview_wp_images4"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images4" id="edit_wp_images4"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_images5"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Product
                                                                Image5 </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wp_images5" style="display: none;">
                                                                    <img src="" id="edit_img_preview_wp_images5"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="wp_images5" id="edit_wp_images5"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>



                                                        <div class="position-relative row form-group">
                                                            <label for="wp_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Product Name
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_name" id="edit_wp_name" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_name_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Product Name Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_name_arabic" id="edit_wp_name_arabic"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_short_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Short-Description
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_short_desc" id="edit_wp_short_desc"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_short_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Short-Description Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_short_desc_arabic"
                                                                    id="edit_wp_short_desc_arabic" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_price"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Product Price
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_price" id="edit_wp_price" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_offred_price"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Product Offred Price
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_offred_price" id="edit_wp_offred_price"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_tagline"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Parcel Detail 
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <div class="row my-3">
                                                                    <!-- Length -->
                                                                    <label for="length"
                                                                        class="col col-form-label">Length</label>
                                                                    <div class="col">
                                                                        <input name="wp_lenght" id="edit_wp_lenght"
                                                                            type="text" class="form-control"
                                                                            value="">
                                                                    </div>
                                                                    <!-- Width -->
                                                                    <label for="width"
                                                                        class="col col-form-label">Width</label>
                                                                    <div class="col">
                                                                        <input name="wp_width" id="edit_wp_width"
                                                                            type="text" class="form-control"
                                                                            value="">
                                                                    </div>
                                                                    <!-- Height -->
                                                                    <label for="height"
                                                                        class="col col-form-label">Height</label>
                                                                    <div class="col">
                                                                        <input name="wp_height" id="edit_wp_height"
                                                                            type="text" class="form-control"
                                                                            value="">
                                                                    </div>
                                                                </div>

                                                                <div class="row my-3">
                                                                    <!-- Distance Unit -->
                                                                    <label for="distance_unit"
                                                                        class="col col-form-label">Unit</label>
                                                                    <div class="col">
                                                                        <input name="wp_unit" id="edit_wp_unit"
                                                                            type="text" class="form-control"
                                                                            value="">
                                                                    </div>
                                                                    <!-- Weight -->
                                                                    <label for="weight"
                                                                        class="col col-form-label">Weight</label>
                                                                    <div class="col">
                                                                        <input name="wp_weight" id="edit_wp_weight"
                                                                            type="text" class="form-control"
                                                                            value="">
                                                                    </div>
                                                                    <!-- Mass Unit -->
                                                                    <label for="mass_unit" class="col col-form-label">Mass
                                                                        Unit</label>
                                                                    <div class="col">
                                                                        <select name="wp_mass" id="edit_wp_mass"
                                                                            class="form-control">
                                                                            <option value="">Select Unit</option>
                                                                            <option value="mg">Milligram (mg)</option>
                                                                            <option value="g">Gram (g)</option>
                                                                            <option value="kg">Kilogram (kg)</option>
                                                                            <option value="oz">Ounce (oz)</option>
                                                                            <option value="lb">Pound (lb)</option>
                                                                            <option value="ton">Ton (ton)</option>
                                                                        </select>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_tagline"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Tag-Line
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_tagline" id="edit_wp_tagline"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_tagline_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Tag-Line Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_tagline_arabic"
                                                                    id="edit_wp_tagline_arabic" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_coupon_id"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Coupons
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_coupon_id" id="edit_wp_coupon_id"
                                                                    class="form-control">
                                                                    @foreach ($CouponList as $item)
                                                                        <option value="{{ $item->wpc_coupon_id }}">
                                                                            {{ $item->wpc_coupon_name }} - Discount Amount
                                                                            {{ $item->wpc_coupon_discount_amt }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_ingredient_id"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Ingredients
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_ingredient_id" id="edit_wp_ingredient_id"
                                                                    class="form-control wp_ingredient_id" multiple>
                                                                    @foreach ($IngredientList as $item)
                                                                        <option value="{{ $item->wpi_id }}">
                                                                            {{ $item->wpi_name }} </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Description
                                                                Image 1 </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wp_desc1_image"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_wp_desc1_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;">
                                                                </div>
                                                                <input name="wp_desc1_image" id="edit_wp_desc1_image"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_image_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Description
                                                                Image 1 Arabic </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wp_desc1_image_arabic"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_wp_desc1_image_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;">
                                                                </div>
                                                                <input name="wp_desc1_image_arabic"
                                                                    id="edit_wp_desc1_image_arabic" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description 1 Title
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_desc1_title" id="edit_wp_desc1_title"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_title_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description 1 Title Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_desc1_title_arabic"
                                                                    id="edit_wp_desc1_title_arabic" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Content Description 1
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="wp_desc1_desc" id="edit_wp_desc1_desc" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc1_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Content Description 1 Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="wp_desc1_desc_arabic" id="edit_wp_desc1_desc_arabic" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Description
                                                                Image 2 </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wp_desc2_image"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_wp_desc2_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;">
                                                                </div>
                                                                <input name="wp_desc2_image" id="edit_wp_desc2_image"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_image_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Description
                                                                Image 2 Arabic </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_wp_desc2_image_arabic"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_wp_desc2_image_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;">
                                                                </div>
                                                                <input name="wp_desc2_image_arabic"
                                                                    id="edit_wp_desc2_image_arabic" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description 2 Title
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_desc2_title" id="edit_wp_desc2_title"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_title_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Description 2 Title Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_desc2_title_arabic"
                                                                    id="edit_wp_desc2_title_arabic" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Content Description 2
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="wp_desc2_desc" id="edit_wp_desc2_desc" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_desc2_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Content Description 2 Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="wp_desc2_desc_arabic" id="edit_wp_desc2_desc_arabic" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_gender"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Gender
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_gender" id="edit_wp_gender"
                                                                    class="form-control">
                                                                    <option value="">Select Gender</option>
                                                                    @foreach ($SelectGender as $gender)
                                                                        <option value="{{ $gender->wg_id }}"
                                                                            id="PickCategoryid">
                                                                            {{ $gender->wg_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_product_type"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Product Type
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="wp_product_type" id="edit_wp_product_type"
                                                                    class="form-control">
                                                                    <option value="">Select Product Type</option>
                                                                    <option value="1">Single Product</option>
                                                                    <option value="2">Combo Product</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_sku"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Product Sku
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_sku" id="edit_wp_sku" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_meta_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Title
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_meta_title" id="edit_wp_meta_title"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_meta_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Description
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_meta_desc" id="edit_wp_meta_desc"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="wp_meta_keyword"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Keyword
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="wp_meta_keyword" id="edit_wp_meta_keyword"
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js" defer></script>

    <script>
        $(document).ready(function() {
            $(".wp_ingredient_id").select2({
                placeholder: "Select Categories",
                allowClear: true
            });
        });
    </script>


    <script>
        $(document).ready(function() {

            $('#wp_images').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wp_images').attr('src', e.target.result);
                    $('#preview_wp_images').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_wp_images').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wp_images').attr('src', e.target.result);
                    $('#edit_preview_wp_images').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wp_images2').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wp_images2').attr('src', e.target.result);
                    $('#preview_wp_images2').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_wp_images2').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wp_images2').attr('src', e.target.result);
                    $('#edit_preview_wp_images2').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wp_images3').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wp_images3').attr('src', e.target.result);
                    $('#preview_wp_images3').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_wp_images3').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wp_images3').attr('src', e.target.result);
                    $('#edit_preview_wp_images3').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wp_images4').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wp_images4').attr('src', e.target.result);
                    $('#preview_wp_images4').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_wp_images4').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wp_images4').attr('src', e.target.result);
                    $('#edit_preview_wp_images4').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wp_images5').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wp_images5').attr('src', e.target.result);
                    $('#preview_wp_images5').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_wp_images5').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wp_images5').attr('src', e.target.result);
                    $('#edit_preview_wp_images5').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wp_images_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wp_images_arabic').attr('src', e.target.result);
                    $('#preview_wp_images_arabic').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_wp_images_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wp_images_arabic').attr('src', e.target.result);
                    $('#edit_preview_wp_images_arabic').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wp_desc1_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wp_desc1_image').attr('src', e.target.result);
                    $('#preview_wp_desc1_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_wp_desc1_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wp_desc1_image').attr('src', e.target.result);
                    $('#edit_preview_wp_desc1_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wp_desc1_image_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wp_desc1_image_arabic').attr('src', e.target.result);
                    $('#preview_wp_desc1_image_arabic').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_wp_desc1_image_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wp_desc1_image_arabic').attr('src', e.target.result);
                    $('#edit_preview_wp_desc1_image_arabic').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wp_desc2_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wp_desc2_image').attr('src', e.target.result);
                    $('#preview_wp_desc2_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_wp_desc2_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wp_desc2_image').attr('src', e.target.result);
                    $('#edit_preview_wp_desc2_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#wp_desc2_image_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_wp_desc2_image_arabic').attr('src', e.target.result);
                    $('#preview_wp_desc2_image_arabic').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_wp_desc2_image_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_wp_desc2_image_arabic').attr('src', e.target.result);
                    $('#edit_preview_wp_desc2_image_arabic').show();
                };
                reader.readAsDataURL(file);
            });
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

        editors.forEach(element => {

            ClassicEditor
                .create(element, {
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
                })

        });


        $(document).ready(function() {

            $(document).on('click', '.edit_btn_tab', function() {
                var productID = $(this).attr('data-product-id');
                $('.list').removeClass('active');
                $('.edit').addClass('active');
                $('.edit').show();

                var categoryId,
                    subCategoryId;

                console.log(productID);
                var url = "{{ route('admin.fetchProductPanel', ':productID') }}";
                url = url.replace(':productID', productID);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);



                        $('#edit_wp_category_id').val(editData.wp_category_id);

                        categoryId = editData.wp_category_id;
                        subCategoryId = editData.wp_sub_category_id;

                        let fetchSubCategory =
                            "{{ route('admin.adminFetchSubCategoryforProductCourse', ':id') }}";
                        fetchSubCategory = fetchSubCategory.replace(':id', categoryId);

                        subCategoryOption(fetchSubCategory, subCategoryId);


                        $('#edit_wp_lenght').val(editData.wp_lenght);
                        $('#edit_wp_width').val(editData.wp_width);
                        $('#edit_wp_height').val(editData.wp_height);
                        $('#edit_wp_unit').val(editData.wp_unit);
                        $('#edit_wp_weight').val(editData.wp_weight);
                        $('#edit_wp_mass').val(editData.wp_mass);


                        $('#edit_wp_name').val(editData.wp_name);
                        $('#edit_wp_name_arabic').val(editData.wp_name_arabic);
                        $('#edit_wp_short_desc').val(editData.wp_short_desc);
                        $('#edit_wp_short_desc_arabic').val(editData.wp_short_desc_arabic);
                        $('#edit_wp_price').val(editData.wp_price);
                        $('#edit_wp_offred_price').val(editData.wp_offred_price);
                        $('#edit_wp_tagline').val(editData.wp_tagline);
                        $('#edit_wp_tagline_arabic').val(editData.wp_tagline_arabic);
                        $('#edit_wp_coupon_id').val(editData.wp_coupon_id);
                        $('#edit_wp_ingredient_id').val(editData.wp_ingredient_id);
                        // $('#edit_wp_ingredient_id').val(editData.wp_ingredient_id.split(',')).trigger('change');
                        $('#edit_wp_desc1_title').val(editData.wp_desc1_title);
                        $('#edit_wp_desc1_title_arabic').val(editData.wp_desc1_title_arabic);
                        $('#edit_wp_desc2_title').val(editData.wp_desc2_title);
                        $('#edit_wp_desc2_title_arabic').val(editData.wp_desc2_title_arabic);
                        $('#edit_wp_gender').val(editData.wp_gender);
                        $('#edit_wp_sku').val(editData.wp_sku);
                        $('#edit_wp_meta_title').val(editData.wp_meta_title);
                        $('#edit_wp_meta_desc').val(editData.wp_meta_desc);
                        $('#edit_wp_meta_keyword').val(editData.wp_meta_keyword);
                        $('#edit_wp_product_type').val(editData.wp_product_type);

                        $('#edit_img_preview_wp_images').attr('src', editData
                            .wp_images);
                        $("#edit_preview_wp_images").show();


                        $('#edit_img_preview_wp_images2').attr('src', editData
                            .wp_images2);
                        $("#edit_preview_wp_images2").show();

                        $('#edit_img_preview_wp_images3').attr('src', editData
                            .wp_images3);
                        $("#edit_preview_wp_images3").show();

                        $('#edit_img_preview_wp_images4').attr('src', editData
                            .wp_images4);
                        $("#edit_preview_wp_images4").show();

                        $('#edit_img_preview_wp_images5').attr('src', editData
                            .wp_images5);
                        $("#edit_preview_wp_images5").show();



                        $('#edit_img_preview_wp_images_arabic').attr('src', editData
                            .wp_images_arabic);
                        $("#edit_preview_wp_images_arabic").show();


                        $('#edit_img_preview_wp_desc1_image').attr('src', editData
                            .wp_desc1_image);
                        $("#edit_preview_wp_desc1_image").show();

                        $('#edit_img_preview_wp_desc1_image_arabic').attr('src', editData
                            .wp_desc1_image_arabic);
                        $("#edit_preview_wp_desc1_image_arabic").show();


                        $('#edit_img_preview_wp_desc2_image').attr('src', editData
                            .wp_desc2_image);
                        $("#edit_preview_wp_desc2_image").show();

                        $('#edit_img_preview_wp_desc2_image_arabic').attr('src', editData
                            .wp_desc2_image_arabic);
                        $("#edit_preview_wp_desc2_image_arabic").show();

                        ClassicEditor
                            .create(document.querySelector('#edit_wp_desc1_desc'), {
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
                                    ImageUpload,
                                    ImageStyle,
                                    ImageResize,
                                    List,
                                    MediaEmbed,
                                    PasteFromOffice,
                                    Heading,
                                    Autoformat,
                                    TodoList,
                                    Base64UploadAdapter // Add the Base64UploadAdapter plugin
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
                                        'bold', 'italic', 'underline',
                                        'strikethrough',
                                        '|',
                                        'fontSize', 'fontFamily',
                                        'fontColor',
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
                                        'bulletedList', 'numberedList',
                                        'todoList', '|',
                                        'heading'
                                    ],
                                    shouldNotGroupWhenFull: true,
                                    viewportTopOffset: 100
                                }
                            })
                            .then(editor => {
                                editor.setData(editData.wp_desc1_desc);
                            });

                        ClassicEditor
                            .create(document.querySelector('#edit_wp_desc1_desc_arabic'), {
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
                                    ImageUpload,
                                    ImageStyle,
                                    ImageResize,
                                    List,
                                    MediaEmbed,
                                    PasteFromOffice,
                                    Heading,
                                    Autoformat,
                                    TodoList,
                                    Base64UploadAdapter // Add the Base64UploadAdapter plugin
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
                                        'bold', 'italic', 'underline',
                                        'strikethrough',
                                        '|',
                                        'fontSize', 'fontFamily',
                                        'fontColor',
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
                                        'bulletedList', 'numberedList',
                                        'todoList', '|',
                                        'heading'
                                    ],
                                    shouldNotGroupWhenFull: true,
                                    viewportTopOffset: 100
                                }
                            })
                            .then(editor => {
                                editor.setData(editData.wp_desc1_desc_arabic);
                            });



                        ClassicEditor
                            .create(document.querySelector('#edit_wp_desc2_desc_arabic'), {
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
                                    ImageUpload,
                                    ImageStyle,
                                    ImageResize,
                                    List,
                                    MediaEmbed,
                                    PasteFromOffice,
                                    Heading,
                                    Autoformat,
                                    TodoList,
                                    Base64UploadAdapter // Add the Base64UploadAdapter plugin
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
                                        'bold', 'italic', 'underline',
                                        'strikethrough',
                                        '|',
                                        'fontSize', 'fontFamily',
                                        'fontColor',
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
                                        'bulletedList', 'numberedList',
                                        'todoList', '|',
                                        'heading'
                                    ],
                                    shouldNotGroupWhenFull: true,
                                    viewportTopOffset: 100
                                }
                            })
                            .then(editor => {
                                editor.setData(editData.wp_desc2_desc_arabic);
                            });

                        ClassicEditor
                            .create(document.querySelector('#edit_wp_desc2_desc'), {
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
                                    ImageUpload,
                                    ImageStyle,
                                    ImageResize,
                                    List,
                                    MediaEmbed,
                                    PasteFromOffice,
                                    Heading,
                                    Autoformat,
                                    TodoList,
                                    Base64UploadAdapter // Add the Base64UploadAdapter plugin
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
                                        'bold', 'italic', 'underline',
                                        'strikethrough',
                                        '|',
                                        'fontSize', 'fontFamily',
                                        'fontColor',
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
                                        'bulletedList', 'numberedList',
                                        'todoList', '|',
                                        'heading'
                                    ],
                                    shouldNotGroupWhenFull: true,
                                    viewportTopOffset: 100
                                }
                            })
                            .then(editor => {
                                editor.setData(editData.wp_desc2_desc);
                            });


                        $('#productEditForm').attr('action',
                            "{{ route('admin.updateProductPanel', '') }}/" +
                            productID);

                    },
                    error: function(xhr, status, error) {
                        console.log('Some error occurred:', error);
                    }

                });
            });

            function subCategoryOption(url, subCategoryId) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    }, // Pass CSRF token
                    success: function(response) {
                        console.log('Subcategories:', response);

                        let options =
                            '<option value="" selected disabled>Select Sub Category</option>';
                        response.data.forEach(subCategory => {
                            options +=
                                `<option value="${subCategory.wpsc_id}">${subCategory.wpsc_name}</option>`;
                        });

                        $("#edit_wp_sub_category_id").empty().append(options);
                        $('#edit_wp_sub_category_id').val(subCategoryId);

                    },
                    error: function(xhr, status, error) {
                        console.log('Error fetching subcategories:', error);
                    }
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
                    url: "{{ route('admin.updateProductStatusPanel', ':productID') }}"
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

    {{-- <script>
        $(document).ready(function() {
            $(document).on('change', '#edit_wp_category_id', function() {
                var categoryId = $(this).val();
                console.log('Selected Category ID:', categoryId);

                var url = "{{ route('admin.adminFetchSubCategoryforProduct', ':categoryId') }}";

                url = url.replace(':categoryId', categoryId);

                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log(response);
                        var subCategoryList = response.data;
                        var subCategoryOptions = '';

                        subCategoryList.forEach(subCategory => {
                            subCategoryOptions +=
                                `<option value="${subCategory.wpsc_id}">${subCategory.wpsc_name}</option>`;
                        });

                        $('#edit_wp_sub_category_id').html(subCategoryOptions);
                    },
                    error: function(xhr, status, error) {
                        console.log('Some error occurred:', error);
                    }
                });
            });
        });
    </script> --}}

    <script>
        $(document).ready(function() {
            $(document).on('change', '#wp_category_ids', function() {
                var categoryId = $(this).val();
                console.log('Selected Category ID:', categoryId);

                var url = "{{ route('admin.adminFetchSubCategoryforProduct', ':categoryId') }}";

                url = url.replace(':categoryId', categoryId);

                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log(response);
                        var subCategoryList = response.data;
                        var subCategoryOptions = '';

                        subCategoryList.forEach(subCategory => {
                            subCategoryOptions +=
                                `<option value="${subCategory.wpsc_id}">${subCategory.wpsc_name}</option>`;
                        });

                        $('#wp_sub_category_id').html(subCategoryOptions);
                    },
                    error: function(xhr, status, error) {
                        console.log('Some error occurred:', error);
                    }
                });
            });
        });
    </script>
@endsection
