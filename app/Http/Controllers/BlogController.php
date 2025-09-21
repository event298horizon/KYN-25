<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;
use Session;

class BlogController extends Controller
{

    public function blogs()
    {
        $lang = Session::get('lang') ?? 'en';

        if ($lang == 'en') {
            $allBlogs = DB::table('blogs')
                ->select(
                    'blogTitle as blogTitles',
                    'blogDescription as blogDescriptions',
                    'blogContent as blogContents',
                    'blogImage as blogImages',
                    'blogImgAlt as blogImgAlts',
                    'blogCategory',
                    'blogKeywords as blogKeywordss',
                    'blogMetaTitle',
                    'blogMetaDescription',
                    'blogMetaKeywords',
                    'blogPostDate',
                    'blogSKU',
                    'blogCreatedTime',
                    'blogUpdatedTime',
                    'blogStatus',
                    'blogDetailSchema',
                )
                ->where('blogStatus', 0)
                ->orderBy('blogId', 'desc')
                ->get();
        } elseif ($lang == 'ar') {
            $allBlogs = DB::table('blogs')
                ->select(
                    'blogTitle_arabic as blogTitles',
                    'blogDescription_arabic as blogDescriptions',
                    'blogContent_arabic as blogContents',
                    'blogImage_arabic as blogImages',
                    'blogImgAlt_arabic as blogImgAlts',
                    'blogCategory',
                    'blogKeywords_arabic as blogKeywordss',
                    'blogMetaTitle',
                    'blogMetaDescription',
                    'blogMetaKeywords',
                    'blogPostDate',
                    'blogSKU',
                    'blogCreatedTime',
                    'blogUpdatedTime',
                    'blogStatus',
                    'blogDetailSchema',
                )
                ->where('blogStatus', 0)
                ->orderBy('blogId', 'desc')
                ->get();
        }

        // $allBlogs = DB::table('blogs')
        //     ->where('blogStatus', 0)
        //     ->orderBy('blogId', 'desc')
        //     ->get();

        // Split the blogs into three parts
        $latestBlog = $allBlogs->take(1); // Get the latest 1 blog
        $nextThreeBlogs = $allBlogs->slice(1, 3); // Get the next 3 blogs
        $remainingBlogs = $allBlogs->slice(4); // Get the rest of the blogs

        // dd($latestBlog, $nextThreeBlogs, $remainingBlogs);

        return view('blogs', compact('latestBlog', 'nextThreeBlogs', 'remainingBlogs'));
    }


    public function blogDetails($blogSku)
    {
        // add try catch
        try {
            $blog = DB::table('blogs')
                // ->leftJoin('blogsCategory', 'blogsCategory.blogsCategory_id', '=', 'blogs.blogCategory')
                ->where('blogSKU', $blogSku)
                ->where('blogStatus', 0)
                ->first();

            // dd($blogSku,$blog);

            // if (!$blog) {
            //     abort(404);
            // }

            if ($blog == null) {
                abort(404);
            }
            return view('blogDetails', compact('blog'));
        } catch (\Exception $e) {
            abort(500);
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }

    public function getBlogsByCategoryId($id)
    {
        try {

            if ($id == 0) {
                $blogs = DB::table('blogs')
                    ->leftJoin('blogsCategory', 'blogsCategory.blogsCategory_id', '=', 'blogs.blogCategory')
                    ->select('blogTitle', 'blogDescription', 'blogImage', 'blogSKU', 'blogImgAlt', 'blogImgTitle', 'blogsCategory.blogsCategory_name as blogCategory', 'blogsCategory.blogsCategory_id')
                    ->where('blogStatus', 0)
                    ->get();

                if ($blogs->isEmpty()) {
                    return response()->json(['message' => 'No blogs found', 'status' => '404']);
                }
                $data = view('include.blog_list', compact('blogs'))->render();

                return response()->json(['message' => 'Blogs found', 'status' => '200', 'data' => $data], 200);
            } else {

                $blogs = DB::table('blogs')
                    ->leftJoin('blogsCategory', 'blogsCategory.blogsCategory_id', '=', 'blogs.blogCategory')
                    ->select('blogTitle', 'blogDescription', 'blogImage', 'blogImgAlt', 'blogSKU', 'blogImgTitle', 'blogsCategory.blogsCategory_name as blogCategory', 'blogsCategory.blogsCategory_id')
                    ->where('blogStatus', 0)
                    ->where('blogsCategory.blogsCategory_id', $id)
                    ->get();

                if ($blogs->isEmpty()) {
                    return response()->json(['message' => 'No blogs found', 'status' => '404']);
                }
                $data = view('include.blog_list', compact('blogs'))->render();

                return response()->json(['message' => 'Blogs found', 'status' => '200', 'data' => $data], 200);
            }
        } catch (Exception $exception) {
            return response()->json(['message' => 'Something went wrong', 'status' => '500'], 500);
        }
    }
}
