@extends('panels.schoolAdminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="app-main__inner">

        <style>
            a {
                text-decoration: none;
                color: black;
            }

            a:hover {
                text-decoration: none;
                color: black;
            }
        </style>
        <style>
            .add-instructor-btn {
                display: inline-flex;
                align-items: center;
                padding: 5px 10px;
                border: 1px solid #d1d5db;
                /* Light gray border */
                border-radius: 999px;
                /* Fully rounded */
                background-color: white;
                color: #374151;
                /* Dark gray text */
                font-size: 12px;
                font-weight: 500;
                cursor: pointer;
                transition: background-color 0.3s, box-shadow 0.3s;
            }

            .add-instructor-btn:hover {
                background-color: #f3f4f6;
                /* Light hover effect */
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .add-instructor-btn .icon {
                margin-right: 8px;
                font-size: 16px;
            }

            .menu-dots {
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                width: 24px;
                height: 30px;
                cursor: pointer;
            }

            .dot {
                width: 4px;
                height: 4px;
                background-color: #333;
                /* Dark color for dots */
                border-radius: 50%;
                margin: 1px 0;
            }

            .menu-dots:hover .dot {
                background-color: #555;
                /* Slightly lighter on hover */
            }
        </style>
        <style>
            .session-container {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding-bottom: 20px;
                /* border: 1px solid #e0e0e0; */
                border-radius: 8px;
                max-width: 100%;
                margin: 0px auto;
                background-color: #fff;
            }

            .session-info {
                display: flex;
                flex-direction: column;
            }

            .session-info h2 {
                font-size: 20px;
                font-weight: bold;
                margin: 0;
            }

            .session-info p {
                font-size: 14px;
                color: #6c757d;
                margin: 5px 0 0 0;
            }

            .start-button {
                display: flex;
                align-items: center;
                background-color: hsl(211, 53%, 11%);
                color: #fff;
                padding: 8px 16px;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                font-size: 14px;
                transition: background-color 0.3s ease;
            }

            .start-button i {
                margin-right: 8px;
            }

            .start-button:hover {
                color: #fff;
                background-color: #2e3c58;
            }
        </style>

        <div class="">
            <div class="tab-content">
                <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="main-card mb-3 card">
                                <div class="card-header-tab card-header">
                                    <div class="card-header-title">
                                        <i class="header-icon fa-solid fa-bars-staggered icon-gradient bg-love-kiss"> </i>
                                        Manage Courses Session
                                    </div>
                                    <ul class="nav">
                                        <li class="nav-item"></li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">

                                        <div class="tab-pane active" id="listTabs" role="tabpanel">
                                            <div class="main-card mb-3">
                                                <div class="">
                                                    <div class="session-container">
                                                        <div class="session-info">
                                                            <h2>Group courses</h2>
                                                        </div>
                                                        <button class="start-button p-0 m-0">
                                                            <a href="{{ route('admin.coursesPanel') }}"
                                                                class="start-button"><i class="fa-solid fa-plus"></i> Add
                                                                Courses</a>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="">
                                                    <table style="width: 100%;"
                                                        class="table table-hover table-striped table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Name</th>
                                                                <th>Educators</th>
                                                                <th>Student</th>
                                                                <th>Upcomming Sessions</th>
                                                                <th></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($GetCourseList as $courseDetail)
                                                                <tr class="py-3">
                                                                    <td>
                                                                        <a
                                                                            href="{{ route('school.coursesManageSessionDetailsPanel', $courseDetail->course_id) }}">
                                                                            <div class="d-flex">
                                                                                <div>
                                                                                    <img src="{{ $courseDetail->course_image }}"
                                                                                        width="80" height="40"
                                                                                        class="rounded pe-2"
                                                                                        alt="Category Image">
                                                                                </div>
                                                                                <div class="px-3">
                                                                                    <p class="m-0 p-0">
                                                                                        {{ $courseDetail->course_name }}</p>
                                                                                    <p class="m-0 p-0">
                                                                                        {{ $courseDetail->course_tag }} </p>
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                    </td>
                                                                    <td> <button class="add-instructor-btn"
                                                                            id="pickCourseIdEducator"
                                                                            data-course-id="{{ $courseDetail->course_id }}"
                                                                            data-course-name="{{ $courseDetail->course_name }}"
                                                                            data-toggle="modal" data-target="#addEducator">
                                                                            <span class="icon">+</span> Add Educator
                                                                        </button>
                                                                    </td>
                                                                    <td>
                                                                        <a
                                                                            href="{{ route('school.coursesManageSessionsStudentsListPanel') }}">
                                                                            <button class="add-instructor-btn">
                                                                                <span class="icon">+</span> Add Student
                                                                            </button>
                                                                        </a>
                                                                    </td>
                                                                    <td>
                                                                        <a href="{{ route('admin.sessionsPanel') }}">
                                                                            <button class="add-instructor-btn">
                                                                                <span class="icon">+</span> Add Session
                                                                            </button>
                                                                        </a>
                                                                    </td>
                                                                    <td>
                                                                        <style>
                                                                            .dropdown_fa_icons {
                                                                                font-size: 12px;
                                                                                margin-right: 10px;
                                                                                color: #555
                                                                            }
                                                                        </style>

                                                                        <div class="dropdown d-inline-block">
                                                                            <button type="button" aria-haspopup="true"
                                                                                aria-expanded="false" data-toggle="dropdown"
                                                                                class="btn " id="pickCourseId"
                                                                                data-course-ids="{{ $courseDetail->course_id }}">
                                                                                <div class="menu-dots">
                                                                                    <div class="dot"></div>
                                                                                    <div class="dot"></div>
                                                                                    <div class="dot"></div>
                                                                                </div>
                                                                            </button>
                                                                            <div tabindex="-1" role="menu"
                                                                                aria-hidden="true"
                                                                                class="dropdown-menu dropdown-menu-right">
                                                                                <button type="button" tabindex="0"
                                                                                    data-category-sku="{{ $courseDetail->category_sku }}"
                                                                                    data-course-sku="{{ $courseDetail->course_sku }}"
                                                                                    data-toggle="modal"
                                                                                    data-target="#CopyCourseUrl"
                                                                                    class="dropdown-item copy-course-url-btn"><i
                                                                                        class="fa-solid fa-paste dropdown_fa_icons"></i>
                                                                                    Copy Course
                                                                                    Url</button>
                                                                                <button type="button" tabindex="0"
                                                                                    class="dropdown-item"><i
                                                                                        class="fa-solid fa-clone dropdown_fa_icons"></i>
                                                                                    Duplicate</button>
                                                                                <button type="button" tabindex="0"
                                                                                    data-toggle="modal"
                                                                                    data-target="#deteleCourse"
                                                                                    class="dropdown-item"><i
                                                                                        class="fa-solid fa-trash dropdown_fa_icons"></i>
                                                                                    Delete
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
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

    </div>
@endsection

<style>
    .unique-course-name {
        font-weight: 500;
    }

    .unique-instructor-search {
        border: none !important;
        border-radius: 0.375rem;
    }

    .instructor-list-item {
        transition: background-color 0.3s ease;
    }

    .instructor-list-item:hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }

    .invite-instructor-box {
        border: 1px dashed #ced4da;
    }

    .invite-instructor-main-box {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 20px;
    }

    .input-group {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 0 6px;
    }

    .input-group-text {
        display: flex;
        align-items: center;
        padding: .375rem .75rem;
        margin-bottom: 0;
        font-size: .88rem;
        font-weight: 400;
        line-height: 1.5;
        color: #495057;
        text-align: center;
        white-space: nowrap;
        background-color: transparent !important;
        border: none !important;
        border-radius: .25rem;
    }

    .form-control:disabled,
    .form-control[readonly] {
        background-color: transparent !important;
        opacity: 1;
    }

    @media (min-width: 576px) {
        .modal-dialog {
            max-width: 580px !important;
            margin: 1.75rem auto;
        }
    }
</style>

<div class="modal fade" id="addEducator" tabindex="-1" role="dialog" aria-labelledby="assignInstructorLabel"
    aria-hidden="true">
    @csrf
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignInstructorLabel">Assign Educator</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body educator-modal-body">
                <input type="hidden" name="courseId" value="">
                <label for="courseNameInput" class="form-label font-weight-bold">Course Name</label>
                <input type="text" class="form-control unique-course-name shadow-none" id="courseNameInput"
                    name="courseName" value="" readonly>

                <label for="instructorSearch" class="form-label mt-3 font-weight-bold">Educator</label>
                <div class="invite-instructor-main-box">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control unique-instructor-search shadow-none"
                            id="instructorSearch" placeholder="Search">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                    </div>
                    <form id="instructorForm" action="{{ route('school.coursesManageSessionAddEducatorOnCourse') }}"
                        method="POST">
                        <input type="hidden" name="course_idss" id="course_idss" value="">
                        @foreach ($EducatorList as $educator)
                            <div class="instructor-list-item d-flex align-items-center p-2 border rounded my-3">
                                <input type="checkbox" class="mr-2 unique-instructor-checkbox">
                                <div class="instructor-avatar bg-dark text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px;">
                                    {{ substr($educator->educator_name, 0, 1) }}
                                </div>
                                <div class="ml-3">
                                    <strong>{{ $educator->educator_name }}</strong>
                                    <p class="mb-0 text-muted">{{ $educator->educator_email }}</p>
                                </div>
                            </div>
                        @endforeach
                    </form>
                    <div class="invite-instructor-box mt-3 p-3 text-center rounded" style="background-color: #F2F4F7">
                        <p class="font-weight-bold mb-1">Can't find the instructor here?</p>
                        <p class="mb-3">Go to Instructor tab to invite them to your institute</p>
                        <a href="https://new.vilab.co.in/admin/educators">
                            <button type="button" class="btn cancel-btn-model">
                                <i class="fa-solid fa-user-plus mr-2"></i><b>Invite Educator</b>
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #addEducator .btn {
        border-radius: 12px;
        padding: 10px;
        font-weight: bold;
    }
</style>


<div class="modal fade" id="setting" tabindex="-1" role="dialog" aria-labelledby="assignInstructorLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignInstructorLabel">Course Options</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body educator-modal-body text-center">

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="CopyCourseUrl" tabindex="-1" role="dialog" aria-labelledby="assignInstructorLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignInstructorLabel">Share</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body educator-modal-body">
                <label for="Page_Link" class="form-label font-weight-bold">Page Link</label>
                <input type="text" class="form-control unique-course-name shadow-none" id="Page_Link"
                    name="courseName" readonly>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn cancel-btn-model w-100" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn add-btn-model w-100" id="copyLinkBtn" disabled>Copy link <i
                        class="fa-regular fa-copy"></i></button>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- JavaScript to Update the Modal Input -->
<script>
    $(document).ready(function() {
        $('.copy-course-url-btn').click(function() {
            var categorySku = $(this).data('category-sku');
            var courseSku = $(this).data('course-sku');

            var fullUrl = "{{ env('APP_URL') }}" + categorySku + "/" + courseSku;
            console.log(fullUrl);

            $('#Page_Link').val(fullUrl);
            $('#copyLinkBtn').prop('disabled', false);
        });

        $('#copyLinkBtn').click(function() {
            var copyText = document.getElementById("Page_Link");

            copyText.select();
            copyText.setSelectionRange(0, 99999); // For mobile devices

            document.execCommand("copy"); // Copy the text

            // Change button text to indicate successful copy
            $(this).html('Copied ! <i class="fa-solid fa-check"></i>');

            // Reset button text after 2 seconds
            setTimeout(() => {
                $(this).html('Copy link <i class="fa-regular fa-copy"></i>');
            }, 2000);

            // Close the modal after copied the url to clipboard after some time
            setTimeout(() => {
                $('.close').click();
            }, 1000);
        });
    });
</script>

<div class="modal fade" id="deteleCourse" tabindex="-1" role="dialog" aria-labelledby="assignInstructorLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignInstructorLabel">Are you sure?</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body educator-modal-body text-center">
                <p>If you delete this course, all data(Resources, Test, Assessments, etc) associated with it will be
                    permanently deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Cancel</button>

                <div class="w-50">
                    <form action="{{ route('school.coursesManageSessionDeleteCourse', $courseDetail->course_id) }}"
                        class="m-0 p-0" method="POST">
                        @csrf
                        <input type="hidden" name="deleteCourseStatus" value="2">
                        <input type="hidden" name="courseId" id="course_id" value="">
                        <button type="submit" class="btn delete-btn-model w-100"> Delete
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        $('.add-instructor-btn').click(function() {
            var courseId = $(this).data('course-id');
            var courseName = $(this).data('course-name');
            $('.unique-course-name').val(courseName);
            $('.educator-modal-body input[name="courseId"]').val(courseId);
        });
    });
</script>

<script>
    $(document).ready(function() {
        $(document).on("click", "#pickCourseId", function() {
            var courseIds = $(this).data("course-ids");
            $("#course_id").val(courseIds);
            $("#course_idss").val(courseIds);
            console.log(courseIds);
        });
    });
</script>

<script>
    $(document).ready(function() {
        $(document).on("click", "#pickCourseIdEducator", function() {
            var courseIds = $(this).data("course-id");
            $("#course_idss").val(courseIds);
            console.log(courseIds);
        });
    });
</script>
