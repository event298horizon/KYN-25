<?php

namespace App\Http\Controllers\SchoolAdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class SchoolAuthPanelController extends Controller
{

    public function schoolPanelLogin()
    {
        return view('panels.schoolAdminPanel.panelLogin');
    }

    public function schoolPanelLoginSubmit(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'schoolCredentials' => 'required',
            'schoolPassword' => 'required',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->with('error', $validate->errors()->first());
        }

        try {

            $schoolCredentials = $request->input('schoolCredentials');
            $schoolPassword = $request->input('schoolPassword');

            $credentials = DB::table('schools')
                ->where('school_email', $schoolCredentials)
                ->orWhere('school_phone', $schoolCredentials)
                ->where('school_password', $schoolPassword)
                ->first();

            if ($credentials) {
                $request->session()->put('schoolCredentials', $schoolCredentials);
                $request->session()->put('schoolPassword', $schoolPassword);

                return redirect()->route('school.dashboardPanel');
            } else {
                return redirect()->back()->with('error', 'Invalid Credentials');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function schoolPanelLogout(Request $request)
    {
        $request->session()->forget('schoolCredentials');
        $request->session()->forget('schoolPassword');
        $request->session()->flush();
        return redirect()->route('school.panelLogin');
    }
}
