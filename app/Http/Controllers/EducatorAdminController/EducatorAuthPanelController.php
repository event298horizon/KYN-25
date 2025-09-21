<?php

namespace App\Http\Controllers\EducatorAdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class EducatorAuthPanelController extends Controller
{

    public function educatorPanelLogin()
    {
        return view('panels.educatorAdminPanel.panelLogin');
    }

    public function educatorPanelLoginSubmit(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'educatorCredentials' => 'required',
            'educatorPassword' => 'required',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->with('error', $validate->errors()->first());
        }

        try {

            $educatorCredentials = $request->input('educatorCredentials');
            $educatorPassword = $request->input('educatorPassword');

            $credentials = DB::table('educators')
                ->where('educator_email', $educatorCredentials)
                ->orWhere('educator_phone', $educatorCredentials)
                ->where('educator_password', $educatorPassword)
                ->first();

            if ($credentials) {
                $request->session()->put('educatorCredentials', $educatorCredentials);
                $request->session()->put('educatorPassword', $educatorPassword);

                return redirect()->route('educator.dashboardPanel');
            } else {
                return redirect()->back()->with('error', 'Invalid Credentials');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function educatorPanelLogout(Request $request)
    {
        $request->session()->forget('educatorCredentials');
        $request->session()->forget('educatorPassword');
        $request->session()->flush();
        return redirect()->route('educator.panelLogin');
    }
}
