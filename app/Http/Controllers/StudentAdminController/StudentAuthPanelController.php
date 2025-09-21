<?php

namespace App\Http\Controllers\StudentAdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class StudentAuthPanelController extends Controller
{

    public function studentPanelLogin()
    {
        return view('panels.studentAdminPanel.panelLogin');
    }

    public function studentPanelLoginSubmit(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'studentCredentials' => 'required',
            'studentPassword' => 'required',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->with('error', $validate->errors()->first());
        }

        try {

            $studentCredentials = $request->input('studentCredentials');
            $studentPassword = $request->input('studentPassword');

            $credentials = DB::table('students')
                ->where('student_email', $studentCredentials)
                ->orWhere('student_phone', $studentCredentials)
                ->where('student_password', $studentPassword)
                ->first();

            if ($credentials) {
                $request->session()->put('studentCredentials', $studentCredentials);
                $request->session()->put('studentPassword', $studentPassword);

                return redirect()->route('student.dashboardPanel');
            } else {
                return redirect()->back()->with('error', 'Invalid Credentials');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function studentPanelLogout(Request $request)
    {
        $request->session()->forget('studentCredentials');
        $request->session()->forget('studentPassword');
        $request->session()->flush();
        return redirect()->route('student.panelLogin');
    }
}
