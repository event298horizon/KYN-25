<?php

namespace App\Http\Controllers\AdminControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class LoginController extends Controller
{
    public function login(Request $request)
    {
        try {

            $validateData =  Validator::make($request->all(), [
                'adminEmail' => 'required|email',
                'adminPassword' => 'required',
            ], [
                'adminEmail.email' => 'Please enter a valid email address.',
                'adminPassword.required' => 'The password field is required.',
            ]);

            if ($validateData->fails()) {
                return redirect()->back()->with('error', $validateData->errors()->first());
            }

            $conditions = [
                ['admin_email', '=', $request->adminEmail],
                ['admin_password', '=', $request->adminPassword],
            ];

            $authentication = DB::table('admin')->where($conditions)->first();

            if ($authentication) {
                Session::put([
                    'user_email' => $authentication->admin_email,
                    'user_pass' => $authentication->admin_password,
                ]);
                return redirect()->route('admin.dashboard');
            } else {
                #return response()->json(['message' => 'Authentication failed'], 401);
                return redirect()->back()->with('error', 'Wrong credentials');
            }
        } catch (\Exception $e) {

            // Optionally handle or log the exception
            return redirect()->back()->with('error','Something went wrong: '.$e->getMessage());
            // return response()->json(['error' => 'Transaction failed.']);
        }
    }

    public function logout()
    {
        try {
            Session::forget('user_email');
            Session::forget('user_pass');

            return redirect()->route('admin.components.login');
        } catch (\Exception $e) {
            // Something went wrong, rollback the transaction

            // Optionally handle or log the exception
            return redirect()->route('Error');
            // return response()->json(['error' => 'Transaction failed.']);
        }
    }
}
