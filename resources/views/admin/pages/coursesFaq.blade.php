@extends('admin.layouts.panel_layout')

@section('main')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .quicklinks {
            margin-bottom: 5px;
        }
    </style>

    @if (session('error'))
        <div class="alert alert-info">
            {{ session('error') }}
        </div>
    @endif
    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h3 class="head-title"><i class="fa fa-users"></i><small> Manage Courses FAQ</small></h3>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    </ul>
                    <div class="clearfix"></div>
                </div>

                <div class="x_content">
                    <div class="" data-example-id="togglable-tabs">

                        <ul class="nav nav-tabs bordered">
                            <li class="list active"><a href="#tab_category_list" role="tab" data-toggle="tab"
                                    aria-expanded="true"><i class="fa fa-list-ol"></i> Courses Faq List</a> </li>

                            <li class="add"><a href="#tab_add_consumer_faq" role="tab" data-toggle="tab"
                                    aria-expanded="false"><i class="fa fa-plus-square-o"></i> Add Courses Faq </a> </li>

                            <li class="edit " style="display: none;"><a href="#tab_edit_consumer_faq" role="tab"
                                    data-toggle="tab" aria-expanded="false"><i class="fa fa-pencil-square-o"></i> Edit
                                    Courses Faq</a> </li>
                        </ul>
                        <br />

                        <style>
                            .ck-editor__editable:not(.ck-editor__nested-editable) {
                                min-height: 200px;
                            }

                            .ck-reset.ck-editor.ck-rounded-corners:nth-child(odd) {
                                display: none;
                            }


                            .new_x_content {
                                display: flex;
                                flex-direction: column;
                            }

                            .new_x_content .form-group {
                                display: flex;
                                align-items: center;
                            }

                            .new_x_content .form-group label {
                                text-align: end;
                            }

                            #search_city_lists {
                                height: 10rem;
                                display: none;
                                position: absolute;
                                width: 100%;
                                padding-right: 10px;
                                overflow-y: scroll;
                                top: 90%;
                                z-index: 2;
                                -ms-overflow-style: none;
                                /* IE and Edge */
                                scrollbar-width: none;
                                /* Firefox */
                            }

                            #search_city_lists p {
                                padding: .25rem;
                                cursor: pointer;
                                transition: all 120ms ease-in-out;
                                margin-bottom: .4rem;
                            }

                            #search_city_lists p:hover {
                                color: white;
                                background: lightblue;
                            }

                            #search_city_lists::-webkit-scrollbar {
                                width: 0;
                                display: none;
                            }

                            .btns {
                                display: flex;
                            }

                            .btn-suc {
                                background-color: #3A833A;
                                color: white;
                            }

                            .btn-suc:hover {
                                background-color: #3A833A;
                                color: white;
                            }

                            .model-btn {
                                display: flex;
                            }

                            /* Basic styles for the modal */
                            .modal {
                                display: none;
                                /* Hidden by default */
                                position: fixed;
                                /* Stay in place */
                                z-index: 1;
                                /* Sit on top */
                                left: 0;
                                top: 0;
                                width: 100%;
                                /* Full width */
                                height: 100%;
                                /* Full height */
                                overflow: auto;
                                /* Enable scroll if needed */
                                background-color: rgb(0, 0, 0);
                                /* Fallback color */
                                background-color: rgba(0, 0, 0, 0.4);
                            }

                            .modal-content {
                                background-color: #ffffff;
                                margin: 15% auto;
                                padding: 10px;
                                width: 30%;
                            }

                            .modal-header {
                                color: black;
                                font-weight: 700;
                                padding: 10px 15px;
                                background: #ffffff;
                            }

                            .modal-header h5 {
                                margin: 0;
                            }

                            .modal-body {
                                padding: 25px 15px;
                            }

                            .modal-footer {
                                padding: 0 15px;
                                padding-top: 16px;
                            }

                            .close {
                                color: #7b7373;
                                float: right;
                                font-size: 38px;
                                font-weight: bold;
                            }

                            .close:hover,
                            .close:focus {
                                color: black;
                                text-decoration: none;
                                cursor: pointer;
                            }
                        </style>


                        <div class="tab-content">

                            <div class="tab-pane fade in active" id="tab_category_list">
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
                                            @foreach ($getFaqList as $item)
                                                <tr>
                                                    <td><?php echo $count++; ?></td>
                                                    <td>{{ $item->courses_faqs_id }}</td>
                                                    <td>{{ $item->courses_faqs_ques }} </td>
                                                    <td>{{ $item->courses_faqs_answer }}</td>
                                                    <td>
                                                        {{ $item->courses_faqs_status == 0 ? 'Active' : 'Inactive' }}
                                                    </td>
                                                    <td
                                                        style="display: flex; align-items: center; justify-content: center; border-bottom: 0; border-left: 0;">


                                                        <a href="#tab_edit_consumer_faq"
                                                            data-courses-id="{{ $item->courses_faqs_id }}" role="tab"
                                                            data-toggle="tab" aria-expanded="false" title="Edit"
                                                            class="btn btn-info btn-xs tab_edit_consumer_faq_btn"><i
                                                                class="fa fa-pencil-square-o"></i></a>


                                                        {{-- <div class="btns">
                                                            @if ($item->courses_faqs_status == 0)
                                                                <form
                                                                    action="/hcpanel/api/updateConsumerFaqStatus/{{ $item->courses_faqs_id }}"
                                                                    method="post">
                                                                    <div class="  ">
                                                                        <input type="hidden" name="_token"
                                                                            value="{{ csrf_token() }}">
                                                                        <input type="hidden" name="status" value="1">
                                                                        <button
                                                                            class="btn btn-danger btn-xs edit-category-button "><i
                                                                                class="fa fa-ban"></i></button>
                                                                    </div>
                                                                </form>
                                                            @elseif($item->courses_faqs_status == 1)
                                                                <form
                                                                    action="/hcpanel/api/updateConsumerFaqStatus/{{ $item->courses_faqs_id }}"
                                                                    method="post">
                                                                    <div class="  ">
                                                                        <input type="hidden" name="_token"
                                                                            value="{{ csrf_token() }}">
                                                                        <input type="hidden" name="status" value="0">
                                                                        <button
                                                                            class="btn btn-suc btn-xs edit-category-button"><i
                                                                                class="fa fa fa-check " style="font-size: 0.9em;" ></i></button>
                                                                    </div>
                                                                </form>
                                                            @endif
                                                        </div> --}}
                                                    </td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade in" id="tab_add_consumer_faq">
                                <form method="POST" action="{{ Route('admin.addCourseFaq') }}"
                                    enctype="multipart/form-data" class="x_content new_x_content">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                    <input type="hidden" name="courseId" value="{{ $CourseIdFaq }}">

                                    <div class="item form-group">
                                        <label class="control-label col-md-2 col-sm-3 col-xs-12"
                                            for="courses_faqs_title">Faq Section Title <span class="required">*</span></label>
                                        <div class="col-md-8 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="courses_faqs_title"
                                                required="required" type="text">
                                        </div>
                                    </div>

                                    <div id="faq-wrapper">
                                        <div class="faq-item">
                                            <div class="item form-group">
                                                <label class="control-label col-md-2 col-sm-3 col-xs-12"
                                                    for="city_faq_que">Question <span class="required">*</span></label>
                                                <div class="col-md-8 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12" name="courses_faqs_ques[]"
                                                        required="required" type="text">
                                                </div>
                                            </div>

                                            <div class="item form-group">
                                                <label class="control-label col-md-2 col-sm-3 col-xs-12"
                                                    for="city_faq_ans">Answer <span class="required">*</span></label>
                                                <div class="col-md-8 col-sm-6 col-xs-12">
                                                    <input class="form-control col-md-7 col-xs-12" name="courses_faqs_answer[]"
                                                        required="required" type="text">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-6 col-md-offset-3">
                                            <a href="" class="btn btn-primary">Cancel</a>

                                            <button type="button" class="btn btn-secondary" id="add-faq">Add
                                                FAQ</button>

                                            <button id="send" type="submit" class="btn btn-success">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            

                            <div class="tab-pane fade in" id="tab_edit_consumer_faq">
                                <form autocomplete="off" action="updateConsumerFaq" method="POST"
                                    class="x_content new_x_content">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                    <div class="item form-group">
                                        <label class="control-label col-md-2 col-sm-3 col-xs-12"
                                            for="courses_faqs_title">Faq Section Title <span class="required">*</span></label>
                                        <div class="col-md-8 col-sm-6 col-xs-12">
                                            <input class="form-control col-md-7 col-xs-12" name="courses_faqs_title" id="edit_courses_faqs_title"
                                                required="required" type="text">
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <div class="item form-group">
                                            <label class="control-label col-md-2 col-sm-3 col-xs-12"
                                                for="city_faq_que">Question <span class="required">*</span></label>
                                            <div class="col-md-8 col-sm-6 col-xs-12">
                                                <input class="form-control col-md-7 col-xs-12" name="courses_faqs_ques" id="edit_courses_faqs_ques"
                                                    required="required" type="text">
                                            </div>
                                        </div>

                                        <div class="item form-group">
                                            <label class="control-label col-md-2 col-sm-3 col-xs-12"
                                                for="city_faq_ans">Answer <span class="required">*</span></label>
                                            <div class="col-md-8 col-sm-6 col-xs-12">
                                                <input class="form-control col-md-7 col-xs-12" name="courses_faqs_answer" id="edit_courses_faqs_answer"
                                                    required="required" type="text">
                                            </div>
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
    {{-- <link href="{{ asset('assets/hcpanel_assets/assets/vendors/datepicker/datepicker.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/hcpanel_assets/assets/vendors/datepicker/datepicker.js') }}"></script> --}}

      <!-- datatable with buttons -->
      <link href="{{ asset('assets/admin_assets/assets/vendors/datepicker/datepicker.css') }}" rel="stylesheet">
      <script src="{{ asset('assets/admin_assets/assets/vendors/datepicker/datepicker.js') }}"></script>

    <script>
        document.getElementById('add-faq').addEventListener('click', function () {
            const faqWrapper = document.getElementById('faq-wrapper');
            const newFaq = document.createElement('div');
            newFaq.classList.add('faq-item');
            newFaq.innerHTML = `
                <div class="faq-item">
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12"
                            for="city_faq_que">Question <span class="required">*</span></label>
                        <div class="col-md-8 col-sm-6 col-xs-12">
                            <input class="form-control col-md-7 col-xs-12" name="courses_faqs_ques[]"
                                required="required" type="text">
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12"
                            for="city_faq_ans">Answer <span class="required">*</span></label>
                        <div class="col-md-8 col-sm-6 col-xs-12">
                            <input class="form-control col-md-7 col-xs-12" name="courses_faqs_answer[]"
                                required="required" type="text">
                        </div>
                    </div>
                </div>
            `;
            faqWrapper.appendChild(newFaq);
        });
    </script>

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

    <script>
        
        $(document).ready(function() {

            $('.tab_edit_consumer_faq_btn').on('click', function(e) {
                e.preventDefault();

                var courses_faqs_id = $(this).data('courses-id');

                $('.list').removeClass('active');
                $('.edit').css('display', 'block');
                $('.edit').addClass('active');

                var url = "{{ route('admin.fetchCourseFaqInfo', ':consumerfaqId') }}";
                url = url.replace(':consumerfaqId', courses_faqs_id);

                $.ajax({
                    type: 'GET',
                    url: url,
                    success: function(response) {
                        // console.log(response);
                        const editData = response.data;
                        console.log(editData[0]);

                        $('#edit_courses_faqs_title').val(editData.courses_faqs_title);
                        $('#edit_courses_faqs_ques').val(editData.courses_faqs_ques);
                        $('#edit_courses_faqs_answer').val(editData.courses_faqs_answer);


                        $('#tab_edit_consumer_faq form').attr('action',
                            "{{ route('admin.updateCourseFaqInfo', '') }}/" +
                            courses_faqs_id);

                    },
                    error: function(xhr, status, error) {
                        console.log('Some error occurred:', error);
                    }

                });
            });
        });
    </script>
@endsection
