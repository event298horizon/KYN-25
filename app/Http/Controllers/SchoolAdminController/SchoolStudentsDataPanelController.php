<?php

namespace App\Http\Controllers\SchoolAdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class SchoolStudentsDataPanelController extends Controller
{
    public function adminCoursesManageSessionsStudentsList()
    {
        $StudentList = DB::table('students')
            ->leftJoin('courses', 'students.student_course_id', '=', 'courses.course_id')
            ->leftJoin('students_mapper', 'students.student_id', '=', 'students_mapper.sm_student_id')
            ->select('students.student_id', 'students.student_name', 'students.student_email', 'students.created_at', 'students.student_course_id', 'courses.course_name', 'courses.course_id')
            ->get();

        return view('panels.schoolAdminPanel.panelPages.addStudent', compact('StudentList'));
    }

    public function adminCoursesManageSessionsFetchStudentCourses($studentId)
    {
        $courseLists = DB::table('courses')
            ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
            ->leftJoin('students_mapper', 'courses.course_id', '=', 'students_mapper.sm_course_id')
            ->select(
                'courses.course_id',
                'courses.course_name',
                'courses.course_category_id',
                'categories.category_name',
                DB::raw("CASE WHEN students_mapper.sm_student_id = $studentId THEN '1' ELSE '0' END AS status")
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

    public function adminCoursesManageSessionsAddCourseOnStudent(Request $request)
    {
        // Get all selected course IDs from the form
        $selectedCourseIds = $request->selected_courses_id ?? [];
        $studentId = $request->student_id;

        // Get all existing courses for this student from the database
        $existingCourses = DB::table('students_mapper')
            ->where('sm_student_id', $studentId)
            ->pluck('sm_course_id')
            ->toArray();

        // Courses to add (selected but not in DB)
        $coursesToAdd = array_diff($selectedCourseIds, $existingCourses);

        // Courses to remove (in DB but not selected)
        $coursesToRemove = array_diff($existingCourses, $selectedCourseIds);

        // Insert new courses
        foreach ($coursesToAdd as $courseId) {
            DB::table('students_mapper')->insert([
                'sm_student_id' => $studentId,
                'sm_course_id' => $courseId,
                'sm_createdAt' => time(),
            ]);
        }

        // Remove unchecked courses
        if (!empty($coursesToRemove)) {
            DB::table('students_mapper')
                ->where('sm_student_id', $studentId)
                ->whereIn('sm_course_id', $coursesToRemove)
                ->delete();
        }

        return redirect()->back()->with('success', 'Courses updated successfully.');
    }

    public function adminCoursesManageSessionsAddStudent()
    {
        return view('panels.schoolAdminPanel.panelPages.enrollStudent');
    }
}
