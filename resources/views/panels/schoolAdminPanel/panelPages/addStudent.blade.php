@extends('panels.schoolAdminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .card {
            box-shadow: none !important;
            border-width: 0;
            transition: all .2s;
        }

        .card-body {
            padding: 1.25rem .25rem !important;
        }

        .app-main .app-main__inner {
            padding: 30px 30px 0 !important;
        }
    </style>

    <div class="app-main__inner">
        <div class="">
            <div class="tab-content">
                <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12" style="padding: 0px !important;">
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
                                            <div class="main-card">
                                                <div class="col-lg-12">
                                                    <div class="main-card mb-3">
                                                        <div class="card-body">

                                                            <style>
                                                                body {}

                                                                .container {
                                                                    max-width: 100%;
                                                                    margin: 0px auto;
                                                                    margin-bottom: 40px !important;
                                                                    padding: 0 20px;
                                                                }

                                                                .instructor-section {
                                                                    font-family: Arial, sans-serif;
                                                                    margin: 0;
                                                                    padding: 0;
                                                                    display: flex;
                                                                    justify-content: space-between;
                                                                    align-items: center;
                                                                }

                                                                .instructor-title {
                                                                    font-size: 20px;
                                                                    font-weight: bold;
                                                                }

                                                                .instructor-title span {
                                                                    font-weight: normal;
                                                                    color: #777;
                                                                }

                                                                .search-box {
                                                                    position: relative;
                                                                    width: 280px;
                                                                }

                                                                .search-box input {
                                                                    width: 100%;
                                                                    padding: 10px 35px;
                                                                    border: 1px solid #ddd;
                                                                    border-radius: 8px;
                                                                    font-size: 14px;
                                                                    outline: none;
                                                                }

                                                                .search-box i {
                                                                    position: absolute;
                                                                    left: 12px;
                                                                    top: 50%;
                                                                    transform: translateY(-50%);
                                                                    color: #aaa;
                                                                }

                                                                .add-btn {
                                                                    background-color: #0c1322;
                                                                    color: white;
                                                                    border: none;
                                                                    padding: 10px 16px;
                                                                    font-size: 14px;
                                                                    border-radius: 8px;
                                                                    cursor: pointer;
                                                                    display: flex;
                                                                    align-items: center;
                                                                }

                                                                .add-btn i {
                                                                    margin-right: 6px;
                                                                }

                                                                .add-btn:hover {
                                                                    background-color: #0a101d;
                                                                }

                                                                /* Responsive Design */
                                                                @media (max-width: 768px) {
                                                                    .instructor-section {
                                                                        flex-direction: column;
                                                                        align-items: flex-start;
                                                                    }

                                                                    .search-box {
                                                                        width: 100%;
                                                                        margin-bottom: 10px;
                                                                    }

                                                                    .add-btn {
                                                                        width: 100%;
                                                                        justify-content: center;
                                                                    }
                                                                }
                                                            </style>
                                                            </head>

                                                            <body>

                                                                <div class="container">
                                                                    <div class="instructor-section">
                                                                        <h4 class="instructor-title">Instructors
                                                                            <span>(1)</span>
                                                                        </h4>
                                                                        <div class="controls">
                                                                            <div class="search-box">
                                                                                <i class="fas fa-search"></i>
                                                                                <input type="text"
                                                                                    placeholder="Search instructor">
                                                                            </div>
                                                                        </div>
                                                                        <a href="{{ route('school.coursesManageSessionsAddStudentPanel') }}">
                                                                            <button type="button" class="add-btn">
                                                                                <i class="fas fa-plus"></i> Add Student
                                                                            </button>
                                                                        </a>
                                                                    </div>
                                                                </div>

                                                                <div class="table-responsive">
                                                                    <table class="mb-0 table">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Name</th>
                                                                                <th>Course</th>
                                                                                <th>Joined on</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($StudentList as $studentList)
                                                                                <tr>
                                                                                    <a href="#">
                                                                                        <td
                                                                                            style="display: flex; align-items: center; gap: 10px;">
                                                                                            <div
                                                                                                style="
                                                                                            width: 40px;
                                                                                            height: 40px;
                                                                                            background-color: #0c1322;
                                                                                            color: white;
                                                                                            font-weight: bold;
                                                                                            display: flex;
                                                                                            justify-content: center;
                                                                                            align-items: center;
                                                                                            border-radius: 50%;
                                                                                            font-size: 16px;">
                                                                                                {{ substr($studentList->student_name, 0, 1) }}
                                                                                            </div>
                                                                                            <div>
                                                                                                <strong>{{ $studentList->student_name }}</strong>
                                                                                                {{-- <div
                                                                                                    style="
                                                                                                display: inline-block;
                                                                                                font-size: 12px;
                                                                                                background: #eee;
                                                                                                color: #333;
                                                                                                padding: 2px 8px;
                                                                                                border-radius: 10px;
                                                                                                font-weight: bold;">
                                                                                                    Owner
                                                                                                </div> --}}
                                                                                                <div
                                                                                                    style="font-size: 14px; color: #666;">
                                                                                                    {{ $studentList->student_email }}
                                                                                                </div>
                                                                                            </div>
                                                                                        </td>
                                                                                        <td data-student-id="{{ $studentList->student_id }}"
                                                                                            id="pickStudentid">
                                                                                            <div
                                                                                                style="
                                                                                            display: inline-block;
                                                                                            background: #eaf2ff;
                                                                                            color: #003366;
                                                                                            padding: 4px 10px;
                                                                                            border-radius: 10px;
                                                                                            font-size: 14px;">
                                                                                                {{ $studentList->course_name }}
                                                                                            </div>
                                                                                            <button type="button"
                                                                                                {{-- data-student-id="{{ $studentList->student_id }}" --}}
                                                                                                data-toggle="modal"
                                                                                                data-target="#addCourseToStudent"
                                                                                                {{-- class="pickStudentId" --}}
                                                                                                style="
                                                                                            display: inline-block;
                                                                                            padding: 4px 10px;
                                                                                            border: 1px solid #ddd;
                                                                                            border-radius: 10px;
                                                                                            font-size: 14px;
                                                                                            color: #333;">
                                                                                                +1
                                                                                            </button>
                                                                                        </td>
                                                                                        <td
                                                                                            style="font-size: 14px; color: #333;">
                                                                                            {{ date('d M Y ', (int) $studentList->created_at) }}
                                                                                        </td>
                                                                                    </a>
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
            </div>
        </div>
    </div>
@endsection
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .toggle-label {
        font-weight: bold;
        margin-bottom: 0;
    }

    /* Toggle Switch Styling */
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 25px;
    }

    .toggle-switch input {
        display: none;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        border-radius: 25px;
        transition: 0.4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 4px;
        bottom: 3px;
        background-color: white;
        border-radius: 50%;
        transition: 0.4s;
    }

    input:checked+.slider {
        background-color: #28a745;
    }

    input:checked+.slider:before {
        transform: translateX(24px);
    }

    .criteria-box {
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
    }

    .remove-btn {
        border: none;
        background: none;
        color: red;
        cursor: pointer;
    }

    .veriticall_scroll {
        height: 70vh;
        overflow-y: auto;
    }
</style>

<style>
    /* Search Box Styling */
    .search-box-course {
        display: flex;
        align-items: center;
        border: 1px solid #ccc;
        border-radius: 8px;
        padding: 10px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        width: 90%
    }

    .search-box-course input {
        border: none;
        outline: none;
        flex: 1;
        padding: 8px;
        font-size: 14px;
    }

    .search-box-course i {
        color: gray;
        font-size: 18px;
        cursor: pointer;
    }

    /* Course List Styling */
    .course-list {
        display: flex;
        flex-direction: column;
    }

    .course-item {
        display: flex;
        align-items: center;
        /* background: #f5f7fa; */
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .course-item:hover {
        background: #e3e6eb;
    }

    /* Checkbox Styling */
    .course-checkbox {
        width: 18px;
        height: 18px;
        accent-color: #111827;
        margin-right: 12px;
    }

    .course-info {
        display: flex;
        flex-direction: column;
    }

    .course-title {
        font-weight: bold;
        font-size: 15px;
    }

    .course-desc {
        font-size: 13px;
        color: gray;
    }
</style>

<div class="modal fade" id="addCourseToStudent" style="overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('school.coursesManageSessionsAddCourseOnStudentPanel', $studentList->student_id) }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" class="student_id" name="student_id" id="student_id" value="">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Courses</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <div class="">

                        <div class="d-flex justify-content-center align-items-center">
                            <div class="search-box-course">
                                <input type="text" placeholder="Search">
                                <i class="fas fa-search"></i> <!-- Using FontAwesome icon -->
                            </div>
                        </div>

                        <!-- Dynamic Course List -->
                        <div class="course-list mt-3  veriticall_scroll" style="max-height: 380px;">
                            @include('panels.schoolAdminPanel.components.renders.course_lists')
                        </div>

                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="submit" class="add-btn-model w-100">Save</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $(document).on("click", "#pickStudentid", function() {
            var student = $(this).data("student-id");
            $("#student_id").val(student);
            console.log(student);

            $.ajax({

                url: "{{ route('school.coursesManageSessionsFetchStudentCoursesPanel', ':studentId') }}"
                    .replace(':studentId', student),

                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log(response);
                    $(".course-list").html(response.data);
                }
            });
        });
    });
</script>
