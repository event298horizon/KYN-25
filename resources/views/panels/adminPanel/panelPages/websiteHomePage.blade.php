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
                                        Home Page Content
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

                                                            <fieldset class="custom-fieldset py-4">
                                                                <legend>Section 1</legend>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec1_heading"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec1_heading"
                                                                            id="edit_whp_sec1_heading" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec1_heading_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec1_heading_arabic"
                                                                            id="edit_whp_sec1_heading_arabic" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec1_btn_text"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Button Text
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec1_btn_text"
                                                                            id="edit_whp_sec1_btn_text" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec1_btn_text_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Button Text Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec1_btn_text_arabic"
                                                                            id="edit_whp_sec1_btn_text_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                            </fieldset>

                                                            <fieldset class="custom-fieldset py-4">
                                                                <legend>Section 2</legend>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec2_heading"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec2_heading"
                                                                            id="edit_whp_sec2_heading" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec2_heading_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec2_heading_arabic"
                                                                            id="edit_whp_sec2_heading_arabic" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                            </fieldset>



                                                            <fieldset class="custom-fieldset py-4">
                                                                <legend>Section 3</legend>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_heading"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_heading"
                                                                            id="edit_whp_sec3_heading" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_heading_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_heading_arabic"
                                                                            id="edit_whp_sec3_heading_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_image1"
                                                                        class="col-sm-3 col-form-label font-weight-bold">Icon-1</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_whp_sec3_image1"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_whp_sec3_image1"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;">
                                                                            {{-- <small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small> --}}
                                                                        </div>
                                                                        <input name="whp_sec3_image1"
                                                                            id="edit_whp_sec3_image1" type="file"
                                                                            class="form-control-file">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_title1"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 1
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_title1"
                                                                            id="edit_whp_sec3_title1" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_title1_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 1 Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_title1_arabic"
                                                                            id="edit_whp_sec3_title1_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_desc1"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Description 1
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_desc1"
                                                                            id="edit_whp_sec3_desc1" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_desc1_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Description 1 Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_desc1_arabic"
                                                                            id="edit_whp_sec3_desc1_arabic" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_image2"
                                                                        class="col-sm-3 col-form-label font-weight-bold">Icon-2</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_whp_sec3_image2"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_whp_sec3_image2"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;">
                                                                            {{-- <small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small> --}}
                                                                        </div>
                                                                        <input name="whp_sec3_image2"
                                                                            id="edit_whp_sec3_image2" type="file"
                                                                            class="form-control-file">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_title2"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 2
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_title2"
                                                                            id="edit_whp_sec3_title2" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_title2_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 2 Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_title2_arabic"
                                                                            id="edit_whp_sec3_title2_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_desc2"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Description 2
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_desc2"
                                                                            id="edit_whp_sec3_desc2" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_desc2_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Description 2 Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_desc2_arabic"
                                                                            id="edit_whp_sec3_desc2_arabic" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_image3"
                                                                        class="col-sm-3 col-form-label font-weight-bold">Icon-3</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_whp_sec3_image3"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_whp_sec3_image3"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;">
                                                                            {{-- <small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small> --}}
                                                                        </div>
                                                                        <input name="whp_sec3_image3"
                                                                            id="edit_whp_sec3_image3" type="file"
                                                                            class="form-control-file">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_title3"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 3
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_title3"
                                                                            id="edit_whp_sec3_title3" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_title3_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 3 Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_title3_arabic"
                                                                            id="edit_whp_sec3_title3_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_desc3"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Description 3
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_desc3"
                                                                            id="edit_whp_sec3_desc3" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec3_desc3_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Description 3 Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec3_desc3_arabic"
                                                                            id="edit_whp_sec3_desc3_arabic" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                            </fieldset>



                                                            <fieldset class="custom-fieldset py-4">
                                                                <legend>Section 4</legend>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_image"
                                                                        class="col-sm-3 col-form-label font-weight-bold">Image</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_whp_sec4_image"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_whp_sec4_image"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;">
                                                                            {{-- <small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small> --}}
                                                                        </div>
                                                                        <input name="whp_sec4_image"
                                                                            id="edit_whp_sec4_image" type="file"
                                                                            class="form-control-file">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_image_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">Image
                                                                        Arabic</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_whp_sec4_image_arabic"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_whp_sec4_image_arabic"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;">
                                                                            {{-- <small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small> --}}
                                                                        </div>
                                                                        <input name="whp_sec4_image_arabic"
                                                                            id="edit_whp_sec4_image_arabic" type="file"
                                                                            class="form-control-file">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_title"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_title"
                                                                            id="edit_whp_sec4_title" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_title_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_title_arabic"
                                                                            id="edit_whp_sec4_title_arabic" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_desc"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Description
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_desc"
                                                                            id="edit_whp_sec4_desc" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_desc_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Description Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_desc_arabic"
                                                                            id="edit_whp_sec4_desc_arabic" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon"
                                                                        class="col-sm-3 col-form-label font-weight-bold">Icon-1</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_whp_sec4_icon"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_whp_sec4_icon"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;">
                                                                            {{-- <small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small> --}}
                                                                        </div>
                                                                        <input name="whp_sec4_icon"
                                                                            id="edit_whp_sec4_icon" type="file"
                                                                            class="form-control-file">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon_title"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 1
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_icon_title"
                                                                            id="edit_whp_sec4_icon_title" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon_title_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 1 Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_icon_title_arabic"
                                                                            id="edit_whp_sec4_icon_title_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon2"
                                                                        class="col-sm-3 col-form-label font-weight-bold">Icon-2</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_whp_sec4_icon2"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_whp_sec4_icon2"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;">
                                                                            {{-- <small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small> --}}
                                                                        </div>
                                                                        <input name="whp_sec4_icon2"
                                                                            id="edit_whp_sec4_icon2" type="file"
                                                                            class="form-control-file">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon_title2"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 2
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_icon_title2"
                                                                            id="edit_whp_sec4_icon_title2" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon_title2_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 2 Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_icon_title2_arabic"
                                                                            id="edit_whp_sec4_icon_title2_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon3"
                                                                        class="col-sm-3 col-form-label font-weight-bold">Icon-3</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_whp_sec4_icon3"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_whp_sec4_icon3"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;">
                                                                            {{-- <small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small> --}}
                                                                        </div>
                                                                        <input name="whp_sec4_icon3"
                                                                            id="edit_whp_sec4_icon3" type="file"
                                                                            class="form-control-file">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon_title3"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 3
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_icon_title3"
                                                                            id="edit_whp_sec4_icon_title3" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon_title3_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 3 Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_icon_title3_arabic"
                                                                            id="edit_whp_sec4_icon_title3_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon4"
                                                                        class="col-sm-3 col-form-label font-weight-bold">Icon-4</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_whp_sec4_icon4"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_whp_sec4_icon4"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;">
                                                                            {{-- <small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small> --}}
                                                                        </div>
                                                                        <input name="whp_sec4_icon4"
                                                                            id="edit_whp_sec4_icon4" type="file"
                                                                            class="form-control-file">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon_title4"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 4
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_icon_title4"
                                                                            id="edit_whp_sec4_icon_title4" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_icon_title4_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Icon Title 4 Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_icon_title4_arabic"
                                                                            id="edit_whp_sec4_icon_title4_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_btn_text"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Button Text
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_btn_text"
                                                                            id="edit_whp_sec4_btn_text" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_btn_text_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Button Text Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_btn_text_arabic"
                                                                            id="edit_whp_sec4_btn_text_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec4_btn_url"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Button URL
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec4_btn_url"
                                                                            id="edit_whp_sec4_btn_url" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                            </fieldset>


                                                            <fieldset class="custom-fieldset py-4">
                                                                <legend>Section 5</legend>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec5_heading"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec5_heading"
                                                                            id="edit_whp_sec5_heading" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec5_heading_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec5_heading_arabic"
                                                                            id="edit_whp_sec5_heading_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec5_desc"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Description
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec5_desc"
                                                                            id="edit_whp_sec5_desc" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec5_desc_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Description Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec5_desc_arabic"
                                                                            id="edit_whp_sec5_desc_arabic" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                            </fieldset>

                                                            <fieldset class="custom-fieldset py-4">
                                                                <legend>Section 6</legend>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec6_heading"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec6_heading"
                                                                            id="edit_whp_sec6_heading" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec6_heading_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec6_heading_arabic"
                                                                            id="edit_whp_sec6_heading_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec6_btn_text"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Button Text
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec6_btn_text"
                                                                            id="edit_whp_sec6_btn_text" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec6_btn_text_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Button Text Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec6_btn_text_arabic"
                                                                            id="edit_whp_sec6_btn_text_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                            </fieldset>


                                                            <fieldset class="custom-fieldset py-4">
                                                                <legend>Section 7</legend>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec7_tagline"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Tag-line
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec7_tagline"
                                                                            id="edit_whp_sec7_tagline" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec7_tagline_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Tag-line Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec7_tagline_arabic"
                                                                            id="edit_whp_sec7_tagline_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec7_heading"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec7_heading"
                                                                            id="edit_whp_sec7_heading" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec7_heading_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec7_heading_arabic"
                                                                            id="edit_whp_sec7_heading_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                            </fieldset>


                                                            <fieldset class="custom-fieldset py-4">
                                                                <legend>Section 8</legend>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec8_image"
                                                                        class="col-sm-3 col-form-label font-weight-bold">Image</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_whp_sec8_image"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_whp_sec8_image"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;">
                                                                            {{-- <small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small> --}}
                                                                        </div>
                                                                        <input name="whp_sec8_image"
                                                                            id="edit_whp_sec8_image" type="file"
                                                                            class="form-control-file">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec8_image_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">Image
                                                                        Arabic</label>
                                                                    <div class="col-sm-9">
                                                                        <div id="edit_preview_whp_sec8_image_arabic"
                                                                            style="display: none;">
                                                                            <img src=""
                                                                                id="edit_img_preview_whp_sec8_image_arabic"
                                                                                alt="Uploaded Image"
                                                                                style="max-width: 100px; max-height: 100px;">
                                                                            {{-- <small
                                                                                class="form-text text-muted">500 x 500
                                                                                px</small> --}}
                                                                        </div>
                                                                        <input name="whp_sec8_image_arabic"
                                                                            id="edit_whp_sec8_image_arabic" type="file"
                                                                            class="form-control-file">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec8_heading"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec8_heading"
                                                                            id="edit_whp_sec8_heading" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec8_heading_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Heading Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec8_heading_arabic"
                                                                            id="edit_whp_sec8_heading_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec8_desc"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Description
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec8_desc"
                                                                            id="edit_whp_sec8_desc" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec8_desc_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Description Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec8_desc_arabic"
                                                                            id="edit_whp_sec8_desc_arabic" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec8_btn_text"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Button text
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec8_btn_text"
                                                                            id="edit_whp_sec8_btn_text" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec8_btn_text_arabic"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Button text Arabic
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec8_btn_text_arabic"
                                                                            id="edit_whp_sec8_btn_text_arabic"
                                                                            placeholder="" type="text"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>

                                                                <div class="position-relative row form-group">
                                                                    <label for="whp_sec8_btn_url"
                                                                        class="col-sm-3 col-form-label font-weight-bold">
                                                                        Button URL
                                                                    </label>
                                                                    <div class="col-sm-9">
                                                                        <input name="whp_sec8_btn_url"
                                                                            id="edit_whp_sec8_btn_url" placeholder=""
                                                                            type="text" class="form-control">
                                                                    </div>
                                                                </div>

                                                            </fieldset>


                                                        </div>
                                                        <div class="">
                                                            <hr>
                                                        </div>
                                                        <div class="formContainer position-relative row form-group">
                                                            <label for="exampleSelect"
                                                                class="col-sm-3 col-form-label"></label>
                                                            <div class="col-sm-9 d-flex p-0 m-0">
                                                                <div class="col-sm-9" style="padding: 5px;">
                                                                    {{-- <button class="btn btn-outline-secondary"
                                                                        type="reset">Cancle</button> --}}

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
        $('#edit_whp_sec3_image1').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_whp_sec3_image1').attr('src', e.target.result);
                $('#edit_preview_whp_sec3_image1').show();
            };
            reader.readAsDataURL(file);
        });


        $('#edit_whp_sec3_image2').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_whp_sec3_image2').attr('src', e.target.result);
                $('#edit_preview_whp_sec3_image2').show();
            };
            reader.readAsDataURL(file);
        });


        $('#edit_whp_sec3_image3').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_whp_sec3_image3').attr('src', e.target.result);
                $('#edit_preview_whp_sec3_image3').show();
            };
            reader.readAsDataURL(file);
        });


        $('#edit_whp_sec4_image').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_whp_sec4_image').attr('src', e.target.result);
                $('#edit_preview_whp_sec4_image').show();
            };
            reader.readAsDataURL(file);
        });


        $('#edit_whp_sec4_image_arabic').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_whp_sec4_image_arabic').attr('src', e.target.result);
                $('#edit_preview_whp_sec4_image_arabic').show();
            };
            reader.readAsDataURL(file);
        });


        $('#edit_whp_sec4_icon').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_whp_sec4_icon').attr('src', e.target.result);
                $('#edit_preview_whp_sec4_icon').show();
            };
            reader.readAsDataURL(file);
        });


        $('#edit_whp_sec4_icon2').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_whp_sec4_icon2').attr('src', e.target.result);
                $('#edit_preview_whp_sec4_icon2').show();
            };
            reader.readAsDataURL(file);
        });


        $('#edit_whp_sec4_icon3').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_whp_sec4_icon3').attr('src', e.target.result);
                $('#edit_preview_whp_sec4_icon3').show();
            };
            reader.readAsDataURL(file);
        });


        $('#edit_whp_sec4_icon4').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_whp_sec4_icon4').attr('src', e.target.result);
                $('#edit_preview_whp_sec4_icon4').show();
            };
            reader.readAsDataURL(file);
        });

        $('#edit_whp_sec8_image').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_whp_sec8_image').attr('src', e.target.result);
                $('#edit_preview_whp_sec8_image').show();
            };
            reader.readAsDataURL(file);
        });


        $('#edit_whp_sec8_image_arabic').on('change', function() {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#edit_img_preview_whp_sec8_image_arabic').attr('src', e.target.result);
                $('#edit_preview_whp_sec8_image_arabic').show();
            };
            reader.readAsDataURL(file);
        });
    </script>


    <script>
        $(document).ready(function() {
            $(window).on('load', function() {

                var url = "{{ route('admin.fetchHomePage') }}";

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        if (response.status === 201) {
                            const editData = response.data;
                            console.log(editData);

                            $('#edit_whp_sec1_heading').val(editData.whp_sec1_heading);
                            $('#edit_whp_sec1_heading_arabic').val(editData
                                .whp_sec1_heading_arabic);
                            $('#edit_whp_sec1_btn_text').val(editData.whp_sec1_btn_text);
                            $('#edit_whp_sec1_btn_text_arabic').val(editData
                                .whp_sec1_btn_text_arabic);
                            $('#edit_whp_sec2_heading').val(editData.whp_sec2_heading);
                            $('#edit_whp_sec2_heading_arabic').val(editData
                                .whp_sec2_heading_arabic);
                            $('#edit_whp_sec3_heading').val(editData.whp_sec3_heading);
                            $('#edit_whp_sec3_heading_arabic').val(editData
                                .whp_sec3_heading_arabic);
                            $('#edit_whp_sec3_title1').val(editData.whp_sec3_title1);
                            $('#edit_whp_sec3_title1_arabic').val(editData
                                .whp_sec3_title1_arabic);
                            $('#edit_whp_sec3_desc1').val(editData.whp_sec3_desc1);
                            $('#edit_whp_sec3_desc1_arabic').val(editData
                            .whp_sec3_desc1_arabic);
                            $('#edit_whp_sec3_title2').val(editData.whp_sec3_title2);
                            $('#edit_whp_sec3_title2_arabic').val(editData
                                .whp_sec3_title2_arabic);
                            $('#edit_whp_sec3_desc2').val(editData.whp_sec3_desc2);
                            $('#edit_whp_sec3_desc2_arabic').val(editData
                            .whp_sec3_desc2_arabic);
                            $('#edit_whp_sec3_title3').val(editData.whp_sec3_title3);
                            $('#edit_whp_sec3_title3_arabic').val(editData
                                .whp_sec3_title3_arabic);
                            $('#edit_whp_sec3_desc3').val(editData.whp_sec3_desc3);
                            $('#edit_whp_sec3_desc3_arabic').val(editData
                            .whp_sec3_desc3_arabic);
                            $('#edit_whp_sec4_title').val(editData.whp_sec4_title);
                            $('#edit_whp_sec4_title_arabic').val(editData
                            .whp_sec4_title_arabic);
                            $('#edit_whp_sec4_desc').val(editData.whp_sec4_desc);
                            $('#edit_whp_sec4_desc_arabic').val(editData.whp_sec4_desc_arabic);
                            $('#edit_whp_sec4_icon_title').val(editData.whp_sec4_icon_title);
                            $('#edit_whp_sec4_icon_title_arabic').val(editData
                                .whp_sec4_icon_title_arabic);
                            $('#edit_whp_sec4_icon_title2').val(editData.whp_sec4_icon_title2);
                            $('#edit_whp_sec4_icon_title2_arabic').val(editData
                                .whp_sec4_icon_title2_arabic);
                            $('#edit_whp_sec4_icon_title3').val(editData.whp_sec4_icon_title3);
                            $('#edit_whp_sec4_icon_title3_arabic').val(editData
                                .whp_sec4_icon_title3_arabic);
                            $('#edit_whp_sec4_icon_title4').val(editData.whp_sec4_icon_title4);
                            $('#edit_whp_sec4_icon_title4_arabic').val(editData
                                .whp_sec4_icon_title4_arabic);
                            $('#edit_whp_sec4_btn_text').val(editData.whp_sec4_btn_text);
                            $('#edit_whp_sec4_btn_text_arabic').val(editData
                                .whp_sec4_btn_text_arabic);
                            $('#edit_whp_sec4_btn_url').val(editData.whp_sec4_btn_url);
                            $('#edit_whp_sec5_heading').val(editData.whp_sec5_heading);
                            $('#edit_whp_sec5_heading_arabic').val(editData
                                .whp_sec5_heading_arabic);
                            $('#edit_whp_sec5_desc').val(editData.whp_sec5_desc);
                            $('#edit_whp_sec5_desc_arabic').val(editData.whp_sec5_desc_arabic);
                            $('#edit_whp_sec6_heading').val(editData.whp_sec6_heading);
                            $('#edit_whp_sec6_heading_arabic').val(editData
                                .whp_sec6_heading_arabic);
                            $('#edit_whp_sec6_btn_text').val(editData.whp_sec6_btn_text);
                            $('#edit_whp_sec6_btn_text_arabic').val(editData
                                .whp_sec6_btn_text_arabic);
                            $('#edit_whp_sec7_tagline').val(editData.whp_sec7_tagline);
                            $('#edit_whp_sec7_tagline_arabic').val(editData
                                .whp_sec7_tagline_arabic);
                            $('#edit_whp_sec7_heading').val(editData.whp_sec7_heading);
                            $('#edit_whp_sec7_heading_arabic').val(editData
                                .whp_sec7_heading_arabic);
                            $('#edit_whp_sec8_heading').val(editData.whp_sec8_heading);
                            $('#edit_whp_sec8_heading_arabic').val(editData
                                .whp_sec8_heading_arabic);
                            $('#edit_whp_sec8_desc').val(editData.whp_sec8_desc);
                            $('#edit_whp_sec8_desc_arabic').val(editData.whp_sec8_desc_arabic);
                            $('#edit_whp_sec8_btn_text').val(editData.whp_sec8_btn_text);
                            $('#edit_whp_sec8_btn_text_arabic').val(editData
                                .whp_sec8_btn_text_arabic);
                            $('#edit_whp_sec8_btn_url').val(editData.whp_sec8_btn_url);



                            $('#edit_img_preview_whp_sec3_image1').attr('src', editData
                                .whp_sec3_image1);
                            $("#edit_preview_whp_sec3_image1").show();

                            $('#edit_img_preview_whp_sec3_image2').attr('src', editData
                                .whp_sec3_image2);
                            $("#edit_preview_whp_sec3_image2").show();

                            $('#edit_img_preview_whp_sec3_image3').attr('src', editData
                                .whp_sec3_image3);
                            $("#edit_preview_whp_sec3_image3").show();

                            $('#edit_img_preview_whp_sec4_image').attr('src', editData
                                .whp_sec4_image);
                            $("#edit_preview_whp_sec4_image").show();

                            $('#edit_img_preview_whp_sec4_image_arabic').attr('src', editData
                                .whp_sec4_image_arabic);
                            $("#edit_preview_whp_sec4_image_arabic").show();

                            $('#edit_img_preview_whp_sec4_icon').attr('src', editData
                                .whp_sec4_icon);
                            $("#edit_preview_whp_sec4_icon").show();

                            $('#edit_img_preview_whp_sec4_icon2').attr('src', editData
                                .whp_sec4_icon2);
                            $("#edit_preview_whp_sec4_icon2").show();

                            $('#edit_img_preview_whp_sec4_icon3').attr('src', editData
                                .whp_sec4_icon3);
                            $("#edit_preview_whp_sec4_icon3").show();

                            $('#edit_img_preview_whp_sec4_icon4').attr('src', editData
                                .whp_sec4_icon4);
                            $("#edit_preview_whp_sec4_icon4").show();

                            $('#edit_img_preview_whp_sec8_image').attr('src', editData
                                .whp_sec8_image);
                            $("#edit_preview_whp_sec8_image").show();

                            $('#edit_img_preview_whp_sec8_image_arabic').attr('src', editData
                                .whp_sec8_image_arabic);
                            $("#edit_preview_whp_sec8_image_arabic").show();


                            $('#updateSettingData').attr('action',
                                "{{ route('admin.updateHomePage') }}");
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
