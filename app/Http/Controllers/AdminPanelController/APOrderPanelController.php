<?php

namespace App\Http\Controllers\AdminPanelController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class APOrderPanelController extends Controller
{

    public function adminCoursesOrdersList()
    {
        $CoursesTransactionLists = DB::table('courseTransactionDetails')
            ->leftJoin('courses', 'courseTransactionDetails.coursePurchase_course_id', '=', 'courses.course_id')
            ->select('courseTransactionDetails.*', 'courses.course_name')
            ->orderBy('courseTransactionDetails.coursePurchaseId', 'DESC')
            ->get();

        return view('panels.adminPanel.panelPages.coursesPurchaseTrans', compact('CoursesTransactionLists'));
    }
}
