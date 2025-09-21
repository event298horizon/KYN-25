<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta charset="ISO-8859-15">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Vilab Co Admin</title>
    <link rel="icon" href="favicon.ico" type="image/x-icon" />
    <!-- Bootstrap -->
    <!-- Font Awesome -->
    <link href="{{ asset('assets/admin_assets/assets/vendors/font-awesome/css/font-awesome.min.css') }}"
        rel="stylesheet">

    <link href="{{ asset('assets/admin_assets/assets/vendors/bootstrap/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Custom Theme Style -->
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/42.0.1/ckeditor5.css" />

    <link href="{{ asset('assets/admin_assets/assets/css/custom.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin_assets/assets/css/theme/light.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css"
        integrity="sha512-wJgJNTBBkLit7ymC6vvzM1EcSWeM9mmOu+1USHaRBbHkm6W9EgM0HY27+UtUaprntaYQJF75rc8gjxllKs5OIQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />


    <link rel="shortcut icon" href="{{asset('assets/favicon.ico')}}">
    <link rel="icon" href="https://hurryupcabs.com/assets/icon.png" type="image/png">

    <!-- jQuery -->
    <script src="{{ asset('assets/admin_assets/assets/js/jquery-1.11.2.min.js') }}"></script>
    <script src="{{ asset('assets/admin_assets/assets/js/jquery.validate.js') }}"></script>

    <!-- Added FlatPickr Styles-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <link rel="stylesheet" href="{{ asset('assets/admin_assets/assets/css/bookings.css') }}">

    <link href="{{ asset('assets/admin_assets/assets/vendors/datatables/buttons.dataTables.min.css') }}"
        rel="stylesheet">
    <link href="{{ asset('assets/admin_assets/assets/vendors/datatables/dataTables.bootstrap.css') }}"
        rel="stylesheet">
</head>

<body class="nav-md">
    <div class="container body">
        <div class="main_container">
            {{-- <x-left_sidebar /> --}}
            @include('admin.components.left_sidebar')

            @include('admin.components.header')
            <!-- /top navigation -->

            <div class="right_col h-100" role="main">
                <!-- page content -->
                @yield('main')
                <!-- /page content -->
            </div>
            <!-- footer content -->
            @include('admin.components.footer')

            <!-- /footer content -->
        </div>
    </div>







    <!-- Bootstrap -->
    <script src="{{ asset('assets/admin_assets/assets/vendors/bootstrap/bootstrap.min.js') }}"></script>


    <!--   Start   -->

    <script src="{{ asset('assets/admin_assets/assets/vendors/datatables/tools/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin_assets/assets/vendors/datatables/tools/dataTables.buttons.min.js') }}"></script>
    {{-- <script src="{{ asset('assets/admin_assets/assets/vendors/datatables/tools/pdfmake.min.js') }}"></script>
    <script src="{{ asset('assets/admin_assets/assets/vendors/datatables/tools/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/admin_assets/assets/vendors/datatables/tools/vfs_fon') }}ts.js"></script> --}}
    <script src="{{ asset('assets/admin_assets/assets/vendors/datatables/tools/buttons.html5.min.js') }}"></script>
    {{-- <script src="{{ asset('assets/admin_assets/assets/vendors/datatables/dataTables.bootstr') }}ap.js"></script> --}}
    <!-- dataTable with buttons end -->

    {{-- <script type="text/javascript" src="{{ asset('assets/admin_assets/assets/vendors/toastr/toastr.min.js') }}"></script> --}}
    {{-- <link href="{{ asset('assets/admin_assets/assets/vendors/toastr/toastr.min.css') }}" rel="stylesheet"> --}}
    <!-- Custom Theme Scripts -->
    <script src="{{ asset('assets/admin_assets/assets/js/custom.js') }}"></script>

    <script type="text/javascript">
        {{-- jQuery.extend(jQuery.validator.messages, {
                required: "<?php echo $this->lang->line('required_field'); ?>",
                email: "<?php echo $this->lang->line('enter_valid_email'); ?>",
                url: "<?php echo $this->lang->line('enter_valid_url'); ?>",
                date: "<?php echo $this->lang->line('enter_valid_date'); ?>",
                number: "<?php echo $this->lang->line('enter_valid_number'); ?>",
                digits: "<?php echo $this->lang->line('enter_only_digit'); ?>",
                equalTo: "<?php echo $this->lang->line('enter_same_value_again'); ?>",
                remote: "<?php echo $this->lang->line('pls_fix_this'); ?>",
                dateISO: "Please enter a valid date (ISO).",
                maxlength: jQuery.validator.format("Please enter no more than {0} characters."),
                minlength: jQuery.validator.format("Please enter at least {0} characters."),
                rangelength: jQuery.validator.format("Please enter a value between {0} and {1} characters long."),
                 range: jQuery.validator.format("Please enter a value between {0} and {1}."),
                max: jQuery.validator.format("Please enter a value less than or equal to {0}."),
                min: jQuery.validator.format("Please enter a value greater than or equal to {0}.")
            });  --}}
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"
        integrity="sha512-zlWWyZq71UMApAjih4WkaRpikgY9Bz1oXIW5G0fED4vk14JjGlQ1UmkGM392jEULP8jbNMiwLWdM8Z87Hu88Fw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <!-- Added FlatPickr Script -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


    {{-- debouncing  --}}
    {{-- <script src="{{asset('assets/admin_assets/assets/js/debounce.js')}}"></script> --}}

</body>

</html>
