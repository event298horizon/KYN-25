<?php

namespace App\Http\Controllers\AdminPanelController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class APBlogPanelController extends Controller
{

    public function adminBlogs()
    {

        $blogs = DB::table('blogs')
            ->leftJoin('blogsCategory', 'blogs.blogCategory', '=', 'blogsCategory.blogsCategory_id')
            ->select('blogs.*', 'blogsCategory.blogsCategory_name')
            ->orderBy('blogId', 'desc')
            ->get();

        $blogCategoryList = DB::table('blogsCategory')->select('blogsCategory_id', 'blogsCategory_name')->get();

        return view('panels.adminPanel.panelPages.blogAdmin', compact('blogs', 'blogCategoryList'));
    }

    public function adminAddBlog(Request $request)
    {

        $Validator = Validator($request->all(), [
            'blogTitle' => 'required',
            'blogDescription' => 'required',
            'blogContent' => 'required',
            'blogImage' => 'required',
            'blogImgAlt' => 'required',
            'blogCategory' => 'required',
            'blogKeywords' => 'required',
            'blogSKU' => 'required',
            'blogMetaTitle' => 'required',
            'blogMetaDescription' => 'required',
            'blogMetaKeywords' => 'required',
            'blogDetailSchema' => 'required',
        ]);

        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        $EventCard['blogTitle'] = $request->blogTitle;
        $EventCard['blogDescription'] = $request->blogDescription;
        $EventCard['blogContent'] = $request->blogContent;
        $EventCard['blogImgAlt'] = $request->blogImgAlt;
        $EventCard['blogCategory'] = $request->blogCategory;
        $EventCard['blogKeywords'] = $request->blogKeywords;

        $EventCard['blogTitle_arabic'] = $request->blogTitle_arabic;
        $EventCard['blogDescription_arabic'] = $request->blogDescription_arabic;
        $EventCard['blogContent_arabic'] = $request->blogContent_arabic;
        $EventCard['blogImgAlt_arabic'] = $request->blogImgAlt_arabic;
        $EventCard['blogKeywords_arabic'] = $request->blogKeywords_arabic;

        $slug = str_replace(' ', '-', $request->input('blogSKU'));
        $slug = strtolower($slug);
        $slug = str_replace('/', '', $slug);
        $slug = str_replace('|', '', $slug);
        $slug = str_replace('?', '', $slug);
        $slug = str_replace('%', '', $slug);
        $slug = str_replace('$', '', $slug);
        $slug = str_replace(',', '', $slug);
        $slug = str_replace(':', '', $slug);
        $slug = str_replace(';', '', $slug);
        $slug = str_replace("'", '', $slug);
        $sku = str_replace(' \\<.*?\\>', '', $slug);
        $EventCard['blogSKU'] = $sku;

        $EventCard['blogMetaTitle'] = $request->blogMetaTitle;
        $EventCard['blogMetaDescription'] = $request->blogMetaDescription;
        $EventCard['blogMetaKeywords'] = $request->blogMetaKeywords;
        $EventCard['blogDetailSchema'] = $request->blogDetailSchema;
        $EventCard['blogStatus'] = 1;
        $EventCard['blogCreatedTime'] = time();

        if ($request->hasFile('blogImage')) {
            $image = $request->file('blogImage');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/BlogsImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/BlogsImages'), $image->getClientOriginalName());
            $EventCard['blogImage'] = $imageName;
        }

        if ($request->hasFile('blogImage_arabic')) {
            $image = $request->file('blogImage_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/BlogsImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/BlogsImages'), $image->getClientOriginalName());
            $EventCard['blogImage_arabic'] = $imageName;
        }

        // dd($EventCard);

        $SubmitEventCard = DB::table('blogs')->insert($EventCard);

        if ($SubmitEventCard) {
            return redirect()->back()->with('success', 'Blogs Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchBlog($id)
    {

        try {
            $FetchBlog = DB::table('blogs')->where('blogId', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchBlog]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateBlog(Request $request, $id)
    {

        $BlogDataUpdate['blogTitle'] = $request->blogTitle;
        $BlogDataUpdate['blogDescription'] = $request->blogDescription;
        $BlogDataUpdate['blogContent'] = $request->blogContent;
        $BlogDataUpdate['blogImgAlt'] = $request->blogImgAlt;
        $BlogDataUpdate['blogCategory'] = $request->blogCategory;
        $BlogDataUpdate['blogKeywords'] = $request->blogKeywords;

        $BlogDataUpdate['blogTitle_arabic'] = $request->blogTitle_arabic;
        $BlogDataUpdate['blogDescription_arabic'] = $request->blogDescription_arabic;
        $BlogDataUpdate['blogContent_arabic'] = $request->blogContent_arabic;
        $BlogDataUpdate['blogImgAlt_arabic'] = $request->blogImgAlt_arabic;
        $BlogDataUpdate['blogKeywords_arabic'] = $request->blogKeywords_arabic;

        $slug = str_replace(' ', '-', $request->input('blogSKU'));
        $slug = strtolower($slug);
        $slug = str_replace('/', '', $slug);
        $slug = str_replace('|', '', $slug);
        $slug = str_replace('?', '', $slug);
        $slug = str_replace('%', '', $slug);
        $slug = str_replace('$', '', $slug);
        $slug = str_replace(',', '', $slug);
        $slug = str_replace(':', '', $slug);
        $slug = str_replace(';', '', $slug);
        $slug = str_replace("'", '', $slug);
        $sku = str_replace(' \\<.*?\\>', '', $slug);
        $BlogDataUpdate['blogSKU'] = $sku;

        $BlogDataUpdate['blogMetaTitle'] = $request->blogMetaTitle;
        $BlogDataUpdate['blogMetaDescription'] = $request->blogMetaDescription;
        $BlogDataUpdate['blogMetaKeywords'] = $request->blogMetaKeywords;
        $BlogDataUpdate['blogDetailSchema'] = $request->blogDetailSchema;
        $BlogDataUpdate['blogStatus'] = 1;
        $BlogDataUpdate['blogUpdatedTime'] = time();

        if ($request->hasFile('blogImage')) {
            $image = $request->file('blogImage');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/BlogsImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/BlogsImages'), $image->getClientOriginalName());
            $BlogDataUpdate['blogImage'] = $imageName;
        }

        if ($request->hasFile('blogImage_arabic')) {
            $image = $request->file('blogImage_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/BlogsImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/BlogsImages'), $image->getClientOriginalName());
            $BlogDataUpdate['blogImage_arabic'] = $imageName;
        }

        $UpdateBlog = DB::table('blogs')->where('blogId', $id)->update($BlogDataUpdate);

        if ($UpdateBlog) {
            return redirect()->back()->with('success', 'Blog Update Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateBlogStatus(Request $request, $id)
    {

        $BlogStatus['blogStatus'] = $request->blogStatus;

        $UpdateBlogStatus = DB::table('blogs')->where('blogId', $id)->update($BlogStatus);

        if ($UpdateBlogStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminBlogCategories()
    {

        $blogCategoryList = DB::table('blogsCategory')->orderBy('blogsCategory_id', 'desc')->get();
        return view('panels.adminPanel.panelPages.blogCategoryAdmin', compact('blogCategoryList'));
    }

    public function adminAddBlogCategory(Request $request)
    {

        $Validator = Validator($request->all(), [
            'blogsCategory_name' => 'required',
        ]);

        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        $EventCard['blogsCategory_name'] = $request->blogsCategory_name;
        $EventCard['blogsCategory_desc'] = $request->blogsCategory_desc;
        $EventCard['blogsCategory_name_arabic'] = $request->blogsCategory_name_arabic;
        $EventCard['blogsCategory_desc_arabic'] = $request->blogsCategory_desc_arabic;
        $EventCard['blogsCategory_createdAt'] = time();

        $slug = str_replace(' ', '-', $request->input('blogsCategory_sku'));
        $slug = strtolower($slug);
        $slug = str_replace('/', '', $slug);
        $slug = str_replace('|', '', $slug);
        $slug = str_replace('?', '', $slug);
        $slug = str_replace('%', '', $slug);
        $slug = str_replace('$', '', $slug);
        $slug = str_replace(',', '', $slug);
        $slug = str_replace(':', '', $slug);
        $slug = str_replace(';', '', $slug);
        $slug = str_replace("'", '', $slug);
        $sku = str_replace(' \\<.*?\\>', '', $slug);
        $EventCard['blogsCategory_sku'] = $sku;

        if ($request->hasFile('blogsCategory_image')) {
            $image = $request->file('blogsCategory_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/BlogsCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/BlogsCategoryImages'), $image->getClientOriginalName());
            $EventCard['blogsCategory_image'] = $imageName;
        }

        if ($request->hasFile('blogsCategory_image_arabic')) {
            $image = $request->file('blogsCategory_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/BlogsCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/BlogsCategoryImages'), $image->getClientOriginalName());
            $EventCard['blogsCategory_image_arabic'] = $imageName;
        }

        $SubmitEventCard = DB::table('blogsCategory')->insert($EventCard);

        if ($SubmitEventCard) {
            return redirect()->back()->with('success', 'Blog Category Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchBlogCategory($id)
    {

        try {
            $FetchBlogCategory = DB::table('blogsCategory')->where('blogsCategory_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchBlogCategory]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateBlogCategory(Request $request, $id)
    {

        $BlogCategoryDataUpdate['blogsCategory_name'] = $request->blogsCategory_name;
        $BlogCategoryDataUpdate['blogsCategory_desc'] = $request->blogsCategory_desc;
        $BlogCategoryDataUpdate['blogsCategory_name_arabic'] = $request->blogsCategory_name_arabic;
        $BlogCategoryDataUpdate['blogsCategory_desc_arabic'] = $request->blogsCategory_desc_arabic;
        $BlogCategoryDataUpdate['blogsCategory_createdAt'] = time();

        $slug = str_replace(' ', '-', $request->input('blogsCategory_sku'));
        $slug = strtolower($slug);
        $slug = str_replace('/', '', $slug);
        $slug = str_replace('|', '', $slug);
        $slug = str_replace('?', '', $slug);
        $slug = str_replace('%', '', $slug);
        $slug = str_replace('$', '', $slug);
        $slug = str_replace(',', '', $slug);
        $slug = str_replace(':', '', $slug);
        $slug = str_replace(';', '', $slug);
        $slug = str_replace("'", '', $slug);
        $sku = str_replace(' \\<.*?\\>', '', $slug);
        $BlogCategoryDataUpdate['blogsCategory_sku'] = $sku;

        if ($request->hasFile('blogsCategory_image')) {
            $image = $request->file('blogsCategory_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/BlogsCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/BlogsCategoryImages'), $image->getClientOriginalName());
            $BlogCategoryDataUpdate['blogsCategory_image'] = $imageName;
        }

        if ($request->hasFile('blogsCategory_image_arabic')) {
            $image = $request->file('blogsCategory_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/BlogsCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/BlogsCategoryImages'), $image->getClientOriginalName());
            $BlogCategoryDataUpdate['blogsCategory_image_arabic'] = $imageName;
        }

        $UpdateBlogCategory = DB::table('blogsCategory')->where('blogsCategory_id', $id)->update($BlogCategoryDataUpdate);

        if ($UpdateBlogCategory) {
            return redirect()->back()->with('success', 'Blog Category Update Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateBlogCategoryStatus(Request $request, $id)
    {

        $BlogCategoryStatus['blogsCategory_status'] = $request->productStatus;

        $UpdateBlogCategoryStatus = DB::table('blogsCategory')->where('blogsCategory_id', $id)->update($BlogCategoryStatus);

        if ($UpdateBlogCategoryStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }
}
