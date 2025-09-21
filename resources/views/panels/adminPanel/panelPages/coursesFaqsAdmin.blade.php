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
                                        Courses Faqs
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
                                                                <th>Product</th>
                                                                <th>Question</th>
                                                                <th>Answer</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($GetCourseFaqList as $faqs)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $faqs->courses_faqs_id }}</td>
                                                                    <td>{{ $faqs->course_name }}</td>
                                                                    <td>{{ $faqs->courses_faqs_ques }}</td>
                                                                    <td>{{ $faqs->courses_faqs_answer }}</td>
                                                                    <td>{{ date('d-m-Y', $faqs->courses_faqs_createdAt) }}
                                                                    </td>
                                                                    <td>
                                                                        @if ($faqs->courses_faqs_status == 0)
                                                                            <span>Active</span>
                                                                        @elseif($faqs->courses_faqs_status == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-upComming-id="{{ $faqs->courses_faqs_id }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="upCommingEventStatusUpdateBtn statusGreenBtn btn rounded {{ $faqs->courses_faqs_status == 0 ? '' : 'd-none' }} "
                                                                            data-upComming-id="{{ $faqs->courses_faqs_id }}"
                                                                            data-upcomming-status="1">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="upCommingEventStatusUpdateBtn statusRedBtn btn rounded {{ $faqs->courses_faqs_status == 1 ? '' : 'd-none' }} "
                                                                            data-upComming-id="{{ $faqs->courses_faqs_id }}"
                                                                            data-upcomming-status="0">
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
                                                <form method="POST" action="{{ route('admin.addCourseFaqPanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">


                                                        <div class="position-relative row form-group">
                                                            <label for="faq_course_id"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Select Product <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="faq_course_id" id="faq_course_id"
                                                                    class="form-control">
                                                                    @foreach ($GetCourseList as $courseData)
                                                                        <option value="{{ $courseData->course_id }}">
                                                                            {{ $courseData->course_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>


                                                        <div class="" id="faq-wrapper">
                                                            <div class="position-relative row form-group">
                                                                <label for="courses_faqs_ques"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Question <span class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="courses_faqs_ques[]" type="text"
                                                                        class="form-control" required>
                                                                </div>
                                                            </div>
                                                            <div class="position-relative row form-group">
                                                                <label for="courses_faqs_answer"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Answer <span class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="courses_faqs_answer[]" type="text"
                                                                        class="form-control" required>
                                                                </div>
                                                            </div>
                                                        </div>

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
                                                                <button type="button" class="btn btn-secondary"
                                                                    id="add-faq">Add FAQ</button>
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
                                                <form method="POST" id="updateProduct" enctype="multipart/form-data">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                                    <div class="formContainer py-3">


                                                        <div class="position-relative row form-group">
                                                            <label for="faq_course_id"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Select Product <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="faq_course_id" id="edit_faq_course_id"
                                                                    class="form-control">
                                                                    @foreach ($GetCourseList as $courseData)
                                                                        <option value="{{ $courseData->course_id }}">
                                                                            {{ $courseData->course_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>


                                                        <div class="" id="faq-wrapper">
                                                            <div class="position-relative row form-group">
                                                                <label for="courses_faqs_ques"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Question <span class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="courses_faqs_ques" id="edit_courses_faqs_ques"
                                                                        type="text" class="form-control" required>
                                                                </div>
                                                            </div>
                                                            <div class="position-relative row form-group">
                                                                <label for="courses_faqs_answer"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Answer <span class="label_astrisk">*</span>
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="courses_faqs_answer" id="edit_courses_faqs_answer"
                                                                        type="text" class="form-control" required>
                                                                </div>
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


    <script>
        document.getElementById('add-faq').addEventListener('click', function() {
            const faqWrapper = document.getElementById('faq-wrapper');

            // Create a container div for the new FAQ fields
            const newFaq = document.createElement('div');
            newFaq.classList.add('faq-item', 'py-3'); // Add spacing for better UI
            newFaq.innerHTML = `
        <div class="position-relative row form-group">
            <label for="courses_faqs_ques" class="col-sm-3 col-form-label font-weight-bold">
                Question <span class="label_astrisk">*</span>
            </label>
            <div class="col-sm-9">
                <input name="courses_faqs_ques[]" type="text" class="form-control" required>
            </div>
        </div>

        <div class="position-relative row form-group">
            <label for="courses_faqs_answer" class="col-sm-3 col-form-label font-weight-bold">
                Answer <span class="label_astrisk">*</span>
                </label>
                <div class="col-sm-9">
                <input name="courses_faqs_answer[]" type="text" class="form-control" required>
            </div>
            </div>
            `;

            // Append the new FAQ fields to the wrapper
            faqWrapper.appendChild(newFaq);
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>


    <script>
        $(document).ready(function() {

            $(document).on('click', '.edit_btn_tab', function() {
                var editTabId = $(this).attr('data-upComming-id');
                $('.list').removeClass('active');
                $('.edit').addClass('active');
                $('.edit').show();

                console.log(editTabId);
                var url = "{{ route('admin.fetchCourseFaqPanel', ':editTabId') }}";
                url = url.replace(':editTabId', editTabId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_faq_course_id').val(editData.faq_course_id);
                        $('#edit_courses_faqs_ques').val(editData.courses_faqs_ques);
                        $('#edit_courses_faqs_answer').val(editData.courses_faqs_answer);

                        $('#updateProduct').attr('action',
                            "{{ route('admin.updateCourseFaqPanel', '') }}/" + editTabId);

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
            $('.upCommingEventStatusUpdateBtn').on('click', function() {
                var EventID = $(this).attr('data-upComming-id');
                var eventsStatus = $(this).data('upcomming-status');
                console.log(`Updating status for ID: ${EventID} to ${eventsStatus}`);

                $.ajax({
                    url: "{{ route('admin.updateCourseFaqStatusPanel', ':EventID') }}".replace(
                        ':EventID', EventID),
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        eventsStatus: eventsStatus
                    },
                    success: function(response) {
                        console.log('Server response:', response);

                        if (response.success) {
                            // Toggle the visibility of buttons based on eventsStatus
                            if (eventsStatus == 0) {
                                // If eventsStatus is 0 (active), show the 'deactivate' button
                                $('.upCommingEventStatusUpdateBtn[data-upComming-id="' +
                                    EventID +
                                    '"][data-upcomming-status="0"]').addClass('d-none');
                                $('.upCommingEventStatusUpdateBtn[data-upComming-id="' +
                                    EventID +
                                    '"][data-upcomming-status="1"]').removeClass('d-none');
                            } else {
                                // If eventsStatus is 1 (inactive), show the 'activate' button
                                $('.upCommingEventStatusUpdateBtn[data-upComming-id="' +
                                    EventID +
                                    '"][data-upcomming-status="1"]').addClass('d-none');
                                $('.upCommingEventStatusUpdateBtn[data-upComming-id="' +
                                    EventID +
                                    '"][data-upcomming-status="0"]').removeClass('d-none');
                            }
                        } else {
                            console.error('Error in response:', response.message);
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
