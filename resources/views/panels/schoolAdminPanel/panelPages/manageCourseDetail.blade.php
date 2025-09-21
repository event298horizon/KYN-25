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

            .accordion-wrapper {
                border-radius: none !important;
                border: none !important;
            }

            form {
                margin-block-end: 0rem !important;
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
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>AI Session</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
            <style>
                .session-container {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 20px;
                    /* border: 1px solid #e0e0e0; */
                    border-radius: 8px;
                    max-width: 100%;
                    margin: 20px auto;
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
                    background-color: #0d1b2a;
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
                    background-color: #1b263b;
                }
            </style>
            <style>
                /* Style for the button */
                .custom-btn {
                    background-color: #e0e0e0;
                    border: none;
                    border-radius: 8px;
                    width: 40px;
                    height: 40px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                .custom-btn:hover {
                    background-color: #c6c6c6;
                }

                /* Dropdown styling */
                .dropdown-menu {
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                    border-radius: 12px;
                    padding: 0.5rem 0;
                    min-width: 150px;
                }

                .dropdown-item {
                    display: flex;
                    align-items: center;
                    padding: 10px 16px;
                    font-size: 14px;
                    color: #333;
                }

                .dropdown-item i {
                    margin-right: 8px;
                }

                .dropdown-item:hover {
                    background-color: #f1f1f1;
                    color: #000;
                }

                /* Show dropdown on hover */
                .dropdown:hover .dropdown-menu {
                    display: block;
                }

                /* Responsive behavior */
                @media (max-width: 576px) {
                    .dropdown-menu {
                        min-width: 120px;
                    }

                    .dropdown-item {
                        font-size: 12px;
                    }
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
                                            <i class="header-icon fa-solid fa-bars-staggered icon-gradient bg-love-kiss">
                                            </i>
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
                                                                <h2>{{ $GetCourseList->course_name }}</h2>
                                                                <p>{{ $GetCourseList->course_tag }}</p>
                                                            </div>
                                                            <button class="start-button">
                                                                <i class="fas fa-video"></i> Start Session
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <div class="">

                                                        <div class="main-card mb-3">
                                                            <div class="card-body">
                                                                <ul class="nav nav-tabs">
                                                                    <li class="nav-item"><a data-toggle="tab"
                                                                            href="#tab-eg10-0"
                                                                            class="active nav-link">Timeline</a></li>
                                                                    <li class="nav-item"><a data-toggle="tab"
                                                                            href="#tab-eg10-1" class="nav-link">Live
                                                                            Sessions</a></li>
                                                                    <li class="nav-item"><a data-toggle="tab"
                                                                            href="#tab-eg10-2" class="nav-link">Content</a>
                                                                    </li>
                                                                    <li class="nav-item"><a data-toggle="tab"
                                                                            href="#tab-eg10-3"
                                                                            class="nav-link">Leaderboard</a></li>
                                                                    <li class="nav-item"><a data-toggle="tab"
                                                                            href="#tab-eg10-4" class="nav-link">Learners</a>
                                                                    </li>
                                                                    <li class="nav-item"><a data-toggle="tab"
                                                                            href="#tab-eg10-5" class="nav-link">Settings</a>
                                                                    </li>
                                                                </ul>
                                                                <div class="tab-content">

                                                                    <div class="tab-pane active" id="tab-eg10-0"
                                                                        role="tabpanel">

                                                                    </div>

                                                                    <div class="tab-pane" id="tab-eg10-1" role="tabpanel">
                                                                        <style>
                                                                            .live-sessio-tab-container {
                                                                                display: flex;
                                                                                justify-content: center;
                                                                                align-items: center;
                                                                                height: 70vh;
                                                                                margin: 0;
                                                                                /* background-color: #f8f9fa; */
                                                                                font-family: Arial, sans-serif;
                                                                            }

                                                                            .unique-session-container {
                                                                                text-align: center;
                                                                                /* background-color: #fff; */
                                                                                padding: 40px 20px;
                                                                                border-radius: 12px;
                                                                                /* box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); */
                                                                                width: 90%;
                                                                                max-width: 500px;
                                                                            }

                                                                            .unique-session-icon {
                                                                                width: 100px;
                                                                                margin-bottom: 20px;
                                                                            }

                                                                            .unique-session-title {
                                                                                margin: 10px 0;
                                                                                font-size: 24px;
                                                                                color: #333;
                                                                            }

                                                                            .unique-session-subtext {
                                                                                color: #6c757d;
                                                                                font-size: 14px;
                                                                                margin-bottom: 30px;
                                                                            }

                                                                            .unique-session-buttons {
                                                                                display: flex;
                                                                                justify-content: center;
                                                                                gap: 10px;
                                                                                flex-wrap: wrap;
                                                                            }

                                                                            .unique-btn {
                                                                                display: flex;
                                                                                align-items: center;
                                                                                gap: 8px;
                                                                                padding: 10px 20px;
                                                                                font-size: 14px;
                                                                                border-radius: 8px;
                                                                                border: 1px solid #ced4da;
                                                                                cursor: pointer;
                                                                                transition: all 0.3s ease;
                                                                            }

                                                                            .unique-btn i {
                                                                                font-size: 16px;
                                                                            }

                                                                            .unique-btn-offline {
                                                                                background-color: #fff;
                                                                                color: #333;
                                                                            }

                                                                            .unique-btn-offline:hover {
                                                                                background-color: #f1f1f1;
                                                                            }

                                                                            .unique-btn-schedule {
                                                                                background-color: #0d1b2a;
                                                                                color: #fff;
                                                                                border: none;
                                                                            }

                                                                            .unique-btn-schedule:hover {
                                                                                background-color: #1b263b;
                                                                            }

                                                                            @media (max-width: 480px) {
                                                                                .unique-session-container {
                                                                                    padding: 20px 10px;
                                                                                }

                                                                                .unique-btn {
                                                                                    width: 100%;
                                                                                    justify-content: center;
                                                                                }
                                                                            }
                                                                        </style>

                                                                        @if ($CountSessions == 0)
                                                                            <div class="live-sessio-tab-container">
                                                                                <div id="no-live-session"
                                                                                    class="unique-session-container">
                                                                                    <img src="https://img.icons8.com/ios-filled/100/000000/calendar.png"
                                                                                        alt="Calendar Icon"
                                                                                        class="unique-session-icon">
                                                                                    <h2 class="unique-session-title">No Live
                                                                                        Sessions</h2>
                                                                                    <p class="unique-session-subtext">You
                                                                                        don’t
                                                                                        have any live sessions scheduled
                                                                                        yet.
                                                                                    </p>
                                                                                    <div class="unique-session-buttons">
                                                                                        <button id="btn-add-offline-session"
                                                                                            class="unique-btn unique-btn-offline">
                                                                                            <i class="fas fa-plus"></i> Add
                                                                                            Offline Session
                                                                                        </button>
                                                                                        <button id="btn-schedule-session"
                                                                                            class="unique-btn unique-btn-schedule"
                                                                                            data-toggle="modal"
                                                                                            data-target="#addscheduleSessions">
                                                                                            <i
                                                                                                class="fas fa-calendar-alt"></i>
                                                                                            Schedule Sessions
                                                                                        </button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @else
                                                                            <div>
                                                                                @include('panels.schoolAdminPanel.components.live_session_meeting')
                                                                            </div>
                                                                        @endif

                                                                    </div>

                                                                    <div class="tab-pane" id="tab-eg10-2" role="tabpanel">
                                                                        <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

                                                                        <div class="container mt-5">
                                                                            <div
                                                                                class="d-flex justify-content-between align-items-center mb-4">
                                                                                <div>
                                                                                    <h3 class="mb-0 font-weight-bold">
                                                                                        Content</h3>
                                                                                </div>
                                                                                <div class="d-flex align-items-center">
                                                                                    <input type="text"
                                                                                        class="form-control ps-3 shadow-sm mr-2"
                                                                                        placeholder="Search content"
                                                                                        style="max-width: 250px; min-width: 200px;">
                                                                                    <button type="button"
                                                                                        class="start-button"
                                                                                        data-toggle="modal"
                                                                                        data-target="#addSection"
                                                                                        style="white-space: nowrap !important;">
                                                                                        <i
                                                                                            class="fa-solid fa-plus mr-2"></i>
                                                                                        Add Section
                                                                                    </button>
                                                                                </div>
                                                                            </div>

                                                                            <style>
                                                                                .custom-btn {
                                                                                    background: #f3f4f6;
                                                                                    /* Light gray background */
                                                                                    border: none;
                                                                                    padding: 6px 10px;
                                                                                    border-radius: 6px;
                                                                                }

                                                                                .dropdown-menu {
                                                                                    border-radius: 10px;
                                                                                    box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
                                                                                    padding: 10px;
                                                                                }

                                                                                .dropdown-item i {
                                                                                    color: #6b7280;
                                                                                    /* Gray color for icons */
                                                                                }

                                                                                .dropdown-item {
                                                                                    display: flex;
                                                                                    align-items: center;
                                                                                    gap: 8px;
                                                                                    padding: 8px 12px;
                                                                                }

                                                                                .dropdown-item:hover i {
                                                                                    color: #000;
                                                                                    /* Darker color on hover */
                                                                                }

                                                                                .dropdown-item.text-danger i {
                                                                                    color: #e11d48;
                                                                                    /* Red color for delete icon */
                                                                                }

                                                                                .btn-outline-secondary {
                                                                                    border-radius: 6px;
                                                                                }
                                                                            </style>

                                                                            <style>
                                                                                /* File List Container */
                                                                                .file-list {
                                                                                    max-width: 100%;
                                                                                    margin: auto;
                                                                                    /* background: #fff; */
                                                                                    padding: 15px;
                                                                                    border-radius: 10px;
                                                                                    box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
                                                                                }

                                                                                /* Individual File Item */
                                                                                .file-item {
                                                                                    display: flex;
                                                                                    align-items: center;
                                                                                    padding: 12px;
                                                                                    /* border-bottom: 1px solid #e0e0e0; */
                                                                                    transition: background 0.3s;
                                                                                }

                                                                                .file-item:hover {
                                                                                    background: #f9f8f8;
                                                                                }

                                                                                /* File Icon */
                                                                                .file-icon {
                                                                                    width: 40px;
                                                                                    height: 40px;
                                                                                    display: flex;
                                                                                    align-items: center;
                                                                                    justify-content: center;
                                                                                    border-radius: 8px;
                                                                                    background: #e0e0e0;
                                                                                    margin-right: 10px;
                                                                                    font-size: 18px;
                                                                                }

                                                                                /* File Info */
                                                                                .file-info {
                                                                                    flex-grow: 1;
                                                                                }

                                                                                .file-title {
                                                                                    font-weight: bold;
                                                                                    font-size: 14px;
                                                                                }

                                                                                .file-meta {
                                                                                    font-size: 12px;
                                                                                    color: gray;
                                                                                }

                                                                                /* File Actions (Ellipsis
                                                                                                            Menu) */
                                                                                .file-actions {
                                                                                    cursor: pointer;
                                                                                    color: gray;
                                                                                    font-size: 18px;
                                                                                }

                                                                                .file-actions:hover {
                                                                                    color: black;
                                                                                }

                                                                                /* Draft Badge */
                                                                                .badge-draft {
                                                                                    background: #f4c2c2;
                                                                                    color: #d9534f;
                                                                                    font-size: 12px;
                                                                                    padding: 4px 6px;
                                                                                    border-radius: 5px;
                                                                                    margin-left: 6px;
                                                                                }

                                                                                /* Responsive Design */
                                                                                @media (max-width: 600px) {
                                                                                    .file-list {
                                                                                        width: 95%;
                                                                                    }

                                                                                    .file-item {
                                                                                        flex-direction: column;
                                                                                        align-items: flex-start;
                                                                                    }

                                                                                    .file-actions {
                                                                                        margin-top: 5px;
                                                                                    }
                                                                                }
                                                                            </style>


                                                                            <div id="accordion"
                                                                                class="accordion-wrapper mb-3">
                                                                                <ul id="section-list" class="list-group">
                                                                                    @foreach ($GetCourseSections as $index => $section)
                                                                                        <div class="my-1">
                                                                                            <li class="list-group-item d-flex justify-content-between align-items-center draggable-item mt-2"
                                                                                                id="heading{{ $section->ccs_id }}"
                                                                                                type="button"
                                                                                                data-toggle="collapse"
                                                                                                data-target="#collapse{{ $section->ccs_id }}"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="collapse{{ $section->ccs_id }}"
                                                                                                style="
                                                                                                border-bottom-left-radius: 0px !important;
                                                                                                border-bottom-right-radius: 0px !important;
                                                                                                ">
                                                                                                <div
                                                                                                    class="d-flex align-items-center">
                                                                                                    <span
                                                                                                        class="me-3">☰</span>
                                                                                                    <div class="ml-3">
                                                                                                        <strong>{{ $section->ccs_name }}</strong>
                                                                                                        <div
                                                                                                            class="text-muted">
                                                                                                            {{ $sectionData[$index]->total }}
                                                                                                            Resource</div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div
                                                                                                    class="d-flex align-items-center gap-2">
                                                                                                    <!-- Add Button -->
                                                                                                    <div
                                                                                                        class="dropdown d-inline-block">
                                                                                                        <button
                                                                                                            class="btn btn-outline-secondary btn-sm pickSectionId"
                                                                                                            id="pickSectionIdId"
                                                                                                            data-section-id="{{ $section->ccs_id }}"
                                                                                                            type="button"
                                                                                                            data-toggle="dropdown"
                                                                                                            aria-haspopup="true"
                                                                                                            aria-expanded="false">
                                                                                                            <i
                                                                                                                class="fas fa-plus"></i>
                                                                                                            Add
                                                                                                        </button>
                                                                                                        <div
                                                                                                            class="dropdown-menu dropdown-menu-right">
                                                                                                            <button
                                                                                                                type="button"
                                                                                                                class="dropdown-item pickSectionId"
                                                                                                                data-section-id="{{ $section->ccs_id }}"
                                                                                                                data-toggle="modal"
                                                                                                                data-target="#addSectionFiles"><i
                                                                                                                    class="fa-solid fa-file dropdown_fa_icons"></i>
                                                                                                                Files</button>
                                                                                                            <button
                                                                                                                type="button"
                                                                                                                class="dropdown-item pickSectionId"
                                                                                                                data-section-id="{{ $section->ccs_id }}"
                                                                                                                data-toggle="modal"
                                                                                                                data-target="#addSectionDiscussion"><i
                                                                                                                    class="fa-brands fa-rocketchat dropdown_fa_icons"></i>
                                                                                                                Discussion</button>
                                                                                                            <button
                                                                                                                type="button"
                                                                                                                class="dropdown-item pickSectionId"
                                                                                                                data-section-id="{{ $section->ccs_id }}"
                                                                                                                data-toggle="modal"
                                                                                                                data-target="#addSectionTest"><i
                                                                                                                    class="fa-solid fa-clipboard-check dropdown_fa_icons"></i>
                                                                                                                Test</button>
                                                                                                            <a
                                                                                                                href="#{{ $section->ccs_id }}">
                                                                                                                <button
                                                                                                                    type="button"
                                                                                                                    class="dropdown-item pickSectionId"
                                                                                                                    data-section-id="{{ $section->ccs_id }}"
                                                                                                                    data-toggle="modal"
                                                                                                                    data-target="#addSectionAssessment"><i
                                                                                                                        class="fa-solid fa-clipboard-list dropdown_fa_icons"></i>
                                                                                                                    Assessment</button>
                                                                                                            </a>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <!-- Dropdown Menu Button -->
                                                                                                    <div
                                                                                                        class="dropdown d-inline-block ml-2 p-2">
                                                                                                        <button
                                                                                                            class="btn btn-outline-secondary btn-sm border-0 "
                                                                                                            id="pickEditSectionId"
                                                                                                            data-section-id="{{ $section->ccs_id }}"
                                                                                                            data-section-name="{{ $section->ccs_name }}"
                                                                                                            type="button"
                                                                                                            data-toggle="dropdown"
                                                                                                            aria-haspopup="true"
                                                                                                            aria-expanded="false">
                                                                                                            <i
                                                                                                                class="fas fa-ellipsis-v"></i>
                                                                                                        </button>
                                                                                                        <div
                                                                                                            class="dropdown-menu dropdown-menu-right">
                                                                                                            <button
                                                                                                                type="button"data-section-id="{{ $section->ccs_id }}"
                                                                                                                data-toggle="modal"
                                                                                                                data-target="#editSection"
                                                                                                                class="dropdown-item"><i
                                                                                                                    class="fa-solid fa-pen"></i>
                                                                                                                Rename</button>
                                                                                                            <form
                                                                                                                action="{{ route('admin.coursesManageSessionDeleteSectionPanel', $section->ccs_id) }}"
                                                                                                                method="POST"
                                                                                                                onsubmit="return confirm('Are you sure you want to delete this section?');">
                                                                                                                @csrf
                                                                                                                <button
                                                                                                                    type="submit"
                                                                                                                    class="dropdown-item">
                                                                                                                    <input
                                                                                                                        type="hidden"
                                                                                                                        name="delete_status"
                                                                                                                        value="1">
                                                                                                                    <i
                                                                                                                        class="fas fa-trash-alt"></i>
                                                                                                                    Delete
                                                                                                                </button>
                                                                                                            </form>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </li>

                                                                                            <div data-parent="#accordion"
                                                                                                id="collapse{{ $section->ccs_id }}"
                                                                                                aria-labelledby="heading{{ $section->ccs_id }}"
                                                                                                class="collapse"
                                                                                                style="
                                                                                                /* padding: 20px; */
                                                                                                 border-left: 1px solid #e0e0e0;
                                                                                                border-right: 1px solid #e0e0e0;
                                                                                                border-bottom: 1px solid #e0e0e0;
                                                                                                border-top: none !important;                                                                     border-radius: 10px;
                                                                                                border-top-left-radius: 0px !important;
                                                                                                border-top-right-radius: 0px !important;">

                                                                                                <div class="file-list">
                                                                                                    {{-- Files --}}
                                                                                                    {{-- @if (count($sectionData[$index]->files) > 0)
                                                                                                        @foreach ($sectionData[$index]->files as $data)
                                                                                                            <div
                                                                                                                class="file-item">
                                                                                                                <div
                                                                                                                    class="file-icon">
                                                                                                                    <i
                                                                                                                        class="fas fa-file"></i>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="file-info">
                                                                                                                    <div
                                                                                                                        class="file-title">

                                                                                                                        {{ $data->ccsddf_files }}

                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="dropdown d-inline-block ml-2 p-2">
                                                                                                                    <div class="file-actions"
                                                                                                                        data-ccsddf-id="{{ $data->ccsddf_id }}"
                                                                                                                        data-toggle="dropdown"
                                                                                                                        aria-haspopup="true"
                                                                                                                        aria-expanded="false">
                                                                                                                        <i
                                                                                                                            class="fas fa-ellipsis-v"></i>
                                                                                                                    </div>
                                                                                                                    <div
                                                                                                                        class="dropdown-menu dropdown-menu-right">
                                                                                                                        <form action="{{ route('school.coursesManageSessionDeleteDiscussionFile', $data->ccsddf_id) }}"
                                                                                                                            method="POST"
                                                                                                                            onsubmit="return confirm('Are you sure you want to delete this section?');">
                                                                                                                            @csrf
                                                                                                                            <button
                                                                                                                                type="submit"
                                                                                                                                class="dropdown-item">
                                                                                                                                <input
                                                                                                                                    type="hidden"
                                                                                                                                    name="delete_status"
                                                                                                                                    value="2">
                                                                                                                                <i
                                                                                                                                    class="fas fa-trash-alt"></i>
                                                                                                                                Delete
                                                                                                                            </button>
                                                                                                                        </form>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        @endforeach
                                                                                                    @endif --}}

                                                                                                    {{-- assignment  --}}

                                                                                                    {{-- @if (count($sectionData[$index]->assignments) > 0)
                                                                                                        @foreach ($sectionData[$index]->assignments as $data)
                                                                                                            <div
                                                                                                                class="file-item">
                                                                                                                <div
                                                                                                                    class="file-icon">
                                                                                                                    <i class="fa-solid fa-book"></i>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="file-info">
                                                                                                                    <div
                                                                                                                        class="file-title">

                                                                                                                            {{$data->ccsdaf_files}}

                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="dropdown d-inline-block ml-2 p-2">
                                                                                                                    <div class="file-actions"
                                                                                                                        data-ccsddf-id="{{ $data->ccsdaf_id }}"
                                                                                                                        data-toggle="dropdown"
                                                                                                                        aria-haspopup="true"
                                                                                                                        aria-expanded="false">
                                                                                                                        <i
                                                                                                                            class="fas fa-ellipsis-v"></i>
                                                                                                                    </div>
                                                                                                                    <div
                                                                                                                        class="dropdown-menu dropdown-menu-right">
                                                                                                                        <form action="{{ route('school.coursesManageSessionDeleteAssignmentFile', $data->ccsdaf_id) }}"
                                                                                                                            method="POST"
                                                                                                                            onsubmit="return confirm('Are you sure you want to delete this section?');">
                                                                                                                            @csrf
                                                                                                                            <button
                                                                                                                                type="submit"
                                                                                                                                class="dropdown-item">
                                                                                                                                <input
                                                                                                                                    type="hidden"
                                                                                                                                    name="delete_status"
                                                                                                                                    value="2">
                                                                                                                                <i
                                                                                                                                    class="fas fa-trash-alt"></i>
                                                                                                                                Delete
                                                                                                                            </button>
                                                                                                                        </form>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        @endforeach
                                                                                                    @endif --}}

                                                                                                    {{-- criteria  --}}

                                                                                                    {{-- @if (count($sectionData[$index]->criteria) > 0)
                                                                                                        @foreach ($sectionData[$index]->criteria as $data)
                                                                                                            <div
                                                                                                                class="file-item">
                                                                                                                <div
                                                                                                                    class="file-icon">
                                                                                                                    <i
                                                                                                                        class="fas fa-file"></i>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="file-info">
                                                                                                                    <div
                                                                                                                        class="file-title">

                                                                                                                        {{ $data->ccsdamc_criteria }}

                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="dropdown d-inline-block ml-2 p-2">
                                                                                                                    <div class="file-actions"
                                                                                                                        data-ccsdamc-id="{{ $data->ccsdamc_id }}"
                                                                                                                        data-toggle="dropdown"
                                                                                                                        aria-haspopup="true"
                                                                                                                        aria-expanded="false">
                                                                                                                        <i
                                                                                                                            class="fas fa-ellipsis-v"></i>
                                                                                                                    </div>
                                                                                                                    <div
                                                                                                                        class="dropdown-menu dropdown-menu-right">
                                                                                                                        <form action="{{ route('admin.coursesManageSessionDeleteSectionPanel', $section->ccs_id) }}"
                                                                                                                            method="POST"
                                                                                                                            onsubmit="return confirm('Are you sure you want to delete this section?');">
                                                                                                                            @csrf
                                                                                                                            <button
                                                                                                                                type="submit"
                                                                                                                                class="dropdown-item">
                                                                                                                                <input
                                                                                                                                    type="hidden"
                                                                                                                                    name="delete_status"
                                                                                                                                    value="1">
                                                                                                                                <i
                                                                                                                                    class="fas fa-trash-alt"></i>
                                                                                                                                Delete
                                                                                                                            </button>
                                                                                                                        </form>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        @endforeach
                                                                                                    @endif --}}

                                                                                                    {{-- youtube  --}}

                                                                                                    @if (count($sectionData[$index]->youtube) > 0)
                                                                                                        @foreach ($sectionData[$index]->youtube as $data)
                                                                                                            <div
                                                                                                                class="file-item">
                                                                                                                <div
                                                                                                                    class="file-icon">
                                                                                                                    <i
                                                                                                                        class="fa-brands fa-youtube"></i>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="file-info">
                                                                                                                    <div
                                                                                                                        class="file-title">

                                                                                                                        {{ $data->ccsd_url }}

                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="dropdown d-inline-block ml-2 p-2">
                                                                                                                    <div class="file-actions"
                                                                                                                        data-ccsd-id="{{ $data->ccsd_id }}"
                                                                                                                        data-toggle="dropdown"
                                                                                                                        aria-haspopup="true"
                                                                                                                        aria-expanded="false">
                                                                                                                        <i
                                                                                                                            class="fas fa-ellipsis-v"></i>
                                                                                                                    </div>
                                                                                                                    <div
                                                                                                                        class="dropdown-menu dropdown-menu-right">
                                                                                                                        <form
                                                                                                                            action="{{ route('school.coursesManageSessionDeleteYoutubeLink', $data->ccsd_id) }}"
                                                                                                                            method="POST"
                                                                                                                            onsubmit="return confirm('Are you sure you want to delete this section?');">
                                                                                                                            @csrf
                                                                                                                            <button
                                                                                                                                type="submit"
                                                                                                                                class="dropdown-item">
                                                                                                                                <input
                                                                                                                                    type="hidden"
                                                                                                                                    name="delete_status"
                                                                                                                                    value="2">
                                                                                                                                <i
                                                                                                                                    class="fas fa-trash-alt"></i>
                                                                                                                                Delete
                                                                                                                            </button>
                                                                                                                        </form>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        @endforeach
                                                                                                    @endif

                                                                                                    {{-- discussion  --}}

                                                                                                    @if (count($sectionData[$index]->discussion) > 0)
                                                                                                        @foreach ($sectionData[$index]->discussion as $data)
                                                                                                            <div
                                                                                                                class="file-item">
                                                                                                                <div
                                                                                                                    class="file-icon">
                                                                                                                    <i
                                                                                                                        class="fas fa-file"></i>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="file-info">
                                                                                                                    <div
                                                                                                                        class="file-title">

                                                                                                                        {{ $data->ccsd_title }}

                                                                                                                    </div>
                                                                                                                </div>

                                                                                                                <div
                                                                                                                    class="dropdown d-inline-block ml-2 p-2">
                                                                                                                    <div class="file-actions"
                                                                                                                        data-ccsd-id="{{ $data->ccsd_id }}"
                                                                                                                        data-toggle="dropdown"
                                                                                                                        aria-haspopup="true"
                                                                                                                        aria-expanded="false">
                                                                                                                        <i
                                                                                                                            class="fas fa-ellipsis-v"></i>
                                                                                                                    </div>
                                                                                                                    <div
                                                                                                                        class="dropdown-menu dropdown-menu-right">
                                                                                                                        <form
                                                                                                                            action="{{ route('school.coursesManageSessionDeleteDiscussion', $data->ccsd_id) }}"
                                                                                                                            method="POST"
                                                                                                                            onsubmit="return confirm('Are you sure you want to delete this section?');">
                                                                                                                            @csrf
                                                                                                                            <button
                                                                                                                                type="submit"
                                                                                                                                class="dropdown-item">
                                                                                                                                <input
                                                                                                                                    type="hidden"
                                                                                                                                    name="delete_status"
                                                                                                                                    value="2">
                                                                                                                                <i
                                                                                                                                    class="fas fa-trash-alt"></i>
                                                                                                                                Delete
                                                                                                                            </button>
                                                                                                                        </form>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        @endforeach
                                                                                                    @endif

                                                                                                    {{-- assignmentsData  --}}

                                                                                                    @if (count($sectionData[$index]->assignmentsData) > 0)
                                                                                                        @foreach ($sectionData[$index]->assignmentsData as $data)
                                                                                                            <div
                                                                                                                class="file-item">
                                                                                                                <div
                                                                                                                    class="file-icon">
                                                                                                                    <i
                                                                                                                        class="fa-solid fa-book"></i>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="file-info">
                                                                                                                    <div
                                                                                                                        class="file-title">

                                                                                                                        {{ $data->ccsd_title }}

                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="dropdown d-inline-block ml-2 p-2">
                                                                                                                    <div class="file-actions"
                                                                                                                        data-ccsd-id="{{ $data->ccsd_id }}"
                                                                                                                        data-toggle="dropdown"
                                                                                                                        aria-haspopup="true"
                                                                                                                        aria-expanded="false">
                                                                                                                        <i
                                                                                                                            class="fas fa-ellipsis-v"></i>
                                                                                                                    </div>
                                                                                                                    <div
                                                                                                                        class="dropdown-menu dropdown-menu-right">
                                                                                                                        <form
                                                                                                                            action="{{ route('school.coursesManageSessionDeleteAssignmentFile', $data->ccsd_id) }}"
                                                                                                                            method="POST"
                                                                                                                            onsubmit="return confirm('Are you sure you want to delete this section?');">
                                                                                                                            @csrf
                                                                                                                            <button
                                                                                                                                type="submit"
                                                                                                                                class="dropdown-item">
                                                                                                                                <input
                                                                                                                                    type="hidden"
                                                                                                                                    name="delete_status"
                                                                                                                                    value="2">
                                                                                                                                <i
                                                                                                                                    class="fas fa-trash-alt"></i>
                                                                                                                                Delete
                                                                                                                            </button>
                                                                                                                        </form>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        @endforeach
                                                                                                    @endif

                                                                                                    {{-- upload files  --}}

                                                                                                    @if (count($sectionData[$index]->uploadFiles) > 0)
                                                                                                        @foreach ($sectionData[$index]->uploadFiles as $data)
                                                                                                            <div
                                                                                                                class="file-item">
                                                                                                                <div
                                                                                                                    class="file-icon">
                                                                                                                    <i
                                                                                                                        class="fas fa-file"></i>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="file-info">
                                                                                                                    <div class="file-title"
                                                                                                                        id="pickPreviewUploadFile">

                                                                                                                        @if ($data->ccsd_url != null)
                                                                                                                            {{ $data->ccsd_url }}
                                                                                                                        @endif

                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div
                                                                                                                    class="dropdown d-inline-block ml-2 p-2">
                                                                                                                    <div class="file-actions"
                                                                                                                        data-ccsd-id="{{ $data->ccsd_id }}"
                                                                                                                        data-toggle="dropdown"
                                                                                                                        aria-haspopup="true"
                                                                                                                        aria-expanded="false">
                                                                                                                        <i
                                                                                                                            class="fas fa-ellipsis-v"></i>
                                                                                                                    </div>
                                                                                                                    <div
                                                                                                                        class="dropdown-menu dropdown-menu-right">
                                                                                                                        <form
                                                                                                                            action="{{ route('school.coursesManageSessionDeleteUploadFile', $data->ccsd_id) }}"
                                                                                                                            method="POST"
                                                                                                                            onsubmit="return confirm('Are you sure you want to delete this section?');">
                                                                                                                            @csrf
                                                                                                                            <button
                                                                                                                                type="submit"
                                                                                                                                class="dropdown-item">
                                                                                                                                <input
                                                                                                                                    type="hidden"
                                                                                                                                    name="delete_status"
                                                                                                                                    value="2">
                                                                                                                                <i
                                                                                                                                    class="fas fa-trash-alt"></i>
                                                                                                                                Delete
                                                                                                                            </button>
                                                                                                                        </form>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        @endforeach
                                                                                                    @endif

                                                                                                </div>



                                                                                            </div>
                                                                                        </div>
                                                                                    @endforeach
                                                                                </ul>
                                                                            </div>
                                                                        </div>

                                                                        <style>
                                                                            .draggable-item {
                                                                                cursor: grab;
                                                                                transition: background-color 0.2s ease;
                                                                            }

                                                                            .draggable-item:hover {
                                                                                background-color: #f8f9fa;
                                                                            }

                                                                            .list-group-item {
                                                                                border-radius: 10px !important;
                                                                            }
                                                                        </style>

                                                                        <script>
                                                                            // Initialize SortableJS for the list
                                                                            new Sortable(document.getElementById('section-list'), {
                                                                                animation: 150,
                                                                                handle: 'span', // Drag handle
                                                                            });
                                                                        </script>
                                                                    </div>

                                                                    <div class="tab-pane" id="tab-eg10-3"
                                                                        role="tabpanel">

                                                                        <div class="container my-5 rounded">
                                                                            <div class="row align-items-center">
                                                                                <!-- Left Section: Image -->
                                                                                <div class="col-md-5 text-center">
                                                                                    <img src="https://avitech.wise.live/images/wise-leaderboard/leaderboard-graphic.png"
                                                                                        class="img-fluid rounded"
                                                                                        alt="Trophy Image">
                                                                                </div>

                                                                                <!-- Right Section: Content -->
                                                                                <div class="col-md-7">
                                                                                    <h4 class="mb-4">Leaderboard Benefits
                                                                                    </h4>
                                                                                    <ul class="list-unstyled">
                                                                                        <li class="mb-3">
                                                                                            <i
                                                                                                class="fas fa-check-circle text-success"></i>
                                                                                            <strong>Boost learner
                                                                                                engagement</strong><br>
                                                                                            <small>Leaderboard points and
                                                                                                badges reward learners and
                                                                                                keep them excited about
                                                                                                learning</small>
                                                                                        </li>
                                                                                        <li class="mb-3">
                                                                                            <i
                                                                                                class="fas fa-check-circle text-success"></i>
                                                                                            <strong>Track
                                                                                                Achievements</strong><br>
                                                                                            <small>Badges on the leaderboard
                                                                                                show learners' progress and
                                                                                                celebrate their learning
                                                                                                milestones</small>
                                                                                        </li>
                                                                                        <li class="mb-3">
                                                                                            <i
                                                                                                class="fas fa-check-circle text-success"></i>
                                                                                            <strong>Enhanced Course
                                                                                                Completion</strong><br>
                                                                                            <small>Leaderboards with badges
                                                                                                incentivize students,
                                                                                                leading to higher course
                                                                                                completion rates</small>
                                                                                        </li>
                                                                                    </ul>
                                                                                    <button
                                                                                        class="btn btn-outline-primary mt-3">
                                                                                        <i class="fas fa-edit"></i> Enable
                                                                                        for learner
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>


                                                                        <style>
                                                                            .leaderboard-container {
                                                                                padding: 6px;
                                                                                /* border-radius: 12px; */
                                                                                /* box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); */
                                                                            }

                                                                            .leaderboard-note {
                                                                                text-align: center;
                                                                                margin-bottom: 15px;
                                                                            }

                                                                            .leaderboard-info-link {
                                                                                color: #007bff;
                                                                                text-decoration: none;
                                                                            }

                                                                            .leaderboard-wrapper {
                                                                                display: flex;
                                                                                gap: 20px;
                                                                                flex-wrap: wrap;
                                                                            }

                                                                            .leaderboard-section {
                                                                                flex: 1;
                                                                                padding: 15px;
                                                                                border: 1px solid #ddd;
                                                                                border-radius: 8px;
                                                                            }

                                                                            .leaderboard-title {
                                                                                font-size: 1.5rem;
                                                                                margin-bottom: 10px;
                                                                            }

                                                                            .leaderboard-list {
                                                                                list-style: none;
                                                                                padding: 0;
                                                                            }

                                                                            .leaderboard-item {
                                                                                display: flex;
                                                                                align-items: center;
                                                                                justify-content: space-between;
                                                                                padding: 10px 0;
                                                                                border-bottom: 1px solid #f0f0f0;
                                                                            }

                                                                            .badge-icon {
                                                                                width: 30px;
                                                                                height: 30px;
                                                                                margin-right: 10px;
                                                                            }

                                                                            .rank-badge {
                                                                                font-weight: bold;
                                                                                margin-right: 10px;
                                                                            }

                                                                            .user-name {
                                                                                flex-grow: 1;
                                                                            }

                                                                            .user-points,
                                                                            .user-total-points {
                                                                                font-weight: bold;
                                                                            }

                                                                            @media (max-width: 768px) {
                                                                                .leaderboard-wrapper {
                                                                                    flex-direction: column;
                                                                                }
                                                                            }
                                                                        </style>

                                                                        <div class="leaderboard-container">
                                                                            <p class="leaderboard-note">This is a sample
                                                                                leaderboard. Next update in 19 hours. <a
                                                                                    href="#"
                                                                                    class="leaderboard-info-link">How do
                                                                                    points work?</a></p>
                                                                            <div class="leaderboard-wrapper">
                                                                                <div
                                                                                    class="leaderboard-section leaderboard-weekly">
                                                                                    <h2 class="leaderboard-title">Past 7
                                                                                        Days</h2>
                                                                                    <ul class="leaderboard-list">
                                                                                        <li class="leaderboard-item">
                                                                                            <span
                                                                                                class="rank-badge">1</span>
                                                                                            <img src="https://cdn.wiseapp.live/images/lb-badges/default/10.png"
                                                                                                alt="Badge"
                                                                                                class="badge-icon">
                                                                                            <span
                                                                                                class="user-name">Bella</span>
                                                                                            <span
                                                                                                class="user-points">+24</span>
                                                                                        </li>
                                                                                        <li class="leaderboard-item">
                                                                                            <span
                                                                                                class="rank-badge">2</span>
                                                                                            <img src="https://cdn.wiseapp.live/images/lb-badges/default/10.png"
                                                                                                alt="Badge"
                                                                                                class="badge-icon">
                                                                                            <span
                                                                                                class="user-name">Oliver</span>
                                                                                            <span
                                                                                                class="user-points">+20</span>
                                                                                        </li>
                                                                                        <li class="leaderboard-item">
                                                                                            <span
                                                                                                class="rank-badge">3</span>
                                                                                            <img src="https://cdn.wiseapp.live/images/lb-badges/default/10.png"
                                                                                                alt="Badge"
                                                                                                class="badge-icon">
                                                                                            <span
                                                                                                class="user-name">Caroline</span>
                                                                                            <span
                                                                                                class="user-points">+19</span>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                                <div
                                                                                    class="leaderboard-section leaderboard-alltime">
                                                                                    <h2 class="leaderboard-title">All Time
                                                                                    </h2>
                                                                                    <ul class="leaderboard-list">
                                                                                        <li class="leaderboard-item">
                                                                                            <span
                                                                                                class="rank-badge">1</span>
                                                                                            <img src="https://cdn.wiseapp.live/images/lb-badges/default/10.png"
                                                                                                alt="Badge"
                                                                                                class="badge-icon">
                                                                                            <span
                                                                                                class="user-name">Bella</span>
                                                                                            <span
                                                                                                class="user-total-points">2451</span>
                                                                                        </li>
                                                                                        <li class="leaderboard-item">
                                                                                            <span
                                                                                                class="rank-badge">2</span>
                                                                                            <img src="https://cdn.wiseapp.live/images/lb-badges/default/10.png"
                                                                                                alt="Badge"
                                                                                                class="badge-icon">
                                                                                            <span
                                                                                                class="user-name">Oliver</span>
                                                                                            <span
                                                                                                class="user-total-points">2001</span>
                                                                                        </li>
                                                                                        <li class="leaderboard-item">
                                                                                            <span
                                                                                                class="rank-badge">3</span>
                                                                                            <img src="https://cdn.wiseapp.live/images/lb-badges/default/10.png"
                                                                                                alt="Badge"
                                                                                                class="badge-icon">
                                                                                            <span
                                                                                                class="user-name">Caroline</span>
                                                                                            <span
                                                                                                class="user-total-points">1916</span>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="tab-pane" id="tab-eg10-4"
                                                                        role="tabpanel">
                                                                        <style>
                                                                            .learners-container-unique {
                                                                                /* max-width: 900px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        margin: auto; */
                                                                                padding: 20px;
                                                                            }

                                                                            .learners-card-unique {
                                                                                display: flex;
                                                                                flex-wrap: wrap;
                                                                                gap: 20px;
                                                                                align-items: center;
                                                                                /* background: #f9f9f9; */
                                                                                padding: 20px;
                                                                                border-radius: 10px;
                                                                                /* box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); */
                                                                            }

                                                                            .learners-image-section-unique {
                                                                                flex: 1 1 200px;
                                                                                text-align: center;
                                                                            }

                                                                            .learners-image-unique {
                                                                                width: 100%;
                                                                                max-width: 150px;
                                                                            }

                                                                            .learners-info-section-unique {
                                                                                flex: 2 1 400px;
                                                                            }

                                                                            .learners-feature-unique {
                                                                                display: flex;
                                                                                align-items: flex-start;
                                                                                margin-bottom: 15px;
                                                                            }

                                                                            .learners-check-icon-unique {
                                                                                font-size: 1.2rem;
                                                                                margin-right: 10px;
                                                                                color: #4CAF50;
                                                                            }

                                                                            .learners-title-unique {
                                                                                margin: 0;
                                                                                font-size: 1.2rem;
                                                                                font-weight: bold;
                                                                            }

                                                                            .learners-description-unique {
                                                                                margin: 5px 0 0;
                                                                                font-size: 0.9rem;
                                                                                color: #555;
                                                                            }

                                                                            .add-learners-btn-unique {
                                                                                margin-top: 20px;
                                                                                padding: 10px 20px;
                                                                                background-color: #e3e8f0;
                                                                                border: 1px solid #ccc;
                                                                                border-radius: 8px;
                                                                                cursor: pointer;
                                                                                display: inline-flex;
                                                                                align-items: center;
                                                                                gap: 8px;
                                                                            }

                                                                            .add-learners-btn-unique:hover {
                                                                                background-color: #d0d7e2;
                                                                            }

                                                                            @media (max-width: 768px) {
                                                                                .learners-card-unique {
                                                                                    flex-direction: column;
                                                                                    text-align: center;
                                                                                }
                                                                            }
                                                                        </style>

                                                                        <div class="learners-container-unique">
                                                                            <div class="learners-card-unique">
                                                                                <div class="learners-image-section-unique">
                                                                                    <img src="https://avitech.wise.live/svgs/public-page/students.svg"
                                                                                        alt="Manage Learners"
                                                                                        class="learners-image-unique" />
                                                                                </div>
                                                                                <div class="learners-info-section-unique">
                                                                                    <div class="learners-feature-unique">
                                                                                        <span
                                                                                            class="learners-check-icon-unique"><i
                                                                                                class="fa-solid fa-check"></i></span>
                                                                                        <div>
                                                                                            <h3
                                                                                                class="learners-title-unique">
                                                                                                Manage Your Learners</h3>
                                                                                            <p
                                                                                                class="learners-description-unique">
                                                                                                Keep track of all your
                                                                                                learners in one place.
                                                                                                Easily add, edit, or remove
                                                                                                learner profiles.</p>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="learners-feature-unique">
                                                                                        <span
                                                                                            class="learners-check-icon-unique"><i
                                                                                                class="fa-solid fa-check"></i></span>
                                                                                        <div>
                                                                                            <h3
                                                                                                class="learners-title-unique">
                                                                                                Send Notifications for
                                                                                                Upcoming Events</h3>
                                                                                            <p
                                                                                                class="learners-description-unique">
                                                                                                Send automated reminders for
                                                                                                upcoming sessions to ensure
                                                                                                your learners never miss a
                                                                                                class.</p>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="learners-feature-unique">
                                                                                        <span
                                                                                            class="learners-check-icon-unique"><i
                                                                                                class="fa-solid fa-check"></i></span>
                                                                                        <div>
                                                                                            <h3
                                                                                                class="learners-title-unique">
                                                                                                Track Learner Progress and
                                                                                                Performance</h3>
                                                                                            <p
                                                                                                class="learners-description-unique">
                                                                                                Monitor learner progress in
                                                                                                courses. Check individual
                                                                                                performance and
                                                                                                achievements.</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <button class="add-learners-btn-unique">
                                                                                <i class="fas fa-plus"></i> Add
                                                                                learners
                                                                            </button>
                                                                        </div>

                                                                    </div>

                                                                    <div class="tab-pane" id="tab-eg10-5">
                                                                        <div class="row m-0 pt-3">
                                                                            <div class="col-md-3">
                                                                                <ul class="nav flex-column nav-pills"
                                                                                    role="tablist">
                                                                                    <li class="nav-item">
                                                                                        <a class="nav-link active"
                                                                                            data-toggle="tab"
                                                                                            href="#edit-course"
                                                                                            role="tab">Edit Course</a>
                                                                                    </li>
                                                                                    <li class="nav-item">
                                                                                        <a class="nav-link"
                                                                                            data-toggle="tab"
                                                                                            href="#delete-course"
                                                                                            role="tab">Delete
                                                                                            Course</a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                            <div class="col-md-9">
                                                                                <div class="tab-content">
                                                                                    <div class="tab-pane fade show active"
                                                                                        id="edit-course" role="tabpanel">
                                                                                        <div class="container">
                                                                                            <div
                                                                                                class="card p-4 border rounded shadow-sm">
                                                                                                <h4 class="mb-4">Course
                                                                                                    Info</h4>
                                                                                                <form
                                                                                                    action="{{ route('school.coursesManageSessionEditCourseDetailsPanel', $GetCourseList->course_id) }}"
                                                                                                    method="POST"
                                                                                                    enctype="multipart/form-data">
                                                                                                    @csrf
                                                                                                    <div class="mb-3">
                                                                                                        <label
                                                                                                            for="courseName"
                                                                                                            class="form-label">Name</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            class="form-control"
                                                                                                            id="courseName"
                                                                                                            placeholder="Enter course name"
                                                                                                            name="courseName"
                                                                                                            value="{{ $GetCourseList->course_name }}">
                                                                                                    </div>
                                                                                                    <div class="mb-3">
                                                                                                        <label
                                                                                                            for="courseSubject"
                                                                                                            class="form-label">Subject</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            class="form-control"
                                                                                                            id="courseSubject"
                                                                                                            placeholder="Enter subject"
                                                                                                            name="courseSubject"
                                                                                                            value="{{ $GetCourseList->course_tag }}">
                                                                                                    </div>
                                                                                                    <div class="mb-3">
                                                                                                        <label
                                                                                                            class="form-label">Course
                                                                                                            Image</label>
                                                                                                        <small
                                                                                                            class="text-muted d-block">This
                                                                                                            will be
                                                                                                            displayed on
                                                                                                            your course
                                                                                                            public
                                                                                                            page</small>
                                                                                                        <small
                                                                                                            class="text-muted d-block mb-2">Aspect
                                                                                                            ratio: 16:9 •
                                                                                                            Max 5MB</small>
                                                                                                        <div
                                                                                                            class="position-relative">
                                                                                                            <!-- Course Image Preview -->
                                                                                                            <img id="courseImagePreview"
                                                                                                                src="{{ $GetCourseList->course_image }}"
                                                                                                                class="img-fluid rounded"
                                                                                                                alt="Course Image"
                                                                                                                style="width: 100%; max-height: 300px; object-fit: cover;">

                                                                                                            <!-- Hidden File Input -->
                                                                                                            <input
                                                                                                                type="file"
                                                                                                                id="courseImageInput"
                                                                                                                name="course_image"
                                                                                                                accept="image/*"
                                                                                                                class="d-none">

                                                                                                            <!-- Pencil Button -->
                                                                                                            <button
                                                                                                                type="button"
                                                                                                                class="btn btn-light position-absolute bottom-0 end-0 m-2 rounded-circle shadow-sm"
                                                                                                                onclick="document.getElementById('courseImageInput').click();">
                                                                                                                <i
                                                                                                                    class="fas fa-pencil-alt"></i>
                                                                                                            </button>

                                                                                                            <script>
                                                                                                                document.getElementById("courseImageInput").addEventListener("change", function(event) {
                                                                                                                    let file = event.target.files[0];

                                                                                                                    if (file) {
                                                                                                                        // Preview selected image
                                                                                                                        let preview = document.getElementById("courseImagePreview");
                                                                                                                        preview.src = URL.createObjectURL(file);

                                                                                                                        // Show submit button
                                                                                                                        document.getElementById("submitBtn").classList.remove("d-none");
                                                                                                                    }
                                                                                                                });
                                                                                                            </script>
                                                                                                        </div>

                                                                                                    </div>
                                                                                                    <button type="submit"
                                                                                                        class="btn btn-dark mt-3">Save</button>
                                                                                                </form>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="tab-pane fade"
                                                                                        id="delete-course"
                                                                                        role="tabpanel">
                                                                                        <div class="container">
                                                                                            <div
                                                                                                class="card p-4 border rounded shadow-sm">
                                                                                                <h4 class="mb-4">Delete
                                                                                                    Course</h4>
                                                                                                <form
                                                                                                    action="{{ route('admin.coursesManageSessionDeleteCourse', $GetCourseList->course_id) }}"
                                                                                                    class="m-0 p-0"
                                                                                                    method="POST">
                                                                                                    @csrf
                                                                                                    <input type="hidden"
                                                                                                        name="deleteCourseStatus"
                                                                                                        value="2">

                                                                                                    <button
                                                                                                        id="btn-schedule-session"
                                                                                                        class="unique-btn unique-btn-schedule">
                                                                                                        <i
                                                                                                            class="fa-solid fa-trash dropdown_fa_icons"></i>
                                                                                                        Delete Course
                                                                                                    </button>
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
    {{-- @dd(session()->get('google_token')) --}}

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endsection


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<style>
    .modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 1rem 1rem;
        border-bottom: none !important;
        border-top-left-radius: .3rem;
        border-top-right-radius: .3rem;
    }

    .modal-dialog {
        box-shadow: none !important;
        border-radius: .25rem;
    }

    .modal-header,
    .modal-footer {
        background: none !important;
    }

    .modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding: 1rem;
        border-top: none !important;
        border-bottom-right-radius: .3rem;
        border-bottom-left-radius: .3rem;
    }

    .modal-content {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        pointer-events: auto;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0, 0, 0, 0.2);
        border-radius: .3rem;
        outline: 0;
        padding: 10px !important;
    }

    .cancel-btn-model {
        background-color: transparent !important;
        color: #101828 !important;
        padding: 8px 20px;
        border-radius: 5px !important;
        font-family: 'Poppins', sans-serif;
        font-weight: 500 !important;
        border: 1px solid #a7a8ab !important;
        cursor: pointer !important;
    }

    .cancel-btn-model:hover {
        background-color: #e9ecef !important;
    }

    .add-btn-model {
        background-color: #101828 !important;
        color: white !important;
        padding: 8px 20px;
        border-radius: 5px !important;
        font-family: 'Poppins', sans-serif;
        font-weight: 500 !important;
        cursor: pointer !important;
        border: 1px solid #a7a8ab !important;
    }

    .modal-title {
        font-size: clamp(18px, 2.5vw, 22px) !important;
        color: rgb(2, 2, 34) !important;
        font-weight: 600 !important;
    }

    #sectionName:focus {
        outline: none;
        box-shadow: none;
        border-color: #101828;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
<!-- Add Section Modal -->

<div class="modal fade" id="addSection" tabindex="-1" role="dialog" aria-labelledby="addSectionLabel"
    aria-hidden="true">
    <form action="{{ route('school.coursesManageSessionAddSectionPanel', $GetCourseList->course_id) }}"
        method="POST">
        @csrf
        <div class="modal-dialog modal-dialog-centered" role="document">
            <input type="hidden" name="course_id" value="{{ $GetCourseList->course_id }}">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addSectionLabel">Add Section</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <label for="sectionName" class="form-label" style="font-weight: bolder">Section name</label>
                    <input type="text" class="form-control" id="sectionName" maxlength="120" name="sectionName"
                        placeholder="Enter section name">
                    <div class="d-flex justify-content-end"><small class="text-muted d-block text-end mt-1"><span
                                id="charCount">0</span>/120</small></div>
                </div>
                <div class="modal-footer">
                    {{-- <button type="button" class="btn cancel-btn-model w-100" data-dismiss="modal">Cancel</button> --}}
                    <button type="submit" class="btn add-btn-model w-100" id="addSectionBtn" disabled>Add</button>
                </div>
            </div>
        </div>
    </form>
</div>


<!-- The Modal -->
<!-- Include Bootstrap JS & jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Tabs -->
<style>
    .sectionModel-custom-tabs {
        border: none;
        display: flex;
        gap: 10px;
    }

    .sectionModel-custom-tabs .sectionModel-nav-link {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 8px 16px;
        color: #333;
        background-color: #fff;
        display: flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
    }

    .sectionModel-custom-tabs .sectionModel-nav-link.active {
        border: 2px solid #000;
        /* Dark border for active tab */
        font-weight: bold;
    }

    .sectionModel-custom-tabs .sectionModel-nav-link i {
        font-size: 16px;
    }
</style>
<style>
    .borderNone:focus {
        outline: none !important;
        box-shadow: none !important;
        border-color: #101828 !important;
    }
</style>

<div class="modal fade" id="addSectionFiles">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.coursesManageSessionAddFilesSectionPanel') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="section_id" id="section_ids" value="">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Add Files</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal Body -->
                <div class="modal-body">
                    <ul class="nav sectionModel-custom-tabs" id="fileTabs">
                        <li class="nav-item">
                            <a class="sectionModel-nav-link active" id="sectionModel-files-tab" data-toggle="tab"
                                href="#sectionModel-files">
                                <i class="fas fa-file-alt"></i> Files
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="sectionModel-nav-link" id="sectionModel-links-tab" data-toggle="tab"
                                href="#sectionModel-links">
                                <i class="fas fa-link"></i> Links
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="sectionModel-nav-link" id="sectionModel-youtube-tab" data-toggle="tab"
                                href="#sectionModel-youtube">
                                <i class="fab fa-youtube" style="color: red;"></i> YouTube
                            </a>
                        </li>
                    </ul>
                    <!-- Tab Content -->
                    <div class="tab-content mt-3">
                        <div class="tab-pane fade show active rounded pt-2" id="sectionModel-files">
                            <label class="form-label" style="font-weight: bolder">Add Files</label>
                            <div class="rounded text-center">
                                <input type="file" name="file_upload" class="d-none" id="fileUpload"
                                    accept="image/*,video/*">
                                <label for="fileUpload" class="d-block">
                                    <div class="p-3 border rounded">
                                        <i class="fas fa-upload"></i> Upload files (Max size 2GB)
                                    </div>
                                </label>
                            </div>
                            <!-- Preview Container -->
                            <div id="previewContainer" class="mt-3" style="display: none;">
                                <div class="border rounded p-2 d-flex align-items-center">
                                    <div id="previewIcon" class="mr-2">
                                        <!-- File icon will be inserted here -->
                                    </div>
                                    <div class="ml-2">
                                        <span id="fileName" class="font-weight-bold"></span><br>
                                        <span id="fileSize" class="text-muted"></span>
                                        {{-- • <span id="uploadStatus">0%
                                            complete</span> --}}
                                    </div>
                                    {{-- <div class="ml-auto">
                                        <span class="spinner-border spinner-border-sm text-secondary"
                                            role="status"></span>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade rounded pt-2" id="sectionModel-links">
                            <label class="form-label" style="font-weight: bold">Add Links</label>
                            <input type="text" class="form-control borderNone" id="link_url" name="link_url"
                                placeholder="https://new.vilab.co.in/">
                            <input type="text" name="link_name" class="form-control borderNone mt-3 rounded"
                                id="link_name" name="link_url" placeholder="Name (optional)">
                        </div>
                        <div class="tab-pane fade rounded pt-2" id="sectionModel-youtube">
                            <label class="form-label" style="font-weight: bolder">Add YouTube URL</label>
                            <input type="text" class="form-control borderNone" name="youtube_url"
                                id="youtube_url" placeholder="https://www.youtube.com/watch?v=eo0OZRm8pTU">
                        </div>
                    </div>
                </div>
                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="submit" class="add-btn-model w-100" id="addSectionBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>




<div class="modal fade" id="addSectionDiscussion" style="overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('school.coursesManageSessionAddDiscussionSectionPanel') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="section_id" id="section_ids1" value="">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Create a Discussion</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <div class="">

                        <div class="rounded pt-2" id="">
                            <label class="form-label" style="font-weight: bold"> Discussion Title </label>
                            <input type="text" class="form-control borderNone" id="discussion_title"
                                name="discussion_title" placeholder="Enter Discussion Title"
                                style="margin-bottom: 15px;">
                            <span class="pt-5">
                                <textarea class="form-control ck_editor borderNone mt-5" id="discussion_description" name="discussion_description"
                                    placeholder="Discussion" rows="5"></textarea>
                            </span>

                            <!-- Record Audio & Upload Files -->
                            <div class="d-flex mt-3">
                                <div class="audio-recorder">
                                    <!-- Record Button -->
                                    <button type="button" class="btn btn-light flex-grow-1 record-btn">
                                        <i class="fas fa-microphone"></i> Record Audio
                                    </button>


                                </div>


                                <!-- Upload Button -->
                                <div class="d-flex">
                                    <button type="button" class="btn btn-light flex-grow-1 ml-2 upload-btn">
                                        <i class="fas fa-upload"></i> Upload Files
                                    </button>
                                    <input type="file" class="d-none file-upload-input" multiple
                                        accept="image/*,video/*" name="file_upload[]">

                                </div>

                            </div>

                            <!-- Recording UI (Hidden Initially) -->
                            <div class="recording-ui d-none">
                                <div class="recording-status d-flex align-items-center p-2 border rounded">
                                    <i class="fas fa-microphone text-danger"></i>
                                    <span class="ml-2">Recording audio...</span>
                                    <span class="ml-auto recording-timer">00:00</span>
                                    <button type="button" class="btn btn-danger btn-sm ml-2 stop-recording">
                                        <i class="fas fa-stop"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Recorded Audio Preview (Hidden Initially) -->
                            <div class="recorded-audio-ui d-none">
                                <div class="audio-preview d-flex align-items-center p-2 border rounded">
                                    <i class="fas fa-microphone"></i>
                                    <span class="ml-2 audio-filename">recording.mp3</span>
                                    <audio class="ml-auto" controls></audio>
                                    <button type="button" class="btn btn-danger btn-sm ml-2 delete-audio">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Preview Container -->
                            <div class="preview-container mt-3"></div>



                            <!-- Disable Comments -->
                            <div class="form-check mt-3">
                                <input type="checkbox" class="form-check-input" id="disable_comments"
                                    name="disable_comments">
                                <label class="form-check-label" for="disable_comments">Disable learner
                                    comments</label>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="submit" class="add-btn-model w-100" id="addSectionBtn">Save</button>
                </div>
            </form>

        </div>
    </div>
</div>

<style>
    .test-option {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        background: #fff;
        cursor: pointer;
        font-size: 16px;
        margin-bottom: 10px;
    }

    .test-option i {
        background: #f5f5f5;
        padding: 10px;
        border-radius: 50%;
    }

    .test-option.active {
        border: 2px solid black;
    }
</style>
<div class="modal fade" id="addSectionTest" style="overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Create a Test</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <div class="">
                    <label class="form-label" style="font-weight: bold"> Test Name </label>
                    <input type="text" class="form-control borderNone" id="test_name" name="test_name"
                        placeholder="Test Name" maxlength="50">
                    <small class="text-muted">0/50</small>
                </div>

                <div class="mt-3">
                    <button type="button" class="test-option active">
                        <i class="fas fa-pencil-alt"></i> Type question paper
                    </button>
                    <button type="button" class="test-option">
                        <i class="fas fa-upload"></i> Upload question paper
                    </button>
                    <button type="button" class="test-option">
                        <i class="fas fa-copy"></i> Copy test from other course
                    </button>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="submit" class="add-btn-model w-100" id="addSectionBtn">Save</button>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-edu-dropdown-container {
        width: 100%;
        position: relative;
        display: flex;
        flex-direction: column;
    }

    .custom-edu-label {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
    }

    .custom-edu-input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        cursor: pointer;
        background: #fff;
        font-size: 16px;
        outline: none;
    }

    .custom-edu-dropdown-menu {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: #fff;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-top: 5px;
        display: none;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        max-height: 200px;
        overflow-y: auto;
        z-index: 10;
    }

    .custom-edu-dropdown-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .custom-edu-dropdown-list li {
        display: flex;
        align-items: center;
        padding: 10px;
        cursor: pointer;
        transition: 0.2s;
        font-size: 16px;
    }

    .custom-edu-dropdown-list li:hover {
        background: #f1f1f1;
    }

    .custom-edu-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #007bff;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 10px;
        font-size: 14px;
    }
</style>

<div class="modal fade" id="addscheduleSessions" style="overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('school.coursesManageSessionsAddSessionPanel') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Schedule sessions</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal Body -->
                <div class="modal-body">
                    <input type="hidden" name="cs_course_id" value="{{ $GetCourseList->course_id }}">

                    @if (session()->get('google_token') == null)
                        <input type="hidden" name="google_token" value="false">
                    @else
                        <input type="hidden" name="google_token" value="true">
                    @endif
                    <div class="">
                        <label class="form-label" style="font-weight: bold"> Session Name </label>
                        <input type="text" class="form-control borderNone" id="cs_name" name="cs_name"
                            placeholder="Session Name" maxlength="50">
                    </div>
                    <div class="custom-edu-dropdown-container">
                        <label class="custom-edu-label">Select Educator</label>
                        <input type="text" class="custom-edu-input" id="custom-edu-input"
                            placeholder="Search and select..." onclick="toggleDropdown()" onkeyup="filterEducators()"
                            autocomplete="off">

                        <!-- Hidden input to store educator_id -->
                        <input type="hidden" name="cs_educator_id" id="custom-edu-id">

                        <div class="custom-edu-dropdown-menu" id="custom-edu-dropdown">
                            <ul class="custom-edu-dropdown-list" id="custom-edu-list">
                                @foreach ($EducatorList as $educator)
                                    <li
                                        onclick="selectEducator('{{ $educator->educator_name }}', '{{ $educator->educator_id }}')">
                                        <div class="custom-edu-icon">{{ substr($educator->educator_name, 0, 1) }}
                                        </div>
                                        {{ $educator->educator_name }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="">
                        <label class="form-label" style="font-weight: bold"> Duration </label>
                        <div class="session-duration-dropdown">
                            <select class="form-select" name="cs_duration" id="cs_duration">
                                <option>15 minutes</option>
                                <option>30 minutes</option>
                                <option>45 minutes</option>
                                <option>1 hour</option>
                                <option>1 hour 15 minutes</option>
                                <option>1 hour 30 minutes</option>
                                <option>1 hour 45 minutes</option>
                                <option>2 hours</option>
                                <option>2 hours 15 minutes</option>
                                <option>2 hours 30 minutes</option>
                                <option>2 hours 45 minutes</option>
                                <option>3 hours</option>
                                <option>3 hours 15 minutes</option>
                                <option>3 hours 30 minutes</option>
                                <option>3 hours 45 minutes</option>
                                <option>4 hours</option>
                                <option>4 hours 15 minutes</option>
                                <option>4 hours 30 minutes</option>
                                <option>4 hours 45 minutes</option>
                                <option>5 hours</option>
                                <option>5 hours 15 minutes</option>
                                <option>5 hours 30 minutes</option>
                                <option>5 hours 45 minutes</option>
                                <option>6 hours</option>
                                <option>6 hours 15 minutes</option>
                                <option>6 hours 30 minutes</option>
                                <option>6 hours 45 minutes</option>
                                <option>7 hours</option>
                                <option>7 hours 15 minutes</option>
                                <option>7 hours 30 minutes</option>
                                <option>7 hours 45 minutes</option>
                                <option>8 hours</option>
                                <option>8 hours 15 minutes</option>
                                <option>8 hours 30 minutes</option>
                                <option>8 hours 45 minutes</option>
                                <option>9 hours</option>
                                <option>9 hours 15 minutes</option>
                                <option>9 hours 30 minutes</option>
                                <option>9 hours 45 minutes</option>
                                <option>10 hours</option>
                                <option>10 hours 15 minutes</option>
                                <option>10 hours 30 minutes</option>
                                <option>10 hours 45 minutes</option>
                                <option>11 hours</option>
                                <option>11 hours 15 minutes</option>
                                <option>11 hours 30 minutes</option>
                                <option>11 hours 45 minutes</option>
                                <option>12 hours</option>
                            </select>
                        </div>
                    </div>
                    <div class="row m-0 my-3">
                        <div class="col-md-12 pl-0">
                            <label class="form-label" style="font-weight: bold"> Starts Time </label>
                            <input type="datetime-local" class="form-control borderNone" id="cs_start_time"
                                name="cs_start_time" placeholder="Enter Assessment Title">
                        </div>
                        {{-- <div class="col-md-6 pr-1">
                            <label class="form-label" style="font-weight: bold"> Ends Time </label>
                            <input type="datetime-local" class="form-control borderNone" id="cs_end_time"
                                name="cs_end_time" placeholder="Enter Assessment Title">
                        </div> --}}
                    </div>
                </div>
                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="submit" class="add-btn-model w-100" id="addSectionBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleDropdown() {
        document.getElementById("custom-edu-dropdown").style.display = "block";
    }

    function selectEducator(name, id) {
        document.getElementById("custom-edu-input").value = name;
        document.getElementById("custom-edu-id").value = id; // Store educator_id in hidden input
        document.getElementById("custom-edu-dropdown").style.display = "none";
    }

    function filterEducators() {
        let input = document.getElementById("custom-edu-input").value.toLowerCase();
        let items = document.querySelectorAll(".custom-edu-dropdown-list li");

        items.forEach(item => {
            let text = item.innerText.toLowerCase();
            item.style.display = text.includes(input) ? "" : "none";
        });
    }

    document.addEventListener("click", function(event) {
        if (!document.querySelector(".custom-edu-dropdown-container").contains(event.target)) {
            document.getElementById("custom-edu-dropdown").style.display = "none";
        }
    });
</script>

@include('panels.schoolAdminPanel.components.NestedResourcesModel.nestedModelResource')

<!-- JavaScript for Audio Recording -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let mediaRecorder;
        let audioChunks = [];
        let recordingTimer;
        let seconds = 0;

        const recordBtn = document.querySelector(".record-btn");
        const recordingUI = document.querySelector(".recording-ui");
        const recordedAudioUI = document.querySelector(".recorded-audio-ui");
        const stopRecordingBtn = document.querySelector(".stop-recording");
        const deleteAudioBtn = document.querySelector(".delete-audio");
        const audioElement = document.querySelector(".audio-preview audio");
        const recordingTimerEl = document.querySelector(".recording-timer");

        // Start recording
        recordBtn.addEventListener("click", async function() {
            const stream = await navigator.mediaDevices.getUserMedia({
                audio: true
            });
            mediaRecorder = new MediaRecorder(stream);

            mediaRecorder.start();
            audioChunks = [];

            mediaRecorder.ondataavailable = (event) => {
                audioChunks.push(event.data);
            };

            mediaRecorder.onstop = () => {
                const audioBlob = new Blob(audioChunks, {
                    type: "audio/mp3"
                });
                const audioUrl = URL.createObjectURL(audioBlob);
                audioElement.src = audioUrl;

                // Show recorded audio preview
                recordedAudioUI.classList.remove("d-none");
                recordingUI.classList.add("d-none");

                // Send audio to controller
                sendAudioToController(audioBlob);
            };

            // Show recording UI
            recordingUI.classList.remove("d-none");
            recordBtn.classList.add("d-none");

            // Start timer
            seconds = 0;
            recordingTimer = setInterval(() => {
                seconds++;
                recordingTimerEl.textContent = new Date(seconds * 1000).toISOString()
                    .substr(14, 5);
            }, 1000);
        });

        // Stop recording
        stopRecordingBtn.addEventListener("click", function() {
            mediaRecorder.stop();
            clearInterval(recordingTimer);
        });

        // Delete recorded audio
        deleteAudioBtn.addEventListener("click", function() {
            recordedAudioUI.classList.add("d-none");
            recordBtn.classList.remove("d-none");
        });

        // Send audio file to controller
        function sendAudioToController(audioBlob) {
            const formData = new FormData();
            formData.append("audio", audioBlob, "recording.mp3");

            fetch("/upload-audio", {
                    method: "POST",
                    body: formData,
                })
                .then(response => response.json())
                .then(data => console.log("Upload Success:", data))
                .catch(error => console.error("Upload Error:", error));
        }
    });
</script>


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
<div class="modal fade" id="addSectionAssessment" style="overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.coursesManageSessionAddAssignmentSectionPanel') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="section_id" id="section_ids2" value="">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Create assessment</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body veriticall_scroll">
                    <div class="">

                        <div class="rounded pt-2" id="">
                            <label class="form-label" style="font-weight: bold"> Assessment Title </label>
                            <input type="text" class="form-control borderNone" id="ccsd_title" name="ccsd_title"
                                placeholder="Enter Assessment Title">

                            <label class="form-label" style="font-weight: bold"> Assessment Description </label>
                            <textarea class="form-control borderNone mt-3" id="ccsd_desc" name="ccsd_desc" placeholder="Assessment"
                                rows="5" maxlength="1000"></textarea>

                            <!-- Record Audio & Upload Files -->
                            <div class="row m-0 my-3">
                                <div class="col-md-6 pl-1">
                                    <label class="form-label" style="font-weight: bold"> Starts On (Optional) </label>
                                    <input type="datetime-local" class="form-control borderNone" id="ccsd_start_date"
                                        name="ccsd_start_date" placeholder="Enter Assessment Title">
                                </div>
                                <div class="col-md-6 pr-1">
                                    <label class="form-label" style="font-weight: bold"> Ends On (Optional) </label>
                                    <input type="datetime-local" class="form-control borderNone" id="ccsd_end_date"
                                        name="ccsd_end_date" placeholder="Enter Assessment Title">
                                </div>
                            </div>

                            <label class="form-label" style="font-weight: bold"> Maximum Marks (Optional) </label>
                            <input type="text" class="form-control borderNone" id="ccsd_notes" name="ccsd_notes"
                                placeholder="Enter Maximum Marks">

                            <div class="pt-3">
                                <!-- Toggle Switch -->
                                <div class="d-flex align-items-center">
                                    <div class="">
                                        <label class="toggle-label">Enable Marking Criteria</label>
                                        <h6>Give learner marks in multiple criteria</h6>
                                    </div>
                                    <label class="toggle-switch ml-auto">
                                        <input type="checkbox" id="toggleCriteria" name="toggleCriteria">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <!-- Marking Criteria Section (Initially Hidden) -->
                                <div id="markingCriteria" class="border rounded mt-3 p-3" style="display: none;">
                                    <div id="criteriaContainer"></div>
                                    <button type="button" class="btn btn-light btn-block mt-3" id="addCriteria">
                                        <i class="fas fa-plus"></i> Add Another
                                    </button>
                                </div>
                            </div>

                            <div class="rounded text-center py-3">
                                <input type="file" class="d-none" id="fileUpload2" name="assignment_file[]"
                                    accept="image/*,video/*" multiple>
                                <label for="fileUpload2" class="d-block">
                                    <div class="p-3 border rounded">
                                        <i class="fas fa-upload"></i> Upload files (Max size 2GB)
                                    </div>
                                </label>
                            </div>

                            <!-- Preview Container -->
                            <div id="previewContainer2" class="mt-3"></div>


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

{{-- edit section details  --}}
<div class="modal fade" id="editSection">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('school.coursesManageSessionEditSectionDetailsPanel') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="section_id" id="section_id_edit" value="">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Edit Section</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <div class="">

                        <div class="rounded pt-2" id="">
                            <label class="form-label" style="font-weight: bold"> Section name </label>
                            <input type="text" class="form-control borderNone" id="edit_ccsd_title"
                                name="edit_ccsd_title" placeholder="">
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="submit" class="add-btn-model w-100">Update</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById("sectionName").addEventListener("input", function() {
        const charCount = document.getElementById("sectionName").value.length;
        document.getElementById("charCount").textContent = charCount;

        if (charCount > 0) {
            document.getElementById("addSectionBtn").removeAttribute("disabled");
        } else {
            document.getElementById("addSectionBtn").setAttribute("disabled", "true");
        }
    });
</script>

<script>
    $(document).ready(function() {
        $(document).on("click", "#pickEditSectionId", function() {
            // var sectionId = $(this).data("section-id");
            // $("#section_ids").val(sectionId);
            // $("#section_ids1").val(sectionId);
            // $("#section_ids2").val(sectionId);

            var sectionEditId = $(this).data("section-id");
            $("#section_id_edit").val(sectionEditId);

            console.log(sectionEditId);

            var sectionEditName = $(this).data("section-name");
            $("#edit_ccsd_title").val(sectionEditName);
            console.log(sectionEditName);

        });
    });
</script>


{{-- <div class="modal fade" id="addSectionLinks">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Create a Discussion</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <div class="mt-3">

                    <div class="rounded pt-2" id="">
                        <label class="form-label" style="font-weight: bold"> Discussion Title </label>
                        <input type="text" class="form-control borderNone" id="discussion_title"
                            name="discussion_title" placeholder="Enter Discussion Title">
                        <textarea class="form-control borderNone mt-3" id="discussion_description" name="discussion_description"
                            placeholder="Discussion" rows="5"></textarea>

                        <!-- Record Audio & Upload Files -->
                        <div class="d-flex mt-3">
                            <button class="btn btn-light flex-grow-1">
                                <i class="fas fa-microphone"></i> Record Audio
                            </button>
                            <button class="btn btn-light flex-grow-1 ml-2">
                                <i class="fas fa-upload"></i> Upload Files
                            </button>
                        </div>

                        <!-- Disable Comments -->
                        <div class="form-check mt-3">
                            <input type="checkbox" class="form-check-input" id="disable_comments">
                            <label class="form-check-label" for="disable_comments">Disable learner comments</label>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="submit" class="add-btn-model w-100" id="addSectionBtn" disabled>Save</button>
            </div>

        </div>
    </div>
</div> --}}


<!-- Bootstrap & jQuery (Ensure you have Bootstrap included) -->
<script>
    $(document).ready(function() {
        $('#fileTabs a').on('click', function(e) {
            e.preventDefault();
            $('#fileTabs a').removeClass('border-dark');
            $(this).addClass('border-dark');
            $(this).tab('show');
        });
    });
</script>

<script>
    document.getElementById('fileUpload').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const previewContainer = document.getElementById('previewContainer');
            const previewIcon = document.getElementById('previewIcon');
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            const uploadStatus = document.getElementById('uploadStatus');

            fileName.textContent = file.name;
            fileSize.textContent = (file.size / (1024 * 1024)).toFixed(1) + " MB";

            // Determine file type
            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.style.width = '40px';
                img.style.height = '40px';
                img.style.borderRadius = '5px';
                previewIcon.innerHTML = '';
                previewIcon.appendChild(img);
            } else if (file.type.startsWith('video/')) {
                const videoIcon = document.createElement('i');
                videoIcon.className = 'fas fa-video';
                videoIcon.style.fontSize = '24px';
                previewIcon.innerHTML = '';
                previewIcon.appendChild(videoIcon);
            } else {
                const fileIcon = document.createElement('i');
                fileIcon.className = 'fas fa-file-alt';
                fileIcon.style.fontSize = '24px';
                previewIcon.innerHTML = '';
                previewIcon.appendChild(fileIcon);
            }

            previewContainer.style.display = 'block';
        }
    });
</script>

<script>
    document.getElementById("fileUpload2").addEventListener("change", function(event) {
        let files = event.target.files;
        let previewContainer = document.getElementById("previewContainer2");

        // Clear previous previews
        previewContainer.innerHTML = "";

        if (files.length > 0) {
            for (let i = 0; i < files.length; i++) {
                let file = files[i];

                let filePreview = document.createElement("div");
                filePreview.className = "border rounded p-2 d-flex align-items-center mt-2";

                let previewIcon = document.createElement("div");
                previewIcon.className = "mr-2";

                let fileType = file.type.split("/")[0];
                if (fileType === "image") {
                    previewIcon.innerHTML =
                        `<img src="${URL.createObjectURL(file)}" class="rounded" width="40" height="40">`;
                } else if (fileType === "video") {
                    previewIcon.innerHTML = `<i class="fas fa-video fa-2x text-danger"></i>`;
                } else {
                    previewIcon.innerHTML = `<i class="fas fa-file fa-2x text-secondary"></i>`;
                }

                let fileInfo = document.createElement("div");
                fileInfo.className = "ml-2";
                fileInfo.innerHTML = `
                    <span class="font-weight-bold">${file.name}</span><br>
                    <span class="text-muted">${(file.size / (1024 * 1024)).toFixed(2)} MB</span>
                `;

                let removeBtn = document.createElement("button");
                removeBtn.className = "btn btn-danger btn-sm ml-auto removeFile";
                removeBtn.innerHTML = "&times;";
                removeBtn.dataset.index = i; // Store file index for removal

                filePreview.appendChild(previewIcon);
                filePreview.appendChild(fileInfo);
                filePreview.appendChild(removeBtn);
                previewContainer.appendChild(filePreview);
            }
        }
    });

    // Remove file function (removes preview, but doesn't clear file input)
    document.getElementById("previewContainer2").addEventListener("click", function(event) {
        if (event.target.classList.contains("removeFile")) {
            event.target.parentElement.remove();
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const uploadBtn = document.querySelector(".upload-btn");
        const fileInput = document.querySelector(".file-upload-input");
        const previewContainer = document.querySelector(".preview-container");

        uploadBtn.addEventListener("click", function() {
            fileInput.click();
        });

        fileInput.addEventListener("change", function(event) {
            let files = event.target.files;

            // Clear previous previews
            previewContainer.innerHTML = "";

            if (files.length > 0) {
                for (let i = 0; i < files.length; i++) {
                    let file = files[i];

                    let filePreview = document.createElement("div");
                    filePreview.className = "border rounded p-2 d-flex align-items-center mt-2";

                    let previewIcon = document.createElement("div");
                    previewIcon.className = "mr-2";

                    let fileType = file.type.split("/")[0];
                    if (fileType === "image") {
                        previewIcon.innerHTML =
                            `<img src="${URL.createObjectURL(file)}" class="rounded" width="40" height="40">`;
                    } else if (fileType === "video") {
                        previewIcon.innerHTML = `<i class="fas fa-video fa-2x text-danger"></i>`;
                    } else {
                        previewIcon.innerHTML = `<i class="fas fa-file fa-2x text-secondary"></i>`;
                    }

                    let fileInfo = document.createElement("div");
                    fileInfo.className = "ml-2";
                    fileInfo.innerHTML = `
                        <span class="font-weight-bold">${file.name}</span><br>
                        <span class="text-muted">${(file.size / (1024 * 1024)).toFixed(2)} MB</span>
                    `;

                    let removeBtn = document.createElement("button");
                    removeBtn.className = "btn btn-danger btn-sm ml-auto remove-file";
                    removeBtn.innerHTML = "&times;";
                    removeBtn.dataset.index = i; // Store file index for removal

                    filePreview.appendChild(previewIcon);
                    filePreview.appendChild(fileInfo);
                    filePreview.appendChild(removeBtn);
                    previewContainer.appendChild(filePreview);
                }
            }
        });

        // Remove file preview
        previewContainer.addEventListener("click", function(event) {
            if (event.target.classList.contains("remove-file")) {
                event.target.parentElement.remove();
            }
        });
    });
</script>

{{-- 
<script>
    document.getElementById("fileUpload2").addEventListener("change", function(event) {
        let files = event.target.files;
        let previewContainer = document.getElementById("previewContainer2");

        // Clear previous previews
        previewContainer.innerHTML = "";

        if (files.length > 0) {
            for (let i = 0; i < files.length; i++) {
                let file = files[i];

                let filePreview = document.createElement("div");
                filePreview.className = "border rounded p-2 d-flex align-items-center mt-2";

                let previewIcon = document.createElement("div");
                previewIcon.className = "me-2";

                let fileType = file.type.split("/")[0];
                if (fileType === "image") {
                    previewIcon.innerHTML =
                        `<img src="${URL.createObjectURL(file)}" class="rounded" width="40" height="40">`;
                } else if (fileType === "video") {
                    previewIcon.innerHTML = `<i class="fas fa-video fa-2x text-danger"></i>`;
                } else {
                    previewIcon.innerHTML = `<i class="fas fa-file fa-2x text-secondary"></i>`;
                }

                let fileInfo = document.createElement("div");
                fileInfo.className = "ms-2";
                fileInfo.innerHTML = `
                    <span class="fw-bold">${file.name}</span><br>
                    <span class="text-muted">${(file.size / (1024 * 1024)).toFixed(2)} MB</span>
                `;

                let removeBtn = document.createElement("button");
                removeBtn.className = "btn btn-danger btn-sm ms-auto removeFile";
                removeBtn.innerHTML = "&times;";
                removeBtn.dataset.index = i; // Store file index for removal

                filePreview.appendChild(previewIcon);
                filePreview.appendChild(fileInfo);
                filePreview.appendChild(removeBtn);
                previewContainer.appendChild(filePreview);
            }
        }
    });

    // Remove file function (removes preview, but doesn't clear file input)
    document.getElementById("previewContainer2").addEventListener("click", function(event) {
        if (event.target.classList.contains("removeFile")) {
            event.target.parentElement.remove();
        }
    });
</script> --}}

<script>
    $(document).ready(function() {
        let criteriaCount = 0;

        // Toggle visibility of Marking Criteria Section
        $("#toggleCriteria").change(function() {
            if ($(this).is(":checked")) {
                $("#markingCriteria").fadeIn();
                if (criteriaCount === 0) addCriteriaRow(); // Add first row if empty
            } else {
                $("#markingCriteria").fadeOut();
            }
        });

        // Function to add a new criteria row
        function addCriteriaRow() {
            criteriaCount++;
            let row = `
                <div class="criteria-box" id="criteria_${criteriaCount}">
                    <input type="text" class="form-control" name="ccsdamc_criteria[]" id="ccsdamc_criteria" placeholder="Criteria Name">
                    <input type="number" class="form-control" name="ccsdamc_marks[]" id="ccsdamc_marks" placeholder="Max Marks">
                    <button type="button" class="remove-btn"><i class="fas fa-trash"></i></button>
                </div>`;
            $("#criteriaContainer").append(row);
        }

        // Add another criteria row
        $("#addCriteria").click(addCriteriaRow);

        // Remove a criteria row
        $(document).on("click", ".remove-btn", function() {
            $(this).closest(".criteria-box").remove();
        });
    });
</script>




<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $('#addSectionFiles, #addSectionDiscussion').on('show.bs.modal', function(event) {
        console.log('Modal is about to open!');

        const button = $(event.relatedTarget);
        console.log('Button:', button);

        const sectionId = button.data('section-id');
        console.log('Section ID:', sectionId);

        if (event.target.id === 'addSectionFiles') {
            $('#addSectionFiles #section_id').text(sectionId);
        } else if (event.target.id === 'addSectionDiscussion') {
            $('#discussionSectionId').text(sectionId);
        }
    });

    document.getElementById('sectionName').addEventListener('input', function() {
        const inputLength = this.value.length;
        document.getElementById('charCount').textContent = inputLength;
        document.getElementById('addSectionBtn').disabled = inputLength === 0;
    });
</script>

<script>
    $(document).ready(function() {
        $(document).on("click", "#pickSectionIdId", function() {
            var sectionId = $(this).data("section-id");
            $("#section_ids").val(sectionId);
            $("#section_ids1").val(sectionId);
            $("#section_ids2").val(sectionId);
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

    var configDiscussion = {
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

                'bold', 'italic', 'underline',
                'superscript', 'subscript',
                'code',
                'paragraph',
                'bulletedList', 'numberedList',
                'heading'
            ],
            shouldNotGroupWhenFull: true,
            viewportTopOffset: 100 // 
        }
    };

    editors.forEach(element => {

        ClassicEditor
            .create(element, configDiscussion)

    });
</script>
