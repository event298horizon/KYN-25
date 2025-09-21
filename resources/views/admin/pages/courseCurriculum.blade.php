@extends('admin.layouts.panel_layout')
@section('main')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .statusGreenBtn {
            background-color: #28a745 !important;
            border-color: #28a745 !important;
        }

        .statusRedBtn {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
        }
    </style>

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h3 class="head-title"><i class="fa fa-users"></i><small> Courses Curriculum</small></h3>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    </ul>
                    <div class="clearfix"></div>
                </div>

                <div class="x_content">
                    <div class="" data-example-id="togglable-tabs">

                        <ul class="nav nav-tabs bordered">
                            <li class="list active"><a href="#tab_category_list" role="tab" data-toggle="tab"
                                    aria-expanded="true"><i class="fa fa-list-ol"></i> List Section</a> </li>

                            <li class="add"><a href="#tab_add_consumer_faq" role="tab" data-toggle="tab"
                                    aria-expanded="false"><i class="fa fa-plus-square-o"></i> Add Section </a> </li>

                            <li class="edit " style="display: none;"><a href="#tab_edit_consumer_faq" role="tab"
                                    data-toggle="tab" aria-expanded="false"><i class="fa fa-pencil-square-o"></i> Edit
                                    Section</a> </li>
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

                            <div class="tab-pane fade in active pt-5" id="tab_category_list">
                                <div class="x_content">
                                    <table id=""
                                        class="table datatable-responsive table-striped table-bordered dt-responsive nowrap"
                                        cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>S.No.</th>
                                                <th>Id</th>
                                                <th>Ques</th>
                                                <th>Ans</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $count = 1; ?>
                                            @foreach ($CourseCurriculum as $item)
                                                <tr>
                                                    <td><?php echo $count++; ?></td>
                                                    <td>{{ $item->curriculum_id }}</td>
                                                    <td>{{ $item->curriculum_heading }} </td>
                                                    <td>{!! $item->curriculum_desc !!}</td>
                                                    <td>
                                                        {{ $item->curriculum_status == 0 ? 'Active' : 'Inactive' }}
                                                    </td>
                                                    <td
                                                        style="display: flex; align-items: center; justify-content: center; border-bottom: 0; border-left: 0;">


                                                        <a href="#tab_edit_consumer_faq"
                                                            data-courses-id="{{ $item->curriculum_id }}" role="tab"
                                                            data-toggle="tab" aria-expanded="false" title="Edit"
                                                            class="btn btn-info btn-xs tab_edit_consumer_faq_btn"><i
                                                                class="fa fa-pencil-square-o"></i></a>

                                                        @if ($item->curriculum_status == 0)
                                                            <button
                                                                class="StatusUpdateBtn statusGreenBtn btn rounded btn-xs"
                                                                data-primary-id="{{ $item->curriculum_id }}"
                                                                data-update-status="1">
                                                                <i class="fa fa-check"></i>
                                                            </button>
                                                        @elseif($item->curriculum_status == 1)
                                                            <button class="StatusUpdateBtn statusRedBtn btn rounded btn-xs"
                                                                data-primary-id="{{ $item->curriculum_id }}"
                                                                data-update-status="0">
                                                                <i class="fa fa-ban"></i>
                                                            </button>
                                                        @endif


                                                    </td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade in pt-5" id="tab_add_consumer_faq">
                                <form method="POST" action="{{ Route('admin.addCourseCurriculum') }}"
                                    enctype="multipart/form-data" class="x_content new_x_content">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                    <div class="item form-group">
                                        <label class="control-label col-md-2 col-sm-3 col-xs-12"
                                            for="curriculum_heading">Curriculum Heading <span
                                                class="required">*</span></label>
                                        <div class="col-md-8 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="curriculum_heading"
                                                required="required" type="text">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-2 col-sm-3 col-xs-12"
                                            for="curriculum_desc">Curriculum Description <span
                                                class="required">*</span></label>
                                        <div class="col-md-8 col-sm-6 col-xs-12">
                                            <textarea class="form-control col-md-7 col-xs-12 ck_editor" name="curriculum_desc" id="curriculum_desc"
                                                placeholder="Enter Course Description"></textarea>
                                        </div>
                                    </div>

                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-6 col-md-offset-3">
                                            <a href="" class="btn btn-primary">Cancel</a>
                                            <button id="send" type="submit" class="btn btn-success"><i
                                                    class="fa fa-plus text-white" style="color: #ffffff"></i> &nbsp; Add
                                                Data</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade in pt-5" id="tab_edit_consumer_faq">
                                <form autocomplete="off" action="updateConsumerFaq" method="POST"
                                    class="x_content new_x_content">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                    <div class="item form-group">
                                        <label class="control-label col-md-2 col-sm-3 col-xs-12"
                                            for="curriculum_heading">Curriculum Heading</label>
                                        <div class="col-md-8 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="curriculum_heading"
                                                id="edit_curriculum_heading" type="text">
                                        </div>
                                    </div>

                                    <div class="item form-group">
                                        <label class="control-label col-md-2 col-sm-3 col-xs-12"
                                            for="curriculum_desc">Curriculum Description</label>
                                        <div class="col-md-8 col-sm-6 col-xs-12">
                                            <textarea class="form-control col-md-7 col-xs-12 ck_editor" name="curriculum_desc" id="edit_curriculum_desc"></textarea>
                                        </div>
                                    </div>

                                    <div class="ln_solid"></div>
                                    <div class="form-group grid justify-content-end">
                                        <div
                                            class="col-md-offset-3 col-sm-offset-3 col-xs-offset-3 col-sm-3 col-md-6 col-xs-12">
                                            <a href="" class="btn btn-primary mb-2">Cancel</a>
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
            $('.datatable-responsive').DataTable({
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

    <script src="https://cdn.ckeditor.com/ckeditor5/42.0.1/classic/ckeditor.js"></script>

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
                    'Superscript',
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


        $(document).ready(function() {

            $('.tab_edit_consumer_faq_btn').on('click', function(e) {
                e.preventDefault();

                var curriculum_id = $(this).data('courses-id');

                $('.list').removeClass('active');
                $('.edit').css('display', 'block');
                $('.edit').addClass('active');

                var url = "{{ route('admin.fetchCourseCurriculumInfo', ':consumerfaqId') }}";
                url = url.replace(':consumerfaqId', curriculum_id);

                $.ajax({
                    type: 'GET',
                    url: url,
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_curriculum_heading').val(editData.curriculum_heading);

                        ClassicEditor
                            .create(document.querySelector('#edit_curriculum_desc'), {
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
                                    Base64UploadAdapter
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
                                editor.setData(editData.curriculum_desc);
                            });

                        $('#tab_edit_consumer_faq form').attr('action',
                            "{{ route('admin.updateCourseCurriculumInfo', '') }}/" +
                            curriculum_id);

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
            $('.StatusUpdateBtn').on('click', function() {
                var PrimaryID = $(this).data('primary-id');
                var UpdatedStatus = $(this).data('update-status');

                console.log(`Updating status for ID: ${PrimaryID} to ${UpdatedStatus}`);

                $.ajax({
                    url: "{{ route('admin.updateCourseCurriculumStatus', ':PrimaryID') }}".replace(
                        ':PrimaryID', PrimaryID),
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        UpdatedStatus: UpdatedStatus
                    },
                    success: function(response) {
                        console.log('Server response:', response);

                        if (response.status === 'success') {
                            // Find the current button
                            var currentBtn = $('.StatusUpdateBtn[data-primary-id="' +
                                PrimaryID + '"]');

                            if (UpdatedStatus == 0) {
                                // Change button to 'statusRedBtn', icon to 'fa-ban', and update data attribute
                                currentBtn
                                    .removeClass('statusGreenBtn')
                                    .addClass('statusRedBtn')
                                    .html('<i class="fa fa-ban"></i>')
                                    .data('update-status', 1);
                            } else {
                                // Change button to 'statusGreenBtn', icon to 'fa-check', and update data attribute
                                currentBtn
                                    .removeClass('statusRedBtn')
                                    .addClass('statusGreenBtn')
                                    .html('<i class="fa fa-check"></i>')
                                    .data('update-status', 0);
                            }
                        } else {
                            console.error('Error in response:', response.message);
                        }
                    },
                    error: function(error) {
                        console.error('AJAX error:', error);
                    }
                });
            });
        });
    </script>
@endsection
