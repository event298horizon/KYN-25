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
                                        Course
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
                                                                <th>Category</th>
                                                                <th>Level</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($getCourse as $courses)
                                                                <tr id='listTabsRow'>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $courses->course_id }}</td>
                                                                    <td>
                                                                        <img src="{{ $courses->course_image }}"
                                                                            width="25" height="25" alt="Course">
                                                                    </td>
                                                                    <td>{{ $courses->course_name }}</td>
                                                                    <td>{{ $courses->category_name }}</td>
                                                                    <td>{{ $courses->course_level_type }}</td>
                                                                    <td>{{ date('d-M-Y', (int) $courses->course_created_at) }}
                                                                    </td>
                                                                    <td id="status">
                                                                        @if ($courses->course_status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($courses->course_status == 1)
                                                                            <span>InActive</span>
                                                                        @elseif($courses->course_status == 2)
                                                                            <span>Deleted</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-product-id="{{ $courses->course_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="productUpdateStatusBtn statusGreenBtn btn rounded {{ $courses->course_status == 1 || $courses->course_status == 2 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $courses->course_id }}"
                                                                            data-product-status="0">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="productUpdateStatusBtn statusRedBtn btn rounded {{ $courses->course_status == 0 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $courses->course_id }}"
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
                                                <form method="POST" action="{{ route('admin.addCoursePanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">

                                                        <div class="position-relative row form-group">
                                                            <label for="course_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Course
                                                                Image <span class="label_astrisk">*</span></label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_course_image" style="display: none;">
                                                                    <img src="" id="img_preview_course_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="course_image" id="course_image" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_image_alt"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Image Alt <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_image_alt" id="course_image_alt"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Name <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_name" id="course_name" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_category_id"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Category <span class="label_astrisk">*</span></label>
                                                            <div class="col-sm-9">
                                                                <select name="course_category_id" id="course_category_id"
                                                                    class="form-control">
                                                                    <option value="" selected disabled>Select
                                                                        Category</option>
                                                                    @foreach ($categoryList as $item)
                                                                        <option value="{{ $item->category_id }}">
                                                                            {{ $item->category_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="edit_sub_category_id"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Sub-Category <span class="label_astrisk">*</span></label>
                                                            <div class="col-sm-9">
                                                                <select name="course_subcategory_id" id="sub_category_id"
                                                                    class="form-control">
                                                                    <option value="" selected disabled>Select Sub
                                                                        Category</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_short_description"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Short Desc <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_short_description"
                                                                    id="course_short_description" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_long_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Long Desc <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="course_long_desc" id="course_long_desc" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_languages"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Languages <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_languages" id="course_languages"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_level_type"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Level-Type <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                {{-- <input name="course_level_type" id="course_level_type"
                                                                    placeholder="Beginner, Medium, High" type="text"
                                                                    class="form-control" required> --}}
                                                                <select class="form-control" required
                                                                    name="course_level_type" id="course_level_type">
                                                                    <option value="0" selected disabled>Select Course
                                                                        Level</option>
                                                                    <option value="Beginner">Beginner</option>
                                                                    <option value="Intermediate">Intermediate</option>
                                                                    <option value="Advanced">Advanced</option>
                                                                    <option value="Master">Master</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_duration"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Duration <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_duration" id="course_duration"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_tag"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Tags <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_tag" id="course_tag" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_group_class_fees"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Group-Class Fees <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_group_class_fees"
                                                                    id="course_group_class_fees" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>
                                                        <div class="position-relative row form-group">
                                                            <label for="course_group_class_offline_fees"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Group-Class Offline Fees <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_group_class_offline_fees"
                                                                    id="course_group_class_offline_fees" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_1V1_fees"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course 1V1 Fees <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_1V1_fees" id="course_1V1_fees"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="position-relative row form-group">
                                                            <label for="course_1V1_offline_fees"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course 1V1 Offline Fees <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_1V1_offline_fees"
                                                                    id="course_1V1_offline_fees" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_certificate_status"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Certification Status <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select class="form-control" required
                                                                    name="course_certificate_status"
                                                                    id="course_certificate_status">
                                                                    <option value="0" selected disabled>Select Course
                                                                        Certification Status</option>
                                                                    <option value="Yes">Yes</option>
                                                                    <option value="No">No</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_sku"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Sku <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_sku" id="course_sku" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_select_educator_id"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Educators <span class="label_astrisk">*</span></label>
                                                            <div class="col-sm-9">
                                                                <select name="course_select_educator_id"
                                                                    id="course_select_educator_id" class="form-control">
                                                                    <option value="" selected disabled>Select
                                                                        educator</option>
                                                                    @foreach ($EducatorList as $edu)
                                                                        <option value="{{ $edu->educator_id }}">
                                                                            {{ $edu->educator_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_meta_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Meta Title <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_meta_title" id="course_meta_title"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_meta_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Meta Desc <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_meta_desc" id="course_meta_desc"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_meta_keywords"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Meta Keywords <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_meta_keywords"
                                                                    id="course_meta_keywords" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_schema"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Schema <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control" name="course_schema" id="course_schema" cols="30" rows="10"></textarea>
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
                                                            <label for="course_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Course
                                                                Image</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_course_image"
                                                                    style="display: none;">
                                                                    <img src="" id="edit_img_preview_course_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="course_image" id="edit_course_image"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_image_alt"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Image Alt
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_image_alt" id="edit_course_image_alt"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Name
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_name" id="edit_course_name"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_category_id"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Category</label>
                                                            <div class="col-sm-9">
                                                                <select name="course_category_id"
                                                                    id="edit_course_category_id" class="form-control">
                                                                    <option value="" selected disabled>Select
                                                                        Category</option>
                                                                    @foreach ($categoryList as $item)
                                                                        <option value="{{ $item->category_id }}">
                                                                            {{ $item->category_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="edit_sub_category_id"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Sub-Category</label>
                                                            <div class="col-sm-9">
                                                                <select name="course_subcategory_id"
                                                                    id="edit_course_subcategory_id" class="form-control">
                                                                    <option value="" selected disabled>Select Sub
                                                                        Category</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_short_description"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Short Desc
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_short_description"
                                                                    id="edit_course_short_description" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_long_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Long Desc
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="course_long_desc" id="edit_course_long_desc" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_languages"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Languages
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_languages" id="edit_course_languages"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_level_type"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Level-Type
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select class="form-control" required
                                                                    name="course_level_type" id="edit_course_level_type">
                                                                    <option value="0" selected disabled>Select Course
                                                                        Level</option>
                                                                    <option value="Beginner">Beginner</option>
                                                                    <option value="Intermediate">Intermediate</option>
                                                                    <option value="Advanced">Advanced</option>
                                                                    <option value="Master">Master</option>
                                                                </select>
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="course_duration"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Duration
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_duration" id="edit_course_duration"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_tag"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Tags
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_tag" id="edit_course_tag"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_group_class_fees"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Group-Class Fees
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_group_class_fees"
                                                                    id="edit_course_group_class_fees" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="position-relative row form-group">
                                                            <label for="course_group_class_offline_fees"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Group-Class Fees
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_group_class_offline_fees"
                                                                    id="edit_course_group_class_offline_fees"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_1V1_fees"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course 1V1 Fees
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_1V1_fees" id="edit_course_1V1_fees"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_1V1_offline_fees"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course 1V1 Fees
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_1V1_offline_fees"
                                                                    id="edit_course_1V1_offline_fees" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_certificate_status"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Certification Status
                                                            </label>
                                                            <div class="col-sm-9">
                                                                    <select class="form-control" required
                                                                    name="course_certificate_status"
                                                                    id="edit_course_certificate_status">
                                                                    <option value="0" selected disabled>Select Course
                                                                        Certification Status</option>
                                                                    <option value="Yes">Yes</option>
                                                                    <option value="No">No</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_sku"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Sku
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_sku" id="edit_course_sku"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_select_educator_id"
                                                                class="col-sm-3 col-form-label font-weight-bold">Select
                                                                Educators</label>
                                                            <div class="col-sm-9">
                                                                <select name="course_select_educator_id"
                                                                    id="edit_course_select_educator_id"
                                                                    class="form-control">
                                                                    <option value="" selected disabled>Select
                                                                        educator</option>
                                                                    @foreach ($EducatorList as $edu)
                                                                        <option value="{{ $edu->educator_id }}">
                                                                            {{ $edu->educator_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_meta_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Meta Title
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_meta_title"
                                                                    id="edit_course_meta_title" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_meta_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Meta Desc
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_meta_desc" id="edit_course_meta_desc"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_meta_keywords"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Meta Keywords
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="course_meta_keywords"
                                                                    id="edit_course_meta_keywords" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="course_schema"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Course Schema
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control" name="course_schema" id="edit_course_schema" cols="30" rows="10"></textarea>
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
            $('#course_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_course_image').attr('src', e.target.result);
                    $('#preview_course_image').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_course_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_course_image').attr('src', e.target.result);
                    $('#edit_preview_course_image').show();
                };
                reader.readAsDataURL(file);
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            // Add CSRF token to AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            // Fetch subcategories when category is selected
            $('#course_category_id, #edit_course_category_id').on('change', function() {
                let categoryId = $(this).val();
                let url = "{{ route('admin.adminFetchSubCategoryforCourse', ':id') }}";
                url = url.replace(':id', categoryId);
                let selectElement = $(this);

                console.log('Fetching subcategories for category ID:', categoryId);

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
                        response.category.forEach(subCategory => {
                            options +=
                                `<option value="${subCategory.sub_category_id}">${subCategory.sub_category_name}</option>`;
                        });

                        console.log(selectElement.closest('form').find(
                            "select[name='course_subcategory_id']"));
                        selectElement.closest('form').find(
                            "select[name='course_subcategory_id']").empty().append(options);

                    },
                    error: function(xhr, status, error) {
                        console.log('Error fetching subcategories:', error);
                    }
                });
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


                var url = "{{ route('admin.fetchCoursePanel', ':productID') }}";
                url = url.replace(':productID', productID);



                let categoryId, subCategoryId;
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_course_image_alt').val(editData.course_image_alt);
                        $('#edit_course_name').val(editData.course_name);
                        $('#edit_course_category_id').val(editData.course_category_id);

                        categoryId = editData.course_category_id;
                        subCategoryId = editData.course_subcategory_id;

                        let fetchSubCategory =
                            "{{ route('admin.adminFetchSubCategoryforCourse', ':id') }}";
                        fetchSubCategory = fetchSubCategory.replace(':id', categoryId);

                        subCategoryOption(fetchSubCategory, subCategoryId);

                        $('#edit_course_short_description').val(editData
                            .course_short_description);
                        $('#edit_course_languages').val(editData.course_languages);
                        $('#edit_course_level_type').val(editData.course_level_type);
                        $('#edit_course_duration').val(editData.course_duration);
                        $('#edit_course_tag').val(editData.course_tag);
                        $('#edit_course_group_class_fees').val(editData
                            .course_group_class_fees);
                        $('#edit_course_group_class_offline_fees').val(editData
                            .course_group_class_offline_fees);
                        $('#edit_course_1V1_fees').val(editData.course_1V1_fees);
                        $('#edit_course_1V1_offline_fees').val(editData
                            .course_1V1_offline_fees);
                        $('#edit_course_certificate_status').val(editData
                            .course_certificate_status);
                        $('#edit_course_sku').val(editData.course_sku);
                        $('#edit_course_meta_title').val(editData.course_meta_title);
                        $('#edit_course_meta_desc').val(editData.course_meta_desc);
                        $('#edit_course_meta_keywords').val(editData.course_meta_keywords);
                        $('#edit_course_schema').val(editData.course_schema);
                        $('#edit_course_select_educator_id').val(editData
                            .course_select_educator_id);


                        $('#edit_img_preview_course_image').attr('src', editData
                            .course_image);
                        $("#edit_preview_course_image").show();

                        ClassicEditor
                            .create(document.querySelector('#edit_course_long_desc'), {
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
                                editor.setData(editData.course_long_desc);
                            });

                        $('#productEditForm').attr('action',
                            "{{ route('admin.updateCoursePanel', '') }}/" +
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
                        response.category.forEach(subCategory => {
                            options +=
                                `<option value="${subCategory.sub_category_id}">${subCategory.sub_category_name}</option>`;
                        });

                        $("#edit_course_subcategory_id").empty().append(options);
                        $('#edit_course_subcategory_id').val(subCategoryId);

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
            $(document).on('click', '.productUpdateStatusBtn', function() {
                var productID = $(this).data('product-id');
                var productStatus = $(this).data('product-status');

                console.log(`Updating status for product ID: ${productID} to ${productStatus}`);
                var that = $(this);
                $.ajax({
                    url: "{{ route('admin.updateCourseStatusPanel', ':productID') }}"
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
                        console.log(that.closest('#listTabsRow').find('#status'));
                        if (response.status === 201) {
                            // Toggle the visibility of buttons based on productStatus
                            if (productStatus == 1) {
                                // Show 'Deactivate' button and hide 'Activate' button
                                $(`.productUpdateStatusBtn[data-product-id="${productID}"][data-product-status="0"]`)
                                    .removeClass('d-none');
                                $(`.productUpdateStatusBtn[data-product-id="${productID}"][data-product-status="1"]`)
                                    .addClass('d-none');

                                that.closest('#listTabsRow').find('#status').text('Inactive');
                            } else if (productStatus == 0) {
                                // Show 'Activate' button and hide 'Deactivate' button
                                $(`.productUpdateStatusBtn[data-product-id="${productID}"][data-product-status="1"]`)
                                    .removeClass('d-none');
                                $(`.productUpdateStatusBtn[data-product-id="${productID}"][data-product-status="0"]`)
                                    .addClass('d-none');

                                that.closest('#listTabsRow').find('#status').text('Active');
                            } else {
                                $(`.productUpdateStatusBtn[data-product-id="${productID}"][data-product-status="1"]`)
                                    .addClass('d-none');
                                $(`.productUpdateStatusBtn[data-product-id="${productID}"][data-product-status="0"]`)
                                    .removeClass('d-none');

                                that.closest('#listTabsRow').find('#status').text('Inactive');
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
