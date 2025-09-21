<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Admin Panel</title>
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <meta name="description" content="This is an example dashboard created using build-in elements and components.">

    <!-- Disable tap highlight on IE -->
    <meta name="msapplication-tap-highlight" content="no">

    {{-- dashboard css file  --}}
    <link href="{{ asset('customDashboard/css/mainStyle.css') }}" rel="stylesheet">

    <!-- FontAwesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    {{-- datatables CDN --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    {{-- ck editor file  --}}
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/42.0.1/ckeditor5.css" />
    <style>
        .ck-editor__editable:not(.ck-editor__nested-editable) {
            min-height: 200px;
        }

        .ck-reset.ck-editor.ck-rounded-corners:nth-child(odd) {
            display: none;
        }
    </style>


    <style>
        /* body{
            font-size: .8rem !important;
        } */

        .app-main .app-main__inner {
            padding: 15px 15px 0;
            flex: 1;
        }

        .tabsIconsStyle {
            font-size: 14px !important;
            padding: 0 8px;
            color: rgb(73, 73, 73) !important;
        }

        @media (min-width: 1400px) {
            .formContainer {
                width: 100%;
                height: 100%;
                max-width: 60%;
                margin: auto !important;
            }
        }

        @media (min-width: 768px) {
            .formContainer {
                max-width: 80%;
            }
        }

        @media (max-width: 768px) {
            .formContainer {
                max-width: 90%;
            }
        }

        .label_astrisk {
            color: red;
        }

        .editBtnStyle {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            margin: 0 2px;
            color: aliceblue;
            padding: 5px 6px !important;
            background-color: blue;
        }

        .statusGreenBtn {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            margin: 0 2px;
            color: aliceblue;
            padding: 5px 6px !important;
            background-color: green;
        }

        .statusRedBtn {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            margin: 0 2px;
            color: aliceblue;
            padding: 5px 6px !important;
            background-color: red;
        }

        .editBtnStyle:hover,
        .statusGreenBtn:hover,
        .statusRedBtn:hover {
            color: aliceblue;
        }

        .custom-fieldset {
            border: 2px solid #ddd;
            /* Add border to the fieldset */
            border-radius: 8px;
            /* Optional: Add rounded corners */
            padding: 15px;
            /* Add padding inside the fieldset */
            margin-bottom: 20px;
            /* Space below the fieldset */
        }

        .custom-fieldset legend {
            font-size: 1.2rem;
            /* Increase the legend font size */
            font-weight: bold;
            /* Make it bold */
            color: #555;
            /* Optional: Set a color */
            padding: 0 10px;
            /* Add padding around the text */
        }
    </style>



    <!-- CSS -->
    <style>
        .important-note {
            background-color: #fff3cd;
            /* Light yellow background */
            color: #856404;
            /* Dark yellow/brown text */
            border: 1px solid #ffeeba;
            /* Soft yellow border */
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .important-note strong {
            font-weight: bold;
        }

        .important-note code {
            background-color: #f8f9fa;
            /* Light grey background for code */
            padding: 2px 4px;
            font-size: 90%;
            border-radius: 3px;
            color: #c7254e;
            /* Reddish code text */
        }
    </style>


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
            border-radius: .6rem;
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

        .delete-btn-model {
            background-color: #D92D20 !important;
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

</head>

<body>
    {{-- <style>
        /* Full-screen loading screen with blurred background */
        #loadingScreen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(10px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 1;
            transition: opacity 0.5s ease-out;
        }

        /* Cube container for 3D animation */
        .cube {
            width: 60px;
            height: 60px;
            position: relative;
            transform-style: preserve-3d;
            animation: rotateCube 2s infinite ease-in-out;
        }

        /* Each face of the cube */
        .cube-face {
            position: absolute;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ff7eb3, #8e44ad);
            border: 2px solid #fff;
            opacity: 0.9;
        }

        .cube-face.front {
            transform: rotateY(0deg) translateZ(30px);
        }

        .cube-face.back {
            transform: rotateY(180deg) translateZ(30px);
        }

        .cube-face.right {
            transform: rotateY(90deg) translateZ(30px);
        }

        .cube-face.left {
            transform: rotateY(-90deg) translateZ(30px);
        }

        .cube-face.top {
            transform: rotateX(90deg) translateZ(30px);
        }

        .cube-face.bottom {
            transform: rotateX(-90deg) translateZ(30px);
        }

        @keyframes rotateCube {
            0% {
                transform: rotateX(0deg) rotateY(0deg);
            }

            25% {
                transform: rotateX(90deg) rotateY(0deg);
            }

            50% {
                transform: rotateX(90deg) rotateY(90deg);
            }

            75% {
                transform: rotateX(180deg) rotateY(90deg);
            }

            100% {
                transform: rotateX(360deg) rotateY(360deg);
            }
        }

        /* Logo styling (optional) */
        .loading-logo {
            margin-top: 20px;
            width: 100px;
            animation: fadeIn 2s infinite alternate;
        }

        @keyframes fadeIn {
            from {
                opacity: 0.5;
            }

            to {
                opacity: 1;
            }
        }
    </style>

    <!-- Loading Screen -->
    <div id="loadingScreen">
        <div class="text-center">
            <div class="cube">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
        </div>
    </div> --}}

    <div class="app-container app-theme-white body-tabs-shadow fixed-header fixed-sidebar">
        <div class="app-header header-shadow">
            <div class="app-header__logo">
                <div class="logo-src">Admin Panel</div>
                <div class="header__pane ml-auto">
                    <div>
                        <button type="button" class="hamburger close-sidebar-btn hamburger--elastic"
                            data-class="closed-sidebar">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="app-header__mobile-menu">
                <div>
                    <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
                        <span class="hamburger-box">
                            <span class="hamburger-inner"></span>
                        </span>
                    </button>
                </div>
            </div>
            <div class="app-header__menu">
                <span>
                    <button type="button"
                        class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
                        <span class="btn-icon-wrapper">
                            <i class="fa fa-ellipsis-v fa-w-6"></i>
                        </span>
                    </button>
                </span>
            </div>
            <div class="app-header__content">
                <div class="app-header-left">
                    <div class="search-wrapper">
                        <div class="input-holder">
                            <input type="text" class="search-input" placeholder="Type to search">
                            <button class="search-icon"><span></span></button>
                        </div>
                        <button class="close"></button>
                    </div>
                </div>
                <div class="app-header-right">
                    <div class="header-btn-lg pr-0">
                        <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="btn-group">
                                        <a data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                            class="p-0 btn">
                                            <img width="42" class="rounded-circle"
                                                src="{{ asset('assets/panelImagesUpload/defaultAdminUser.png') }}"
                                                alt="">
                                            <i class="fa fa-angle-down ml-2 opacity-8"></i>
                                        </a>
                                        <div tabindex="-1" role="menu" aria-hidden="true"
                                            class="rm-pointers dropdown-menu-lg dropdown-menu dropdown-menu-right">
                                            <div class="dropdown-menu-header">
                                                <div class="dropdown-menu-header-inner bg-info">
                                                    <div class="menu-header-image opacity-2">

                                                    </div>
                                                    <div class="menu-header-content text-left">
                                                        <div class="widget-content p-0">
                                                            <div class="widget-content-wrapper">
                                                                {{-- <div class="widget-content-left mr-3">
                                                                    <img width="80" class="rounded-circle"
                                                                        src="{{ asset('assets/panelImagesUpload/defaultAdminUser.png') }}"
                                                                alt="">
                                                            </div> --}}
                                                                <div class="widget-content-left">
                                                                    <div class="widget-heading">
                                                                        {{ session('adminCredentials') }}
                                                                    </div>

                                                                    <div class="widget-subheading opacity-8">A short
                                                                        profile description</div>
                                                                </div>
                                                                <div class="widget-content-right mr-2">
                                                                    <form method="POST"
                                                                        action="{{ route('admin.panelLogout') }}"
                                                                        id="logout-form">
                                                                        @csrf
                                                                        <button
                                                                            class="btn-pill btn-shadow btn-shine btn btn-focus"
                                                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                                            Logout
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

        <div class="app-main">
            <div class="app-sidebar sidebar-shadow">
                <div class="app-header__logo">
                    <div class="logo-src"></div>
                    <div class="header__pane ml-auto">
                        <div>
                            <button type="button" class="hamburger close-sidebar-btn hamburger--elastic"
                                data-class="closed-sidebar">
                                <span class="hamburger-box">
                                    <span class="hamburger-inner"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="app-header__mobile-menu">
                    <div>
                        <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                </div>
                <div class="app-header__menu">
                    <span>
                        <button type="button"
                            class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
                            <span class="btn-icon-wrapper">
                                <i class="fa fa-ellipsis-v fa-w-6"></i>
                            </span>
                        </button>
                    </span>
                </div>
                <div class="scrollbar-sidebar">
                    @include('panels.adminPanel.components.sidebar')
                </div>
            </div>
            <div class="app-main__outer">

                @yield('panel')

                @include('panels.adminPanel.components.footer')
            </div>
        </div>
    </div>

    <div class="app-drawer-overlay d-none animated fadeIn"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Hide the loading screen after 3 seconds
            setTimeout(function() {
                $("#loadingScreen").css("opacity", "0");
                setTimeout(function() {
                    $("#loadingScreen").remove();
                }, 100); // Remove after fade-out transition
            }, 1000);
        });
    </script>

    {{-- jQuery CDN --}}
    {{-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> --}}

    {{-- dashboard js file --}}
    <script type="text/javascript" src="{{ asset('customDashboard/script/mainScript.js') }}"></script>

    <!-- Include DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/plug-ins/1.13.6/features/searchHighlight/dataTables.searchHighlight.min.js">
    </script>
    <script src="https://bartaz.github.io/sandbox.js/jquery.highlight.js"></script>
    <!-- Initialize DataTable -->
    <script>
        $(document).ready(function() {
            $('#myDataTable').DataTable({
                // Basic Configuration
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "lengthChange": true,
                "pageLength": 10,

                // Advanced Features
                dom: 'Bfrtip', // Add buttons for export, visibility, etc.
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],

                // Responsive Design
                responsive: true,

                // Custom Language Options
                language: {
                    search: "Find:",
                    lengthMenu: "Display _MENU_ records per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }
                }
            });
        });
    </script>

    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/metismenu/3.0.7/metisMenu.min.js"></script> --}}

</body>

</html>
