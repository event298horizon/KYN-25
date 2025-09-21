@extends('admin.layouts.panel_layout')

@section('main')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .custom-fieldset {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .custom-fieldset legend {
            font-size: 2rem;
            font-weight: bold;
            color: #555;
            padding: 0 10px;
        }
    </style>

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h3 class="head-title"><i class="fa fa-users"></i><small> Manage Courses</small></h3>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    </ul>
                    <div class="clearfix"></div>
                </div>

                <div class="x_content">
                    <div class="" data-example-id="togglable-tabs">

                        <ul class="nav nav-tabs bordered">
                            <li class="list active"><a href="#tab_category_list" role="tab" data-toggle="tab"
                                    aria-expanded="true"><i class="fa fa-list-ol"></i> Courses List</a> </li>


                            <li class="add"><a href="#tab_add_category" role="tab" data-toggle="tab"
                                    aria-expanded="false"><i class="fa fa-plus-square-o"></i> Add Course</a> </li>

                            <li class="edit active" style="display: none;"><a href="#tab_edit_category" role="tab"
                                    data-toggle="tab" aria-expanded="false"><i class="fa fa-pencil-square-o"></i> Edit
                                    Course</a> </li>
                        </ul>
                        <br />


                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-info">
                                {{ session('error') }}
                            </div>
                        @endif


                        <div class="tab-content">

                            <div class="tab-pane fade in active" id="tab_category_list">
                                <div class="x_content">
                                    <table id="datatable-responsive"
                                        class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                                        width="100%">
                                        <thead>
                                            <tr>
                                                <th>S.No.</th>
                                                <th>Id</th>
                                                <th>Name</th>
                                                {{-- <th>Description</th> --}}
                                                <th>Category</th>
                                                <th>Sub Category</th>
                                                <th>Institution</th>
                                                <th>Fee</th>
                                                <th>Date</th>
                                                <th style="text-align: center">Status</th>
                                                <th style="text-align: center">Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($courses as $index => $course)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $course->course_id }}</td>
                                                    <td> {{ $course->course_name }} </td>
                                                    {{-- <td> {{ Str::words($course->course_description,10) }} </td> --}}
                                                    <td> {{ $course->category_name }} </td>
                                                    <td> {{ $course->sub_category_name }} </td>
                                                    <td> {{ $course->course_institution_name }} </td>
                                                    <td> {{ $course->course_fee }} </td>
                                                    <td> {{ date('d-m-Y h:i A', $course->course_created_at) }} </td>
                                                    <td style="text-align: center">
                                                        @if ($course->course_status == 'active')
                                                            <span
                                                                class="label label-success">{{ Str::upper($course->course_status) }}</span>
                                                        @else
                                                            <span
                                                                class="label label-danger">{{ Str::upper($course->course_status) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div
                                                            style="display: flex; align-items: center; justify-content: center; border-bottom: 0; border-left: 0;">
                                                            <a href="#tab_edit_category"
                                                                data-course-id="{{ $course->course_id }}" role="tab"
                                                                data-toggle="tab" aria-expanded="false"
                                                                class="btn btn-info btn-xs edit-category-btn"><i
                                                                    class="fa fa-pencil-square-o"></i></a>



                                                            <form
                                                                action="{{ route('admin.updateCourseStatus', $course->course_id) }}"
                                                                method="POST" class="btnshhh">
                                                                @csrf
                                                                <button type="submit" name="status" value="1"
                                                                    class="btn btn-danger btn-xs block-button"
                                                                    style="display: {{ $course->course_status == 'active' ? 'block' : 'none' }}">
                                                                    <i class="fa fa-ban"></i>
                                                                </button>
                                                                <button type="submit" name="status" value="0"
                                                                    class="btn btn-success btn-xs active-button"
                                                                    style="display: {{ $course->course_status == 'inactive' ? 'block' : 'none' }}">
                                                                    <i class="fa fa-check"></i>
                                                                </button>
                                                            </form>

                                                            <a href="{{ route('admin.courseFaq', $course->course_id ) }}"
                                                                class="btn btn-info btn-xs">Faq</a>
                                                            
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>


                            <div class="tab-pane fade in" id="tab_add_category">
                                <form id="addBlogForm" action="{{ route('admin.addCourse') }}" method="POST"
                                    action="" class="x_content new_x_content" enctype="multipart/form-data">
                                    @csrf

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="course_name">Course
                                            Name <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_name"
                                                id="course_name" value="" placeholder="Enter Course Name"
                                                required="required" type="text">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Course SKU
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sku"
                                                id="course_sku" value="" placeholder="Enter Course SKU"
                                                required="required" type="text">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_description">Course Description <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <textarea class="form-control col-md-7 col-xs-12 ck_editor" name="course_description" id="course_description"
                                                placeholder="Enter Course Description"></textarea>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_category_id">Select Category <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <select class="form-control col-md-7 col-xs-12 courseCategory"
                                                name="course_category_id" id="course_category_id" value=""
                                                placeholder="Enter Course Name" required="required">
                                                <option value="0" selected disabled>Select Category</option>

                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->category_id }}">
                                                        {{ $category->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_subcategory_id">Select Sub Category <span
                                                class="">(optional)</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <select class="form-control col-md-7 col-xs-12" name="course_subcategory_id"
                                                id="course_subcategory_id" value=""
                                                placeholder="Enter Course Name">
                                                <option value="0" selected disabled>Select Sub Category</option>

                                            </select>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_institution_name">Course Institution Name <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_institution_name"
                                                id="course_institution_name" value=""
                                                placeholder="Enter Institution Name" required="required" type="text">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="course_fee">Course
                                            Fee <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_fee"
                                                id="course_fee" value="" placeholder="Enter Course Fee in (₹)"
                                                required="required" type="number" step=".01">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="course_tag">Course
                                            Tag <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_tag"
                                                id="course_tag" type="text" value=""
                                                placeholder="Enter Course Tag" required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="course_type">Course
                                            Type <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_type"
                                                id="course_type" type="text" value=""
                                                placeholder="Enter Course Type" required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_duration">Course
                                            Duration <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_duration"
                                                id="course_duration" value="" type="text"
                                                placeholder="Enter Course Duration" required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_start_time">Course
                                            Start Time <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_start_time"
                                                id="course_start_time" type="datetime-local" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Course Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="preview_course_image" style="display: none; margin:10px 0;">
                                                <img src="" id="img_preview_course_image" alt="Uploaded Image"
                                                    style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12" name="course_image"
                                                    id="course_image" type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_image_alt">Course
                                            Image Alt <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_image_alt"
                                                id="course_image_alt" type="text" value="" required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec_1_title">Section 1 Title <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec_1_title"
                                                id="course_sec_1_title" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec_1_desc">Section 1 Desc <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            {{-- <input class="form-control col-md-7 col-xs-12" name="course_sec_1_desc"
                                                id="course_sec_1_desc" type="text" value=""
                                                required="required"> --}}
                                            <textarea class="form-control col-md-7 col-xs-12 ck_editor" name="course_sec_1_desc" id="course_sec_1_desc"
                                                placeholder="Enter Section 1 Description"></textarea>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 1 Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="preview_course_sec_1_image" style="display: none; margin:10px 0;">
                                                <img src="" id="img_preview_course_sec_1_image"
                                                    alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12" name="course_sec_1_image"
                                                    id="course_sec_1_image" type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec_1_image_alt">Section 1 Image Alt <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec_1_image_alt"
                                                id="course_sec_1_image_alt" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec_2_title">Section 2 Title <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec_2_title"
                                                id="course_sec_2_title" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <fieldset class="custom-fieldset py-4">
                                        {{-- <legend>Add more:</legend> --}}

                                        <div id="section2-wrapper">
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec_2_iconHeading">Section 2 Icon Heading <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec_2_iconHeading[]" id="course_sec_2_iconHeading"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 2 Icon
                                                    Image
                                                    <span class="required">*</span></label>
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div id="preview_course_sec_2_iconImage"
                                                        style="display: none; margin:10px 0;">
                                                        <img src="" id="img_preview_course_sec_2_iconImage"
                                                            alt="Uploaded Image"
                                                            style="max-width: 100px; max-height: 100px;">
                                                    </div>
                                                    <div class="btn btn-default btn-file">
                                                        <i class="fa fa-paperclip"></i> Upload
                                                        <input class="form-control col-md-7 col-xs-12"
                                                            name="course_sec_2_iconImage[]" id="course_sec_2_iconImage"
                                                            type="file" required="required">
                                                    </div>
                                                    <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                                </div>
                                            </div>
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec_2_iconImageAlt">Section 2 Icon Image Alt <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec_2_iconImageAlt[]" id="course_sec_2_iconImageAlt"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="item form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                for="course_sec_2_iconImageAlt">
                                            </label>
                                            <div class="col-md-7 col-sm-6 col-xs-12">
                                                <button type="button" class="btn btn-secondary" id="add-section2">Add
                                                    Section 2 Icons</button>
                                            </div>
                                        </div>

                                    </fieldset>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_title">Section 3 Title <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_title"
                                                id="course_sec3_title" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 3 Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="preview_course_sec3_image" style="display: none; margin:10px 0;">
                                                <img src="" id="img_preview_course_sec3_image"
                                                    alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12" name="course_sec3_image"
                                                    id="course_sec3_image" type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_imageAlt">Section 3 Image Alt <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_imageAlt"
                                                id="course_sec3_imageAlt" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 3 Icon-1 Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="preview_course_sec3_IconImage1"
                                                style="display: none; margin:10px 0;">
                                                <img src="" id="img_preview_course_sec3_IconImage1"
                                                    alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12"
                                                    name="course_sec3_IconImage1" id="course_sec3_IconImage1"
                                                    type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconHeading1">Section 3 Icon-1 Heading <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_IconHeading1"
                                                id="course_sec3_IconHeading1" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconDesc1">Section 3 Icon-1 Desc <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_IconDesc1"
                                                id="course_sec3_IconDesc1" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 3 Icon-2 Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="preview_course_sec3_IconImage2"
                                                style="display: none; margin:10px 0;">
                                                <img src="" id="img_preview_course_sec3_IconImage2"
                                                    alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12"
                                                    name="course_sec3_IconImage2" id="course_sec3_IconImage2"
                                                    type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconHeading2">Section 3 Icon-2 Heading <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_IconHeading2"
                                                id="course_sec3_IconHeading2" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconDesc2">Section 3 Icon-2 Desc <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_IconDesc2"
                                                id="course_sec3_IconDesc2" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 3 Icon-3 Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="preview_course_sec3_IconImage3"
                                                style="display: none; margin:10px 0;">
                                                <img src="" id="img_preview_course_sec3_IconImage3"
                                                    alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12"
                                                    name="course_sec3_IconImage3" id="course_sec3_IconImage3"
                                                    type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconHeading3">Section 3 Icon-1 Heading <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_IconHeading3"
                                                id="course_sec3_IconHeading3" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconDesc3">Section 3 Icon-1 Desc <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_IconDesc3"
                                                id="course_sec3_IconDesc3" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec4_title">Section 4 Title <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec4_title"
                                                id="course_sec4_title" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <fieldset class="custom-fieldset py-4">
                                        {{-- <legend>Add more:</legend> --}}

                                        <div id="section4-wrapper">
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 4 Image
                                                    <span class="required">*</span></label>
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div id="preview_course_sec4_image"
                                                        style="display: none; margin:10px 0;">
                                                        <img src="" id="img_preview_course_sec4_image"
                                                            alt="Uploaded Image"
                                                            style="max-width: 100px; max-height: 100px;">
                                                    </div>
                                                    <div class="btn btn-default btn-file">
                                                        <i class="fa fa-paperclip"></i> Upload
                                                        <input class="form-control col-md-7 col-xs-12"
                                                            name="course_sec4_image[]" id="course_sec4_image"
                                                            type="file" required="required">
                                                    </div>
                                                    <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_imageAlt">Section 4 Image Alt <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec4_imageAlt[]" id="course_sec4_imageAlt"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_Name">Section 4 Name <span class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec4_Name[]" id="course_sec4_Name" type="text"
                                                        value="" required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_Role">Section 4 Role <span class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec4_Role[]" id="course_sec4_Role" type="text"
                                                        value="" required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_Desc">Section 4 Desc <span class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec4_Desc[]" id="course_sec4_Desc" type="text"
                                                        value="" required="required">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="item form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                for="course_sec_2_iconImageAlt">
                                            </label>
                                            <div class="col-md-7 col-sm-6 col-xs-12">
                                                <button type="button" class="btn btn-secondary" id="add-section4">Add
                                                    Section 4 Icons</button>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec5_title">Section 5 Title <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec5_title"
                                                id="course_sec5_title" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec5_desc">Section 5 Desc <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec5_desc"
                                                id="course_sec5_desc" type="text" value="" required="required">
                                        </div>
                                    </div>

                                    <fieldset class="custom-fieldset py-4">
                                        {{-- <legend>Add more:</legend> --}}

                                        <div id="section5-wrapper">
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 5 Icon
                                                    Image
                                                    <span class="required">*</span></label>
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div id="preview_course_sec5_IconImage"
                                                        style="display: none; margin:10px 0;">
                                                        <img src="" id="img_preview_course_sec5_IconImage"
                                                            alt="Uploaded Image"
                                                            style="max-width: 100px; max-height: 100px;">
                                                    </div>
                                                    <div class="btn btn-default btn-file">
                                                        <i class="fa fa-paperclip"></i> Upload
                                                        <input class="form-control col-md-7 col-xs-12"
                                                            name="course_sec5_IconImage" id="course_sec5_IconImage"
                                                            type="file" required="required">
                                                    </div>
                                                    <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec5_IconTitle">Section 5 Icon Title <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec5_IconTitle" id="course_sec5_IconTitle"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec5_IconDesc">Section 5 Icon Desc <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec5_IconDesc" id="course_sec5_IconDesc"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="item form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">
                                            </label>
                                            <div class="col-md-7 col-sm-6 col-xs-12">
                                                <button type="button" class="btn btn-secondary" id="add-section5">Add
                                                    Section 5 Icons</button>
                                            </div>
                                        </div>
                                    </fieldset>




                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-6 col-md-offset-3">
                                            <a href="" class="btn btn-primary">Cancel</a>
                                            <button id="send" type="submit" class="btn btn-success">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade in" id="tab_edit_category">
                                <form id="updateCourseForm" method="POST" class="x_content new_x_content"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="course_name">Course
                                            Name <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_name"
                                                id="edit_course_name" value="" placeholder="Enter Course Name"
                                                required="required" type="text">
                                        </div>
                                    </div>
                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Course SKU
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sku"
                                                id="edit_course_sku" value="" placeholder="Enter Course SKU"
                                                required="required" type="text">
                                        </div>
                                    </div>
                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_description">Course Description <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <textarea class="form-control col-md-7 col-xs-12 ck_editor" name="course_description" id="edit_course_description"
                                                placeholder="Enter Course Description"></textarea>
                                        </div>
                                    </div>
                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_category_id">Select Category <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <select class="form-control col-md-7 col-xs-12 courseCategory"
                                                name="course_category_id" id="edit_course_category_id" value=""
                                                placeholder="Enter Course Name" required="required">
                                                <option value="0" selected disabled>Select Category</option>

                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->category_id }}">
                                                        {{ $category->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_subcategory_id">Select Sub Category <span
                                                class="">(optional)</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <select class="form-control col-md-7 col-xs-12" name="course_subcategory_id"
                                                id="edit_course_subcategory_id" value=""
                                                placeholder="Enter Course Name">
                                                <option value="0" selected disabled>Select Sub Category</option>

                                            </select>
                                        </div>
                                    </div>


                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_institution_name">Course Institution Name <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_institution_name"
                                                id="edit_course_institution_name" value=""
                                                placeholder="Enter Institution Name" required="required" type="text">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="course_fee">Course
                                            Fee <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_fee"
                                                id="edit_course_fee" value="" placeholder="Enter Course Fee in (₹)"
                                                required="required" type="number" step=".01"s>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="course_tag">Course
                                            Tag <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_tag"
                                                id="edit_course_tag" type="text" value=""
                                                placeholder="Enter Course Tag" required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="course_type">Course
                                            Type <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_type"
                                                id="edit_course_type" type="text" value=""
                                                placeholder="Enter Course Type" required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_duration">Course
                                            Duration <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_duration"
                                                id="edit_course_duration" value="" type="text"
                                                placeholder="Enter Course Duration" required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_start_time">Course
                                            Start Time <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_start_time"
                                                id="edit_course_start_time" type="datetime-local" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Course Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="edit_preview_course_image" style="display: none; margin:10px 0;">
                                                <img src="" id="edit_img_preview_course_image"
                                                    alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12" name="course_image"
                                                    id="edit_course_image" type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_image_alt">Course
                                            Image Alt <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_image_alt"
                                                id="edit_course_image_alt" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec_1_title">Section 1 Title <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec_1_title"
                                                id="edit_course_sec_1_title" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec_1_desc">Section 1 Desc <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            {{-- <input class="form-control col-md-7 col-xs-12" name="course_sec_1_desc"
                                                id="edit_course_sec_1_desc" type="text" value=""
                                                required="required"> --}}
                                            <textarea class="form-control col-md-7 col-xs-12 ck_editor" name="course_sec_1_desc" id="edit_course_sec_1_desc"
                                                placeholder="Enter Section 1 Description"></textarea>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 1 Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="edit_preview_course_sec_1_image"
                                                style="display: none; margin:10px 0;">
                                                <img src="" id="edit_img_preview_course_sec_1_image"
                                                    alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12" name="course_sec_1_image"
                                                    id="edit_course_sec_1_image" type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec_1_image_alt">Section 1 Image Alt <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec_1_image_alt"
                                                id="edit_course_sec_1_image_alt" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec_2_title">Section 2 Title <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec_2_title"
                                                id="edit_course_sec_2_title" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <fieldset class="custom-fieldset py-4">
                                        {{-- <legend>Add more:</legend> --}}

                                        <div id="section2-wrapper">
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec_2_iconHeading">Section 2 Icon Heading <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec_2_iconHeading[]"
                                                        id="edit_course_sec_2_iconHeading" type="text" value=""
                                                        required="required">
                                                </div>
                                            </div>
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 2 Icon
                                                    Image
                                                    <span class="required">*</span></label>
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div id="edit_preview_course_sec_2_iconImage"
                                                        style="display: none; margin:10px 0;">
                                                        <img src="" id="edit_img_preview_course_sec_2_iconImage"
                                                            alt="Uploaded Image"
                                                            style="max-width: 100px; max-height: 100px;">
                                                    </div>
                                                    <div class="btn btn-default btn-file">
                                                        <i class="fa fa-paperclip"></i> Upload
                                                        <input class="form-control col-md-7 col-xs-12"
                                                            name="course_sec_2_iconImage[]"
                                                            id="edit_course_sec_2_iconImage" type="file"
                                                            required="required">
                                                    </div>
                                                    <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                                </div>
                                            </div>
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec_2_iconImageAlt">Section 2 Icon Image Alt <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec_2_iconImageAlt[]"
                                                        id="edit_course_sec_2_iconImageAlt" type="text" value=""
                                                        required="required">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="item form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                for="course_sec_2_iconImageAlt">
                                            </label>
                                            <div class="col-md-7 col-sm-6 col-xs-12">
                                                <button type="button" class="btn btn-secondary" id="add-section2">Add
                                                    Section 2 Icons</button>
                                            </div>
                                        </div>

                                    </fieldset>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_title">Section 3 Title <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_title"
                                                id="edit_course_sec3_title" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 3 Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="edit_preview_course_sec3_image"
                                                style="display: none; margin:10px 0;">
                                                <img src="" id="edit_img_preview_course_sec3_image"
                                                    alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12" name="course_sec3_image"
                                                    id="edit_course_sec3_image" type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_imageAlt">Section 3 Image Alt <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_imageAlt"
                                                id="edit_course_sec3_imageAlt" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 3 Icon-1 Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="edit_preview_course_sec3_IconImage1"
                                                style="display: none; margin:10px 0;">
                                                <img src="" id="edit_img_preview_course_sec3_IconImage1"
                                                    alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12"
                                                    name="course_sec3_IconImage1" id="edit_course_sec3_IconImage1"
                                                    type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconHeading1">Section 3 Icon-1 Heading <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12"
                                                name="course_sec3_IconHeading1" id="edit_course_sec3_IconHeading1"
                                                type="text" value="" required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconDesc1">Section 3 Icon-1 Desc <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_IconDesc1"
                                                id="edit_course_sec3_IconDesc1" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 3 Icon-2 Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="edit_preview_course_sec3_IconImage2"
                                                style="display: none; margin:10px 0;">
                                                <img src="" id="edit_img_preview_course_sec3_IconImage2"
                                                    alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12"
                                                    name="course_sec3_IconImage2" id="edit_course_sec3_IconImage2"
                                                    type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconHeading2">Section 3 Icon-2 Heading <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12"
                                                name="course_sec3_IconHeading2" id="edit_course_sec3_IconHeading2"
                                                type="text" value="" required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconDesc2">Section 3 Icon-2 Desc <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_IconDesc2"
                                                id="edit_course_sec3_IconDesc2" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 3 Icon-3 Image
                                            <span class="required">*</span></label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <div id="edit_preview_course_sec3_IconImage3"
                                                style="display: none; margin:10px 0;">
                                                <img src="" id="edit_img_preview_course_sec3_IconImage3"
                                                    alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="btn btn-default btn-file">
                                                <i class="fa fa-paperclip"></i> Upload
                                                <input class="form-control col-md-7 col-xs-12"
                                                    name="course_sec3_IconImage3" id="edit_course_sec3_IconImage3"
                                                    type="file" required="required">
                                            </div>
                                            <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconHeading3">Section 3 Icon-1 Heading <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12"
                                                name="course_sec3_IconHeading3" id="edit_course_sec3_IconHeading3"
                                                type="text" value="" required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec3_IconDesc3">Section 3 Icon-1 Desc <span
                                                class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec3_IconDesc3"
                                                id="edit_course_sec3_IconDesc3" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec4_title">Section 4 Title <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec4_title"
                                                id="edit_course_sec4_title" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <fieldset class="custom-fieldset py-4">
                                        {{-- <legend>Add more:</legend> --}}

                                        <div id="section4-wrapper">
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 4 Image
                                                    <span class="required">*</span></label>
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div id="edit_preview_course_sec4_image"
                                                        style="display: none; margin:10px 0;">
                                                        <img src="" id="edit_img_preview_course_sec4_image"
                                                            alt="Uploaded Image"
                                                            style="max-width: 100px; max-height: 100px;">
                                                    </div>
                                                    <div class="btn btn-default btn-file">
                                                        <i class="fa fa-paperclip"></i> Upload
                                                        <input class="form-control col-md-7 col-xs-12"
                                                            name="course_sec4_image[]" id="edit_course_sec4_image"
                                                            type="file" required="required">
                                                    </div>
                                                    <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_imageAlt">Section 4 Image Alt <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec4_imageAlt[]" id="edit_course_sec4_imageAlt"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_Name">Section 4 Name <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec4_Name[]" id="edit_course_sec4_Name"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_Role">Section 4 Role <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec4_Role[]" id="edit_course_sec4_Role"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_Desc">Section 4 Desc <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec4_Desc[]" id="edit_course_sec4_Desc"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="item form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                for="course_sec_2_iconImageAlt">
                                            </label>
                                            <div class="col-md-7 col-sm-6 col-xs-12">
                                                <button type="button" class="btn btn-secondary" id="add-section4">Add
                                                    Section 4 Icons</button>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec5_title">Section 5 Title <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec5_title"
                                                id="edit_course_sec5_title" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                            for="course_sec5_desc">Section 5 Desc <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="course_sec5_desc"
                                                id="edit_course_sec5_desc" type="text" value=""
                                                required="required">
                                        </div>
                                    </div>

                                    <fieldset class="custom-fieldset py-4">
                                        {{-- <legend>Add more:</legend> --}}

                                        <div id="section5-wrapper">
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 5 Icon
                                                    Image
                                                    <span class="required">*</span></label>
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div id="edit_preview_course_sec5_IconImage"
                                                        style="display: none; margin:10px 0;">
                                                        <img src="" id="edit_img_preview_course_sec5_IconImage"
                                                            alt="Uploaded Image"
                                                            style="max-width: 100px; max-height: 100px;">
                                                    </div>
                                                    <div class="btn btn-default btn-file">
                                                        <i class="fa fa-paperclip"></i> Upload
                                                        <input class="form-control col-md-7 col-xs-12"
                                                            name="course_sec5_IconImage" id="edit_course_sec5_IconImage"
                                                            type="file" required="required">
                                                    </div>
                                                    <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec5_IconTitle">Section 5 Icon Title <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec5_IconTitle" id="edit_course_sec5_IconTitle"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec5_IconDesc">Section 5 Icon Desc <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec5_IconDesc" id="edit_course_sec5_IconDesc"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="item form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">
                                            </label>
                                            <div class="col-md-7 col-sm-6 col-xs-12">
                                                <button type="button" class="btn btn-secondary" id="add-section5">Add
                                                    Section 5 Icons</button>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-6 col-md-offset-3">
                                            <a href="" class="btn btn-primary">Cancel</a>
                                            <button id="send" type="submit"
                                                class="btn btn-success">Update</button>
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

    <!-- datatable with buttons -->
    <link href="{{ asset('assets/admin_assets/assets/vendors/datepicker/datepicker.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/admin_assets/assets/vendors/datepicker/datepicker.js') }}"></script>

    <script>
        document.getElementById('add-section2').addEventListener('click', function() {
            const faqWrapper = document.getElementById('section2-wrapper');

            // Create a container div for the new FAQ fields
            const newFaq = document.createElement('div');
            newFaq.classList.add('faq-item', 'py-3'); // Add spacing for better UI
            newFaq.innerHTML = `
        <div class="item form-group mt-3">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec_2_iconHeading">Section 2 Icon Heading <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec_2_iconHeading[]" id="course_sec_2_iconHeading"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 2 Icon Image
                                                    <span class="required">*</span></label>
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div id="preview_course_sec_2_iconImage"
                                                        style="display: none; margin:10px 0;">
                                                        <img src="" id="img_preview_course_sec_2_iconImage"
                                                            alt="Uploaded Image" style="max-width: 100px; max-height: 100px;">
                                                    </div>
                                                    <div class="btn btn-default btn-file">
                                                        <i class="fa fa-paperclip"></i> Upload
                                                        <input class="form-control col-md-7 col-xs-12"
                                                            name="course_sec_2_iconImage[]" id="course_sec_2_iconImage"
                                                            type="file" required="required">
                                                    </div>
                                                    <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                                </div>
                                            </div>
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec_2_iconImageAlt">Section 2 Icon Image Alt <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec_2_iconImageAlt[]" id="course_sec_2_iconImageAlt"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>
            `;

            // Append the new FAQ fields to the wrapper
            faqWrapper.appendChild(newFaq);
        });
    </script>

    <script>
        document.getElementById('add-section4').addEventListener('click', function() {
            const Section4Wrapper = document.getElementById('section4-wrapper');

            // Create a container div for the new FAQ fields
            const newSection4 = document.createElement('div');
            newSection4.classList.add('faq-item', 'py-3'); // Add spacing for better UI
            newSection4.innerHTML = `
    <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 4 Image
                                                    <span class="required">*</span></label>
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div id="preview_course_sec4_image"
                                                        style="display: none; margin:10px 0;">
                                                        <img src="" id="img_preview_course_sec4_image"
                                                            alt="Uploaded Image"
                                                            style="max-width: 100px; max-height: 100px;">
                                                    </div>
                                                    <div class="btn btn-default btn-file">
                                                        <i class="fa fa-paperclip"></i> Upload
                                                        <input class="form-control col-md-7 col-xs-12"
                                                            name="course_sec4_image[]" id="course_sec4_image"
                                                            type="file" required="required">
                                                    </div>
                                                    <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_imageAlt">Section 4 Image Alt <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec4_imageAlt[]" id="course_sec4_imageAlt"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_Name">Section 4 Name <span class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12" name="course_sec4_Name[]"
                                                        id="course_sec4_Name" type="text" value=""
                                                        required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_Role">Section 4 Role <span class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12" name="course_sec4_Role[]"
                                                        id="course_sec4_Role" type="text" value=""
                                                        required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec4_Desc">Section 4 Desc <span class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12" name="course_sec4_Desc[]"
                                                        id="course_sec4_Desc" type="text" value=""
                                                        required="required">
                                                </div>
                                            </div>
        `;

            // Append the new FAQ fields to the wrapper
            Section4Wrapper.appendChild(newSection4);
        });
    </script>

    <script>
        document.getElementById('add-section5').addEventListener('click', function() {
            const Section5Wrapper = document.getElementById('section5-wrapper');

            // Create a container div for the new FAQ fields
            const newSection5 = document.createElement('div');
            newSection5.classList.add('faq-item', 'py-3'); // Add spacing for better UI
            newSection5.innerHTML = `
<div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Section 5 Icon
                                                    Image
                                                    <span class="required">*</span></label>
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div id="preview_course_sec5_IconImage"
                                                        style="display: none; margin:10px 0;">
                                                        <img src="" id="img_preview_course_sec5_IconImage"
                                                            alt="Uploaded Image"
                                                            style="max-width: 100px; max-height: 100px;">
                                                    </div>
                                                    <div class="btn btn-default btn-file">
                                                        <i class="fa fa-paperclip"></i> Upload
                                                        <input class="form-control col-md-7 col-xs-12"
                                                            name="course_sec5_IconImage" id="course_sec5_IconImage"
                                                            type="file" required="required">
                                                    </div>
                                                    <div class="text-info">Image file format: .jpg, .jpeg, .png</div>
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec5_IconTitle">Section 5 Icon Title <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec5_IconTitle" id="course_sec5_IconTitle"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                                    for="course_sec5_IconDesc">Section 5 Icon Desc <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12"
                                                        name="course_sec5_IconDesc" id="course_sec5_IconDesc"
                                                        type="text" value="" required="required">
                                                </div>
                                            </div>
    `;

            // Append the new FAQ fields to the wrapper
            Section5Wrapper.appendChild(newSection5);
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#course_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_course_image').attr('src', e.target.result);
                    $('#preview_course_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#course_sec_1_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_course_sec_1_image').attr('src', e.target.result);
                    $('#preview_course_sec_1_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#course_sec_2_iconImage').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_course_sec_2_iconImage').attr('src', e.target.result);
                    $('#preview_course_sec_2_iconImage').show();
                };
                reader.readAsDataURL(file);
            });

            $('#course_sec3_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_course_sec3_image').attr('src', e.target.result);
                    $('#preview_course_sec3_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#course_sec3_IconImage1').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_course_sec3_IconImage1').attr('src', e.target.result);
                    $('#preview_course_sec3_IconImage1').show();
                };
                reader.readAsDataURL(file);
            });

            $('#course_sec3_IconImage2').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_course_sec3_IconImage2').attr('src', e.target.result);
                    $('#preview_course_sec3_IconImage2').show();
                };
                reader.readAsDataURL(file);
            });

            $('#course_sec3_IconImage3').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_course_sec3_IconImage3').attr('src', e.target.result);
                    $('#preview_course_sec3_IconImage3').show();
                };
                reader.readAsDataURL(file);
            });

            $('#course_sec4_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_course_sec4_image').attr('src', e.target.result);
                    $('#preview_course_sec4_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#course_sec5_IconImage').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_course_sec5_IconImage').attr('src', e.target.result);
                    $('#preview_course_sec5_IconImage').show();
                };
                reader.readAsDataURL(file);
            });



            $('#edit_course_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_course_image').attr('src', e.target.result);
                    $('#edit_preview_course_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_course_sec_1_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_course_sec_1_image').attr('src', e.target.result);
                    $('#edit_preview_course_sec_1_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_course_sec_2_iconImage').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_course_sec_2_iconImage').attr('src', e.target.result);
                    $('#edit_preview_course_sec_2_iconImage').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_course_sec3_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_course_sec3_image').attr('src', e.target.result);
                    $('#edit_preview_course_sec3_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_course_sec3_IconImage1').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_course_sec3_IconImage1').attr('src', e.target.result);
                    $('#edit_preview_course_sec3_IconImage1').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_course_sec3_IconImage2').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_course_sec3_IconImage2').attr('src', e.target.result);
                    $('#edit_preview_course_sec3_IconImage2').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_course_sec3_IconImage3').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_course_sec3_IconImage3').attr('src', e.target.result);
                    $('#edit_preview_course_sec3_IconImage3').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_course_sec4_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_course_sec4_image').attr('src', e.target.result);
                    $('#edit_preview_course_sec4_image').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_course_sec5_IconImage').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_course_sec5_IconImage').attr('src', e.target.result);
                    $('#edit_preview_course_sec5_IconImage').show();
                };
                reader.readAsDataURL(file);
            });
        });
    </script>

    <!-- datatable with buttons -->
    <script type="text/javascript">
        $('#add_dob').datepicker();
        $('#add_joining_date').datepicker();
        $('#edit_dob').datepicker();
        $('#edit_joining_date').datepicker();

        $(document).ready(function() {
            $('#datatable-responsive').DataTable({
                dom: 'Bfrtip',
                iDisplayLength: 10,
                buttons: [
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                    'pageLength'
                ],
                search: true
            });
        });

        $("#add").validate();
        $("#edit").validate();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {
            $("#blogCategory").select2({
                placeholder: "Select Categories",
                allowClear: true,
            });
            $("#edit_blogCategory").select2({
                placeholder: "Select Categories",
                allowClear: true,
            });
        })

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    <script>
        $('.courseCategory').on('change', function() {
            let categoryId = $(this).val();
            let url = "{{ route('admin.fetchSubCategory', '') }}/" + categoryId;
            $.ajax({
                url: url,
                type: 'POST',
                success: function(response) {
                    const {
                        category
                    } = response;

                    let options = '<option value="0" selected disabled>Select Sub Category</option>';
                    category.forEach(subCategory => {
                        options +=
                            `<option value="${subCategory.sub_category_id}">${subCategory.sub_category_name}</option>`;
                    });

                    $('select[name="course_subcategory_id"]').empty().append(options);
                },
                error: function(xhr, status, error) {
                    console.log('Some error occurred:', error);
                }
            });
        })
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
            ButtonView,
            Plugin,
            Alignment,
            Autoformat,
            AutoImage,
            Autosave,
            Base64UploadAdapter,
            BlockQuote,
            Bold,
            Essentials,
            FontBackgroundColor,
            Font,
            FontColor,
            FontFamily,
            FontSize,
            GeneralHtmlSupport,
            Heading,
            HorizontalLine,
            ImageBlock,
            ImageCaption,
            ImageInline,
            ImageInsert,
            ImageInsertViaUrl,
            ImageResize,
            ImageStyle,
            ImageTextAlternative,
            ImageToolbar,
            ImageUpload,
            Indent,
            IndentBlock,
            Italic,
            Link,
            LinkImage,
            List,
            ListProperties,
            MediaEmbed,
            Paragraph,
            PasteFromOffice,
            Strikethrough,
            Table,
            TableCaption,
            TableCellProperties,
            TableColumnResize,
            TableProperties,
            TableToolbar,
            TextTransformation,
            TodoList,
            Underline
        } from 'ckeditor5';

        const LICENSE_KEY =
            'eyJhbGciOiJFUzI1NiJ9.eyJleHAiOjE3MzUzNDM5OTksImp0aSI6ImZkMzljYTI2LWIyNGEtNDk5OS1iNThiLTQ5YThhNGQ2NjkyMyIsInVzYWdlRW5kcG9pbnQiOiJodHRwczovL3Byb3h5LWV2ZW50LmNrZWRpdG9yLmNvbSIsImRpc3RyaWJ1dGlvbkNoYW5uZWwiOlsiY2xvdWQiLCJkcnVwYWwiLCJzaCJdLCJ3aGl0ZUxhYmVsIjp0cnVlLCJsaWNlbnNlVHlwZSI6InRyaWFsIiwiZmVhdHVyZXMiOlsiKiJdLCJ2YyI6IjVmNDIxNGM1In0.CmXB1H_uMUniK5cRalEr7giNGpKepIMxrgbbXhZlhn7TnW5khYnlneBpmap2wqXO80HISPloZjXXLmhYeoLPHw';


        var editors = document.querySelectorAll('.ck_editor');
        var editorConfig = {
            toolbar: {
                items: [
                    'heading',
                    '|',
                    'fontSize',
                    'fontFamily',
                    'fontColor',
                    'fontBackgroundColor',
                    '|',
                    'bold',
                    'italic',
                    'underline',
                    'strikethrough',
                    '|',
                    'horizontalLine',
                    'link',
                    'insertImage',
                    'mediaEmbed',
                    'insertTable',
                    'blockQuote',
                    '|',
                    'alignment',
                    '|',
                    'bulletedList',
                    'numberedList',
                    'todoList',
                    'outdent',
                    'indent',
                ],
                shouldNotGroupWhenFull: false
            },
            plugins: [
                Alignment,
                Autoformat,
                AutoImage,
                Autosave,
                Base64UploadAdapter,
                BlockQuote,
                Bold,
                Essentials,
                FontBackgroundColor,
                FontColor,
                FontFamily,
                FontSize,
                GeneralHtmlSupport,
                Heading,
                HorizontalLine,
                ImageBlock,
                ImageCaption,
                ImageInline,
                ImageInsert,
                ImageInsertViaUrl,
                ImageResize,
                ImageStyle,
                ImageTextAlternative,
                ImageToolbar,
                ImageUpload,
                Indent,
                IndentBlock,
                Italic,
                Link,
                LinkImage,
                List,
                ListProperties,
                MediaEmbed,
                Paragraph,
                PasteFromOffice,
                Strikethrough,
                Table,
                TableCaption,
                TableCellProperties,
                TableColumnResize,
                TableProperties,
                TableToolbar,
                TextTransformation,
                TodoList,
                Underline
            ],
            fontFamily: {
                supportAllValues: true
            },
            fontSize: {
                options: [10, 12, 14, 'default', 18, 20, 22],
                supportAllValues: true
            },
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
            htmlSupport: {
                allow: [{
                    name: /^.*$/,
                    styles: true,
                    attributes: true,
                    classes: true
                }]
            },
            image: {
                toolbar: [
                    'toggleImageCaption',
                    'imageTextAlternative',
                    '|',
                    'imageStyle:inline',
                    'imageStyle:wrapText',
                    'imageStyle:breakText',
                    '|',
                    'resizeImage'
                ]
            },
            licenseKey: LICENSE_KEY,
            link: {
                addTargetToExternalLinks: true,
                defaultProtocol: 'https://',
                decorators: {
                    toggleDownloadable: {
                        mode: 'manual',
                        label: 'Downloadable',
                        attributes: {
                            download: 'file'
                        }
                    }
                }
            },
            list: {
                properties: {
                    styles: true,
                    startIndex: true,
                    reversed: true
                }
            },
            placeholder: 'Type or paste your content here!',
            table: {
                contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells', 'tableProperties',
                    'tableCellProperties'
                ]
            }
        };

        editors.forEach(element => {
            ClassicEditor
                .create(element, editorConfig)
                .catch(error => console.error(error));
        });

        // Handle fetching and editing blog category
        $(document).ready(function() {
            $(document).on('click', '.edit-category-btn', function(e) {
                e.preventDefault();

                var courseId = $(this).data('courseId');
                $('.list').removeClass('active');
                $('.edit').show();

                var url = "{{ route('admin.fetchCourseInfo', '') }}/" + courseId;

                $.ajax({
                    url: url,
                    type: 'POST',
                    success: function(response) {
                        const editData = response.category;
                        console.log(editData);

                        // Populate the form fields with the fetched data
                        $('#edit_course_name').val(editData.course_name);
                        $('#edit_course_sku').val(editData.course_sku.replace(/-/g, ' '));
                        $('#edit_course_description').val(editData.course_description);
                        $('#edit_course_category_id').val(editData.course_category_id);
                        $('#edit_course_institution_name').val(editData
                            .course_institution_name);
                        $('#edit_course_tag').val(editData.course_tag);
                        $('#edit_course_type').val(editData.course_type);
                        $('#edit_course_duration').val(editData.course_duration);
                        $('#edit_course_start_time').val(editData.course_start_time);
                        $('#edit_course_image_alt').val(editData.course_image_alt);
                        $('#edit_course_sec_1_title').val(editData.course_sec_1_title);
                        $('#edit_course_sec_1_image_alt').val(editData.course_sec_1_image_alt);
                        $('#edit_course_sec_2_title').val(editData.course_sec_2_title);
                        $('#edit_edit_course_sec_2_iconHeading').val(editData
                            .edit_course_sec_2_iconHeading);
                        $('#edit_edit_course_sec_2_iconImageAlt').val(editData
                            .edit_course_sec_2_iconImageAlt);
                        $('#edit_course_sec3_title').val(editData.course_sec3_title);
                        $('#edit_course_sec3_imageAlt').val(editData.course_sec3_imageAlt);
                        $('#edit_course_sec3_IconHeading1').val(editData
                            .course_sec3_IconHeading1);
                        $('#edit_course_sec3_IconDesc1').val(editData.course_sec3_IconDesc1);
                        $('#edit_course_sec3_IconHeading2').val(editData
                            .course_sec3_IconHeading2);
                        $('#edit_course_sec3_IconDesc2').val(editData.course_sec3_IconDesc2);
                        $('#edit_course_sec3_IconHeading3').val(editData
                            .course_sec3_IconHeading3);
                        $('#edit_course_sec3_IconDesc3').val(editData.course_sec3_IconDesc3);
                        $('#edit_course_sec4_title').val(editData.course_sec4_title);
                        $('#edit_course_sec4_imageAlt').val(editData.course_sec4_imageAlt);
                        $('#edit_course_sec4_Name').val(editData.course_sec4_Name);
                        $('#edit_course_sec4_Role').val(editData.course_sec4_Role);
                        $('#edit_course_sec4_Desc').val(editData.course_sec4_Desc);
                        $('#edit_course_sec5_title').val(editData.course_sec5_title);
                        $('#edit_course_sec5_desc').val(editData.course_sec5_desc);
                        $('#edit_course_sec5_IconTitle').val(editData.course_sec5_IconTitle);
                        $('#edit_course_sec5_IconDesc').val(editData.course_sec5_IconDesc);

                        // edit_preview_course_image
                        // edit_preview_course_sec_1_image
                        // edit_preview_course_sec_2_iconImage
                        // edit_preview_course_sec3_image
                        // edit_preview_course_sec3_IconImage1
                        // edit_preview_course_sec3_IconImage2
                        // edit_preview_course_sec3_IconImage3
                        // edit_preview_course_sec4_image
                        // edit_preview_course_sec5_IconImage

                        $('#edit_img_preview_course_sec_1_image').attr('src', location.origin +
                            '/' +
                            editData
                            .course_sec_1_image);
                        $("#edit_preview_course_sec_1_image").show();

                        $('#edit_img_preview_course_sec3_image').attr('src', location.origin +
                            '/' +
                            editData
                            .course_sec3_image);
                        $("#edit_preview_course_sec3_image").show();

                        $('#edit_img_preview_course_image').attr('src', location.origin + '/' +
                            editData
                            .course_image);
                        $("#edit_preview_course_image").show();

                        $('#edit_img_preview_course_sec_2_iconImage').attr('src', location
                            .origin + '/' +
                            editData
                            .course_sec_2_iconImage);
                        $("#edit_preview_course_sec_2_iconImage").show();

                        $('#edit_img_preview_course_sec3_IconImage1').attr('src', location
                            .origin + '/' +
                            editData
                            .course_sec3_IconImage1);
                        $("#edit_preview_course_sec3_IconImage1").show();

                        $('#edit_img_preview_course_sec3_IconImage2').attr('src', location
                            .origin + '/' +
                            editData
                            .course_sec3_IconImage2);
                        $("#edit_preview_course_sec3_IconImage2").show();

                        $('#edit_img_preview_course_sec3_IconImage3').attr('src', location
                            .origin + '/' +
                            editData
                            .course_sec3_IconImage3);
                        $("#edit_preview_course_sec3_IconImage3").show();

                        $('#edit_img_preview_course_sec4_image').attr('src', location.origin +
                            '/' +
                            editData
                            .course_sec4_image);
                        $("#edit_preview_course_sec4_image").show();

                        $('#edit_img_preview_course_sec5_IconImage').attr('src', location
                            .origin + '/' +
                            editData
                            .course_sec5_IconImage);
                        $("#edit_preview_course_sec5_IconImage").show();

                        ClassicEditor
                            .create(document.querySelector('#edit_course_sec_1_desc'), {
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
                                editor.setData(editData.course_sec_1_desc);
                            });

                        ClassicEditor
                            .create(document.querySelector('#edit_course_description'), {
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
                                editor.setData(editData.course_description);
                            });


                        // Update the action URL for the form
                        url = "{{ route('admin.updateCourse', '') }}/" + courseId;
                        $('#updateCourseForm').attr('action', url);
                    },
                    error: function(xhr, status, error) {
                        console.log('Some error occurred:', error);
                    }
                });
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            $(document).on('click', '.edit-status-button', function(e) {
                e.preventDefault();

                var blogId = $(this).data('blog-id');
                var currentButton = $(this);

                var url = "";
                url = url.replace(':blogId', blogId);

                // $.ajax({
                //     url: url,
                //     type: 'POST',
                //     data: {
                //         status: $(this).data('status')
                //     },
                //     headers: {
                //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                //     },
                //     success: function(response) {
                //         console.log(response);

                //         if (response.status == 200) {

                //             if (response.blogStatus == 0) {
                //                 // Show block button (inactive) and hide active button
                //                 currentButton.closest('.btnshhh').find('.block-button').show();
                //                 currentButton.closest('.btnshhh').find('.active-button').hide();
                //             } else if (response.blogStatus == 1) {
                //                 // Show active button and hide block button
                //                 currentButton.closest('.btnshhh').find('.active-button').show();
                //                 currentButton.closest('.btnshhh').find('.block-button').hide();
                //             }
                //         }

                //     },
                //     error: function(xhr, status, error) {
                //         console.log('Some error occurred:', error);
                //     }
                // });
            });
        });
    </script>
@endsection
