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
                                        Blog Category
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
                                                            @foreach ($blogCategoryList as $categories)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $categories->blogsCategory_id }}</td>
                                                                    <td>
                                                                        <img src="{{ $categories->blogsCategory_image }}"
                                                                            width="25" height="25"
                                                                            alt="Category Image">
                                                                    </td>
                                                                    <td>{{ $categories->blogsCategory_name }}</td>
                                                                    <td>{{ date('d-M-Y', (int) $categories->blogsCategory_createdAt) }}


                                                                    </td>
                                                                    <td>
                                                                        @if ($categories->blogsCategory_status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($categories->blogsCategory_status == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-product-id="{{ $categories->blogsCategory_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="productUpdateStatusBtn statusGreenBtn btn rounded {{ $categories->blogsCategory_status == 1 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->blogsCategory_id }}"
                                                                            data-product-status="0">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="productUpdateStatusBtn statusRedBtn btn rounded {{ $categories->blogsCategory_status == 0 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $categories->blogsCategory_id }}"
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
                                                <form method="POST" action="{{ route('admin.addBlogCategoryPanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">
                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Category
                                                                Image</label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_blogsCategory_image"
                                                                    style="display: none;">
                                                                    <img src="" id="img_preview_blogsCategory_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="blogsCategory_image" id="blogsCategory_image"
                                                                    type="file" class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_image_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Category
                                                                Image Arabic</label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_blogsCategory_image_arabic"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="img_preview_blogsCategory_image_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="blogsCategory_image_arabic"
                                                                    id="blogsCategory_image_arabic" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Name <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogsCategory_name" id="blogsCategory_name"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_name_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Name Arabic <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogsCategory_name_arabic"
                                                                    id="blogsCategory_name_arabic" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Description <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                {{-- <textarea class="form-control ck_editor" name="blogsCategory_desc" id="blogsCategory_desc" cols="30"
                                                                    rows="10"></textarea> --}}
                                                                <input name="blogsCategory_desc" id="blogsCategory_desc"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Description Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                {{-- <textarea class="form-control ck_editor" name="blogsCategory_desc_arabic" id="blogsCategory_desc_arabic"
                                                                    cols="30" rows="10"></textarea> --}}
                                                                <input name="blogsCategory_desc_arabic"
                                                                    id="blogsCategory_desc_arabic" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_sku"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Sku <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogsCategory_sku" id="blogsCategory_sku"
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
                                                            <label for="blogsCategory_image"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Category
                                                                Image</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_blogsCategory_image"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_blogsCategory_image"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="blogsCategory_image"
                                                                    id="edit_blogsCategory_image" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_image_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Category
                                                                Image Arabic</label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_blogsCategory_image_arabic"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_blogsCategory_image_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;"><small
                                                                        class="form-text text-muted">500 x 500 px</small>
                                                                </div>
                                                                <input name="blogsCategory_image_arabic"
                                                                    id="edit_blogsCategory_image_arabic" type="file"
                                                                    class="form-control-file pt-2">
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Name <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogsCategory_name"
                                                                    id="edit_blogsCategory_name" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_name_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Name Arabic<span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogsCategory_name_arabic"
                                                                    id="edit_blogsCategory_name_arabic" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Description <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                {{-- <textarea class="form-control ck_editor" name="blogsCategory_desc" id="edit_blogsCategory_desc" cols="30"
                                                                    rows="10"></textarea> --}}
                                                                <input name="blogsCategory_desc"
                                                                    id="edit_blogsCategory_desc" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_desc_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Description Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                {{-- <textarea class="form-control ck_editor" name="blogsCategory_desc_arabic" id="edit_blogsCategory_desc_arabic"
                                                                    cols="30" rows="10"></textarea> --}}
                                                                <input name="blogsCategory_desc_arabic"
                                                                    id="edit_blogsCategory_desc_arabic" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>


                                                        <div class="position-relative row form-group">
                                                            <label for="blogsCategory_sku"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category Sku <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogsCategory_sku"
                                                                    id="edit_blogsCategory_sku" placeholder=""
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
            $('#blogsCategory_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_blogsCategory_image').attr('src', e.target.result);
                    $('#preview_blogsCategory_image').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_blogsCategory_image').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_blogsCategory_image').attr('src', e.target.result);
                    $('#edit_preview_blogsCategory_image').show();
                };
                reader.readAsDataURL(file);
            });

            // add image product icon
            $('#blogsCategory_image_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_blogsCategory_image_arabic').attr('src', e.target.result);
                    $('#preview_blogsCategory_image_arabic').show();
                };
                reader.readAsDataURL(file);
            });

            // edit image product icon 
            $('#edit_blogsCategory_image_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_blogsCategory_image_arabic').attr('src', e.target.result);
                    $('#edit_preview_blogsCategory_image_arabic').show();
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

                console.log(productID);
                var url = "{{ route('admin.fetchBlogCategoryPanel', ':productID') }}";
                url = url.replace(':productID', productID);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_blogsCategory_name').val(editData.blogsCategory_name);
                        $('#edit_blogsCategory_name_arabic').val(editData
                            .blogsCategory_name_arabic);
                        $('#edit_blogsCategory_sku').val(editData.blogsCategory_sku);
                        $('#edit_blogsCategory_desc').val(editData.blogsCategory_desc);
                        $('#edit_blogsCategory_desc_arabic').val(editData
                            .blogsCategory_desc_arabic);

                        $('#edit_img_preview_blogsCategory_image').attr('src', editData
                            .blogsCategory_image);
                        $("#edit_preview_blogsCategory_image").show();

                        $('#edit_img_preview_blogsCategory_image_arabic').attr('src', editData
                            .blogsCategory_image_arabic);
                        $("#edit_preview_blogsCategory_image_arabic").show();

                        // ClassicEditor
                        //     .create(document.querySelector('#edit_blogsCategory_desc'), {
                        //         plugins: [
                        //             Essentials,
                        //             Bold,
                        //             Italic,
                        //             Font,
                        //             FontSize,
                        //             FontFamily,
                        //             FontColor,
                        //             FontBackgroundColor,
                        //             Underline,
                        //             Strikethrough,
                        //             Superscript,
                        //             Subscript,
                        //             Paragraph,
                        //             Highlight,
                        //             Code,
                        //             Alignment,
                        //             Indent,
                        //             Link,
                        //             BlockQuote,
                        //             Table,
                        //             TableToolbar,
                        //             Image,
                        //             ImageToolbar,
                        //             ImageCaption,
                        //             ImageUpload,
                        //             ImageStyle,
                        //             ImageResize,
                        //             List,
                        //             MediaEmbed,
                        //             PasteFromOffice,
                        //             Heading,
                        //             Autoformat,
                        //             TodoList,
                        //             Base64UploadAdapter // Add the Base64UploadAdapter plugin
                        //         ],
                        //         heading: {
                        //             options: [{
                        //                     model: 'paragraph',
                        //                     title: 'Paragraph',
                        //                     class: 'ck-heading_paragraph'
                        //                 },
                        //                 {
                        //                     model: 'heading1',
                        //                     view: 'h1',
                        //                     title: 'Heading 1',
                        //                     class: 'ck-heading_heading1'
                        //                 },
                        //                 {
                        //                     model: 'heading2',
                        //                     view: 'h2',
                        //                     title: 'Heading 2',
                        //                     class: 'ck-heading_heading2'
                        //                 },
                        //                 {
                        //                     model: 'heading3',
                        //                     view: 'h3',
                        //                     title: 'Heading 3',
                        //                     class: 'ck-heading_heading3'
                        //                 },
                        //                 {
                        //                     model: 'heading4',
                        //                     view: 'h4',
                        //                     title: 'Heading 4',
                        //                     class: 'ck-heading_heading4'
                        //                 },
                        //                 {
                        //                     model: 'heading5',
                        //                     view: 'h5',
                        //                     title: 'Heading 5',
                        //                     class: 'ck-heading_heading5'
                        //                 },
                        //                 {
                        //                     model: 'heading6',
                        //                     view: 'h6',
                        //                     title: 'Heading 6',
                        //                     class: 'ck-heading_heading6'
                        //                 }
                        //             ]
                        //         },
                        //         toolbar: {
                        //             items: [
                        //                 'undo', 'redo', '|',
                        //                 'bold', 'italic', 'underline',
                        //                 'strikethrough',
                        //                 '|',
                        //                 'fontSize', 'fontFamily',
                        //                 'fontColor',
                        //                 'fontBackgroundColor', '|',
                        //                 'superscript', 'subscript', '|',
                        //                 'highlight', '|',
                        //                 'code', '|',
                        //                 'alignment', '|',
                        //                 'indent', 'outdent', '|',
                        //                 'link', '|',
                        //                 'paragraph', '|',
                        //                 'blockQuote', '|',
                        //                 'insertTable', '|',
                        //                 'imageUpload', '|',
                        //                 'mediaEmbed', '|',
                        //                 'bulletedList', 'numberedList',
                        //                 'todoList', '|',
                        //                 'heading'
                        //             ],
                        //             shouldNotGroupWhenFull: true,
                        //             viewportTopOffset: 100
                        //         }
                        //     })
                        //     .then(editor => {
                        //         editor.setData(editData.blogsCategory_desc);
                        //     });

                        // ClassicEditor
                        //     .create(document.querySelector('#edit_blogsCategory_desc_arabic'), {
                        //         plugins: [
                        //             Essentials,
                        //             Bold,
                        //             Italic,
                        //             Font,
                        //             FontSize,
                        //             FontFamily,
                        //             FontColor,
                        //             FontBackgroundColor,
                        //             Underline,
                        //             Strikethrough,
                        //             Superscript,
                        //             Subscript,
                        //             Paragraph,
                        //             Highlight,
                        //             Code,
                        //             Alignment,
                        //             Indent,
                        //             Link,
                        //             BlockQuote,
                        //             Table,
                        //             TableToolbar,
                        //             Image,
                        //             ImageToolbar,
                        //             ImageCaption,
                        //             ImageUpload,
                        //             ImageStyle,
                        //             ImageResize,
                        //             List,
                        //             MediaEmbed,
                        //             PasteFromOffice,
                        //             Heading,
                        //             Autoformat,
                        //             TodoList,
                        //             Base64UploadAdapter // Add the Base64UploadAdapter plugin
                        //         ],
                        //         heading: {
                        //             options: [{
                        //                     model: 'paragraph',
                        //                     title: 'Paragraph',
                        //                     class: 'ck-heading_paragraph'
                        //                 },
                        //                 {
                        //                     model: 'heading1',
                        //                     view: 'h1',
                        //                     title: 'Heading 1',
                        //                     class: 'ck-heading_heading1'
                        //                 },
                        //                 {
                        //                     model: 'heading2',
                        //                     view: 'h2',
                        //                     title: 'Heading 2',
                        //                     class: 'ck-heading_heading2'
                        //                 },
                        //                 {
                        //                     model: 'heading3',
                        //                     view: 'h3',
                        //                     title: 'Heading 3',
                        //                     class: 'ck-heading_heading3'
                        //                 },
                        //                 {
                        //                     model: 'heading4',
                        //                     view: 'h4',
                        //                     title: 'Heading 4',
                        //                     class: 'ck-heading_heading4'
                        //                 },
                        //                 {
                        //                     model: 'heading5',
                        //                     view: 'h5',
                        //                     title: 'Heading 5',
                        //                     class: 'ck-heading_heading5'
                        //                 },
                        //                 {
                        //                     model: 'heading6',
                        //                     view: 'h6',
                        //                     title: 'Heading 6',
                        //                     class: 'ck-heading_heading6'
                        //                 }
                        //             ]
                        //         },
                        //         toolbar: {
                        //             items: [
                        //                 'undo', 'redo', '|',
                        //                 'bold', 'italic', 'underline',
                        //                 'strikethrough',
                        //                 '|',
                        //                 'fontSize', 'fontFamily',
                        //                 'fontColor',
                        //                 'fontBackgroundColor', '|',
                        //                 'superscript', 'subscript', '|',
                        //                 'highlight', '|',
                        //                 'code', '|',
                        //                 'alignment', '|',
                        //                 'indent', 'outdent', '|',
                        //                 'link', '|',
                        //                 'paragraph', '|',
                        //                 'blockQuote', '|',
                        //                 'insertTable', '|',
                        //                 'imageUpload', '|',
                        //                 'mediaEmbed', '|',
                        //                 'bulletedList', 'numberedList',
                        //                 'todoList', '|',
                        //                 'heading'
                        //             ],
                        //             shouldNotGroupWhenFull: true,
                        //             viewportTopOffset: 100
                        //         }
                        //     })
                        //     .then(editor => {
                        //         editor.setData(editData.blogsCategory_desc_arabic);
                        //     });

                        $('#productEditForm').attr('action',
                            "{{ route('admin.updateBlogCategoryPanel', '') }}/" +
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
                    url: "{{ route('admin.updateBlogCategoryStatusPanel', ':productID') }}"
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
