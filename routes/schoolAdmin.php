<?php

use App\Http\Controllers\SchoolAdminController\SchoolAuthPanelController;
use App\Http\Controllers\SchoolAdminController\SchoolDashboardPanelController;
use App\Http\Controllers\SchoolAdminController\SchoolEducatorDataPanelController;
use App\Http\Controllers\SchoolAdminController\SchoolGroupCourseController;
use App\Http\Controllers\SchoolAdminController\SchoolStudentsDataPanelController;
use App\Http\Middleware\SchoolAdminMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MeetingController;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;



// Google calendar and meeting routes

Route::get('school/schedule-meet', [MeetingController::class, 'scheduleMeet']);

Route::get('school/get-meet', [MeetingController::class, 'getMeet']);


Route::get('school/login/google', function (Request $request) {
    Session::put('session_data', $request->all());

    return Socialite::driver('google')
        ->scopes([
            'https://www.googleapis.com/auth/calendar',
            'https://www.googleapis.com/auth/calendar.events',
        ])
        ->with(['prompt' => 'consent', 'access_type' => 'offline']) // Forces re-consent
        ->stateless()
        ->redirect();
})->name('google.login');

Route::get('school/callback', function () {
    try {
        $user = Socialite::driver('google')->stateless()->user();
        // Retrieve stored session data
        $sessionData = Session::get('session_data');
        // Store access & refresh tokens for later use
       session([
            'google_token' => $user->token,
            'google_refresh_token' => $user->refreshToken,
            'token_expires_in' => $user->expiresIn,
        ]);
        

        return redirect()->route('school.coursesManageSessionsAddSessionPanelWithMeetLink', $sessionData);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Failed to authenticate with Google',
            'message' => $e->getMessage(),
        ], 400);
    }
})->name('google.callback');

Route::get('/school/login', function () {
    return redirect()->route('school.panelLogin');
});

Route::get('/school/admin', function () {
    return redirect()->route('school.panelLogin');
});

Route::get('/school/admin-login', [SchoolAuthPanelController::class, 'schoolPanelLogin'])->name('school.panelLogin');
Route::post('/school/login-submit', [SchoolAuthPanelController::class, 'schoolPanelLoginSubmit'])->name('school.panelLoginSubmit');
Route::post('/school/logout', [SchoolAuthPanelController::class, 'schoolPanelLogout'])->name('school.panelLogout');


Route::prefix('school/')->middleware([SchoolAdminMiddleware::class])->name('school.')->group(function () {



    //Dashboard Routes 
    Route::get('dashboard', [SchoolDashboardPanelController::class, 'schoolDashboard'])->name('dashboardPanel');

    // Manage Courses Session Routes
    Route::get('courses/manage-sessions', [SchoolGroupCourseController::class, 'adminCoursesManageSessions'])->name('coursesManageSessionsPanel');
    Route::get('courses/manage-session/details/{id}', [SchoolGroupCourseController::class, 'adminCoursesManageSessionDetails'])->name('coursesManageSessionDetailsPanel');
    Route::post('courses/manage-session/detail/addSection/{courseId}', [SchoolGroupCourseController::class, 'adminCoursesManageSessionAddSection'])->name('coursesManageSessionAddSectionPanel');
    Route::post('course/manage-session/detail/deleteSection/{sectionId}', [SchoolGroupCourseController::class, 'adminCoursesManageSessionDeleteSection'])->name('coursesManageSessionDeleteSectionPanel');
    Route::get('course/manage-session/fetch/{id}', [SchoolGroupCourseController::class, 'adminCoursesManageSessionFetch'])->name('coursesManageSessionFetch');
    Route::post('course/manage-session/delete-course', [SchoolGroupCourseController::class, 'adminCoursesManageSessionDeleteCourse'])->name('coursesManageSessionDeleteCourse');
    Route::post('course/manage-session/add-educator-on-course', [SchoolGroupCourseController::class, 'schoolCoursesManageSessionAddEducatorOnCourse'])->name('coursesManageSessionAddEducatorOnCourse');

    // Manage Course Session Section Content Upload Routes 
    Route::post('course/manage-session/detail/addFilesSection', [SchoolGroupCourseController::class, 'adminCoursesManageSessionAddFilesSection'])->name('coursesManageSessionAddFilesSectionPanel');
    Route::post('course/manage-session/detail/addAssignmentSection', [SchoolGroupCourseController::class, 'adminCoursesManageSessionAddAssignmentSection'])->name('coursesManageSessionAddAssignmentSectionPanel');
    Route::post('course/manage-session/detail/editCourseDetails/{courseId}', [SchoolGroupCourseController::class, 'adminCoursesManageSessionEditCourseDetails'])->name('coursesManageSessionEditCourseDetailsPanel');
    Route::post('course/manage-session/detail/addDiscussionSection', [SchoolGroupCourseController::class, 'adminCoursesManageSessionAddDiscussionSection'])->name('coursesManageSessionAddDiscussionSectionPanel');
    Route::post('course/manage-session/detail/editSectionDetails', [SchoolGroupCourseController::class, 'adminCoursesManageSessionEditSectionDetails'])->name('coursesManageSessionEditSectionDetailsPanel');

    // delete resources routes
    Route::post('course/manage-session/detail/delete-discussion/{id}', [SchoolGroupCourseController::class, 'adminCoursesManageSessionDeleteDiscussion'])->name('coursesManageSessionDeleteDiscussion');
    Route::post('course/manage-session/detail/delete-assignment-file/{id}', [SchoolGroupCourseController::class, 'adminCoursesManageSessionDeleteAssignmentFile'])->name('coursesManageSessionDeleteAssignmentFile');
    Route::post('course/manage-session/detail/delete-youtube-link/{id}', [SchoolGroupCourseController::class, 'adminCoursesManageSessionDeleteYoutubeLink'])->name('coursesManageSessionDeleteYoutubeLink');
    Route::post('course/manage-session/detail/delete-upload-file/{id}', [SchoolGroupCourseController::class, 'adminCoursesManageSessionDeleteUploadFile'])->name('coursesManageSessionDeleteUploadFile');

    // Add Student 
    Route::get('courses/manage-sessions/students-list', [SchoolStudentsDataPanelController::class, 'adminCoursesManageSessionsStudentsList'])->name('coursesManageSessionsStudentsListPanel');
    Route::post('courses/manage-sessions/fetch-student-courses/{studentid}', [SchoolStudentsDataPanelController::class, 'adminCoursesManageSessionsFetchStudentCourses'])->name('coursesManageSessionsFetchStudentCoursesPanel');
    Route::post('courses/manage-sessions/add-course-on-student', [SchoolStudentsDataPanelController::class, 'adminCoursesManageSessionsAddCourseOnStudent'])->name('coursesManageSessionsAddCourseOnStudentPanel');
    Route::get('courses/manage-sessions/add-student', [SchoolStudentsDataPanelController::class, 'adminCoursesManageSessionsAddStudent'])->name('coursesManageSessionsAddStudentPanel');
    Route::post('courses/manage-sessions/add-student-submit', [SchoolStudentsDataPanelController::class, 'adminCoursesManageSessionsAddStudentSubmit'])->name('coursesManageSessionsAddStudentSubmitPanel');

    // above same route for educators
    Route::get('courses/manage-sessions/educators-list', [SchoolEducatorDataPanelController::class, 'adminCoursesManageSessionsEducatorsList'])->name('coursesManageSessionsEducatorsListPanel');
    Route::post('courses/manage-sessions/fetch-educator-courses/{educatorid}', [SchoolEducatorDataPanelController::class, 'adminCoursesManageSessionsFetchEducatorCourses'])->name('coursesManageSessionsFetchEducatorCoursesPanel');
    Route::post('courses/manage-sessions/add-course-on-educator', [SchoolEducatorDataPanelController::class, 'adminCoursesManageSessionsAddCourseOnEducator'])->name('coursesManageSessionsAddCourseOnEducatorPanel');
    Route::get('courses/manage-sessions/add-educator', [SchoolEducatorDataPanelController::class, 'adminCoursesManageSessionsAddEducator'])->name('coursesManageSessionsAddEducatorPanel');
    Route::post('courses/manage-sessions/add-educator-submit', [SchoolEducatorDataPanelController::class, 'adminCoursesManageSessionsAddEducatorSubmit'])->name('coursesManageSessionsAddEducatorSubmitPanel');


    // Sessions Routes
    Route::post('courses/manage-sessions/detail/add-session', [SchoolGroupCourseController::class, 'coursesManageSessionsAddSessionPanel'])->name('coursesManageSessionsAddSessionPanel');
    Route::get('courses/manage-sessions/detail/submit-session', [SchoolGroupCourseController::class, 'coursesManageSessionsAddSessionPanelWithMeetLink'])->name('coursesManageSessionsAddSessionPanelWithMeetLink');
    Route::post('courses/manage-sessions/detail/status-to-delete-session/{sessionId}', [SchoolGroupCourseController::class, 'coursesManageSessionsStatusToDeleteSession'])->name('coursesManageSessionsStatusToDeleteSession');
    Route::post('courses/manage-sessions/detail/status-to-cancle-session/{sessionId}', [SchoolGroupCourseController::class, 'coursesManageSessionsStatusToCancleSession'])->name('coursesManageSessionsStatusToCancleSession');

});
