<?php

namespace App\Http\Controllers\AdminControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class CategoryController extends Controller
{
    public function categories()
    {
        // add try catch handler
        try {
            $categories = DB::table('categories')
                ->orderByDesc('category_id')
                ->get();

            return view('admin.pages.categories', compact('categories'));
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'An error occurred while fetching categories');
        }
    }
    public function subCategory()
    {
        // add try catch handler
        try {
            $subCategory = DB::table('sub_category')
                ->leftJoin('categories', 'sub_category.sub_category_cid', '=', 'categories.category_id')
                ->select('sub_category.*', 'categories.category_name', 'categories.category_id')
                ->where('categories.category_status', 'active')
                ->orderByDesc('sub_category_id')
                ->get();


            $categoryList = DB::table('categories')
                ->select('category_id', 'category_name')
                ->where('category_status', 'active')
                ->get();

            return view('admin.pages.sub_category', compact('subCategory', 'categoryList'));
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'An error occurred while fetching Sub Category');
        }
    }

    public function addCategory(Request $request)
    {
        // add try catch handler
        try {
            $validator = Validator::make($request->all(), [
                'category_name' => 'required|string|max:100',
                'category_sku' => 'required|string|max:255',
                'category_meta_title' => 'nullable|string|max:255',
                'category_meta_desc' => 'nullable|string|max:500',
                'category_meta_keywords' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.categories')->with('error', implode(', ', $errors));
            }

            $data['category_name'] = $request->category_name;

            $slug = str_replace(' ', '-', $request->category_sku);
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

            $existingCategory = DB::table('categories')->where('category_sku', $sku)->first();
            if ($existingCategory) {
                return redirect()->route('admin.categories')->with('error', 'Already Exists, The category SKU must be unique.');
            }

            $data['category_sku'] = $sku;

            $data['category_meta_title'] = $request->category_meta_title;
            $data['category_meta_desc'] = $request->category_meta_desc;
            $data['category_meta_keywords'] = $request->category_meta_keywords;
            $data['category_created_at'] = time();

            DB::table('categories')->insert($data);
            return redirect()->route('admin.categories')->with('success', 'Category added successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.categories')->with('error', 'An error occurred while adding category');
        }
    }

    public function fetchCategoryInfo($categoryId)
    {
        // fetch category using id with empty data validation
        try {
            $category = DB::table('categories')->where('category_id', $categoryId)->first();
            if (!$category) {
                return response()->json(['status' => 'failed', 'message' => 'Category not found']);
            }
            return response()->json(['status' => 'success', 'category' => $category]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'An error occurred while fetching category']);
        }
    }


    public function updateCategory($categoryId, Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'category_name' => 'string|max:100',
                'category_sku' => 'string|max:255',
                'category_meta_title' => 'nullable|string|max:255',
                'category_meta_desc' => 'nullable|string|max:500',
                'category_meta_keywords' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.categories')->with('error', implode(', ', $errors));
            }

            $data['category_name'] = $request->category_name;

            $slug = str_replace(' ', '-', $request->category_sku);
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

            $data['category_sku'] = $sku;
            $data['category_meta_title'] = $request->category_meta_title;
            $data['category_meta_desc'] = $request->category_meta_desc;
            $data['category_meta_keywords'] = $request->category_meta_keywords;
            $data['category_updated_at'] = time();

            DB::table('categories')->where('category_id', $categoryId)->update($data);
            return redirect()->route('admin.categories')->with('success', 'Category updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.categories')->with('error', 'An error occurred while adding category');
        }
    }

    public function updateCategoryStatus($categoryId)
    {
        try {
            $category = DB::table('categories')->where('category_id', $categoryId)->first();
            if (!$category) {
                return redirect()->route('admin.categories')->with('error', 'Category not found');
            }

            $status = $category->category_status == 'active' ? 'inactive' : 'active';
            DB::table('categories')->where('category_id', $categoryId)->update(['category_status' => $status]);
            return redirect()->route('admin.categories')->with('success', 'Category status updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.categories')->with('error', 'An error occurred while updating category status');
        }
    }



    // Sub Category functions

    public function addSubCategory(Request $request)
    {
        // add try catch handler
        try {
            $validator = Validator::make($request->all(), [
                'sub_category_cid' => 'required',
                'sub_category_name' => 'required',
                // 'sub_category_sku' => 'required|string|max:255',
                // 'sub_category_meta_title' => 'nullable|string|max:255',
                // 'sub_category_meta_desc' => 'nullable|string|max:500',
                // 'sub_category_meta_keywords' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.subCategory')->with('error', implode(', ', $errors));
            }

            $data = [];
            // dd($request->sub_category_name);
            foreach ($request->sub_category_name as $index => $category) {
                // Insert each sub category into the database
                if($category != null){
                    $data['sub_category_cid'] = $request->sub_category_cid;
                    $data['sub_category_name'] = $category;
                    $data['sub_category_created_at'] = time();
                    
                    DB::table('sub_category')->insert($data);
                }
            }
            return redirect()->route('admin.subCategory')->with('success', 'Sub Category added successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.subCategory')->with('error', 'An error occurred while adding sub category : ' . $e->getMessage());
        }
    }

    public function fetchSubCategoryInfo($categoryId)
    {
        // fetch category using id with empty data validation
        try {
            $category = DB::table('sub_category')
            ->where('sub_category_id', $categoryId)->first();

            if (!$category) {
                return response()->json(['status' => 'failed', 'message' => 'Sub Category not found'],404);
            }
            return response()->json(['status' => 'success', 'category' => $category],200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'An error occurred while fetching sub category  : '.$e->getMessage()],500);
        }
    }
    public function fetchSubCategory($categoryId)
    {
        // fetch category using id with empty data validation
        try {
            $category = DB::table('sub_category')
            ->select('sub_category_id','sub_category_name')
            ->where('sub_category_cid', $categoryId)
            ->get();

            if (!$category) {
                return response()->json(['status' => 'failed', 'message' => 'Sub Category not found'],404);
            }
            return response()->json(['status' => 'success', 'category' => $category],200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'An error occurred while fetching sub category  : '.$e->getMessage()],500);
        }
    }


    public function updateSubCategory($categoryId, Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'sub_category_cid' => 'required',
                'sub_category_name' => 'required',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.subCategory')->with('error', implode(', ', $errors));
            }

            $data['sub_category_cid'] = $request->sub_category_cid;

            $data['sub_category_name'] = $request->sub_category_name;
       
            $data['sub_category_updated_at'] = time();
            

            DB::table('sub_category')->where('sub_category_id', $categoryId)->update($data);
            return redirect()->route('admin.subCategory')->with('success', 'Sub Category updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.subCategory')->with('error', 'An error occurred while updating sub category'.$e->getMessage());
        }
    }

    public function updateSubCategoryStatus($categoryId)
    {
        try {
            $category = DB::table('sub_category')->where('sub_category_id', $categoryId)->first();
            if (!$category) {
                return redirect()->route('admin.subCategory')->with('error', 'Sub Category not found');
            }

            $status = $category->sub_category_status == 'active' ? 'inactive' : 'active';
            DB::table('sub_category')->where('sub_category_id', $categoryId)->update(['sub_category_status' => $status]);
            return redirect()->route('admin.subCategory')->with('success', 'Category status updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.subCategory')->with('error', 'An error occurred while updating category status'.$e->getMessage());
        }
    }
}
