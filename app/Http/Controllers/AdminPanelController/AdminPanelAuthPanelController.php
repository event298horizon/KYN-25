<?php

namespace App\Http\Controllers\AdminPanelController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class AdminPanelAuthPanelController extends Controller
{

    public function adminLogin()
    {
        return view('panels.adminPanel.panelLogin');
    }

    public function adminLoginSubmit(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'adminCredentials' => 'required',
            'adminPassword' => 'required',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->with('error', $validate->errors()->first());
        }

        try {

            $adminCredentials = $request->input('adminCredentials');
            $adminPassword = $request->input('adminPassword');

            $credentials = DB::table('admin')
                ->where('admin_email', $adminCredentials)
                ->orWhere('admin_phone', $adminCredentials)
                ->where('admin_password', $adminPassword)
                ->first();

            if ($credentials) {
                $request->session()->put('adminCredentials', $adminCredentials);
                $request->session()->put('adminPassword', $adminPassword);

                return redirect()->route('admin.dashboardPanel');
            } else {
                return redirect()->back()->with('error', 'Invalid Credentials');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function adminLogout(Request $request)
    {
        $request->session()->forget('adminCredentials');
        $request->session()->forget('adminPassword');
        $request->session()->flush();
        return redirect()->route('admin.panelLogin');
    }
}
