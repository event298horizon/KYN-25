<?php

namespace App\Http\Controllers\SchoolAdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class SchoolEducatorDataPanelController extends Controller
{
    public function adminCoursesManageSessionsEducatorsList()
    {
        $Educators = DB::table('educators')
            ->leftJoin('educator_mapper', 'educators.educator_id', '=', 'educator_mapper.em_student_id')
            ->leftJoin('courses', 'educator_mapper.em_course_id', '=', 'courses.course_id')
            ->select('educators.educator_id', 'educators.educator_name', 'educators.educator_email', 'educators.created_at', 'educators.educator_course_id', 'courses.course_name', 'courses.course_id')
            ->get();

        $EducatorsCount = DB::table('educators')
            ->count();

        return view('panels.schoolAdminPanel.panelPages.educatorslist', compact('Educators', 'EducatorsCount'));
    }

    public function adminCoursesManageSessionsFetchEducatorCourses($educatorId)
    {
        $courseLists = DB::table('courses')
            ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
            ->leftJoin('educator_mapper', 'courses.course_id', '=', 'educator_mapper.em_course_id')
            ->select(
                'courses.course_id',
                'courses.course_name',
                'courses.course_category_id',
                'categories.category_name',
                DB::raw("CASE WHEN educator_mapper.em_student_id = $educatorId THEN '1' ELSE '0' END AS status")
            )
            ->groupBy('courses.course_id', 'courses.course_name', 'courses.course_category_id')
            ->orderBy('courses.course_category_id', 'ASC')
            ->get();


        if ($courseLists->isEmpty()) {
            return response()->json(['data' => 'No courses found.', 'status' => '404']);
        }

        $data = view('panels.schoolAdminPanel.components.renders.course_lists', compact('courseLists'))->render();

        return response()->json(['data' => $data, 'status' => '200']);
    }

    public function adminCoursesManageSessionsAddCourseOnEducator(Request $request)
    {
        // Get all selected course IDs from the form
        $selectedCourseIds = $request->selected_courses_id ?? [];
        $educatorId = $request->educator_id;

        // Get all existing courses for this student from the database
        $existingCourses = DB::table('educator_mapper')
            ->where('em_student_id', $educatorId)
            ->pluck('em_course_id')
            ->toArray();

        // Courses to add (selected but not in DB)
        $coursesToAdd = array_diff($selectedCourseIds, $existingCourses);

        // Courses to remove (in DB but not selected)
        $coursesToRemove = array_diff($existingCourses, $selectedCourseIds);

        // Insert new courses
        foreach ($coursesToAdd as $courseId) {
            DB::table('educator_mapper')->insert([
                'em_student_id' => $educatorId,
                'em_course_id' => $courseId,
                'em_createdAt' => time(),
            ]);
        }

        // Remove unchecked courses
        if (!empty($coursesToRemove)) {
            DB::table('educator_mapper')
                ->where('em_student_id', $educatorId)
                ->whereIn('em_course_id', $coursesToRemove)
                ->delete();
        }

        return redirect()->back()->with('success', 'Courses updated successfully.');
    }

    public function adminCoursesManageSessionsAddEducatorSubmit(Request $request)
    {
        // dd($request->all());

        $submitEducatorData['educator_name'] = $request->educator_name;
        $submitEducatorData['educator_email'] = $request->educator_email;
        $submitEducatorData['educator_phone'] = $request->educator_phone;
        $submitEducatorData['created_at'] = time();

        $InsertEducator = DB::table('educators')->insert($submitEducatorData);

        if ($InsertEducator) {
            return redirect()->back()->with('success', 'Educator added successfully.');
        } else {
            return redirect()->back()->with('error', 'Educator not added.');
        }
    }
}
