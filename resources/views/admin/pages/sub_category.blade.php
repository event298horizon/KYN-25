@extends('admin.layouts.panel_layout')

@section('main')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/42.0.1/ckeditor5.css" />

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h3 class="head-title"><i class="fa fa-users"></i><small> Manage Sub Category</small></h3>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    </ul>
                    <div class="clearfix"></div>
                </div>

                <div class="x_content">
                    <div class="" data-example-id="togglable-tabs">

                        <ul class="nav nav-tabs bordered">
                            <li class="list active"><a href="#tab_category_list" role="tab" data-toggle="tab"
                                    aria-expanded="true"><i class="fa fa-list-ol"></i> Sub Category List</a> </li>


                            <li class="add"><a href="#tab_add_category" role="tab" data-toggle="tab"
                                    aria-expanded="false"><i class="fa fa-plus-square-o"></i> Add Sub Category</a> </li>

                            <li class="edit active" style="display: none;"><a href="#tab_edit_category" role="tab"
                                    data-toggle="tab" aria-expanded="false"><i class="fa fa-pencil-square-o"></i> Edit Sub
                                    Category</a> </li>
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
                                                <th>Category</th>
                                                <th>Sub Category</th>
                                                {{-- <th>Category SKU</th>
                                                <th>Meta Title</th>
                                                <th>Meta Desc</th>
                                                <th>Meta Keywords</th> --}}
                                                <th>Date</th>
                                                <th style="text-align: center">Status</th>
                                                <th style="text-align: center">Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($subCategory as $index => $category)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td> {{ $category->sub_category_id }} </td>
                                                    <td> {{ $category->category_name }} </td>
                                                    <td> {{ $category->sub_category_name }} </td>
                                                    <td> {{ date('d-m-Y h:i A', $category->sub_category_created_at) }} </td>
                                                    <td style="text-align: center">
                                                        @if ($category->sub_category_status == 'active')
                                                            <span
                                                                class="label label-success">{{ Str::upper($category->sub_category_status) }}</span>
                                                        @else
                                                            <span
                                                                class="label label-danger">{{ Str::upper($category->sub_category_status) }}</span>
                                                        @endif
                                                    </td>
                                                    </td>
                                                    <td>
                                                        <div
                                                            style="display: flex; align-items: center; justify-content: center; border-bottom: 0; border-left: 0;">
                                                            <a href="#tab_edit_category"
                                                                data-category-id="{{ $category->sub_category_id }}"
                                                                role="tab" data-toggle="tab" aria-expanded="false"
                                                                class="btn btn-info btn-xs edit-category-btn"><i
                                                                    class="fa fa-pencil-square-o"></i></a>

                                                            <form
                                                                action="{{ route('admin.updateSubCategoryStatus', $category->sub_category_id) }}"
                                                                method="POST" class="btnshhh">
                                                                @csrf
                                                                <button type="submit" name="status" value="1"
                                                                    class="btn btn-danger btn-xs block-button"
                                                                    style="display: {{ $category->sub_category_status == 'active' ? 'block' : 'none' }}">
                                                                    <i class="fa fa-ban"></i>
                                                                </button>
                                                                <button type="submit" name="status" value="0"
                                                                    class="btn btn-success btn-xs active-button"
                                                                    style="display: {{ $category->sub_category_status == 'inactive' ? 'block' : 'none' }}">
                                                                    <i class="fa fa-check"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>


                            <div class="tab-pane fade in" id="tab_add_category">
                                <form id="addBlogForm" method="POST" action="{{ route('admin.addSubCategory') }}"
                                    class="x_content new_x_content" enctype="multipart/form-data">
                                    @csrf

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Select
                                            Category
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <select class="form-control col-md-7 col-xs-12" name="sub_category_cid"
                                                id="sub_category_cid" value=""
                                                required="required">
                                                <option value="0" selected disabled>Select Category</option>
                                                @foreach ($categoryList as $list)
                                                    <option value="{{ $list->category_id }}">{{ $list->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div id="subcategory-wrapper">
                                        <div class="subcategory-item">
                                            <div class="item form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Sub Category
                                                    Name
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-7 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12" name="sub_category_name[]"
                                                        id="sub_category_name" value="" placeholder="Enter Sub Category Name"
                                                        required="required" type="text">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Sub Category SKU
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="category_sku"
                                                id="category_sku" value="" placeholder="Enter Category SKU"
                                                required="required" type="text">
                                        </div>
                                    </div> --}}
                                    {{-- <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Meta Title
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="category_meta_title"
                                                id="category_meta_title" value=""
                                                placeholder="Enter Category Meta Title" required="required"
                                                type="text">
                                        </div>
                                    </div>


                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Meta Desc
                                            <span class="required">*</span>
                                        </label>

                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <textarea class="form-control col-md-7 col-xs-12 ck_editor" name="category_meta_desc" id="category_meta_desc"
                                                value="" placeholder="Enter Description" type="text"></textarea>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Meta
                                            Keywords<span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="category_meta_keywords"
                                                id="category_meta_keywords" value=""
                                                placeholder="Enter Category Meta Keywords" required="required"
                                                type="text">
                                        </div>
                                    </div> --}}

                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-6 col-md-offset-3">
                                            <a href="" class="btn btn-primary">Cancel</a>
                                            <button type="button" class="btn btn-secondary" id="add-subcategory">Add More</button>
                                            <button id="send" type="submit" class="btn btn-success">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade in" id="tab_edit_category">
                                <form id="updateCategoryForm" method="POST" class="x_content new_x_content"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Select Category
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <select class="form-control col-md-7 col-xs-12" name="sub_category_cid"
                                                id="edit_sub_category_cid" value=""
                                                placeholder="Enter Category Name" required="required">
                                                <option value="0" selected disabled>Select Category</option>
                                                @foreach ($categoryList as $list)
                                                    <option value="{{ $list->category_id }}">{{ $list->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Sub Category
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="sub_category_name"
                                                id="edit_sub_category_name" value="" placeholder="Enter Category"
                                                required="required" type="text">
                                        </div>
                                    </div>


                                    {{-- <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Category
                                            SKU <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="category_sku"
                                                id="edit_category_sku" value="" placeholder="Enter Category SKU"
                                                required="required" type="text">
                                        </div>
                                    </div>
                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Meta
                                            Title<span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="category_meta_title"
                                                id="edit_category_meta_title" value=""
                                                placeholder="Enter Category Meta Title" required="required"
                                                type="text">
                                        </div>
                                    </div>


                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Meta Dis
                                            <span class="required">*</span>
                                        </label>

                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <textarea class="form-control col-md-7 col-xs-12 ck_editor" name="category_meta_desc" id="edit_category_meta_desc"
                                                value="" placeholder="Enter Description" type="text"></textarea>
                                        </div>
                                    </div>


                                    <div class="item form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Meta Key
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-7 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="category_meta_keywords"
                                                id="edit_category_meta_keywords" value=""
                                                placeholder="Enter Category Meta Keywords" required="required"
                                                type="text">
                                        </div>
                                    </div> --}}
                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-6 col-md-offset-3">
                                            <a href="" class="btn btn-primary">Cancel</a>
                                            <button id="send" type="submit" class="btn btn-success">Update</button>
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

    <!-- datatable with buttons -->
    <script type="text/javascript">
        $('#add_dob').datepicker();
        $('#add_joining_date').datepicker();
        $('#edit_dob').datepicker();
        $('#edit_joining_date').datepicker();

        $(document).ready(function() {
            $('#datatable-responsive').DataTable({
                dom: 'Bfrtip',
                bAutoWidth: false,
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
            document.getElementById('add-subcategory').addEventListener('click', function () {
                const subcategoryWrapper = document.getElementById('subcategory-wrapper');
                const newSubcategory = document.createElement('div');
                newSubcategory.classList.add('subcategory-item');
                newSubcategory.innerHTML = `
                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="sub_category_name">Sub Category Name <span class="required">*</span></label>
                        <div class="col-md-7 col-sm-6 col-xs-12">
                            <input class="form-control col-md-7 col-xs-12" name="sub_category_name[]"
                            id="sub_category_name" value="" placeholder="Enter Sub Category Name"  type="text">
                        </div>
                    </div>
                `;
                subcategoryWrapper.appendChild(newSubcategory);
            });
        </script>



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
            ImageResize,
            List,
            MediaEmbed,
            PasteFromOffice,
            Heading,
            Autoformat,
            TodoList
        } from 'ckeditor5';

        // Handle fetching and editing blog category
        $(document).ready(function() {
            $(document).on('click', '.edit-category-btn', function(e) {
                e.preventDefault();

                var categoryId = $(this).data('categoryId');
                $('.list').removeClass('active');
                $('.edit').show();

                var url = "{{ route('admin.fetchSubCategoryInfo', '') }}/" + categoryId;

                $.ajax({
                    url: url,
                    type: 'POST',
                    success: function(response) {
                        const editData = response.category;
                        console.log(editData);

                        // Populate the form fields with the fetched data
                        $('#edit_sub_category_cid').val(editData.sub_category_cid);
                        $('#edit_sub_category_name').val(editData.sub_category_name);
                        // $('#edit_category_sku').val(editData.category_sku.replace(/-/g, ' '));
                        // $('#edit_category_meta_title').val(editData.category_meta_title);
                        // $('#edit_category_meta_desc').val(editData.category_meta_desc);
                        // $('#edit_category_meta_keywords').val(editData.category_meta_keywords);


                        // Update the action URL for the form
                        url = "{{ route('admin.updateSubCategory', '') }}/" + categoryId;
                        $('#updateCategoryForm').attr('action', url);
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
