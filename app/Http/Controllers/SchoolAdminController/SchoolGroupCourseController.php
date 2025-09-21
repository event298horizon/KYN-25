<?php

namespace App\Http\Controllers\SchoolAdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Session;
use App\Http\Controllers\MeetingController;

class SchoolGroupCourseController extends Controller
{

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

        return view('panels.schoolAdminPanel.panelPages.manageCourses', compact('GetCourseList', 'EducatorList'));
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
            $youtube = DB::table('course_content_session_data')->where('ccsd_ccs_id', $section->ccs_id)->where('ccsd_type', 6)->where('ccsd_status', 0)->get();
            $discussion = DB::table('course_content_session_data')->where('ccsd_ccs_id', $section->ccs_id)->where('ccsd_type', 2)->where('ccsd_status', 0)->get();
            $assignmentsData = DB::table('course_content_session_data')->where('ccsd_ccs_id', $section->ccs_id)->where('ccsd_type', 5)->where('ccsd_status', 0)->get();
            $uploadFiles = DB::table('course_content_session_data')->where('ccsd_ccs_id', $section->ccs_id)->where('ccsd_type', 1)->where('ccsd_status', 0)->get();

            $total = count($youtube) + count($discussion) + count($assignmentsData) + count($uploadFiles);

            $sectionData[] = (object)[
                'files' => $files,
                'assignments' => $assignments,
                'criteria' => $criteria,
                'youtube' => $youtube,
                'discussion' => $discussion,
                'assignmentsData' => $assignmentsData,
                'total' => $total,
                'uploadFiles' => $uploadFiles,
            ];
        }

        $GetCourseList = DB::table('courses')->where('course_id', $id)->orderBy('course_id', 'desc')->first();

        $EducatorList = DB::table('educators')->orderBy('educator_id', 'desc')->get();

        $CountSessions = DB::table('course_sessions')->where('cs_course_id', $id)->count();

        $SessionsMeetingLists = DB::table('course_sessions')->where('cs_course_id', $id)->where( 'cs_status',  '!=',  4 )->get();

        $getMeet = new MeetingController();
        $events = $getMeet->getMeet();
        // dd($CountSessions);

        return view('panels.schoolAdminPanel.panelPages.manageCourseDetail', compact('GetCourseList', 'GetCourseSections', 'sectionData', 'EducatorList', 'CountSessions', 'SessionsMeetingLists','events'));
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
        $AddSection['ccs_status'] = 0;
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


    public function adminCoursesManageSessionDeleteCourse(Request $request)
    {
        $statusDelect = $request->deleteCourseStatus;
        $courseIdGet = $request->courseId;

        $DeleteCourse = DB::table('courses')->where('course_id', $courseIdGet)->update(['course_status' => $statusDelect]);

        if ($DeleteCourse) {
            return redirect()->route('school.coursesManageSessionsPanel')->with('success', 'Course Deleted Successfully');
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

    public function adminCoursesManageSessionEditCourseDetails($courseId, Request $request)
    {
        // dd($request->all());

        $submitCourse['course_name'] = $request->courseName;
        $submitCourse['course_tag'] = $request->courseSubject;


        if ($request->hasFile('course_image')) {
            $image = $request->file('course_image');
            $imageName = env('APP_URL') . 'assets/panelImagesUpload/CategoryImage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/panelImagesUpload/CategoryImage'), $image->getClientOriginalName());
            $submitCourse['course_image'] = $imageName;
        }

        DB::table('courses')->where('course_id', $courseId)->update($submitCourse);
        return redirect()->back()->with('success', 'courses added successfully');
    }


    public function adminCoursesManageSessionAddDiscussionSection(Request $request)
    {
        // dd($request->all());

        $submitDiscussion['ccsd_ccs_id'] = $request->section_id;
        $submitDiscussion['ccsd_type'] = 2;
        $submitDiscussion['ccsd_title'] = $request->discussion_title;
        $submitDiscussion['ccsd_desc'] = $request->discussion_description;
        $submitDiscussion['ccsd_crietria_toggle_status'] = $request->disable_comments == 'on' ? 0 : 1;
        $submitDiscussion['ccsd_createdAt'] = time();

        $InsertDis = DB::table('course_content_session_data')->insertGetId($submitDiscussion);

        if ($request->hasFile('file_upload')) {
            foreach ($request->file('file_upload') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = 'assets/panelImagesUpload/Discussion/' . $fileName;
                $file->move(public_path('assets/panelImagesUpload/Discussion'), $fileName);

                DB::table('course_content_session_data_discussion_files')->insert([
                    'ccsddf_section_id' => $request->section_id,
                    'ccsddf_ccsd_type_id' => $InsertDis,
                    'ccsddf_files' => env('APP_URL') . '/' . $filePath,
                    'ccsddf_createdAt' => time(),
                ]);
            }
        }

        if ($InsertDis) {
            return redirect()->back()->with('success', 'Discussion Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminCoursesManageSessionEditSectionDetails(Request $request)
    {
        // dd($request->all());

        $submitSection['ccs_name'] = $request->edit_ccsd_title;
        $submitSection['ccs_updateAt'] = time();

        $UpdateSection = DB::table('course_content_section')->where('ccs_id', $request->section_id)->update($submitSection);

        if ($UpdateSection) {
            return redirect()->back()->with('success', 'Section Updated Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function schoolCoursesManageSessionAddEducatorOnCourse(Request $request)
    {
        dd($request->all());
    }

    public function adminCoursesManageSessionDeleteDiscussion($id, Request $request)
    {
        // dd($id, $request->all());

        // $statusDelect = $request->delete_status;

        // $DeleteFile = DB::table('course_content_session_data_discussion_files')->where('ccsddf_id', $id)->update(['ccsddf_status' => $statusDelect]);

        // if ($DeleteFile) {
        //     // dd('here');
        //     return redirect()->back()->with('success', 'File Deleted Successfully');
        // } else {
        //     return redirect()->back()->with('error', 'Something Went Wrong');
        // }

        $statusDelect = $request->delete_status;

        $DeleteFile = DB::table('course_content_session_data')->where('ccsd_id', $id)->update(['ccsd_status' => $statusDelect]);

        if ($DeleteFile) {
            // dd('here');
            return redirect()->back()->with('success', 'Discussion Deleted Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminCoursesManageSessionDeleteAssignmentFile($id, Request $request)
    {
        // dd($id, $request->all());

        $statusDelect = $request->delete_status;

        $DeleteFile = DB::table('course_content_session_data_assignment_files')->where('ccsdaf_id', $id)->update(['ccsdaf_status' => $statusDelect]);

        if ($DeleteFile) {
            // dd('here');
            return redirect()->back()->with('success', 'File Deleted Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminCoursesManageSessionDeleteYoutubeLink($id, Request $request)
    {
        // dd($id, $request->all());

        $statusDelect = $request->delete_status;

        $DeleteFile = DB::table('course_content_session_data')->where('ccsd_id', $id)->update(['ccsd_status' => $statusDelect]);

        if ($DeleteFile) {
            // dd('here');
            return redirect()->back()->with('success', 'Link Deleted Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminCoursesManageSessionDeleteUploadFile($id, Request $request)
    {
        // dd($id, $request->all());

        $statusDelect = $request->delete_status;

        $DeleteFile = DB::table('course_content_session_data')->where('ccsd_id', $id)->update(['ccsd_status' => $statusDelect]);

        if ($DeleteFile) {
            // dd('here');
            return redirect()->back()->with('success', 'File Deleted Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function coursesManageSessionsAddSessionPanel(Request $request)
    {
        // dd($request->all());

        $SubmitSession['cs_course_id'] = $request->cs_course_id;
        $SubmitSession['cs_educator_id'] = $request->cs_educator_id;
        $SubmitSession['cs_name'] = $request->cs_name;
        $SubmitSession['cs_duration'] = $request->cs_duration;
        $SubmitSession['cs_start_time'] = $request->cs_start_time;
        // $SubmitSession['cs_end_time'] = $request->cs_end_time;
        $SubmitSession['cs_status'] = 0;
        $SubmitSession['cs_createdAt'] = time();

// dd($request->google_token == false);
        // Redirect to Google Login and pass session data
        if ($request->google_token == 'false') {

            return redirect()->route('google.login', $SubmitSession);
        } else {
            $newRequest = new Request($request->all());
            // call route name google.callback
            $meetingController = new MeetingController();
            $SessionResponse = $meetingController->scheduleMeet($newRequest);
            // dd($SessionResponse);
            // Convert response to array
            $sessionData = json_decode($SessionResponse->getContent(), true);
            // Extract meet_link
            $meetLink = $sessionData['meet_link'] ?? null;
            $SubmitSession['cs_google_meet_link'] = $meetLink;

            $SubmitSession['cs_duration'] = $request->cs_duration;
            $SubmitSession['cs_start_time'] = strtotime($request->cs_start_time);


            // save to course_sessions database
            DB::table('course_sessions')->insert($SubmitSession);
            return redirect()->route('school.coursesManageSessionDetailsPanel', $request->cs_course_id)->with('success', 'Session Added Successfully');
        }
    }

    public function coursesManageSessionsAddSessionPanelWithMeetLink(Request $request)
    {
        try {

            $requestArr = $request->all();
            $request = (object)$request->all();

            DB::beginTransaction();
            $SubmitSession['cs_course_id'] = $request->cs_course_id;
            $SubmitSession['cs_educator_id'] = $request->cs_educator_id;
            $SubmitSession['cs_name'] = $request->cs_name;
            $SubmitSession['cs_duration'] = strtotime($request->cs_duration);
            $SubmitSession['cs_start_time'] = strtotime($request->cs_start_time);
            $SubmitSession['cs_end_time'] = strtotime($request->cs_end_time);
            // cs_google_meet_link
            // $SubmitSession['cs_google_meet_link'] = $request->cs_google_meet_link;
            $SubmitSession['cs_status'] = 0;
            $SubmitSession['cs_createdAt'] = time();



            $newRequest = new Request($requestArr);
            // call route name google.callback
            $meetingController = new MeetingController();
            $SessionResponse = $meetingController->scheduleMeet($newRequest);

            // Convert response to array
            $sessionData = json_decode($SessionResponse->getContent(), true);
            // Extract meet_link
            $meetLink = $sessionData['meet_link'] ?? null;
            $SubmitSession['cs_google_meet_link'] = $meetLink;

            // save to course_sessions database
            DB::table('course_sessions')->insert($SubmitSession);
            DB::commit();
            return redirect()->route('school.coursesManageSessionDetailsPanel', $request->cs_course_id)->with('success', 'Session Added Successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('school.coursesManageSessionDetailsPanel', $request->cs_course_id)->with('error', 'Failed to authenticate with Google: ' . $e->getMessage());
        }
    }

    public function coursesManageSessionsStatusToDeleteSession($id, Request $request)
    {
        $statusDelect = $request->status_delete;

        $DeleteSession = DB::table('course_sessions')->where('cs_id', $id)->update(['cs_status' => $statusDelect]);

        if ($DeleteSession) {
            return redirect()->back()->with('success', 'Session Deleted Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }
}
