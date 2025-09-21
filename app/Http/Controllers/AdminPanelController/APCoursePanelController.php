<?php

namespace App\Http\Controllers\AdminPanelController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class APCoursePanelController extends Controller
{

    public function adminCoursesCategories()
    {

        $getCategoryList = DB::table('categories')->orderByDesc('category_id')->get();
        return view('panels.adminPanel.panelPages.courseCategoryAdmin', compact('getCategoryList'));
    }

    public function adminAddCourseCategory(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'category_name' => 'required',
                'category_description' => 'required',
                'category_sku' => 'required',
                'category_meta_title' => 'nullable',
                'category_meta_desc' => 'nullable',
                'category_meta_keywords' => 'nullable',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.coursesCategoriesPanel')->with('error', implode(', ', $errors));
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
                return redirect()->route('admin.coursesCategoriesPanel')->with('error', 'Already Exists, The category SKU must be unique.');
            }

            $data['category_sku'] = $sku;
            $data['category_description'] = $request->category_description;

            if ($request->hasFile('category_image')) {
                $image = $request->file('category_image');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/CategoryImage/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/CategoryImage'), $image->getClientOriginalName());
                $data['category_image'] = $imageName;
            }

            $data['category_meta_title'] = $request->category_meta_title;
            $data['category_meta_desc'] = $request->category_meta_desc;
            $data['category_meta_keywords'] = $request->category_meta_keywords;
            $data['category_status'] = 1;
            $data['category_created_at'] = time();

            DB::table('categories')->insert($data);
            return redirect()->route('admin.coursesCategoriesPanel')->with('success', 'Category added successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.coursesCategoriesPanel')->with('error', 'An error occurred while adding category');
        }
    }

    public function adminFetchCourseCategory($id)
    {
        try {
            $fetchCategory = DB::table('categories')
                ->where('category_id', $id)
                ->first();

            return response()->json(['status' => 'success', 'data' => $fetchCategory]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateCourseCategory($categoryId, Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'category_name' => 'required',
                'category_sku' => 'required',
                'category_meta_title' => 'nullable',
                'category_meta_desc' => 'nullable',
                'category_meta_keywords' => 'nullable',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.coursesCategoriesPanel')->with('error', implode(', ', $errors));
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

            if ($request->hasFile('category_image')) {
                $image = $request->file('category_image');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/CategoryImage/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/CategoryImage'), $image->getClientOriginalName());
                $data['category_image'] = $imageName;
            }

            $data['category_description'] = $request->category_description;
            $data['category_meta_title'] = $request->category_meta_title;
            $data['category_meta_desc'] = $request->category_meta_desc;
            $data['category_meta_keywords'] = $request->category_meta_keywords;
            $data['category_updated_at'] = time();

            DB::table('categories')->where('category_id', $categoryId)->update($data);
            return redirect()->route('admin.coursesCategoriesPanel')->with('success', 'Category updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.coursesCategoriesPanel')->with('error', 'An error occurred while adding category');
        }
    }

    public function adminUpdateCourseCategoryStatus($id, Request $request)
    {
        $productStatus = $request->productStatus;

        try {
            $updateStatus = DB::table('categories')
                ->where('category_id', $id)
                ->update(['category_status' => $productStatus]);

            if ($updateStatus) {
                return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
            } else {
                return response()->json(['status' => 401, 'error' => 'Status Not Updated']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => 'Exception occurred: ' . $e->getMessage()]);
        }
    }

    public function adminCoursesSubCategories()
    {
        $getSubCategoryList = DB::table('sub_category')
            ->leftJoin('categories', 'sub_category.sub_category_cid', '=', 'categories.category_id')
            ->select('sub_category.*', 'categories.category_name', 'categories.category_id')
            ->where('categories.category_status', 'active')
            ->orderByDesc('sub_category_id')
            ->get();


        $categoryList = DB::table('categories')
            ->select('category_id', 'category_name')
            ->where('category_status', 'active')
            ->get();

        return view('panels.adminPanel.panelPages.courseSubCategoryAdmin', compact('getSubCategoryList', 'categoryList'));
    }

    public function adminAddCourseSubCategory(Request $request)
    {

        try {
            $validator = Validator::make($request->all(), [
                'sub_category_cid' => 'required',
                'sub_category_name' => 'required',
                'sub_category_description' => 'nullable',
                'sub_category_sku' => 'nullable',
                'sub_category_meta_title' => 'nullable',
                'sub_category_meta_desc' => 'nullable',
                'sub_category_meta_keywords' => 'nullable',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.coursesCategoriesPanel')->with('error', implode(', ', $errors));
            }

            $slug = str_replace(' ', '-', $request->sub_category_sku);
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

            $addSubCatg['sub_category_sku'] = $sku;

            $addSubCatg['sub_category_cid'] = $request->sub_category_cid;
            $addSubCatg['sub_category_name'] = $request->sub_category_name;
            $addSubCatg['sub_category_description'] = $request->sub_category_description;
            $addSubCatg['sub_category_meta_title'] = $request->sub_category_meta_title;
            $addSubCatg['sub_category_meta_desc'] = $request->sub_category_meta_desc;
            $addSubCatg['sub_category_meta_keywords'] = $request->sub_category_meta_keywords;
            $addSubCatg['sub_category_status'] = 1;
            $addSubCatg['sub_category_created_at'] = time();

            DB::table('sub_category')->insert($addSubCatg);
            return redirect()->route('admin.coursesSubCategoriesPanel')->with('success', 'Sub-Category added successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.coursesSubCategoriesPanel')->with('error', 'An error occurred while adding category');
        }
    }

    public function adminFetchCourseSubCategory($id)
    {
        try {
            $category = DB::table('sub_category')
                ->where('sub_category_id', $id)->first();

            if (!$category) {
                return response()->json(['status' => 'failed', 'message' => 'Sub Category not found'], 404);
            }
            return response()->json(['status' => 'success', 'data' => $category], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'An error occurred while fetching sub category  : ' . $e->getMessage()], 500);
        }
    }

    public function adminUpdateCourseSubCategory(Request $request, $id)
    {

        try {

            $slug = str_replace(' ', '-', $request->sub_category_sku);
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

            $updateSubCatg['sub_category_sku'] = $sku;

            $updateSubCatg['sub_category_cid'] = $request->sub_category_cid;
            $updateSubCatg['sub_category_name'] = $request->sub_category_name;
            $updateSubCatg['sub_category_description'] = $request->sub_category_description;
            $updateSubCatg['sub_category_meta_title'] = $request->sub_category_meta_title;
            $updateSubCatg['sub_category_meta_desc'] = $request->sub_category_meta_desc;
            $updateSubCatg['sub_category_meta_keywords'] = $request->sub_category_meta_keywords;
            $updateSubCatg['sub_category_status'] = 1;
            $updateSubCatg['sub_category_created_at'] = time();

            DB::table('sub_category')->where('sub_category_id', $id)->update($updateSubCatg);
            return redirect()->route('admin.coursesSubCategoriesPanel')->with('success', 'Sub-Category updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.coursesSubCategoriesPanel')->with('error', 'An error occurred while adding category');
        }
    }

    public function adminUpdateCourseSubCategoryStatus(Request $request, $id)
    {
        $productStatus = $request->productStatus;

        try {
            $updateStatus = DB::table('sub_category')
                ->where('sub_category_id', $id)
                ->update(['sub_category_status' => $productStatus]);

            if ($updateStatus) {
                return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
            } else {
                return response()->json(['status' => 401, 'error' => 'Status Not Updated']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => 'Exception occurred: ' . $e->getMessage()]);
        }
    }

    public function adminCourses()
    {
        $getCourse = DB::table('courses')
            ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
            ->leftJoin('sub_category', 'courses.course_subcategory_id', '=', 'sub_category.sub_category_id')
            ->select('courses.*', 'categories.category_id', 'categories.category_name', 'sub_category.sub_category_name')
            ->orderByDesc('course_id')
            ->get();

        $categoryList = DB::table('categories')
            ->select('category_id', 'category_name')
            ->get();

        $EducatorList = DB::table('educators')
            ->select('educator_id', 'educator_name')
            ->get();

        return view('panels.adminPanel.panelPages.coursesAdmin', compact('getCourse', 'categoryList', 'EducatorList'));
    }

    public function adminFetchSubCategoryforCourse($categoryId)
    {
        // Fetch subcategories based on selected category ID
        $subCategories = DB::table('sub_category')
            ->where('sub_category_cid', $categoryId)
            ->get();

        // Return JSON response
        return response()->json(['category' => $subCategories]);
    }


    public function adminAddCourse(Request $request)
    {

        try {
            $validator = Validator::make($request->all(), [
                'course_image_alt' => 'required',
                'course_category_id' => 'required',
                'course_subcategory_id' => 'required',
                'course_short_description' => 'required',
                'course_long_desc' => 'required',
                'course_languages' => 'required',
                'course_level_type' => 'required',
                'course_duration' => 'required',
                'course_tag' => 'required',
                'course_group_class_fees' => 'required',
                'course_group_class_offline_fees' => 'required',
                'course_1V1_fees' => 'required',
                'course_1V1_offline_fees' => 'required',
                'course_sku' => 'required',
                'course_meta_title' => 'required',
                'course_meta_desc' => 'required',
                'course_meta_keywords' => 'required',
                'course_schema' => 'required',
                'course_image' => 'required|image',
                'course_name' => 'required',
                'course_certificate_status' => 'required',
                'course_select_educator_id' => 'required',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.coursesPanel')->with('error', implode(', ', $errors));
            }

            $slug = str_replace(' ', '-', $request->course_sku);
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

            $AddCourse['course_sku'] = $sku;

            $AddCourse['course_certificate_status'] = $request->course_certificate_status;
            $AddCourse['course_name'] = $request->course_name;
            $AddCourse['course_image_alt'] = $request->course_image_alt;
            $AddCourse['course_category_id'] = $request->course_category_id;
            $AddCourse['course_subcategory_id'] = $request->course_subcategory_id;
            $AddCourse['course_short_description'] = $request->course_short_description;
            $AddCourse['course_long_desc'] = $request->course_long_desc;
            $AddCourse['course_languages'] = $request->course_languages;
            $AddCourse['course_level_type'] = $request->course_level_type;
            $AddCourse['course_duration'] = $request->course_duration;
            $AddCourse['course_tag'] = $request->course_tag;
            $AddCourse['course_group_class_fees'] = $request->course_group_class_fees;
            $AddCourse['course_group_class_offline_fees'] = $request->course_group_class_offline_fees;
            $AddCourse['course_1V1_fees'] = $request->course_1V1_fees;
            $AddCourse['course_1V1_offline_fees'] = $request->course_1V1_offline_fees;
            $AddCourse['course_meta_title'] = $request->course_meta_title;
            $AddCourse['course_meta_desc'] = $request->course_meta_desc;
            $AddCourse['course_meta_keywords'] = $request->course_meta_keywords;
            $AddCourse['course_schema'] = $request->course_schema;
            $AddCourse['course_select_educator_id'] = $request->course_select_educator_id;
            $AddCourse['course_status'] = 0;
            $AddCourse['course_created_at'] = time();

            if ($request->hasFile('course_image')) {
                $image = $request->file('course_image');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/Courses'), $image->getClientOriginalName());
                $AddCourse['course_image'] = $imageName;
            }

            $SubmitCourse = DB::table('courses')->insert($AddCourse);

            if ($SubmitCourse) {
                return redirect()->route('admin.coursesPanel')->with('success', 'Course Added Successfully');
            } else {
                return redirect()->route('admin.coursesPanel')->with('error', 'Course Not Added');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.coursesPanel')->with('error', 'An error occurred while adding course');
        }
    }

    public function adminFetchCourse($id)
    {
        try {
            $fetchCourse = DB::table('courses')->where('course_id', $id)->first();
            return response()->json(['status' => 'success', 'data' => $fetchCourse]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateCourse($id, Request $request)
    {
        try {
            $slug = str_replace(' ', '-', $request->course_sku);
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

            $UpdateCourse['course_sku'] = $sku;

            $UpdateCourse['course_certificate_status'] = $request->course_certificate_status;
            $UpdateCourse['course_name'] = $request->course_name;
            $UpdateCourse['course_image_alt'] = $request->course_image_alt;
            $UpdateCourse['course_category_id'] = $request->course_category_id;
            $UpdateCourse['course_subcategory_id'] = $request->course_subcategory_id;
            $UpdateCourse['course_short_description'] = $request->course_short_description;
            $UpdateCourse['course_long_desc'] = $request->course_long_desc;
            $UpdateCourse['course_languages'] = $request->course_languages;
            $UpdateCourse['course_level_type'] = $request->course_level_type;
            $UpdateCourse['course_duration'] = $request->course_duration;
            $UpdateCourse['course_tag'] = $request->course_tag;
            $UpdateCourse['course_group_class_fees'] = $request->course_group_class_fees;
            $UpdateCourse['course_group_class_offline_fees'] = $request->course_group_class_offline_fees;
            $UpdateCourse['course_1V1_fees'] = $request->course_1V1_fees;
            $UpdateCourse['course_1V1_offline_fees'] = $request->course_1V1_offline_fees;
            $UpdateCourse['course_meta_title'] = $request->course_meta_title;
            $UpdateCourse['course_meta_desc'] = $request->course_meta_desc;
            $UpdateCourse['course_meta_keywords'] = $request->course_meta_keywords;
            $UpdateCourse['course_select_educator_id'] = $request->course_select_educator_id;
            $UpdateCourse['course_schema'] = $request->course_schema;
            $UpdateCourse['course_status'] = 0;
            $UpdateCourse['course_created_at'] = time();

            if ($request->hasFile('course_image')) {
                $image = $request->file('course_image');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/Courses'), $image->getClientOriginalName());
                $UpdateCourse['course_image'] = $imageName;
            }

            $SubmitCourse = DB::table('courses')->where('course_id', $id)->update($UpdateCourse);

            if ($SubmitCourse) {
                return redirect()->route('admin.coursesPanel')->with('success', 'Course Added Successfully');
            } else {
                return redirect()->route('admin.coursesPanel')->with('error', 'Course Not Added');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.coursesPanel')->with('error', 'An error occurred while adding course');
        }
    }

    public function adminUpdateCourseStatus($id, Request $request)
    {
        $courseStatus = $request->productStatus;

        try {
            $updateStatus = DB::table('courses')
                ->where('course_id', $id)
                ->update(['course_status' => $courseStatus]);

            if ($updateStatus) {
                return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
            } else {
                return response()->json(['status' => 401, 'error' => 'Status Not Updated']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => 'Exception occurred: ' . $e->getMessage()]);
        }
    }


    public function adminCoursesFaqs()
    {
        $GetCourseFaqList = DB::table('courses_faqs')->leftJoin('courses', 'courses_faqs.faq_course_id', '=', 'courses.course_id')->select('courses_faqs.*', 'courses.course_id', 'courses.course_name')->orderBy('courses_faqs_id', 'desc')->get();

        $GetCourseList = DB::table('courses')->select('course_id', 'course_name')->orderBy('course_id', 'desc')->get();

        return view('panels.adminPanel.panelPages.coursesFaqsAdmin', compact('GetCourseFaqList', 'GetCourseList'));
    }

    public function adminAddCourseFaq(Request $request)
    {

        $Validator = Validator::make($request->all(), [
            'faq_course_id' => 'required', // Ensure product exists
            'courses_faqs_ques' => 'required', // Must be an array
            'courses_faqs_ques.*' => 'required', // Each question must be a string
            'courses_faqs_answer' => 'required', // Must be an array
            'courses_faqs_answer.*' => 'required', // Each answer must be a string
        ]);

        // Handle Validation Errors
        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        // Prepare Data for Insertion
        $FAQs = [];
        foreach ($request->courses_faqs_ques as $index => $question) {
            $FAQs[] = [
                'faq_course_id' => $request->faq_course_id,
                'courses_faqs_ques' => $question,
                'courses_faqs_answer' => $request->courses_faqs_answer[$index],
                'courses_faqs_status' => 0,
                'courses_faqs_createdAt' => time(),
            ];
        }

        // Insert Data into Database
        $SubmitFAQs = DB::table('courses_faqs')->insert($FAQs);

        // Return Success or Error Message
        if ($SubmitFAQs) {
            return redirect()->back()->with('success', 'FAQs Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchCourseFaq($id)
    {

        try {
            $FetchCourseFaq = DB::table('courses_faqs')->where('courses_faqs_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchCourseFaq]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateCourseFaq($id, Request $request)
    {

        $ProductFaqUpdate['faq_course_id'] = $request->faq_course_id;
        $ProductFaqUpdate['courses_faqs_ques'] = $request->courses_faqs_ques;
        $ProductFaqUpdate['courses_faqs_answer'] = $request->courses_faqs_answer;

        $UpdateProductFaq = DB::table('courses_faqs')->where('courses_faqs_id', $id)->update($ProductFaqUpdate);

        if ($UpdateProductFaq) {
            return redirect()->back()->with('success', 'Courses Faq Updated Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateCourseFaqStatus(Request $request, $id)
    {

        $Status['courses_faqs_status'] = $request->eventsStatus;

        $UpdateStatus = DB::table('courses_faqs')->where('courses_faqs_id', $id)->update($Status);

        if ($UpdateStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminCoursesCurriculums()
    {
        $GetCourseCurriculum = DB::table('courses_curriculum')->orderBy('curriculum_id', 'desc')->get();

        $GetCourseList = DB::table('courses')->select('course_id', 'course_name')->orderBy('course_id', 'desc')->get();

        return view('panels.adminPanel.panelPages.courseCurriculumAdmin', compact('GetCourseCurriculum', 'GetCourseList'));
    }

    public function adminAddCourseCurriculum(Request $request)
    {

        $Validator = Validator::make($request->all(), [
            'curriculum_course_id' => 'required', // Ensure product exists
            'curriculum_heading' => 'required', // Must be an array
            'curriculum_heading.*' => 'required', // Each question must be a string
        ]);

        // Handle Validation Errors
        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        // Prepare Data for Insertion
        $curriculumData = [];
        foreach ($request->curriculum_heading as $heading) {
            $curriculumData[] = [
                'curriculum_course_id' => $request->curriculum_course_id,
                'curriculum_heading' => $heading,
                'curriculum_status' => 0,
                'curriculum_CreatedAt' => time(),
            ];
        }

        // Insert Data into Database
        $inserted = DB::table('courses_curriculum')->insert($curriculumData);

        // Return Success or Error Message
        if ($inserted) {
            return redirect()->back()->with('success', 'Curriculum  Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchCourseCurriculum($id)
    {

        try {
            $CurriculumCourseFaq = DB::table('courses_curriculum')->where('curriculum_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $CurriculumCourseFaq]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateCourseCurriculum($id, Request $request)
    {

        $ProductFaqUpdate['curriculum_course_id'] = $request->curriculum_course_id;
        $ProductFaqUpdate['curriculum_heading'] = $request->curriculum_heading;

        $UpdateCurriculum = DB::table('courses_curriculum')->where('curriculum_id', $id)->update($ProductFaqUpdate);

        if ($UpdateCurriculum) {
            return redirect()->back()->with('success', 'Curriculum  Faq Updated Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateCourseCurriculumStatus(Request $request, $id)
    {

        $Status['curriculum_status'] = $request->eventsStatus;

        $UpdateStatus = DB::table('courses_curriculum')->where('curriculum_id', $id)->update($Status);

        if ($UpdateStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminCoursesCurriculumLectures()
    {
        $GetCurriculum = DB::table('course_curriculum_lectures')
            ->leftJoin('courses_curriculum', 'course_curriculum_lectures.cclectures_curriculum_id', '=', 'courses_curriculum.curriculum_id')
            ->select('course_curriculum_lectures.*', 'courses_curriculum.curriculum_heading', 'courses_curriculum.curriculum_id')
            ->orderByDesc('course_curriculum_lectures.cclectures_id')
            ->get();


        $CurriculumList = DB::table('courses_curriculum')
            ->select('curriculum_id', 'curriculum_heading')
            ->get();

        return view('panels.adminPanel.panelPages.curriculumLectures', compact('GetCurriculum', 'CurriculumList'));
    }

    public function adminAddCourseCurriculumLecture(Request $request)
    {

        try {
            $validator = Validator::make($request->all(), [
                'cclectures_curriculum_id' => 'required',
                'cclectures_name' => 'required',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->back()->with('error', implode(', ', $errors));
            }


            $addLectures['cclectures_curriculum_id'] = $request->cclectures_curriculum_id;
            $addLectures['cclectures_name'] = $request->cclectures_name;
            $addLectures['cclectures_status'] = 1;
            $addLectures['cclectures_createdAt'] = time();

            DB::table('course_curriculum_lectures')->insert($addLectures);

            return redirect()->back()->with('success', 'Lectures added successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding category');
        }
    }

    public function adminFetchCourseCurriculumLecture($id)
    {
        try {
            $category = DB::table('course_curriculum_lectures')
                ->where('cclectures_id', $id)->first();

            if (!$category) {
                return response()->json(['status' => 'failed', 'message' => 'Sub Category not found'], 404);
            }
            return response()->json(['status' => 'success', 'data' => $category], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'An error occurred while fetching sub category  : ' . $e->getMessage()], 500);
        }
    }

    public function adminUpdateCourseCurriculumLecture(Request $request, $id)
    {

        try {
            $validator = Validator::make($request->all(), [
                'cclectures_curriculum_id' => 'required',
                'cclectures_name' => 'required',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->back()->with('error', implode(', ', $errors));
            }


            $updateLectures['cclectures_curriculum_id'] = $request->cclectures_curriculum_id;
            $updateLectures['cclectures_name'] = $request->cclectures_name;
            $updateLectures['cclectures_status'] = 1;
            $updateLectures['cclectures_updatedAt'] = time();

            DB::table('course_curriculum_lectures')->where('cclectures_id', $id)->update($updateLectures);

            return redirect()->back()->with('success', 'Lectures update successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding category');
        }
    }

    public function adminUpdateCourseCurriculumLectureStatus(Request $request, $id)
    {
        $productStatus = $request->productStatus;

        try {
            $updateStatus = DB::table('course_curriculum_lectures')
                ->where('cclectures_id', $id)
                ->update(['cclectures_status' => $productStatus]);

            if ($updateStatus) {
                return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
            } else {
                return response()->json(['status' => 401, 'error' => 'Status Not Updated']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => 'Exception occurred: ' . $e->getMessage()]);
        }
    }

    public function adminCoursesReviews()
    {
        $GetCourseReview = DB::table('courses_reviews')
            ->leftJoin('courses', 'courses_reviews.course_review_pId', '=', 'courses.course_id')
            ->select('courses_reviews.*', 'courses.course_id', 'courses.course_name')
            ->orderByDesc('course_review_id')
            ->get();

        return view('panels.adminPanel.panelPages.coursesReviews', compact('GetCourseReview'));
    }

    public function adminUpdateCourseReviewStatus(Request $request, $id)
    {

        $Status['course_review_status'] = $request->productStatus;

        $UpdateStatus = DB::table('courses_reviews')->where('course_review_id', $id)->update($Status);

        if ($UpdateStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminCoursesEnquiries()
    {
        $GetCourseEnquiry = DB::table('courses_enquiry_data')
            ->leftJoin('courses', 'courses_enquiry_data.csd_course_id', '=', 'courses.course_id')
            ->select('courses_enquiry_data.*', 'courses.course_id', 'courses.course_name')
            ->orderByDesc('csd_id')
            ->get();

        return view('panels.adminPanel.panelPages.CourseEnquiry', compact('GetCourseEnquiry'));
    }

    public function adminCoursesManageSessions()
    {
        // $GetCourseSessions = DB::table('courses_sessions')
        //     ->leftJoin('courses', 'courses_sessions.session_course_id', '=', 'courses.course_id')
        //     ->select('courses_sessions.*', 'courses.course_id', 'courses.course_name')
        //     ->orderByDesc('session_id')
        //     ->get();

        $GetCourseList = DB::table('courses')
            ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
            ->where('course_status', '!=', 2)->orderBy('course_id', 'desc')->get();

        $EducatorList = DB::table('educators')->orderBy('educator_id', 'desc')->get();

        return view('panels.adminPanel.panelPages.manageCourses', compact('GetCourseList', 'EducatorList'));
    }

    public function adminCoursesManageSessionDetails($id)
    {
        $GetCourseSections = DB::table('course_content_section')
            ->where('ccs_course_id', $id)
            ->where('ccs_status', 0)
            ->orderBy('ccs_id', 'desc')
            ->get();

        $sectionData = [];
        foreach ($GetCourseSections as $section) {
            $files = DB::table('course_content_session_data_discussion_files')->where('ccsddf_section_id', $section->ccs_id)->get();
            $assignments = DB::table('course_content_session_data_assignment_files')->where('ccsdaf_section_id', $section->ccs_id)->get();
            $criteria = DB::table('course_content_session_data_assignment_marks_criteria')->where('ccsdamc_section_id', $section->ccs_id)->get();
            $youtube = DB::table('course_content_session_data')->where('ccsd_ccs_id', $section->ccs_id)->where('ccsd_type', 6)->get();
            $discussion = DB::table('course_content_session_data')->where('ccsd_ccs_id', $section->ccs_id)->where('ccsd_type', 2)->get();
            $assignmentsData = DB::table('course_content_session_data')->where('ccsd_ccs_id', $section->ccs_id)->where('ccsd_type', 5)->get();

            $total = count($files) + count($assignments) + count($criteria) + count($youtube) + count($discussion) + count($assignmentsData);

            $sectionData[] = (object)[
                'files' => $files,
                'assignments' => $assignments,
                'criteria' => $criteria,
                'youtube' => $youtube,
                'discussion' => $discussion,
                'assignmentsData' => $assignmentsData,
                'total' => $total,
            ];
        }

        // dd($sectionData);    
        $GetCourseList = DB::table('courses')->where('course_id', $id)->orderBy('course_id', 'desc')->first();

        // dd($GetCourseList, $GetCourseSessions);

        return view('panels.adminPanel.panelPages.manageCourseDetails', compact('GetCourseList', 'GetCourseSections', 'sectionData'));
    }

    public function adminCoursesManageSessionAddSection(Request $request, $id)
    {
        // dd($request->all());

        $Validation = Validator($request->all(), [
            'course_id' => 'required',
            'sectionName' => 'required',
        ]);

        if ($Validation->fails()) {
            return redirect()->back()->with('error', 'Please fill all the fields');
        }

        $AddSection['ccs_name'] = $request->sectionName;
        $AddSection['ccs_course_id'] = $id;
        $AddSection['ccs_status'] = 1;
        $AddSection['ccs_createdAt'] = time();

        $SubmitSection = DB::table('course_content_section')->insert($AddSection);

        if ($SubmitSection) {
            return redirect()->back()->with('success', 'Section Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminCoursesManageSessionDeleteSection($id, Request $request)
    {
        $statusDelect = $request->delete_status;

        // dd($id, $statusDelect);

        $DeleteSection = DB::table('course_content_section')->where('ccs_id', $id)->update(['ccs_status' => $statusDelect]);

        if ($DeleteSection) {
            // dd('here');
            return redirect()->back()->with('success', 'Section Deleted Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminCoursesManageSessionFetch($id) {}


    public function adminCoursesManageSessionDeleteCourse($id, Request $request)
    {
        // dd($request->all());
        $statusDelect = $request->deleteCourseStatus;

        $DeleteCourse = DB::table('courses')->where('course_id', $id)->update(['course_status' => $statusDelect]);

        if ($DeleteCourse) {
            return redirect()->back()->with('success', 'Course Deleted Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminCoursesManageSessionAddFilesSection(Request $request)
    {
        // dd($request->all());

        if ($request->hasFile('file_upload')) {
            $ccsd_type = 1; // File Upload

            $file = $request->file('file_upload');
            $fileName = time() . '_' . $file->getClientOriginalName(); // Unique name
            $filePath = 'assets/panelImagesUpload/Videos/' . $fileName;

            // Move the uploaded file
            $file->move(public_path('assets/panelImagesUpload/Videos'), $fileName);

            // Save the full URL
            $SubmitFiles['ccsd_url'] = env('APP_URL') . $filePath;
        } elseif ($request->link_url) {
            $ccsd_type = 7; // External Link
            $SubmitFiles['ccsd_url'] = $request->link_url;
            $SubmitFiles['ccsd_url_name'] = $request->link_name;
        } elseif ($request->youtube_url) {
            $ccsd_type = 6; // YouTube URL
            $SubmitFiles['ccsd_url'] = $request->youtube_url;
        }

        $SubmitFiles['ccsd_ccs_id'] = $request->section_id;
        // $SubmitFiles['ccsd_name'] = $request->ccsd_name;
        $SubmitFiles['ccsd_type'] = $ccsd_type;
        $SubmitFiles['ccsd_createdAt'] = time();

        $insertData = DB::table('course_content_session_data')->insert($SubmitFiles);

        if ($insertData) {
            return redirect()->back()->with('success', 'File Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminCoursesManageSessionAddAssignmentSection(Request $request)
    {
        // Validate required fields
        // $validatedData = $request->validate([
        //     'section_id' => 'required|integer',
        //     'ccsd_title' => 'required|string',
        //     'ccsd_desc' => 'required|string',
        //     'ccsd_start_date' => 'required|date',
        //     'ccsd_end_date' => 'required|date',
        //     'ccsd_notes' => 'nullable|string',
        //     'toggleCriteria' => 'nullable|string',
        //     'ccsdamc_criteria' => 'nullable|array',
        //     'ccsdamc_marks' => 'nullable|array',
        //     'assignment_file.*' => 'nullable|file|max:2048000' // Max file size 2GB per file
        // ]);

        DB::beginTransaction();
        try {
            // Insert assignment details
            $submitAssignment = [
                'ccsd_ccs_id' => $request->section_id,
                'ccsd_type' => 5,
                'ccsd_title' => $request->ccsd_title,
                'ccsd_desc' => $request->ccsd_desc,
                'ccsd_start_date' => strtotime($request->ccsd_start_date),
                'ccsd_end_date' => strtotime($request->ccsd_end_date),
                'ccsd_notes' => $request->ccsd_notes,
                // if on then pass 0 else 1
                'ccsd_crietria_toggle_status' => $request->toggleCriteria == 'on' ? 0 : 1,
                'ccsd_createdAt' => time(),
            ];

            $InsertAssignment = DB::table('course_content_session_data')->insertGetId($submitAssignment);

            // Insert assignment criteria and marks if available
            if (!empty($request->ccsdamc_criteria) && !empty($request->ccsdamc_marks)) {
                foreach ($request->ccsdamc_criteria as $index => $criteria) {
                    DB::table('course_content_session_data_assignment_marks_criteria')->insert([
                        'ccsdamc_section_id' => $request->section_id,
                        'ccsdamc_ccsd_type_id' => $InsertAssignment,
                        'ccsdamc_criteria' => $criteria,
                        'ccsdamc_marks' => $request->ccsdamc_marks[$index] ?? 0,
                        'ccsdamc_createdAt' => time(),
                    ]);
                }
            }

            // Insert assignment files if available
            if ($request->hasFile('assignment_file')) {
                foreach ($request->file('assignment_file') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $filePath = 'assets/panelImagesUpload/Assignments/' . $fileName;
                    $file->move(public_path('assets/panelImagesUpload/Assignments'), $fileName);

                    DB::table('course_content_session_data_assignment_files')->insert([
                        'ccsdaf_section_id' => $request->section_id,
                        'ccsdaf_ccsd_type_id' => $InsertAssignment,
                        'ccsdaf_files' => env('APP_URL') . '/' . $filePath,
                        'ccsdaf_createdAt' => time(),
                    ]);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Assignment Added Successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something Went Wrong: ' . $e->getMessage());
        }
    }
}
