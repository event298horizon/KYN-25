<?php

namespace App\Http\Controllers\AdminControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class CourseController extends Controller
{
    public function courses()
    {
        try {
            $courses = DB::table('courses')
                ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
                ->leftJoin('sub_category', 'courses.course_subcategory_id', '=', 'sub_category.sub_category_id')
                ->select('courses.*', 'categories.category_id', 'categories.category_name', 'sub_category.sub_category_name')
                ->orderByDesc('course_id')
                ->get();

            $categories = DB::table('categories')
                ->select('category_id', 'category_name')
                ->get();

            return view('admin.pages.courses', compact('courses', 'categories'));
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'An error occurred while fetching courses');
        }
    }


    public function addCourse(Request $request)
    {
        // dd($request->all());
        // add try catch handler
        try {

            // dd($request->all());
            $validator = Validator::make($request->all(), [
                // 'course_name' => 'required|string|max:255',
                // 'course_sku' => 'required|string|max:255',
                // 'course_description' => 'required',
                // 'course_category_id' => 'required',
                // 'course_institution_name' => 'required|string|max:255',
                // 'course_fee' => 'required',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.courses')->with('error', implode(', ', $errors));
            }

            $data['course_name'] = $request->course_name;
            $data['course_description'] = $request->course_description;
            $data['course_category_id'] = $request->course_category_id;
            $data['course_subcategory_id'] = $request->course_subcategory_id;
            $data['course_institution_name'] = $request->course_institution_name;
            $data['course_fee'] = $request->course_fee;

            $data['course_tag'] = $request->course_tag;
            $data['course_type'] = $request->course_type;
            $data['course_duration'] = $request->course_duration;
            $data['course_start_time'] = strtotime($request->course_start_time);
            $data['course_image_alt'] = $request->course_image_alt;
            $data['course_sec_1_title'] = $request->course_sec_1_title;
            $data['course_sec_1_desc'] = $request->course_sec_1_desc;
            $data['course_sec_1_image_alt'] = $request->course_sec_1_image_alt;
            $data['course_sec_2_title'] = $request->course_sec_2_title;
            $data['course_sec_2_iconHeading'] = json_encode($request->course_sec_2_iconHeading);
            $data['course_sec_2_iconImageAlt'] = json_encode($request->course_sec_2_iconImageAlt);
            $data['course_sec3_title'] = $request->course_sec3_title;
            $data['course_sec3_imageAlt'] = $request->course_sec3_imageAlt;
            $data['course_sec3_IconHeading1'] = $request->course_sec3_IconHeading1;
            $data['course_sec3_IconDesc1'] = $request->course_sec3_IconDesc1;
            $data['course_sec3_IconHeading2'] = $request->course_sec3_IconHeading2;
            $data['course_sec3_IconDesc2'] = $request->course_sec3_IconDesc2;
            $data['course_sec3_IconHeading3'] = $request->course_sec3_IconHeading3;
            $data['course_sec3_IconDesc3'] = $request->course_sec3_IconDesc3;
            $data['course_status'] = 'inactive';
            $data['course_created_at'] = time();

            $data['course_sec4_title'] = $request->course_sec4_title;
            $data['course_sec4_desc'] = null;
            $section4_bucket = [];

            for ($key = 0; $key < count($request->course_sec4_Name); $key++) {
                $section4Data = [
                    'course_sec4_imageAlt' => $request->course_sec4_imageAlt[$key],
                    'course_sec4_Name' => $request->course_sec4_Name[$key],
                    'course_sec4_Role' => $request->course_sec4_Role[$key],
                    'course_sec4_Desc' => $request->course_sec4_Desc[$key],
                    'course_sec4_image' => null // Default null in case no image is uploaded
                ];

                if ($request->hasFile("course_sec4_image.$key")) {
                    $image = $request->file("course_sec4_image.$key");
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/Courses/'), $image->getClientOriginalName());
                    $section4Data['course_sec4_image'] = $imageName;
                }

                $section4_bucket[] = (object)$section4Data;
            }

            $data['course_sec4_desc'] = json_encode($section4_bucket);
            // section 4 duplicate entry -- will change later 
            $data['course_sec4_imageAlt'] = json_encode($request->course_sec4_imageAlt);
            $data['course_sec4_Name'] = json_encode($request->course_sec4_Name);
            $data['course_sec4_Role'] = json_encode($request->course_sec4_Role);
            $data['course_sec4_Desc'] = json_encode($request->course_sec4_Desc);

            // Section 5 
            $data['course_sec5_title'] = $request->course_sec5_title;
            $data['course_sec5_desc'] = $request->course_sec5_desc;
            $data['course_sec5_IconTitle'] = json_encode($request->course_sec5_IconTitle);
            $data['course_sec5_IconDesc'] = json_encode($request->course_sec5_IconDesc);

            if ($request->hasFile('course_sec5_IconImage')) {
                $bucket_img_nameSec5 = [];
                foreach ($request->file('course_sec5_IconImage') as $imageName) {
                    $image = $imageName;
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/Courses/'), $image->getClientOriginalName());
                    array_push($bucket_img_nameSec5, $imageName);
                }
                $data['course_sec5_IconImage'] = json_encode($bucket_img_nameSec5);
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
            $data['course_sku'] = $sku;

            if ($request->hasFile('course_image')) {
                $image = $request->file('course_image');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/Courses/'), $image->getClientOriginalName());
                $data['course_image'] = $imageName;
            }

            if ($request->hasFile('course_sec_1_image')) {
                $image = $request->file('course_sec_1_image');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/Courses/'), $image->getClientOriginalName());
                $data['course_sec_1_image'] = $imageName;
            }

            if ($request->hasFile('course_sec_2_iconImage')) {
                $bucket_img_name = [];
                foreach ($request->file('course_sec_2_iconImage') as $imageName) {
                    $image = $imageName;
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/Courses/'), $image->getClientOriginalName());
                    array_push($bucket_img_name, $imageName);
                }
                $data['course_sec_2_iconImage'] = json_encode($bucket_img_name);
            }

            if ($request->hasFile('course_sec3_image')) {
                $image = $request->file('course_sec3_image');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/Courses/'), $image->getClientOriginalName());
                $data['course_sec3_image'] = $imageName;
            }

            if ($request->hasFile('course_sec3_IconImage1')) {
                $image = $request->file('course_sec3_IconImage1');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/Courses/'), $image->getClientOriginalName());
                $data['course_sec3_IconImage1'] = $imageName;
            }

            if ($request->hasFile('course_sec3_IconImage2')) {
                $image = $request->file('course_sec3_IconImage2');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/Courses/'), $image->getClientOriginalName());
                $data['course_sec3_IconImage2'] = $imageName;
            }

            if ($request->hasFile('course_sec3_IconImage3')) {
                $image = $request->file('course_sec3_IconImage3');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/Courses/'), $image->getClientOriginalName());
                $data['course_sec3_IconImage3'] = $imageName;
            }

            if ($request->hasFile('course_sec4_image')) {
                $bucket_img_name = [];
                foreach ($request->file('course_sec4_image') as $imageName) {
                    $image = $imageName;
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/Courses/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/Courses/'), $image->getClientOriginalName());
                    array_push($bucket_img_name, $imageName);
                }
                $data['course_sec4_image'] = json_encode($bucket_img_name);
            }

            $existingCourse = DB::table('courses')->where('course_sku', $sku)->first();

            if ($existingCourse) {
                return redirect()->route('admin.courses')->with('error', 'Already Exists, The course SKU must be unique.');
            }

            DB::table('courses')->insert($data);
            return response()->json(['status' => 'success', 'message' => 'Course added successfully']);
            // return redirect()->route('admin.courses')->with('success', 'Course added successfully');
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Course added failed' . $e->getMessage()]);
            // return redirect()->route('admin.courses')->with('error', 'An error occurred while adding course' . $e->getMessage());
        }
    }


    public function fetchCourseInfo($courseId)
    {
        try {
            $course = DB::table('courses')
                ->where('course_id', $courseId)
                ->first();

            if (!$course) {
                return response()->json(['status' => 'failed', 'message' => 'Course not found']);
            }

            return response()->json(['status' => 'success', 'category' => $course]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'An error occurred while fetching category']);
        }
    }

    public function updateCourse($courseId, Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'course_name' => 'string|max:255',
                'course_sku' => 'string|max:255',
                'course_description' => 'string',
                'course_category_id' => 'int',
                'course_institution_name' => 'string|max:255',
                // 'course_fee' => 'decimal',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.courses')->with('error', implode(', ', $errors));
            }

            $data['course_name'] = $request->course_name;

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
            $data['course_sku'] = $sku;

            $data['course_description'] = $request->course_description;
            $data['course_category_id'] = $request->course_category_id;
            $data['course_subcategory_id'] = $request->course_subcategory_id;
            $data['course_institution_name'] = $request->course_institution_name;
            $data['course_fee'] = $request->course_fee;
            $data['course_created_at'] = $request->course_created_at;

            DB::table('courses')->where('course_id', $courseId)->update($data);

            return redirect()->route('admin.courses')->with('success', 'Course updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.courses')->with('error', 'An error occurred while updating course' . $e->getMessage());
        }
    }

    public function updateCourseStatus($courseId)
    {
        try {
            $course = DB::table('courses')->where('course_id', $courseId)->first();
            if (!$course) {
                return response()->json(['status' => 'failed', 'message' => 'Course not found']);
            }

            $status = $course->course_status == 'active' ? 'inactive' : 'active';
            DB::table('courses')->where('course_id', $courseId)->update(['course_status' => $status]);
            return response()->json(['status' => 'success', 'message' => 'Course status updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'An error occurred while updating course status']);
        }
    }

    public function courseFaq($id)
    {

        $CourseIdFaq = $id;

        $getFaqList = DB::table('courses_faqs')->where('faq_course_id', $id)->get();

        return view('admin.pages.coursesFaq', compact('getFaqList', 'CourseIdFaq'));
    }

    public function addCourseFaq(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'courseId' => 'required',
            'courses_faqs_title' => 'required',
            'courses_faqs_ques' => 'required',
            'courses_faqs_answer' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            return redirect()->back()->with('error', implode(', ', $errors));
        }

        $faqs = [];
        foreach ($request->courses_faqs_ques as $key => $question) {
            $faqs[] = [
                'faq_course_id' => $request->courseId,
                'courses_faqs_title' => $request->courses_faqs_title,
                'courses_faqs_ques' => $question,
                'courses_faqs_answer' => $request->courses_faqs_answer[$key] ?? '', // Handle if an answer is missing
                'courses_faqs_createdAt' => time(), // Add timestamp if needed
                'courses_faqs_status' => 1,
            ];
        }

        $insertFaq = DB::table('courses_faqs')->insert($faqs);

        return redirect()->back()->with('success', 'FAQs added successfully.');
    }

    public function fetchCourseFaqInfo($id)
    {
        try {

            $fetchFaq = DB::table('courses_faqs')->where('courses_faqs_id', $id)->first();

            return response()->json(['status' => 'success', 'data' => $fetchFaq]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'An error occurred while fetching category']);
        }
    }

    public function updateCourseFaqInfo(Request $request, $id)
    {

        $faqs = [
            'courses_faqs_title' => $request->courses_faqs_title,
            'courses_faqs_ques' => $request->courses_faqs_ques,
            'courses_faqs_answer' => $request->courses_faqs_answer,
            'courses_faqs_status' => 1,
        ];

        $updateFaq = DB::table('courses_faqs')->where('courses_faqs_id', $id)->update($faqs);

        return redirect()->back()->with('success', 'FAQs updated successfully.');
    }

    public function courseCurriculum()
    {
        $CourseCurriculum = DB::table('courses_curriculum')->get();
        return view('admin.pages.courseCurriculum', compact('CourseCurriculum'));
    }

    public function addCourseCurriculum(Request $request)
    {
        $Validation = Validator($request->all(), [
            'curriculum_heading' => 'required',
            'curriculum_desc' => 'required',
        ]);

        if ($Validation->fails()) {
            $errors = $validator->errors()->all();
            return redirect()->back()->with('error', implode(', ', $errors));
        }

        $CurriculumData['curriculum_heading'] = $request->curriculum_heading;
        $CurriculumData['curriculum_desc'] = $request->curriculum_desc;
        $CurriculumData['curriculum_status'] = 1;
        $CurriculumData['curriculum_CreatedAt'] = time();

        try {

            if ($CurriculumData) {
                DB::table('courses_curriculum')->insert($CurriculumData);
                return redirect()->back()->with('success', 'Curriculum added successfully.');
            } else {
                return redirect()->back()->with('error', 'An error occurred while adding curriculum');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding curriculum');
        }
    }

    public function fetchCourseCurriculumInfo($id)
    {
        try {
            $fetchCurriculum = DB::table('courses_curriculum')->where('curriculum_id', $id)->first();
            return response()->json(['status' => 'success', 'data' => $fetchCurriculum]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'An error occurred while fetching category']);
        }
    }

    public function updateCourseCurriculumInfo(Request $request, $id)
    {
        $CurriculumDataUpdate['curriculum_heading'] = $request->curriculum_heading;
        $CurriculumDataUpdate['curriculum_desc'] = $request->curriculum_desc;
        $CurriculumDataUpdate['curriculum_status'] = 1;
        $CurriculumDataUpdate['curriculum_UpdatedAt'] = time();

        try {
            if ($CurriculumDataUpdate) {
                DB::table('courses_curriculum')->where('curriculum_id', $id)->update($CurriculumDataUpdate);
                return redirect()->back()->with('success', 'Curriculum updated successfully.');
            } else {
                return redirect()->back()->with('error', 'An error occurred while updating curriculum');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating curriculum');
        }
    }

    public function updateCourseCurriculumStatus(Request $request, $id)
    {
        try {

            $getUpdatedStatus = $request->UpdatedStatus;

            $UpdateStatus = DB::table('courses_curriculum')->where('curriculum_id', $id)->update(['curriculum_status' => $getUpdatedStatus]);

            if ($UpdateStatus) {
                return response()->json(['status' => 'success', 'message' => 'Status updated successfully']);
            } else {
                return response()->json(['status' => 'failed', 'message' => 'Status not updated']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'An error occurred while updating status']);
        }
    }
}