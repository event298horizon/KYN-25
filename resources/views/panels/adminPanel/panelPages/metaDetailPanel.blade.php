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
                                    Meta Data [ Home Page, About Page, Sale Page, Blogs Page ]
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
                                                <!-- Notification Section -->
                                                @if (session('success'))
                                                <div id="notification"
                                                    class="alert alert-success alert-dismissible fade show"
                                                    role="alert">
                                                    {{ session('success') }}
                                                    {{-- <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                                aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button> --}}
                                                </div>
                                                @endif
                                                @if (session('error'))
                                                <div id="notification"
                                                    class="alert alert-danger alert-dismissible fade show"
                                                    role="alert">
                                                    {{ session('error') }}
                                                    {{-- <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                                aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button> --}}
                                                </div>
                                                @endif
                                            </div>


                                            <div class="">
                                                <form method="POST" id="updateMetaData" enctype="multipart/form-data">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <div class="formContainer py-3">

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>Home Page:</legend>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Title
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaTitleHome" id="edit_metaTitleHome"
                                                                        placeholder="" type="text"
                                                                        class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Description
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaDescHome" id="edit_metaDescHome"
                                                                        placeholder="" type="text"
                                                                        class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Keywords
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaKeywordsHome"
                                                                        id="edit_metaKeywordsHome" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                        </fieldset>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>About Page:</legend>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Title
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaTitleAbout"
                                                                        id="edit_metaTitleAbout" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Description
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaDescAbout" id="edit_metaDescAbout"
                                                                        placeholder="" type="text"
                                                                        class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Keywords
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaKeywordsAbout"
                                                                        id="edit_metaKeywordsAbout" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                        </fieldset>

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>Sale:</legend>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Title
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaTitleUpCommingEvent"
                                                                        id="edit_metaTitleUpCommingEvent"
                                                                        placeholder="" type="text"
                                                                        class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Description
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaDescUpCommingEvent"
                                                                        id="edit_metaDescUpCommingEvent"
                                                                        placeholder="" type="text"
                                                                        class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Keywords
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaKeywordsUpCommingEvent"
                                                                        id="edit_metaKeywordsUpCommingEvent"
                                                                        placeholder="" type="text"
                                                                        class="form-control">
                                                                </div>
                                                            </div>

                                                        </fieldset>

                                                        <!-- <fieldset class="custom-fieldset py-4">
                                                            <legend>Privacy Page:</legend>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Title
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaTitlePastEvents"
                                                                        id="edit_metaTitlePastEvents" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Description
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaDescPastEvents"
                                                                        id="edit_metaDescPastEvents" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Keywords
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaKeywordsPastEvents"
                                                                        id="edit_metaKeywordsPastEvents"
                                                                        placeholder="" type="text"
                                                                        class="form-control">
                                                                </div>
                                                            </div>

                                                        </fieldset> -->

                                                        <fieldset class="custom-fieldset py-4">
                                                            <legend>Blogs Page:</legend>

                                                            <div class="position-relative row form-group">
                                                                <label for="metaTitleBlog"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Title
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaTitleBlog"
                                                                        id="edit_metaTitleBlog" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="metaDescBlog"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Description
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaDescBlog"
                                                                        id="edit_metaDescBlog" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="metaKeywordsBlog"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Keywords
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaKeywordsBlog"
                                                                        id="edit_metaKeywordsBlog" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                        </fieldset>

                                                        <!-- <fieldset class="custom-fieldset py-4">
                                                            <legend>Mens Page:</legend>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Title
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaTitleContact"
                                                                        id="edit_metaTitleContact" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Description
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaDescContact"
                                                                        id="edit_metaDescContact" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="position-relative row form-group">
                                                                <label for="product_faq_question"
                                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                                    Meta Keywords
                                                                </label>
                                                                <div class="col-sm-9">
                                                                    <input name="metaKeywordsContact"
                                                                        id="edit_metaKeywordsContact" placeholder=""
                                                                        type="text" class="form-control">
                                                                </div>
                                                            </div>

                                                        </fieldset> -->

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

                                    {{-- <div class="tab-pane" id="addTabs" role="tabpanel">
                                        <div class="main-card">
                                            <form method="POST" action="{{ route('admin.addProductFaqs') }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="formContainer py-3">
                                        <div class="position-relative row form-group">
                                            <label for="exampleSelect"
                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                Product
                                                <span class="label_astrisk">*</span></label>
                                            <div class="col-sm-9">
                                                <select name="product_faq_pid" id="product_faq_pid"
                                                    class="form-control" required>
                                                    @foreach ($fetchProduct as $productFaqs)
                                                    <option value="{{ $productFaqs->product_id }}">
                                                        {{ $productFaqs->product_name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="position-relative row form-group">
                                            <label for="product_faq_question"
                                                class="col-sm-3 col-form-label font-weight-bold">
                                                Product Faq Question <span class="label_astrisk">*</span>
                                            </label>
                                            <div class="col-sm-9">
                                                <input name="product_faq_question" id="product_faq_question" placeholder=""
                                                    type="text" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="position-relative row form-group">
                                            <label for="product_faq_answer"
                                                class="col-sm-3 col-form-label font-weight-bold">
                                                Product Faq Answer <span class="label_astrisk">*</span>
                                            </label>
                                            <div class="col-sm-9">
                                                <input name="product_faq_answer" id="product_faq_answer" placeholder=""
                                                    type="text" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="position-relative row form-group">
                                            <label for="exampleSelect"
                                                class="col-sm-3 col-form-label font-weight-bold ">Select
                                                <span class="label_astrisk">*</span></label>
                                            <div class="col-sm-9">
                                                <select name="product_faq_status" id="product_faq_status"
                                                    class="form-control" required>
                                                    <option value="0">Active</option>
                                                    <option value="1">InActive</option>
                                                </select>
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
                                                <a href="#" class="btn btn-outline-secondary"
                                                    type="button">Cancle</a>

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
                                    <form method="POST" id="productFAQsEditForm" enctype="multipart/form-data">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <div class="formContainer py-3">
                                            <div class="position-relative row form-group">
                                                <label for="exampleSelect"
                                                    class="col-sm-3 col-form-label font-weight-bold ">Select
                                                    Product
                                                </label>
                                                <div class="col-sm-9">
                                                    <select name="product_faq_pid" id="edit_product_faq_pid"
                                                        class="form-control" required>
                                                        @foreach ($fetchProduct as $faqs)
                                                        <option value="{{ $faqs->product_id }}">
                                                            {{ $faqs->product_name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="position-relative row form-group">
                                                <label for="product_faq_question"
                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                    Product Faq Question
                                                </label>
                                                <div class="col-sm-9">
                                                    <input name="product_faq_question" id="edit_product_faq_question" placeholder=""
                                                        type="text" class="form-control">
                                                </div>
                                            </div>

                                            <div class="position-relative row form-group">
                                                <label for="product_faq_answer"
                                                    class="col-sm-3 col-form-label font-weight-bold">
                                                    Product Faq Answer
                                                </label>
                                                <div class="col-sm-9">
                                                    <input name="product_faq_answer" id="edit_product_faq_answer" placeholder=""
                                                        type="text" class="form-control">
                                                </div>
                                            </div>

                                            <div class="position-relative row form-group">
                                                <label for="exampleSelect"
                                                    class="col-sm-3 col-form-label font-weight-bold ">Select</label>
                                                <div class="col-sm-9">
                                                    <select name="product_faq_status" id="edit_product_faq_status"
                                                        class="form-control">
                                                        <option value="0">Active</option>
                                                        <option value="1">InActive</option>
                                                    </select>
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
                            </div> --}}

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
    $(document).ready(function() {
        $(window).on('load', function() {

            var url = "{{ route('admin.fetchMetaDetails') }}";

            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    if (response.status === 201) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_metaTitleHome').val(editData.metaTitleHome);
                        $('#edit_metaDescHome').val(editData.metaDescHome);
                        $('#edit_metaKeywordsHome').val(editData.metaKeywordsHome);

                        $('#edit_metaTitleAbout').val(editData.metaTitleAbout);
                        $('#edit_metaDescAbout').val(editData.metaDescAbout);
                        $('#edit_metaKeywordsAbout').val(editData.metaKeywordsAbout);

                        $('#edit_metaTitleUpCommingEvent').val(editData
                            .metaTitleUpCommingEvent);
                        $('#edit_metaDescUpCommingEvent').val(editData
                            .metaDescUpCommingEvent);
                        $('#edit_metaKeywordsUpCommingEvent').val(editData
                            .metaKeywordsUpCommingEvent);

                        // $('#edit_metaTitlePastEvents').val(editData.metaTitlePastEvents);
                        // $('#edit_metaDescPastEvents').val(editData.metaDescPastEvents);
                        // $('#edit_metaKeywordsPastEvents').val(editData
                        //     .metaKeywordsPastEvents);

                        $('#edit_metaTitleBlog').val(editData.metaTitleBlog);
                        $('#edit_metaDescBlog').val(editData.metaDescBlog);
                        $('#edit_metaKeywordsBlog').val(editData.metaKeywordsBlog);

                        // $('#edit_metaTitleContact').val(editData.metaTitleContact);
                        // $('#edit_metaDescContact').val(editData.metaDescContact);
                        // $('#edit_metaKeywordsContact').val(editData.metaKeywordsContact);

                        $('#updateMetaData').attr('action',
                            "{{ route('admin.updateMetaDetails', '') }}");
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