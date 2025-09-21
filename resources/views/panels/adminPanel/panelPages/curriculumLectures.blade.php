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
                                        Curriculum Lectures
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
                                                                <th>Curriculum Id</th>
                                                                <th>Name</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($GetCurriculum as $lectures)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $lectures->cclectures_id }}</td>
                                                                    <td>{{ $lectures->curriculum_heading }}</td>
                                                                    <td>{{ $lectures->cclectures_name }}</td>
                                                                    <td>{{ date('d-M-Y', (int) $lectures->cclectures_createdAt) }}
                                                                    </td>
                                                                    <td>
                                                                        @if ($lectures->cclectures_status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($lectures->cclectures_status == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-product-id="{{ $lectures->cclectures_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="productUpdateStatusBtn statusGreenBtn btn rounded {{ $lectures->cclectures_status == 0 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $lectures->cclectures_id }}"
                                                                            data-product-status="1">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="productUpdateStatusBtn statusRedBtn btn rounded {{ $lectures->cclectures_status == 1 ? '' : 'd-none' }}"
                                                                            data-product-id="{{ $lectures->cclectures_id }}"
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
                                                <form method="POST"
                                                    action="{{ route('admin.addCourseCurriculumLecturePanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">
                                                        <div class="position-relative row form-group">
                                                            <label for="cclectures_curriculum_id"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Curriculum
                                                                <span class="label_astrisk">*</span></label>
                                                            <div class="col-sm-9">
                                                                <select name="cclectures_curriculum_id"
                                                                    id="cclectures_curriculum_id" class="form-control"
                                                                    required>
                                                                    @foreach ($CurriculumList as $item)
                                                                        <option value="{{ $item->curriculum_id }}">
                                                                            {{ $item->curriculum_heading }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="cclectures_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Lecture Name <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="cclectures_name" id="cclectures_name"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        {{-- <div class="position-relative row form-group">
                                                            <label for="sub_category_description"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sub-Category Description <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="sub_category_description" id="sub_category_description" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="position-relative row form-group">
                                                            <label for="sub_category_sku"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sub-Category Sku <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="sub_category_sku" id="sub_category_sku"
                                                                    placeholder="" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="sub_category_meta_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sub-Category Meta Title <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="sub_category_meta_title"
                                                                    id="sub_category_meta_title" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="sub_category_meta_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sub-Category Meta Desc <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="sub_category_meta_desc"
                                                                    id="sub_category_meta_desc" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="sub_category_meta_keywords"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sub-Category Meta Keywords <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="sub_category_meta_keywords"
                                                                    id="sub_category_meta_keywords" placeholder=""
                                                                    type="text" class="form-control" required>
                                                            </div>
                                                        </div> --}}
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
                                                            <label for="cclectures_curriculum_id"
                                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                Curriculum
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="cclectures_curriculum_id"
                                                                    id="edit_cclectures_curriculum_id"
                                                                    class="form-control">
                                                                    @foreach ($CurriculumList as $item)
                                                                        <option value="{{ $item->curriculum_id }}">
                                                                            {{ $item->curriculum_heading }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="cclectures_name"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Lecture Name
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="cclectures_name" id="edit_cclectures_name"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        {{-- <div class="position-relative row form-group">
                                                            <label for="sub_category_description"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sub-Category Description
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="sub_category_description" id="edit_sub_category_description"
                                                                    cols="30" rows="10"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="position-relative row form-group">
                                                            <label for="sub_category_sku"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sub-Category Sku
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="sub_category_sku" id="edit_sub_category_sku"
                                                                    placeholder="" type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="sub_category_meta_title"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sub-Category Meta Title
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="sub_category_meta_title"
                                                                    id="edit_sub_category_meta_title" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="sub_category_meta_desc"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sub-Category Meta Desc
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="sub_category_meta_desc"
                                                                    id="edit_sub_category_meta_desc" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="sub_category_meta_keywords"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sub-Category Meta Keywords
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="sub_category_meta_keywords"
                                                                    id="edit_sub_category_meta_keywords" placeholder=""
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div> --}}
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
                var url = "{{ route('admin.fetchCourseCurriculumLecturePanel', ':productID') }}";
                url = url.replace(':productID', productID);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_cclectures_curriculum_id').val(editData
                            .cclectures_curriculum_id);
                        $('#edit_cclectures_name').val(editData.cclectures_name);

                        // ClassicEditor
                        //     .create(document.querySelector('#edit_sub_category_description'), {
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
                        //         editor.setData(editData.sub_category_description);
                        //     });

                        $('#productEditForm').attr('action',
                            "{{ route('admin.updateCourseCurriculumLecturePanel', '') }}/" +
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
                    url: "{{ route('admin.updateCourseCurriculumLectureStatusPanel', ':productID') }}"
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
