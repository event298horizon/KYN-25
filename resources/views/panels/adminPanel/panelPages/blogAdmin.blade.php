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
                                        Blogs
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
                                                                <th>Image</th>
                                                                <th>Title</th>
                                                                <th>Category</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($blogs as $blogData)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $blogData->blogId }}</td>
                                                                    <td><img src="{{ asset($blogData->blogImage) }}"
                                                                            alt="" width="24" height="24">
                                                                    </td>
                                                                    <td>{{ $blogData->blogTitle }}</td>
                                                                    <td>{{ $blogData->blogsCategory_name }}</td>
                                                                    <td>{{ date('d-m-Y', $blogData->blogCreatedTime) }}
                                                                    </td>
                                                                    <td>
                                                                        @if ($blogData->blogStatus == 0)
                                                                            <span>Active</span>
                                                                        @elseif($blogData->blogStatus == 1)
                                                                            <span>InActive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="d-flex">
                                                                        <a href="#editTabs"
                                                                            class="rounded edit_btn_tab editBtnStyle"
                                                                            data-blogs-id="{{ $blogData->blogId }}"
                                                                            role="tab" data-toggle="tab"
                                                                            aria-expanded="false">
                                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                                        </a>

                                                                        <!-- Status Update Buttons -->
                                                                        <button
                                                                            class="blogStatusUpdateBtn statusGreenBtn btn rounded {{ $blogData->blogStatus == 0 ? '' : 'd-none' }} "
                                                                            data-blogs-id="{{ $blogData->blogId }}"
                                                                            data-blogs-status="1">
                                                                            <i class="fa-solid fa-check"></i>
                                                                        </button>

                                                                        <button
                                                                            class="blogStatusUpdateBtn statusRedBtn btn rounded {{ $blogData->blogStatus == 1 ? '' : 'd-none' }} "
                                                                            data-blogs-id="{{ $blogData->blogId }}"
                                                                            data-blogs-status="0">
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
                                                <form method="POST" action="{{ route('admin.addBlogPanel') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="formContainer py-3">

                                                        <div class="position-relative row form-group">
                                                            <label for="blogMetaTitle"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Title <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogMetaTitle" type="text"
                                                                    class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogMetaDescription"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Desc <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogMetaDescription" type="text"
                                                                    class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogMetaKeywords"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Keywords <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogMetaKeywords" type="text"
                                                                    class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogTitle"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Blog Title <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogTitle" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogTitle_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Blog Title Arabic <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogTitle_arabic" type="text"
                                                                    class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogDescription"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Short Description <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="blogDescription" cols="30" rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogDescription_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Short Description Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="blogDescription_arabic" cols="30" rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogContent"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Long Description <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="blogContent" id="blogContent" cols="30" rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogContent_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Long Description Arabic <span
                                                                    class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="blogContent_arabic" id="blogContent_arabic" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogImage"
                                                                class="col-sm-3 col-form-label font-weight-bold">Blog
                                                                Image <span class="label_astrisk">*</span></label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_blogImage" style="display: none;">
                                                                    <img src="" id="img_preview_blogImage"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;">
                                                                </div>
                                                                <small class="form-text text-muted">230 x 230 px</small>
                                                                <input name="blogImage" id="blogImage" type="file"
                                                                    class="form-control-file" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogImage_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">Blog
                                                                Image Arabic <span class="label_astrisk">*</span></label>
                                                            <div class="col-sm-9">
                                                                <div id="preview_blogImage_arabic" style="display: none;">
                                                                    <img src="" id="img_preview_blogImage_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;">
                                                                </div>
                                                                <small class="form-text text-muted">230 x 230 px</small>
                                                                <input name="blogImage_arabic" id="blogImage_arabic"
                                                                    type="file" class="form-control-file" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogImgAlt"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Blog Image Alt <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogImgAlt" type="text"
                                                                    class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogImgAlt_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Blog Image Alt Arabic <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogImgAlt_arabic" type="text"
                                                                    class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogCategory"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="blogCategory" id="blogCategory"
                                                                    class="form-control">
                                                                    @foreach ($blogCategoryList as $catg)
                                                                        <option value="{{ $catg->blogsCategory_id }}">
                                                                            {{ $catg->blogsCategory_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogKeywords"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Keywords <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogKeywords" type="text"
                                                                    class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogKeywords_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Keywords Arabic <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogKeywords_arabic" type="text"
                                                                    class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogSKU"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sku <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogSKU" type="text" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>


                                                        <!-- HTML -->
                                                        <div class="important-note text-center">
                                                            <strong>Important Note:</strong> Do not include the
                                                            <code>&lt;script&gt;</code> tag when uploading the schema.
                                                            The <code>&lt;script&gt;</code> tag is already provided.
                                                            Please upload only the main schema body within <code>{
                                                                }</code>.
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogDetailSchema"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Schema <span class="label_astrisk">*</span>
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea name="blogDetailSchema" id="blogDetailSchema" class="form-control" cols="30" rows="10"></textarea>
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
                                                <form method="POST" id="BlogEditForm" enctype="multipart/form-data">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <div class="formContainer py-3">

                                                        <div class="position-relative row form-group">
                                                            <label for="blogMetaTitle"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Title
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogMetaTitle" id="edit_blogMetaTitle"
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogMetaDescription"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Desc
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogMetaDescription"
                                                                    id="edit_blogMetaDescription" type="text"
                                                                    class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogMetaKeywords"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Meta Keywords
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogMetaKeywords" id="edit_blogMetaKeywords"
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogTitle"
                                                                class="col-sm-3 col-form-label font-weight-bold"> Blog
                                                                Title
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogTitle" id="edit_blogTitle"
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogTitle_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold"> Blog
                                                                Title Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogTitle_arabic" id="edit_blogTitle_arabic"
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogDescription"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Short Description
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="blogDescription" id="edit_blogDescription" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogDescription_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Short Description Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="blogDescription_arabic" id="edit_blogDescription_arabic"
                                                                    cols="30" rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogContent"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Long Description
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="blogContent" id="edit_blogContent" cols="30" rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogContent_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Long Description Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea class="form-control ck_editor" name="blogContent_arabic" id="edit_blogContent_arabic" cols="30"
                                                                    rows="10"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogImage"
                                                                class="col-sm-3 col-form-label font-weight-bold">Blog
                                                                Image </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_blogImage" style="display: none;">
                                                                    <img src="" id="edit_img_preview_blogImage"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;">
                                                                </div>
                                                                <small class="form-text text-muted">230 x 230 px</small>
                                                                <input name="blogImage" id="edit_blogImage"
                                                                    type="file" class="form-control-file">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogImage_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">Blog
                                                                Image Arabic </label>
                                                            <div class="col-sm-9">
                                                                <div id="edit_preview_blogImage_arabic"
                                                                    style="display: none;">
                                                                    <img src=""
                                                                        id="edit_img_preview_blogImage_arabic"
                                                                        alt="Uploaded Image"
                                                                        style="max-width: 100px; max-height: 100px;">
                                                                </div>
                                                                <small class="form-text text-muted">230 x 230 px</small>
                                                                <input name="blogImage_arabic" id="edit_blogImage_arabic"
                                                                    type="file" class="form-control-file">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogImgAlt"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Image Alt
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogImgAlt" id="edit_blogImgAlt"
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogImgAlt_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Banner Image Alt Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogImgAlt_arabic"
                                                                    id="edit_blogImgAlt_arabic" type="text"
                                                                    class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogCategory"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Category
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <select name="blogCategory" id="edit_blogCategory"
                                                                    class="form-control">
                                                                    @foreach ($blogCategoryList as $catg)
                                                                        <option value="{{ $catg->blogsCategory_id }}">
                                                                            {{ $catg->blogsCategory_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogKeywords"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Keywords
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogKeywords" id="edit_blogKeywords"
                                                                    type="text" class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogKeywords_arabic"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Keywords Arabic
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogKeywords_arabic"
                                                                    id="edit_blogKeywords_arabic" type="text"
                                                                    class="form-control" required>
                                                            </div>
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogSKU"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Sku
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <input name="blogSKU" id="edit_blogSKU" type="text"
                                                                    class="form-control">
                                                            </div>
                                                        </div>

                                                        <!-- HTML -->
                                                        <div class="important-note text-center">
                                                            <strong>Important Note:</strong> Do not include the
                                                            <code>&lt;script&gt;</code> tag when uploading the schema.
                                                            The <code>&lt;script&gt;</code> tag is already provided.
                                                            Please upload only the main schema body within <code>{
                                                                }</code>.
                                                        </div>

                                                        <div class="position-relative row form-group">
                                                            <label for="blogDetailSchema"
                                                                class="col-sm-3 col-form-label font-weight-bold">
                                                                Schema
                                                            </label>
                                                            <div class="col-sm-9">
                                                                <textarea name="blogDetailSchema" id="edit_blogDetailSchema" class="form-control" cols="30" rows="10"></textarea>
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

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>
        $(document).ready(function() {

            $('#blogImage').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_blogImage').attr('src', e.target.result);
                    $('#preview_blogImage').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_blogImage').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_blogImage').attr('src', e.target.result);
                    $('#edit_preview_blogImage').show();
                };
                reader.readAsDataURL(file);
            });
        });

        $(document).ready(function() {

            $('#blogImage_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img_preview_blogImage_arabic').attr('src', e.target.result);
                    $('#preview_blogImage_arabic').show();
                };
                reader.readAsDataURL(file);
            });

            $('#edit_blogImage_arabic').on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_img_preview_blogImage_arabic').attr('src', e.target.result);
                    $('#edit_preview_blogImage_arabic').show();
                };
                reader.readAsDataURL(file);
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

        editors.forEach(element => {

            ClassicEditor
                .create(element, {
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
                            'undo', 'redo', '|',
                            'bold', 'italic', 'underline', 'strikethrough',
                            '|',
                            'fontSize', 'fontFamily', 'fontColor',
                            'fontBackgroundColor', '|',
                            'superscript', 'subscript', '|',
                            'highlight', '|',
                            'code', '|',
                            'alignment', '|',
                            'indent', 'outdent', '|',
                            'link', '|',
                            'paragraph', '|',
                            'blockQuote', '|',
                            'insertTable', '|',
                            'imageUpload', '|',
                            'mediaEmbed', '|',
                            'bulletedList', 'numberedList', 'todoList', '|',
                            'heading'
                        ],
                        shouldNotGroupWhenFull: true,
                        viewportTopOffset: 100 // 
                    }
                })

        });

        $(document).ready(function() {

            $(document).on('click', '.edit_btn_tab', function() {
                var editTabId = $(this).attr('data-blogs-id');
                $('.list').removeClass('active');
                $('.edit').addClass('active');
                $('.edit').show();

                console.log(editTabId);
                var url = "{{ route('admin.fetchBlogPanel', ':editTabId') }}";
                url = url.replace(':editTabId', editTabId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        const editData = response.data;
                        console.log(editData);

                        $('#edit_blogTitle').val(editData.blogTitle);
                        $('#edit_blogImgAlt').val(editData.blogImgAlt);
                        $('#edit_blogKeywords').val(editData
                            .blogKeywords);
                        $('#edit_blogCategory').val(editData.blogCategory);
                        $('#edit_blogSKU').val(editData.blogSKU);
                        $('#edit_blogMetaTitle').val(editData.blogMetaTitle);
                        $('#edit_blogMetaDescription').val(editData.blogMetaDescription);
                        $('#edit_blogMetaKeywords').val(editData.blogMetaKeywords);
                        $('#edit_blogDetailSchema').val(editData.blogDetailSchema);

                        $('#edit_blogTitle_arabic').val(editData.blogTitle_arabic);
                        $('#edit_blogImgAlt_arabic').val(editData.blogImgAlt_arabic);
                        $('#edit_blogKeywords_arabic').val(editData.blogKeywords_arabic);


                        $('#edit_img_preview_blogImage').attr('src', editData
                            .blogImage);
                        $("#edit_preview_blogImage").show();

                        $('#edit_img_preview_blogImage_arabic').attr('src', editData
                            .blogImage_arabic);
                        $("#edit_preview_blogImage_arabic").show();


                        ClassicEditor
                            .create(document.querySelector('#edit_blogDescription'), {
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
                                    ImageUpload,
                                    ImageStyle,
                                    ImageResize,
                                    List,
                                    MediaEmbed,
                                    PasteFromOffice,
                                    Heading,
                                    Autoformat,
                                    TodoList,
                                    Base64UploadAdapter // Add the Base64UploadAdapter plugin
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
                                        'undo', 'redo', '|',
                                        'bold', 'italic', 'underline',
                                        'strikethrough',
                                        '|',
                                        'fontSize', 'fontFamily',
                                        'fontColor',
                                        'fontBackgroundColor', '|',
                                        'superscript', 'subscript', '|',
                                        'highlight', '|',
                                        'code', '|',
                                        'alignment', '|',
                                        'indent', 'outdent', '|',
                                        'link', '|',
                                        'paragraph', '|',
                                        'blockQuote', '|',
                                        'insertTable', '|',
                                        'imageUpload', '|',
                                        'mediaEmbed', '|',
                                        'bulletedList', 'numberedList',
                                        'todoList', '|',
                                        'heading'
                                    ],
                                    shouldNotGroupWhenFull: true,
                                    viewportTopOffset: 100
                                }
                            })
                            .then(editor => {
                                editor.setData(editData.blogDescription);
                            });

                        ClassicEditor
                            .create(document.querySelector('#edit_blogContent'), {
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
                                    ImageUpload,
                                    ImageStyle,
                                    ImageResize,
                                    List,
                                    MediaEmbed,
                                    PasteFromOffice,
                                    Heading,
                                    Autoformat,
                                    TodoList,
                                    Base64UploadAdapter // Add the Base64UploadAdapter plugin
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
                                        'undo', 'redo', '|',
                                        'bold', 'italic', 'underline',
                                        'strikethrough',
                                        '|',
                                        'fontSize', 'fontFamily',
                                        'fontColor',
                                        'fontBackgroundColor', '|',
                                        'superscript', 'subscript', '|',
                                        'highlight', '|',
                                        'code', '|',
                                        'alignment', '|',
                                        'indent', 'outdent', '|',
                                        'link', '|',
                                        'paragraph', '|',
                                        'blockQuote', '|',
                                        'insertTable', '|',
                                        'imageUpload', '|',
                                        'mediaEmbed', '|',
                                        'bulletedList', 'numberedList',
                                        'todoList', '|',
                                        'heading'
                                    ],
                                    shouldNotGroupWhenFull: true,
                                    viewportTopOffset: 100
                                }
                            })
                            .then(editor => {
                                editor.setData(editData.blogContent);
                            });

                        ClassicEditor
                            .create(document.querySelector('#edit_blogDescription_arabic'), {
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
                                    ImageUpload,
                                    ImageStyle,
                                    ImageResize,
                                    List,
                                    MediaEmbed,
                                    PasteFromOffice,
                                    Heading,
                                    Autoformat,
                                    TodoList,
                                    Base64UploadAdapter // Add the Base64UploadAdapter plugin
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
                                        'undo', 'redo', '|',
                                        'bold', 'italic', 'underline',
                                        'strikethrough',
                                        '|',
                                        'fontSize', 'fontFamily',
                                        'fontColor',
                                        'fontBackgroundColor', '|',
                                        'superscript', 'subscript', '|',
                                        'highlight', '|',
                                        'code', '|',
                                        'alignment', '|',
                                        'indent', 'outdent', '|',
                                        'link', '|',
                                        'paragraph', '|',
                                        'blockQuote', '|',
                                        'insertTable', '|',
                                        'imageUpload', '|',
                                        'mediaEmbed', '|',
                                        'bulletedList', 'numberedList',
                                        'todoList', '|',
                                        'heading'
                                    ],
                                    shouldNotGroupWhenFull: true,
                                    viewportTopOffset: 100
                                }
                            })
                            .then(editor => {
                                editor.setData(editData.blogDescription_arabic);
                            });

                        ClassicEditor
                            .create(document.querySelector('#edit_blogContent_arabic'), {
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
                                    ImageUpload,
                                    ImageStyle,
                                    ImageResize,
                                    List,
                                    MediaEmbed,
                                    PasteFromOffice,
                                    Heading,
                                    Autoformat,
                                    TodoList,
                                    Base64UploadAdapter // Add the Base64UploadAdapter plugin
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
                                        'undo', 'redo', '|',
                                        'bold', 'italic', 'underline',
                                        'strikethrough',
                                        '|',
                                        'fontSize', 'fontFamily',
                                        'fontColor',
                                        'fontBackgroundColor', '|',
                                        'superscript', 'subscript', '|',
                                        'highlight', '|',
                                        'code', '|',
                                        'alignment', '|',
                                        'indent', 'outdent', '|',
                                        'link', '|',
                                        'paragraph', '|',
                                        'blockQuote', '|',
                                        'insertTable', '|',
                                        'imageUpload', '|',
                                        'mediaEmbed', '|',
                                        'bulletedList', 'numberedList',
                                        'todoList', '|',
                                        'heading'
                                    ],
                                    shouldNotGroupWhenFull: true,
                                    viewportTopOffset: 100
                                }
                            })
                            .then(editor => {
                                editor.setData(editData.blogContent_arabic);
                            });

                        $('#BlogEditForm').attr('action',
                            "{{ route('admin.updateBlogPanel', '') }}/" + editTabId);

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
            $('.blogStatusUpdateBtn').on('click', function() {
                var blogId = $(this).attr('data-blogs-id');
                var blogStatus = $(this).data('blogs-status');
                console.log(`Updating status for ID: ${blogId} to ${blogStatus}`);

                $.ajax({
                    url: "{{ route('admin.updateBlogStatusPanel', ':blogId') }}".replace(
                        ':blogId', blogId),
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        blogStatus: blogStatus
                    },
                    success: function(response) {
                        console.log('Server response:', response);

                        if (response.success) {
                            // Toggle the visibility of buttons based on blogStatus
                            if (blogStatus == 0) {
                                // If blogStatus is 0 (active), show the 'deactivate' button
                                $('.blogStatusUpdateBtn[data-blogs-id="' + blogId +
                                    '"][data-blogs-status="0"]').addClass('d-none');
                                $('.blogStatusUpdateBtn[data-blogs-id="' + blogId +
                                    '"][data-blogs-status="1"]').removeClass('d-none');
                            } else {
                                // If blogStatus is 1 (inactive), show the 'activate' button
                                $('.blogStatusUpdateBtn[data-blogs-id="' + blogId +
                                    '"][data-blogs-status="1"]').addClass('d-none');
                                $('.blogStatusUpdateBtn[data-blogs-id="' + blogId +
                                    '"][data-blogs-status="0"]').removeClass('d-none');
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
