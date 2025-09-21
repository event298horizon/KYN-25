@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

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
                                        Settings
                                    </div>
                                    <ul class="nav">
                                        <li class="nav-item"><a data-toggle="tab" href="#listTabs"
                                                class="active nav-link list">
                                            </a></li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">

                                        <div class="tab-pane active" id="listTabs" role="tabpanel">
                                            <div class="main-card mb-3">


                                                <div>
                                                    @if (session('success'))
                                                        <div id="notification"
                                                            class="alert alert-success alert-dismissible fade show"
                                                            role="alert">
                                                            {{ session('success') }}
                                                        </div>
                                                    @endif
                                                    @if (session('error'))
                                                        <div id="notification"
                                                            class="alert alert-danger alert-dismissible fade show"
                                                            role="alert">
                                                            {{ session('error') }}
                                                        </div>
                                                    @endif
                                                </div>


                                                <div class="">
                                                    <form method="POST" id="updateSettingData"
                                                        enctype="multipart/form-data">
                                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                        <div class="formContainer py-3">

                                                            {{-- <fieldset class="custom-fieldset py-4">
                                                                <legend>Section 3</legend> --}}


                                                            <div class="position-relative row form-group">
                                                                <label for="ws_logo"
                                                                    class="col-sm-3 col-form-label font-weight-bold">Logo</label>
                                                                <div class="col-sm-9">
                                                                    <div id="edit_preview_ws_logo" style="display: none;">
                                                                        <img src="" id="edit_img_preview_ws_logo"
                                                                            alt="Uploaded Image"
                                                                            style="max-width: 100px; max-height: 100px;">
                                                                    </div>
                                                                    <input name="ws_logo" id="edit_ws_logo" type="file"
                                                                        class="form-control-file">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_logo_arabic"
                                                                    class="col-sm-3 col-form-label font-weight-bold">Logo
                                                                    Arabic</label>
                                                                <div class="col-sm-9">
                                                                    <div id="edit_preview_ws_logo_arabic"
                                                                        style="display: none;">
                                                                        <img src=""
                                                                            id="edit_img_preview_ws_logo_arabic"
                                                                            alt="Uploaded Image"
                                                                            style="max-width: 100px; max-height: 100px;">
                                                                    </div>
                                                                    <input name="ws_logo_arabic" id="edit_ws_logo_arabic"
                                                                        type="file" class="form-control-file">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_header_title"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Header Title
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_header_title" id="edit_ws_header_title"
                                                                        placeholder="" type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_header_title_arabic"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Header Title Arabic
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_header_title_arabic"
                                                                        id="edit_ws_header_title_arabic" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_mobile_header_title"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Mobile Header Title
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_mobile_header_title"
                                                                        id="edit_ws_mobile_header_title" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_mobile_header_title_arabic"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Mobile Header Title Arabic
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_mobile_header_title_arabic"
                                                                        id="edit_ws_mobile_header_title_arabic"
                                                                        placeholder="" type="text"
                                                                        class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_mobile_header_desc"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Mobile Header Description
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_mobile_header_desc"
                                                                        id="edit_ws_mobile_header_desc" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_mobile_header_desc_arabic"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Mobile Header Description Arabic
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_mobile_header_desc_arabic"
                                                                        id="edit_ws_mobile_header_desc_arabic"
                                                                        placeholder="" type="text"
                                                                        class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_email"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Email
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_email" id="edit_ws_email"
                                                                        placeholder="" type="text"
                                                                        class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_email_arabic"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Email Arabic
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_email_arabic"
                                                                        id="edit_ws_email_arabic" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_snapchat_url"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Snapchat URL
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_snapchat_url"
                                                                        id="edit_ws_snapchat_url" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_instagram_url"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Instagram URL
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_instagram_url"
                                                                        id="edit_ws_instagram_url" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_shipping_fee"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Shipping Fee
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_shipping_fee"
                                                                        id="edit_ws_shipping_fee" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="position-relative row form-group">
                                                                <label for="ws_pickup_zipcode"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Pickup Zipcode
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_pickup_zipcode"
                                                                        id="edit_ws_pickup_zipcode" placeholder=""
                                                                        type="number" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_shipping_note"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Shipping Note
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_shipping_note"
                                                                        id="edit_ws_shipping_note" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_tax_rate"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Tax Rate
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_tax_rate"
                                                                        id="edit_ws_tax_rate" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_Key_mode"
                                                                    class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                    Payment Key Mode
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <select name="ws_Key_mode" id="edit_ws_Key_mode"
                                                                        class="form-control">
                                                                        <option value="0">Live key</option>
                                                                        <option value="1">Test key</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            {{-- <div class="position-relative row form-group">
                                                                <label for="ws_live_publish_key"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Live Public Key
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_live_publish_key"
                                                                        id="edit_ws_live_publish_key" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div> --}}

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_live_secret_key"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Live Shipoo Token
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_live_secret_key"
                                                                        id="edit_ws_live_secret_key" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            {{-- <div class="position-relative row form-group">
                                                                <label for="ws_test_publish_key"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Test Public Key
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_test_publish_key"
                                                                        id="edit_ws_test_publish_key" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div> --}}

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_test_secret_key"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Test Shipoo Token
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_test_secret_key"
                                                                        id="edit_ws_test_secret_key" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_shipping_key_mode"
                                                                    class="col-sm-3 col-form-label font-weight-bold ">Select
                                                                    Shipping Key Mode
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <select name="ws_shipping_key_mode" id="edit_ws_shipping_key_mode"
                                                                        class="form-control">
                                                                        <option value="0">Live key</option>
                                                                        <option value="1">Test key</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_live_usps_user_id"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Live USPS User Id key
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_live_usps_user_id"
                                                                        id="edit_ws_live_usps_user_id" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_live_usps_server"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Live USPS Server key
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_live_usps_server"
                                                                        id="edit_ws_live_usps_server" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_test_usps_user_id"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Test USPS User Id key
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_test_usps_user_id"
                                                                        id="edit_ws_test_usps_user_id" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="ws_test_usps_server"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Test USPS Server key
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="ws_test_usps_server"
                                                                        id="edit_ws_test_usps_server" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            {{-- </fieldset> --}}


                                                        </div>
                                                        <div class="">
                                                            <hr>
                                                        </div>
                                                        <div class="formContainer position-relative row form-group">
                                                            <label for="exampleSelect"
                                                                class="col-sm-3 col-form-label"></label>
                                                            <div class="col-sm-9 d-flex p-0 m-0">
                                                                <div class="col-sm-9" style="padding: 5px;">

                                                                    <button class="btn btn-secondary" id="updateBtn"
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
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>
        document.getElementById("updateSettingData").addEventListener("submit", function() {
            const updateBtn = document.getElementById("updateBtn");
            // Disable the button to prevent multiple clicks
            updateBtn.disabled = true;

            // Add the loading spinner
            updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
        });
    </script>


    <script>
        $('#edit_ws_logo').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_ws_logo').attr('src', e.target.result);
                $('#edit_preview_ws_logo').show();
            };
            reader.readAsDataURL(file);
        });


        $('#edit_ws_logo_arabic').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_ws_logo_arabic').attr('src', e.target.result);
                $('#edit_preview_ws_logo_arabic').show();
            };
            reader.readAsDataURL(file);
        });
    </script>


    <script>
        $(document).ready(function() {
            $(window).on('load', function() {

                var url = "{{ route('admin.fetchSettings') }}";

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        if (response.status === 201) {
                            const editData = response.data;
                            console.log(editData);

                            // $('#edit_whp_sec1_heading').val(editData.whp_sec1_heading);
                            // $('#edit_whp_sec1_heading_arabic').val(editData
                            //     .whp_sec1_heading_arabic);
                            // $('#edit_whp_sec1_btn_text').val(editData.whp_sec1_btn_text);
                            // $('#edit_whp_sec1_btn_text_arabic').val(editData
                            //     .whp_sec1_btn_text_arabic);
                            // $('#edit_whp_sec2_heading').val(editData.whp_sec2_heading);
                            $('#edit_ws_instagram_url').val(editData
                                .ws_instagram_url);


                            $('#edit_ws_header_title').val(editData.ws_header_title);
                            $('#edit_ws_header_title_arabic').val(editData
                                .ws_header_title_arabic);
                            $('#edit_ws_mobile_header_title').val(editData
                                .ws_mobile_header_title);
                            $('#edit_ws_mobile_header_title_arabic').val(editData
                                .ws_mobile_header_title_arabic);
                            $('#edit_ws_mobile_header_desc').val(editData
                                .ws_mobile_header_desc);
                            $('#edit_ws_mobile_header_desc_arabic').val(editData
                                .ws_mobile_header_desc_arabic);
                            $('#edit_ws_email').val(editData.ws_email);
                            $('#edit_ws_email_arabic').val(editData
                                .ws_email_arabic);
                            $('#edit_ws_snapchat_url').val(editData.ws_snapchat_url);
                            $('#edit_ws_snapchat_url_arabic').val(editData
                                .ws_snapchat_url_arabic);
                            $('#edit_ws_shipping_fee').val(editData.ws_shipping_fee);
                            $('#edit_ws_pickup_zipcode').val(editData.ws_pickup_zipcode);
                            $('#edit_ws_shipping_note').val(editData.ws_shipping_note);
                            $('#edit_ws_tax_rate').val(editData.ws_tax_rate);

                            $('#edit_ws_Key_mode').val(editData.ws_Key_mode);
                            $('#edit_ws_live_publish_key').val(editData.ws_live_publish_key);
                            $('#edit_ws_live_secret_key').val(editData.ws_live_secret_key);
                            $('#edit_ws_test_publish_key').val(editData.ws_test_publish_key);
                            $('#edit_ws_test_secret_key').val(editData.ws_test_secret_key);
                            $('#edit_ws_shipping_key_mode').val(editData.ws_shipping_key_mode);
                            $('#edit_ws_live_usps_user_id').val(editData.ws_live_usps_user_id);
                            $('#edit_ws_live_usps_server').val(editData.ws_live_usps_server);
                            $('#edit_ws_test_usps_user_id').val(editData.ws_test_usps_user_id);
                            $('#edit_ws_test_usps_server').val(editData.ws_test_usps_server);


                            // $('#edit_whp_sec3_title3').val(editData.whp_sec3_title3);
                            // $('#edit_whp_sec3_title3_arabic').val(editData
                            //     .whp_sec3_title3_arabic);
                            // $('#edit_whp_sec3_desc3').val(editData.whp_sec3_desc3);
                            // $('#edit_whp_sec3_desc3_arabic').val(editData
                            //     .whp_sec3_desc3_arabic);
                            // $('#edit_whp_sec4_title').val(editData.whp_sec4_title);
                            // $('#edit_whp_sec4_title_arabic').val(editData
                            //     .whp_sec4_title_arabic);
                            // $('#edit_whp_sec4_desc').val(editData.whp_sec4_desc);
                            // $('#edit_whp_sec4_desc_arabic').val(editData.whp_sec4_desc_arabic);
                            // $('#edit_whp_sec4_icon_title').val(editData.whp_sec4_icon_title);
                            // $('#edit_whp_sec4_icon_title_arabic').val(editData
                            //     .whp_sec4_icon_title_arabic);
                            // $('#edit_whp_sec4_icon_title2').val(editData.whp_sec4_icon_title2);
                            // $('#edit_whp_sec4_icon_title2_arabic').val(editData
                            //     .whp_sec4_icon_title2_arabic);
                            // $('#edit_whp_sec4_icon_title3').val(editData.whp_sec4_icon_title3);
                            // $('#edit_whp_sec4_icon_title3_arabic').val(editData
                            //     .whp_sec4_icon_title3_arabic);
                            // $('#edit_whp_sec4_icon_title4').val(editData.whp_sec4_icon_title4);
                            // $('#edit_whp_sec4_icon_title4_arabic').val(editData
                            //     .whp_sec4_icon_title4_arabic);
                            // $('#edit_whp_sec4_btn_text').val(editData.whp_sec4_btn_text);
                            // $('#edit_whp_sec4_btn_text_arabic').val(editData
                            //     .whp_sec4_btn_text_arabic);
                            // $('#edit_whp_sec4_btn_url').val(editData.whp_sec4_btn_url);
                            // $('#edit_whp_sec5_heading').val(editData.whp_sec5_heading);
                            // $('#edit_whp_sec5_heading_arabic').val(editData
                            //     .whp_sec5_heading_arabic);
                            // $('#edit_whp_sec5_desc').val(editData.whp_sec5_desc);
                            // $('#edit_whp_sec5_desc_arabic').val(editData.whp_sec5_desc_arabic);
                            // $('#edit_whp_sec6_heading').val(editData.whp_sec6_heading);
                            // $('#edit_whp_sec6_heading_arabic').val(editData
                            //     .whp_sec6_heading_arabic);
                            // $('#edit_whp_sec6_btn_text').val(editData.whp_sec6_btn_text);
                            // $('#edit_whp_sec6_btn_text_arabic').val(editData
                            //     .whp_sec6_btn_text_arabic);
                            // $('#edit_whp_sec7_tagline').val(editData.whp_sec7_tagline);
                            // $('#edit_whp_sec7_tagline_arabic').val(editData
                            //     .whp_sec7_tagline_arabic);
                            // $('#edit_whp_sec7_heading').val(editData.whp_sec7_heading);
                            // $('#edit_whp_sec7_heading_arabic').val(editData
                            //     .whp_sec7_heading_arabic);
                            // $('#edit_whp_sec8_heading').val(editData.whp_sec8_heading);
                            // $('#edit_whp_sec8_heading_arabic').val(editData
                            //     .whp_sec8_heading_arabic);
                            // $('#edit_whp_sec8_desc').val(editData.whp_sec8_desc);
                            // $('#edit_whp_sec8_desc_arabic').val(editData.whp_sec8_desc_arabic);
                            // $('#edit_whp_sec8_btn_text').val(editData.whp_sec8_btn_text);
                            // $('#edit_whp_sec8_btn_text_arabic').val(editData
                            //     .whp_sec8_btn_text_arabic);
                            // $('#edit_whp_sec8_btn_url').val(editData.whp_sec8_btn_url);



                            $('#edit_img_preview_ws_logo').attr('src', editData
                                .ws_logo);
                            $("#edit_preview_ws_logo").show();

                            $('#edit_img_preview_ws_logo_arabic').attr('src', editData
                                .ws_logo_arabic);
                            $("#edit_preview_ws_logo_arabic").show();

                            // $('#edit_img_preview_whp_sec3_image3').attr('src', editData
                            //     .whp_sec3_image3);
                            // $("#edit_preview_whp_sec3_image3").show();

                            // $('#edit_img_preview_whp_sec4_image').attr('src', editData
                            //     .whp_sec4_image);
                            // $("#edit_preview_whp_sec4_image").show();

                            // $('#edit_img_preview_whp_sec4_image_arabic').attr('src', editData
                            //     .whp_sec4_image_arabic);
                            // $("#edit_preview_whp_sec4_image_arabic").show();

                            // $('#edit_img_preview_whp_sec4_icon').attr('src', editData
                            //     .whp_sec4_icon);
                            // $("#edit_preview_whp_sec4_icon").show();

                            // $('#edit_img_preview_whp_sec4_icon2').attr('src', editData
                            //     .whp_sec4_icon2);
                            // $("#edit_preview_whp_sec4_icon2").show();

                            // $('#edit_img_preview_whp_sec4_icon3').attr('src', editData
                            //     .whp_sec4_icon3);
                            // $("#edit_preview_whp_sec4_icon3").show();

                            // $('#edit_img_preview_whp_sec4_icon4').attr('src', editData
                            //     .whp_sec4_icon4);
                            // $("#edit_preview_whp_sec4_icon4").show();

                            // $('#edit_img_preview_whp_sec8_image').attr('src', editData
                            //     .whp_sec8_image);
                            // $("#edit_preview_whp_sec8_image").show();

                            // $('#edit_img_preview_whp_sec8_image_arabic').attr('src', editData
                            //     .whp_sec8_image_arabic);
                            // $("#edit_preview_whp_sec8_image_arabic").show();


                            $('#updateSettingData').attr('action',
                                "{{ route('admin.updateSettings') }}");
                        } else {
                            console.error('No data found:', response.error);
                            alert('No meta details found.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        alert(
                            'An error occurred while fetching the meta details. Please try again later.'
                        );
                    }
                });
            });
        });
    </script>

    <script>
        // Automatically hide the notification after 10 seconds
        setTimeout(function() {
            const notification = document.getElementById('notification');
            if (notification) {
                notification.classList.remove('show');
                notification.classList.add('fade');
                setTimeout(() => notification.remove(), 500); // Fully remove the element after fade-out
            }
        }, 3000); // 3 seconds
    </script>
@endsection
